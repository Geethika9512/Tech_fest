 <?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . '/connection.php';

    $username_or_email = trim($_POST['loginUser']);
    $password_input    = $_POST['loginPassword'];

    
    $sql_admin = "SELECT id, username, email, password 
                  FROM admins 
                  WHERE LOWER(username)=LOWER(?) OR LOWER(email)=LOWER(?)";
    $stmt_admin = $conn->prepare($sql_admin);
    $stmt_admin->bind_param("ss", $username_or_email, $username_or_email);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();

    if ($result_admin->num_rows === 1) {
        $admin = $result_admin->fetch_assoc();
        if ($password_input === $admin['password']) {
            $_SESSION['id']       = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['role']     = "admin";
            header("Location: admin_dashboard.php");
            exit();
        }
    }

   
    $sql_user = "SELECT id, username, email, password 
                 FROM users 
                 WHERE LOWER(username)=LOWER(?) OR LOWER(email)=LOWER(?)";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->bind_param("ss", $username_or_email, $username_or_email);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();

    if ($result_user->num_rows === 1) {
        $user = $result_user->fetch_assoc();
        if (password_verify($password_input, $user['password'])) {
            $_SESSION['id']       = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];   // ✅ now stored
            $_SESSION['role']     = "user";
            header("Location: ticket.php");
            exit();
        }
    }

    // --- INVALID LOGIN ---
    echo "<script>alert('Invalid username/email or password!'); window.location='admin_login.html';</script>";

    $stmt_admin->close();
    $stmt_user->close();
    $conn->close();
}
?>
