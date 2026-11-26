<?php
session_start();
include('includes/db.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cleaning_type = $_POST['cleaning_type'];
    $room_id = $_POST['room_id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO cleaning_requests (user_id, room_id, cleaning_type) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $room_id, $cleaning_type);

    if ($stmt->execute()) {
        // Success: redirect back to dashboard with success message
        $_SESSION['success_message'] = "Cleaning request submitted successfully!";
        header("Location: user_dashboard.php");
        exit();
    } else {
        echo "Error submitting request.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Cleaning</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        
        .header {
            background-color: #4B0082;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .form-container {
            background-color: white;
            width: 400px;
            margin: 30px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .form-container label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-container input, .form-container select, .form-container button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-container button {
            background-color: #4B0082;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .form-container button:hover {
            background-color: #6A0DAD;
        }

        .message {
            text-align: center;
            font-weight: bold;
            margin: 20px 0;
        }

        .message.success {
            color: green;
        }

        .message.error {
            color: red;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Request Cleaning</h1>
</div>

<div class="form-container">
    <!-- Show success or error message -->
    <?php
    if (isset($_SESSION['cleaning_request_success'])) {
        echo '<div class="message success">' . $_SESSION['cleaning_request_success'] . '</div>';
        unset($_SESSION['cleaning_request_success']);
    }
    
    if (isset($_SESSION['cleaning_request_error'])) {
        echo '<div class="message error">' . $_SESSION['cleaning_request_error'] . '</div>';
        unset($_SESSION['cleaning_request_error']);
    }
    ?>

<form action="request_cleaning.php" method="POST">
    <label for="room_id">Enter Room Number:</label>
    <input type="number" name="room_id" id="room_id" required><br><br>

    <label for="cleaning_type">Select Cleaning Type:</label>
    <select name="cleaning_type" id="cleaning_type" required>
        <option value="Bathroom">Bathroom</option>
        <option value="Toilet">Toilet</option>
        <option value="Bedroom">Bedroom</option>
    </select><br><br>

    <button type="submit">Request Cleaning</button>
</form>
</div>
<div class="back-btn">
        <a href="user_dashboard.php" class="back-button">← Back to dashboard</a>
    </div>
</body>
</html>