<?php
session_start();
include('includes/db.php');

// Ensure admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Update fee status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fee_id'], $_POST['status'])) {
    $fee_id = intval($_POST['fee_id']);
    $new_status = $_POST['status'];

    // Only allow valid statuses
    if (in_array($new_status, ['Pending', 'Approved', 'Rejected'])) {
        $stmt = $conn->prepare("UPDATE fees SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $fee_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_fees.php");
    exit();
}

// Fetch fee submissions
$sql = "SELECT 
            f.id, f.transaction_number, f.account_holder, f.amount, f.payment_date, f.status,
            u.name, u.register_number, u.phone
        FROM fees f
        INNER JOIN users u ON f.user_id = u.id
        ORDER BY f.payment_date DESC";

$result = $conn->query($sql);

// Validation functions
function isValidName($name) {
    return preg_match("/^[a-zA-Z ]+$/", $name);
}
function isValidPhone($phone) {
    return preg_match("/^\d{10}$/", $phone);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fee Management | Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f0f0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #4B0082;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #4B0082;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        select {
            padding: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-weight: bold;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }

        .status-approved {
            color: green;
            font-weight: bold;
        }

        .status-rejected {
            color: red;
            font-weight: bold;
        }

        small.warning-icon {
            color: red;
            margin-left: 6px;
            cursor: help;
            font-weight: bold;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Fee Submissions</h2>

    <table>
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Register Number</th>
                <th>Phone</th>
                <th>Transaction No.</th>
                <th>Account Holder</th>
                <th>Amount (₹)</th>
                <th>Date of Payment</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                    $validName = isValidName($row['name']);
                    $validPhone = isValidPhone($row['phone']);
                    ?>
                    <tr>
                        <td style="color: <?= $validName ? 'inherit' : 'red' ?>">
                            <?= htmlspecialchars($row['name']) ?>
                            <?php if (!$validName): ?>
                                <small class="warning-icon" title="Invalid name: only letters and spaces allowed">&#9888;</small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['register_number']) ?></td>
                        <td style="color: <?= $validPhone ? 'inherit' : 'red' ?>">
                            <?= htmlspecialchars($row['phone']) ?>
                            <?php if (!$validPhone): ?>
                                <small class="warning-icon" title="Invalid phone: must be exactly 10 digits">&#9888;</small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['transaction_number']) ?></td>
                        <td><?= htmlspecialchars($row['account_holder']) ?></td>
                        <td><?= number_format($row['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($row['payment_date']) ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="fee_id" value="<?= $row['id'] ?>">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Approved" <?= $row['status'] == 'Approved' ? 'selected' : '' ?>>Approved</option>
                                    <option value="Rejected" <?= $row['status'] == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No fee submissions found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="back-btn">
        <a href="admin_dashboard.php" class="back-button">← Back to dashboard</a>
    </div>

</body>
</html>
