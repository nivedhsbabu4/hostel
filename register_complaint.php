<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $complaint_text = $_POST['complaint_text'];

    $user_id = $_SESSION['user_id'];
    $status = 'Pending';
    $created_at = date('Y-m-d H:i:s');

    $query = "INSERT INTO complaints (user_id, complaint_text, status, created_at) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isss", $user_id, $complaint_text, $status, $created_at);

    if ($stmt->execute()) {
        $success = "Complaint registered successfully!";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Complaint | Hostel Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/login-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            width: 500px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #aaa;
        }
        h2 {
            text-align: center;
            color: #4B0082;
        }
        input, textarea, button {
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        textarea {
            resize: none;
        }
        .btn-submit {
            width: 100%;
            background: linear-gradient(45deg, #4B0082, #6A1B9A); /* Gradient background */
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-submit:hover {
            background: linear-gradient(45deg, #6A1B9A, #4B0082); /* Reverse gradient on hover */
            transform: scale(1.05); /* Slightly enlarge on hover */
        }
        .btn-submit:active {
            transform: scale(0.98); /* Slightly shrink when clicked */
            background: linear-gradient(45deg, #4B0082, #6A1B9A); /* Keep the gradient effect during click */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Make shadow lighter when clicked */
        }
        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #4B0082;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Register Complaint</h2>

    <?php if ($success) echo "<div class='message success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='message error'>$error</div>"; ?>

    <form method="POST" action="">
        <textarea name="complaint_text" placeholder="Enter your complaint" required></textarea>
        <button type="submit" class="btn-submit">Submit Complaint</button>
    </form>

    <a class="back-link" href="user_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>