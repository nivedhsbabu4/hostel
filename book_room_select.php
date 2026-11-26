<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details to autofill
$user_sql = "SELECT name, phone, register_number, email, address FROM users WHERE id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Redirect to confirmation page with POST data (room type + user info)
    $_SESSION['booking_data'] = $_POST;
    header("Location: book_room_confirm.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Room Type</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        h2 { color: #4B0082; }
        select, input[type=text], input[type=tel], textarea, button {
            width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #ccc;
        }
        button { background: #4B0082; color: white; font-weight: bold; border: none; cursor: pointer; }
        button:hover { background: #350061; }
    </style>
</head>
<body>
<div class="container">
    <h2>Book a Room - Step 1</h2>
    <form method="POST">
        <label for="room_type">Select Room Sharing Type:</label>
        <select name="room_type" id="room_type" required>
            <option value="">-- Select Sharing --</option>
            <option value="Single Sharing">Single Sharing</option>
            <option value="Double Sharing">Double Sharing</option>
            <option value="Four Sharing">Four Sharing</option>
            <option value="Six Sharing">Six Sharing</option>
        </select>

        <h3>Your Details</h3>
        <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($user['name']); ?>" readonly />
        <input type="tel" name="phone" placeholder="Phone Number" value="<?= htmlspecialchars($user['phone']); ?>" readonly />
        <input type="text" name="register_number" placeholder="Register Number" value="<?= htmlspecialchars($user['register_number']); ?>" readonly />
        <input type="text" name="email" placeholder="email" value="<?= htmlspecialchars($user['email']); ?>" readonly />
        <textarea name="address" placeholder="Address" readonly><?= htmlspecialchars($user['address']); ?></textarea>

        <button type="submit">Proceed to Book</button>
    </form>
</div>
</body>
</html>
