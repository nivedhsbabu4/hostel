<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Fetch student details
$stmt = $conn->prepare("SELECT name, email, phone, parent_name, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $transaction_number = $_POST['transaction_number'] ?? '';
    $payment_date = $_POST['payment_date'] ?? '';
    $payment_time = $_POST['payment_time'] ?? '';
    $account_holder = $_POST['account_holder'] ?? '';
    $bank_name = $_POST['bank_name'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $payment_type = "Hostel Fees";

    // Validate inputs (basic)
    if ($transaction_number && $payment_date && $payment_time && $account_holder && $bank_name && $amount) {
        // Insert payment record
        $stmt = $conn->prepare("INSERT INTO fees (user_id, transaction_number, payment_date, payment_time, account_holder, bank_name, amount, payment_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("issssssd", $user_id, $transaction_number, $payment_date, $payment_time, $account_holder, $bank_name, $amount, $payment_type);

        if ($stmt->execute()) {
            $success_msg = "Payment submitted successfully! Waiting for admin approval.";
        } else {
            $error_msg = "Error submitting payment. Please try again.";
        }
    } else {
        $error_msg = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fees Payment | Student Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f3f3;
            padding: 40px;
        }
        .container {
            max-width: 700px;
            background: #fff;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #4B0082;
            margin-bottom: 25px;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .btn-submit {
            background: #4B0082;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-submit:hover {
            background: #5c0ba8;
        }
        .success-msg, .error-msg {
            padding: 12px;
            text-align: center;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .success-msg {
            background: #4BB543;
            color: white;
        }
        .error-msg {
            background: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hostel Fees Payment</h2>

    <?php
    if ($success_msg) echo "<div class='success-msg'>$success_msg</div>";
    if ($error_msg) echo "<div class='error-msg'>$error_msg</div>";
    ?>

    <form method="POST">
        <label>Student Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" readonly>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" readonly>

        <label>Parent Name</label>
        <input type="text" name="parent_name" value="<?= htmlspecialchars($user['parent_name']) ?>" readonly>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($user['address']) ?>" readonly>

        <label>Bank Transaction Number</label>
        <input type="text" name="transaction_number" required>

        <label>Date of Payment</label>
        <input type="date" name="payment_date" required>

        <label>Time of Payment</label>
        <input type="time" name="payment_time" required>

        <label>Account Holder Name</label>
        <input type="text" name="account_holder" required>

        <label>Bank Name</label>
        <input type="text" name="bank_name" required>

        <label>Amount Paid (₹)</label>
        <input type="number" name="amount" step="0.01" required>

        <input type="submit" class="btn-submit" value="Submit Payment">
    </form>
</div>
<div class="back-btn">
        <a href="user_dashboard.php" class="back-button">← Back to dashboard</a>
    </div>
</body>
</html>
