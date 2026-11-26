<?php
session_start();
include('includes/db.php');

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role === 'admin') {
        $query = "SELECT * FROM admins WHERE employee_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $identifier);
    } else {
        $query = "SELECT * FROM users WHERE email = ? AND role = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $identifier, $role);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $role;
            $_SESSION['user_name'] = $user['name'];
            header("Location: " . ($role === 'admin' ? "admin_dashboard.php" : "user_dashboard.php"));
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No user found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | KIMS Hostel Management</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            position: relative;
        }
        .background {
            position: fixed;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(213, 210, 215, 0.7), rgba(119, 111, 125, 0.7)), 
                        url('koshys.png') no-repeat center center fixed;
            background-size: cover;
            z-index: -1;
        }
        .header-bar {
            background: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header-bar h1 {
            color: #4B0082;
            font-size: 24px;
            margin: 0;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.9);
            width: 350px;
            padding: 30px;
            margin: 30px auto;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #4B0082;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #4B0082;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-login:hover {
            background: #5c0ba8;
        }
        .error-msg {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .success-msg {
            background: #4BB543;
            color: white;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
        .links {
            text-align: center;
            margin-top: 15px;
        }
        .links a {
            color: #4B0082;
            text-decoration: none;
            font-size: 14px;
        }
        .links a:hover {
            text-decoration: underline;
        }

        /* Bottom link section */
        .bottom-links {
            position: fixed;
            bottom: 15px;
            width: 100%;
            text-align: center;
        }
        .bottom-links a {
            margin: 0 15px;
            color: #4B0082;
            font-weight: bold;
            text-decoration: none;
            font-size: 16px;
        }
        .bottom-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="background"></div>

<!-- App Name -->
<div class="header-bar">
    <h1>KOSHYS HOSTEL MANAGEMENT SYSTEM (KIMS)</h1>
</div>

<!-- Login Form -->
<div class="login-container">
    <div style="text-align: center; margin-bottom: 20px;">
        <img src="kimslogo.png" alt="Hostel Logo" style="width: 100px; height: 100px;">
    </div>

    <h2>Login</h2>

    <?php 
    if (isset($_GET['register']) && $_GET['register'] == 'success') {
        echo '<div class="success-msg"> Registration Successful! Please login below.</div>';
    }
    if ($error) echo "<div class='error-msg'>$error</div>";
    ?>

    <form method="POST" action="">
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="student">Student</option>
        </select>
        <input type="text" name="email" placeholder="Employee ID (Admin) or Email (Student)" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-login">Login</button>
        <div class="links">
            <a href="forgot_password.php">Forgot Password?</a> | 
            <a href="register.php">Register</a>
        </div>
    </form>
</div>

<!-- Bottom Links -->
<div class="bottom-links">
    <a href="about_us.php">About Us</a>
    <a href="contact_us.php">Contact Us</a>
    <a href="services.php">Our Services</a>
    <a href="available_time.php">Available Time</a>
</div>

</body>
</html>
