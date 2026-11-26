<?php
// Include your database connection file
include('includes/db.php');

// Define admin credentials
$email = 'admin@gmail.com';
$password = 'admin123';  // Admin's password (this is what you'll use to log in)
$role = 'admin';  // Role is 'admin'
$name = 'Admin User';  // Admin's name

// Hash the password using PHP's password_hash function
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if the admin already exists in the database by email
$query = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // If the admin doesn't exist, insert the new admin user
    $insert_query = "INSERT INTO users (email, password, role, name) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("ssss", $email, $hashed_password, $role, $name);

    if ($stmt->execute()) {
        echo "Admin user successfully inserted.";
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Admin already exists in the database.";
}
?>
