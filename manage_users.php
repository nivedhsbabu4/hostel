<?php
session_start();
include('includes/db.php');

// Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all students (assuming 'role' column differentiates admin/user)
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - KHMS Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #4B0082;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .container {
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #4B0082;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .title {
            color: #4B0082;
            font-size: 22px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Manage Students</h1>
</div>

<div class="container">
    <div class="title">Registered Student Users</div>

    <table>
    <tr>
        <th>Name</th>
        <th>Course</th>
        <th>Phone Number</th>
        <th>Actions</th>
    </tr>

    <?php while ($user = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
            <td><?php echo htmlspecialchars($user['course']); ?></td>
            <td><?php echo htmlspecialchars($user['phone']); ?></td>
            <td>
                <a href="edit_user.php?id=<?php echo $user['id']; ?>">Edit</a> |
                <a href="delete_user.php?id=<?php echo $user['id']; ?>">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<div class="back-btn">
        <a href="admin_dashboard.php" class="back-button">← Back to dashboard</a>
    </div>
</div>

</body>
</html>