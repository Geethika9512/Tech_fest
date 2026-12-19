<?php
session_start();

require_once __DIR__ . '/connection.php';

$username   = trim($_POST['username']);
$email      = trim($_POST['email']);
$university = trim($_POST['university']);
$contact    = trim($_POST['contact']);
$password   = $_POST['password'];
$confirm    = $_POST['confirmPassword'];

if ($password !== $confirm) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Password Mismatch</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f5f7fa;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .message-box {
                background: #fff;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                text-align: center;
                max-width: 400px;
                width: 90%;
            }
            h2 {
                color: #d9534f;
                font-size: 22px;
                margin-bottom: 10px;
            }
            p {
                color: #555;
                font-size: 14px;
                margin-bottom: 20px;
            }
            a {
                display: inline-block;
                padding: 12px 25px;
                background: #4a90e2;
                color: #fff;
                text-decoration: none;
                border-radius: 6px;
                font-weight: bold;
                transition: background 0.3s ease;
            }
            a:hover {
                background: #357ABD;
            }
        </style>
    </head>
    <body>
        <div class="message-box">
            <h2>Password Mismatch</h2>
            <p>Your password and confirm password do not match. Please try again.</p>
            <a href="register.html">Go Back & Fix</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Email Already Registered</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f5f7fa;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .message-box {
                background: #fff;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 400px;
                width: 90%;
            }
            h2 {
                color: #d9534f;
                font-size: 22px;
                margin-bottom: 10px;
            }
            p {
                color: #555;
                font-size: 14px;
                margin-bottom: 20px;
            }
            a {
                display: inline-block;
                padding: 12px 25px;
                background: #4a90e2;
                color: #fff;
                text-decoration: none;
                border-radius: 6px;
                font-weight: bold;
                transition: background 0.3s ease;
            }
            a:hover {
                background: #357ABD;
            }
        </style>
    </head>
    <body>
        <div class="message-box">
            <h2>Email Already Registered</h2>
            <p>The email <strong><?php echo htmlspecialchars($email); ?></strong> is already in use.</p>
            <a href="register.html">Go Back & Try Again</a>
        </div>
    </body>
    </html>
    <?php
    $check->close();
    $conn->close();
    exit;
}
$check->close();

$sql = "INSERT INTO users (username, email, university, contact, password, status) VALUES (?, ?, ?, ?, ?, 'pending')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $username, $email, $university, $contact, $hashedPassword);

if ($stmt->execute()) {
  
    $_SESSION['user_id'] = $conn->insert_id;
    header("Location: payment.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
