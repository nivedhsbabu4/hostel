<?php
session_start();
include('includes/db.php');

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';

// Fetch visitor records
$sql = "SELECT v.id, v.visitor_name, v.visit_date, v.visit_time, v.purpose, u.name AS student_name
        FROM visitors v
        LEFT JOIN users u ON v.user_id = u.id
        ORDER BY v.visit_date DESC, v.visit_time DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error fetching visitor logs: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Visitor Logs | Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #4B0082;
            text-align: center;
            margin-bottom: 30px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        th, td {
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            color: #333;
        }
        th {
            background-color: #4B0082;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .back-link {
            display: block;
            max-width: 900px;
            margin: 20px auto;
            text-align: right;
        }
        .back-link a {
            color: #4B0082;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h1>Visitor Logs</h1>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Visitor Name</th>
            <th>Visit Date</th>
            <th>Visit Time</th>
            <th>Purpose</th>
            <th>Student Name</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php $count = 1; ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td><?php echo htmlspecialchars($row['visitor_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['visit_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['visit_time']); ?></td>
                    <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                    <td><?php echo htmlspecialchars($row['student_name'] ?? 'Unknown'); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center;">No visitor logs found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<a href="admin_dashboard.php" class="back-btn">← Back</a>
</body>
</html>
