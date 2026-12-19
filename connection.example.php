<?php
// Copy this file to connection.php and update your local credentials.

$host = "localhost";
$user = "your_database_username";
$password = "your_database_password";
$dbname = "techfest_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>