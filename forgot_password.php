<?php
session_start();
include('includes/db.php');

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Check if the email exists in the users table
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Normally here you would send an email with reset instructions
        // For now, let's just show a success message
        $message = "✔️ A password reset link has been sent to your email (Simulation).";
    } else {
        $message = "❌ No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Hostel Booking</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/forgot-password-bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .forgot-container {
            background: rgba(255, 255, 255, 0.9);
            width: 350px;
            padding: 30px;
            margin: 100px auto;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #4B0082;
        }
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #4B0082;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
        .btn-submit:hover {
            background: #5c0ba8;
        }
        .message {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
        }
        .back-to-login {
            text-align: center;
            margin-top: 20px;
        }
        .back-to-login a {
            color: #4B0082;
            text-decoration: none;
            font-size: 14px;
        }
        .back-to-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="forgot-container">
    <h2>Forgot Password</h2>

    <?php if ($message): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="Enter your registered email" required>

        <button type="submit" class="btn-submit">Send Reset Link</button>
    </form>

    <div class="back-to-login">
        <a href="login.php">← Back to Login</a>
    </div>
</div>

</body>
</html>