<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle status update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['status'])) {
    $request_id = (int)$_POST['request_id'];
    $status = $_POST['status'];

    // Validate status value to avoid invalid entries
    $allowed_statuses = ['Pending', 'Completed', 'Rejected'];
    if (in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE cleaning_requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $request_id);
        $stmt->execute();
        $stmt->close();
    }
    // Redirect to avoid form resubmission on refresh
    header("Location: handle_cleaning_requests.php");
    exit();
}

// Fetch cleaning requests with student name
$sql = "SELECT cr.id, cr.user_id, u.name as user_name, cr.cleaning_type, cr.cleaning_time, cr.status
        FROM cleaning_requests cr
        LEFT JOIN users u ON cr.user_id = u.id
        ORDER BY cr.cleaning_time DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Cleaning Requests | KHMS</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f0f2f5;
        margin: 0; padding: 20px;
    }
    h1 {
        color: #4B0082;
        margin-bottom: 20px;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    th, td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
        text-align: left;
        vertical-align: middle;
    }
    th {
        background-color: #4B0082;
        color: white;
    }
    tr:hover {
        background-color: #f9f9f9;
    }
    select {
        padding: 6px 10px;
        border-radius: 4px;
        border: 1px solid #ccc;
        font-size: 14px;
    }
    button {
        background-color: #4B0082;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    button:hover {
        background-color: #36005b;
    }
    .back-button {
        display: inline-block;
        margin-bottom: 20px;
        text-decoration: none;
        color: #4B0082;
        border: 2px solid #4B0082;
        padding: 6px 14px;
        border-radius: 6px;
        font-weight: bold;
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    .back-button:hover {
        background-color: #4B0082;
        color: white;
    }
</style>
</head>
<body>
    
<h1>Cleaning Requests</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Cleaning Type</th>
            <th>Requested Time</th>
            <th>Status</th>
            <th>Update Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['user_name']) ?></td>
            <td><?= htmlspecialchars($row['cleaning_type']) ?></td>
            <td><?= htmlspecialchars($row['cleaning_time']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
                <form method="post" action="handle_cleaning_requests.php" style="margin:0;">
                    <input type="hidden" name="request_id" value="<?= (int)$row['id'] ?>">
                    <select name="status" required>
                        <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Completed" <?= $row['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="Rejected" <?= $row['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Back button at bottom -->
<a href="admin_dashboard.php" class="back-button">&larr; Back to Dashboard</a>

</body>
</html>
