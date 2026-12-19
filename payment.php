
<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header("Location: register.html");
    exit;
}

require_once __DIR__ . '/connection.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT username, email FROM users WHERE id = ? AND status = 'pending'"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$user) {
    echo "No pending registration found. Please register again.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFest Demo Payment</title>
    <link rel="stylesheet" href="assets/css/payment-style.css">
</head>
<body>

<div class="payment-container">
    <div class="payment-header">
        <h1>TechFest Demo Payment</h1>
        <p>Participant: <strong><?= htmlspecialchars($user['username']) ?></strong></p>
        <p>Email: <strong><?= htmlspecialchars($user['email']) ?></strong></p>
        <p>Amount: <strong>₹1 (Demo Only)</strong></p>
    </div>

    <p>This is a simulated payment. No real money will be collected.</p>

    <button type="button" class="pay-button" id="demoPayButton">
    Complete Demo Payment
</button>

<p id="paymentMessage"></p>

<script>
document.getElementById('demoPayButton').addEventListener('click', async function () {
    const button = this;
    const message = document.getElementById('paymentMessage');

    button.disabled = true;
    button.textContent = 'Processing...';

    try {
        const response = await fetch('demo_payment.php', {
            method: 'POST'
        });

        const data = await response.json();

        if (data.success) {
            message.textContent = data.message +
                ' Transaction ID: ' + data.payment_id;

            message.style.color = 'green';

            setTimeout(() => {
                window.location.href = 'ticket.php';
            }, 2000);
        } else {
            message.textContent = data.message;
            message.style.color = 'red';
            button.disabled = false;
            button.textContent = 'Try Again';
        }
    } catch (error) {
        message.textContent = 'Something went wrong. Please try again.';
        message.style.color = 'red';
        button.disabled = false;
        button.textContent = 'Try Again';
    }
});
</script>
</div>

</body>
</html>
