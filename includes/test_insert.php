<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Use absolute path to include db.php
include(__DIR__ . '/includes/db.php');

$name = "Test User";
$email = "testuser@example.com";
$password = password_hash("123456", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $password);

if ($stmt->execute()) {
    echo "Test user inserted!";
} else {
    echo "Error: " . $stmt->error;
}
?>