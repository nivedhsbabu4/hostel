<?php
session_start();
include('../includes/db.php');

// Redirect if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Handle approval action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    if (in_array($action, ['Approved', 'Rejected'])) {
        $conn->query("UPDATE visitors SET approval_status = '$action' WHERE id = $id");
    }
    header("Location: admin_visitor_logs.php");
    exit();
}

// Fetch visitors with student name
$sql = "SELECT v.*, u.name AS student_name 
        FROM visitors v 
        JOIN users u ON v.user_id = u.id 
        ORDER BY v.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Visitor Logs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .container {
            width: 95%;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #4B0082;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #4B0082;
            color: white;
            padding: 10px;
        }
        td {
            padding: 10px;
            text-align: center;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-approve {
            background-color: green;
        }
        .btn-reject {
            background-color: red;
        }
        .status-approved {
            color: green;
            font-weight: bold;
        }
        .status-rejected {
            color: red;
            font-weight: bold;
        }
        .status-pending {
            color: orange;
            font-weight: bold;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            background: #4B0082;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Admin - Visitor Logs</h2>
    <table>
        <thead>
            <tr>
                <th>Visitor Name</th>
                <th>Relation</th>
                <th>Purpose</th>
                <th>Date</th>
                <th>Time</th>
                <th>Student Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['visitor_name']) ?></td>
                    <td><?= htmlspecialchars($row['visitor_relation']) ?></td>
                    <td><?= htmlspecialchars($row['purpose_of_visit']) ?></td>
                    <td><?= htmlspecialchars($row['visit_date']) ?></td>
                    <td><?= htmlspecialchars($row['visit_time']) ?></td>
                    <td><?= htmlspecialchars($row['student_name'] ?? 'Unknown') ?></td>
                    <td class="<?php 
                        if ($row['approval_status'] == 'Approved') echo 'status-approved';
                        elseif ($row['approval_status'] == 'Rejected') echo 'status-rejected';
                        else echo 'status-pending';
                    ?>">
                        <?= htmlspecialchars($row['approval_status']) ?>
                    </td>
                    <td>
                        <?php if ($row['approval_status'] == 'Pending'): ?>
                            <a href="?action=Approved&id=<?= $row['id'] ?>" class="btn btn-approve">Approve</a>
                            <a href="?action=Rejected&id=<?= $row['id'] ?>" class="btn btn-reject">Reject</a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No visitor entries found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>
</body>
</html>
