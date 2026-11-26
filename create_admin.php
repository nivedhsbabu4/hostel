<?php
include('includes/db.php');

$name = 'Admin User';
$email = 'admin@gmail.com';
$password = 'admin123'; // plain password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';

// Dummy/filler values for required fields
$course = 'N/A';
$year = 'N/A';
$parent_phone = '0000000000';
$relationship = 'N/A';
$guardian = 'N/A';
$guardian_phone = '0000000000';
$address = 'N/A';
$phone = '0000000000';
$register_number = 'ADMIN001';

try {
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, course, year, parent_phone, relationship, guardian, guardian_phone, address, phone, register_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssss", $name, $email, $hashed_password, $role, $course, $year, $parent_phone, $relationship, $guardian, $guardian_phone, $address, $phone, $register_number);

    if ($stmt->execute()) {
        echo "✅ Admin account created successfully!<br>";
        echo "Email: <strong>$email</strong><br>Password: <strong>$password</strong>";
    } else {
        echo "❌ Error: " . $stmt->error;
    }
} catch (Exception $e) {
    echo "❌ Exception: " . $e->getMessage();
}
?>
