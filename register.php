<?php
session_start();
include('includes/db.php');

// Enable error reporting (only during development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $register_number = $_POST['register_number'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $parent_name = $_POST['parent_name'];
    $parent_phone = $_POST['parent_phone'];
    $relationship = $_POST['relationship'];
    $guardian = $_POST['guardian'];
    $guardian_phone = $_POST['guardian_phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate Name (only alphabets and spaces allowed)
    if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $error = "Name should only contain letters and spaces.";
    } 
    // Validate Register Number (alphanumeric and length check)
    elseif (!preg_match("/^[a-zA-Z0-9]+$/", $register_number)) {
        $error = "Register number should only contain letters and numbers.";
    } 
    // Check if passwords match
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } 
    // Check if phone number is exactly 10 digits
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Enter a correct phone number (10 digits required).";
    } 
    else {
        // Check if email already exists in the database
        $checkEmailQuery = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($checkEmailQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Email already exists
            $error = "Email is already registered. Please use a different email.";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'student'; // default role for new users

            // Prepare the SQL query to insert data into the database
            $query = "INSERT INTO users (name, register_number, email, phone, course, year, parent_name, parent_phone, relationship, guardian, guardian_phone, address, password, role)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


            // Prepare the statement
            $stmt = $conn->prepare($query);
            if ($stmt === false) {
                $error = "Failed to prepare the SQL statement.";
            } else {
                // Bind parameters to the prepared statement
                $stmt->bind_param("ssssssssssssss", $name, $register_number, $email, $phone, $course, $year, $parent_name, $parent_phone, $relationship, $guardian, $guardian_phone, $address, $hashed_password, $role);

                // Execute the query
                if ($stmt->execute()) {
                    // Redirect to login page with success message
                    header("Location: login.php?register=success");
                    exit();
                } else {
                    // Insertion failed, show error message
                    $error = "Registration Failed! Try Again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Hostel Booking</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/login-bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .register-container {
            background: rgba(255,255,255,0.9);
            width: 500px;
            margin: 50px auto;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #4B0082;
            margin-bottom: 20px;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        textarea {
            resize: none;
        }
        .btn-register {
            width: 100%;
            background: #4B0082;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
        .btn-register:hover {
            background: #5c0ba8;
        }
        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Student Registration</h2>
    <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="register_number" placeholder="Register Number" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Student Phone Number" required>
        <select name="course" required>
            <option value="">Select Course</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="BCOM">BCOM</option>
            <option value="BVA">BVA</option>
            <option value="NURSING">NURSING</option>
        </select>
        <select name="year" required>
            <option value="">Current Year of Studying </option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
            <option value="5th Year">5th Year</option>
        </select>
        <select name="relationship" required>
            <option value="">Relation with Student</option>
            <option value="Father">Father</option>
            <option value="Mother">Mother</option>
            <option value="Brother">Brother</option>
            <option value="Sister">Sister</option>
            <option value="Uncle">Uncle</option>
        </select>
        <input type="text" name="parent_name" placeholder="Parent Name" required>
        <input type="text" name="parent_phone" placeholder="Parent's Phone Number" required>
        <input type="text" name="guardian" placeholder="Local Guardian Name" required>
        <input type="text" name="guardian_phone" placeholder="Local Guardian Phone Number" required>
        <textarea name="address" placeholder="Student Address" rows="3" required></textarea>
        <input type="password" name="password" placeholder="Create Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <button type="submit" class="btn-register">Register</button>
    </form>
</div>
<div class="back-btn">
        <a href="login.php" class="back-button">← Back to login</a>
    </div>
</body>
</html>
