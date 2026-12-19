
<?php
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Please register or log in again'
    ]);
    exit;
}

require_once __DIR__ . '/connection.php';

$user_id = (int) $_SESSION['user_id'];

$conn->begin_transaction();

try {
    // Lock the participant record to prevent duplicate processing.
    $stmt = $conn->prepare(
        "SELECT id, username, email, status FROM users WHERE id = ? FOR UPDATE"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user || $user['status'] !== 'pending') {
        throw new Exception('Registration is not pending or is already confirmed.');
    }

    // Generate a unique demo transaction ID.
    $payment_id = 'DEMO-' . bin2hex(random_bytes(8));

    $stmt = $conn->prepare(
        "INSERT INTO pay (name, email, phone, payment_id)
         SELECT username, email, contact, ?
         FROM users WHERE id = ?"
    );
    $stmt->bind_param("si", $payment_id, $user_id);
    $stmt->execute();
    $stmt->close();

    // Confirm registration only after the demo record is inserted.
    $stmt = $conn->prepare(
        "UPDATE users SET status = 'confirmed'
         WHERE id = ? AND status = 'pending'"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception('Could not confirm registration.');
    }

    $stmt->close();

    $conn->commit();
    // Create participant login session after successful demo payment.
    $_SESSION['id'] = $user['id'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = "user";

    echo json_encode([
        'success' => true,
        'message' => 'Demo payment successful!',
        'payment_id' => $payment_id
    ]);

} catch (Throwable $e) {
    $conn->rollback();

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
exit;
?>
