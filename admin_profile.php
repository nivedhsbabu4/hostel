<?php
session_start();
include('includes/db.php');

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get current admin's details
$admin_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Handle add admin form submission
$add_message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $name = trim($_POST['name']);
    $emp_id = trim($_POST['employee_id']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $dept = trim($_POST['department']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check for duplicate employee_id or email
    $check = $conn->prepare("SELECT * FROM admins WHERE employee_id = ? OR email = ?");
    $check->bind_param("ss", $emp_id, $email);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        $add_message = "❌ Employee ID or Email already exists.";
    } else {
        $insert = $conn->prepare("INSERT INTO admins (name, employee_id, phone, email, department, address, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("sssssss", $name, $emp_id, $phone, $email, $dept, $address, $hashed_password);
        if ($insert->execute()) {
            $add_message = "✅ New admin added successfully!";
        } else {
            $add_message = "❌ Error: " . $insert->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
            padding: 20px;
        }

        .container {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #4B0082;
        }

        form {
            margin-top: 30px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 5px;
        }

        .btn {
            background: #4B0082;
            color: white;
            padding: 12px 20px;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background: #360061;
        }

        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
        }

        .admin-details {
            margin-top: 20px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Profile</h2>

    <div class="admin-details">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($admin['name'] ?? ''); ?></p>
        <p><strong>Employee ID:</strong> <?php echo htmlspecialchars($admin['employee_id'] ?? ''); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($admin['phone'] ?? ''); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email'] ?? ''); ?></p>
        <p><strong>Department:</strong> <?php echo htmlspecialchars($admin['department'] ?? ''); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($admin['address'] ?? ''); ?></p>
    </div>

    <form method="POST">
        <h3 style="margin-top:40px;">Add New Admin</h3>

        <label for="name">Name:</label>
        <input type="text" name="name" required>

        <label for="employee_id">Employee ID:</label>
        <input type="text" name="employee_id" required>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" required>

        <label for="email">Email:</label>
        <input type="email" name="email" required>

        <label for="department">Department:</label>
        <select name="department" required>
            <option value="">--Select--</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="BVA">BVA</option>
            <option value="B.COM">B.COM</option>
            <option value="NURSING">NURSING</option>
        </select>

        <label for="address">Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <label for="password">Password:</label>
        <input type="password" name="password" required>

        <button type="submit" name="add_admin" class="btn">Add Admin</button>
    </form>

    <?php if ($add_message): ?>
        <div class="message <?php echo strpos($add_message, '✅') !== false ? 'success' : 'error'; ?>">
            <?php echo $add_message; ?>
        </div>
    <?php endif; ?>
</div>

<a href="admin_dashboard.php" class="back-btn">← Back</a> 

</body>
</html>
