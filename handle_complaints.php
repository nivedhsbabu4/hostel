<?php
session_start();
include('includes/db.php');

// Fetch all complaints joined with student info
$query = "SELECT complaints.id, complaints.complaint_text, complaints.status, complaints.created_at,
                 users.name AS student_name, users.email AS student_email
          FROM complaints
          JOIN users ON complaints.user_id = users.id
          ORDER BY complaints.created_at DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Handle Complaints</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f3f3f3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #4B0082;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .status-form {
            display: flex;
            gap: 6px;
        }
        .status-form select, .status-form button {
            padding: 6px;
            font-size: 14px;
        }
        .success-msg {
            background: #4BB543;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h2>Student Complaints</h2>

<?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
    <div class="success-msg">✅ Complaint status updated successfully!</div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Complaint ID</th>
            <th>Student Name</th>
            <th>Student Email</th>
            <th>Complaint Text</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Update Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['student_email']) ?></td>
            <td><?= htmlspecialchars($row['complaint_text']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <form class="status-form" action="update_complaint_status.php" method="POST">
                    <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                    <select name="new_status" required>
                        <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="In Progress" <?= $row['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="Resolved" <?= $row['status'] == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        <a href="admin_dashboard.php" style="
    position: fixed;
    bottom: 20px;
    left: 20px;
    background-color: #4B0082;
    color: white;
    padding: 8px 12px;
    font-size: 13px;
    border-radius: 5px;
    text-decoration: none;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
">← Back to Dashboard</a>

    </tbody>
</table>

</body>
</html>