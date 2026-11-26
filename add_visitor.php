<?php
ini_set('display_errors', 1);
error_reporting(E_ALL); // Display all errors

session_start();
include('includes/db.php');

// Initialize variables
$success_message = '';
$error_message = '';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $user_id = $_SESSION['user_id'];
    $visitor_name = $_POST['visitor_name'];
    $visitor_relation = $_POST['visitor_relation'];
    $visit_date = $_POST['visit_date'];
    $visit_time = $_POST['visit_time'];

    // Validate the data (basic validation)
    if (empty($visitor_name) || empty($visitor_relation) || empty($visit_date) || empty($visit_time)) {
        $error_message = "All fields are required!";
    } else {
        // Insert visitor details into the database
        $query = "INSERT INTO visitors (user_id, visitor_name, relationship, visit_date, visit_time) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issss", $user_id, $visitor_name, $visitor_relation, $visit_date, $visit_time);

        if ($stmt->execute()) {
            // Success message
            $success_message = "Visitor added successfully!";
            // Redirect back to the dashboard after 2 seconds
            header("Refresh: 2; url=user_dashboard.php");
        } else {
            // Error message if insert fails
            $error_message = "Error adding visitor. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Visitor | User Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }
        .container {
            width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .form-button {
            width: 100%;
            padding: 12px;
            background-color: #4B0082;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-button:hover {
            background-color: #6A0DAD;
        }
        .success-message {
            color: green;
            font-weight: bold;
            text-align: center;
        }
        .error-message {
            color: red;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align: center; color: #4B0082;">Add Visitor</h2>

    <?php if ($success_message): ?>
        <div class="success-message"><?= $success_message ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="error-message"><?= $error_message ?></div>
    <?php endif; ?>

    <form action="add_visitor.php" method="POST">
        <input type="text" name="visitor_name" class="form-input" placeholder="Visitor Name" required>

        <input type="text" name="visitor_relation" class="form-input" placeholder="Visitor Relation" required>

        <input type="date" name="visit_date" class="form-input" required>

        <input type="time" name="visit_time" class="form-input" required>

        <button type="submit" class="form-button">Add Visitor</button>
    </form>
</div>

</body>
</html>
