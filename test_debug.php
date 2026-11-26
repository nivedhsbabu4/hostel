<?php
// Show all errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Echo something immediately
echo "STEP 1: Script started<br>";

// Manually simulate a login session
$_SESSION['user_id'] = 8;  // Use a valid ID from your database

// Include DB file
include('includes/db.php');

// Echo again to check progress
echo "STEP 2: Database included<br>";

// Check DB connection
if (!$conn) {
    die("STEP 3: DB connection failed: " . mysqli_connect_error());
} else {
    echo "STEP 3: DB connection successful<br>";
}

// Get user ID from session
$user_id = $_SESSION['user_id'];

// Fetch user
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if (!$result) {
    die("STEP 4: Query failed: " . $conn->error);
}

if ($result->num_rows == 0) {
    die("STEP 5: No user found with ID $user_id");
}

$user = $result->fetch_assoc();
echo "STEP 6: Logged in as " . $user['name'] . "<br>";
