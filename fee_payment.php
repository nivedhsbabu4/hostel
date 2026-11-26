<?php
session_start();
include('includes/db.php');

// Debug helper - uncomment for troubleshooting:
// ini_set('display_errors', 1); error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch logged-in user details
$stmtUser = $conn->prepare("SELECT name, email, phone, parent_name, address FROM users WHERE id = ?");
$stmtUser->bind_param("i", $user_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
if ($resultUser->num_rows !== 1) {
    die("User not found.");
}
$user = $resultUser->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $transaction_number = trim($_POST['transaction_number'] ?? '');
    $payment_date = trim($_POST['payment_date'] ?? '');
    $payment_time = trim($_POST['payment_time'] ?? '');
    $account_holder = trim($_POST['account_holder'] ?? '');
    $bank_name = trim($_POST['bank_name'] ?? '');
    $amount_paid = trim($_POST['amount_paid'] ?? '');
    $payment_type = "Hostel Fees"; // fixed

    // Basic validation
    if (!$transaction_number || !$payment_date || !$payment_time || !$account_holder || !$bank_name || !$amount_paid) {
        $error = "Please fill all required fields.";
    } elseif (!is_numeric($amount_paid) || $amount_paid <= 0) {
        $error = "Amount paid must be a positive number.";
    } else {
        // Combine date and time into datetime format
        $payment_datetime = $payment_date . ' ' . $payment_time;

        // Insert payment into fees table
        $stmt = $conn->prepare("INSERT INTO fees (user_id, transaction_number, payment_datetime, account_holder, bank_name, amount_paid, payment_type, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())");
        $stmt->bind_param("issssds", $user_id, $transaction_number, $payment_datetime, $account_holder, $bank_name, $amount_paid, $payment_type);

        if ($stmt->execute()) {
            $success = "Payment details submitted successfully. Await admin approval.";
            // Clear POST data to clear form after success
            $_POST = [];
        } else {
            $error = "Error submitting payment details: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Submit Fee Payment - KIMS Hostel</title>
<style>
body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 20px;}
.container { max-width: 600px; background: #fff; padding: 20px; margin: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);}
h2 { color: #4B0082; text-align: center; }
label { display: block; margin-top: 15px; font-weight: bold; }
input, select { width: 100%; padding: 10px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
button { margin-top: 20px; padding: 12px; background: #4B0082; color: white; border: none; width: 100%; border-radius: 5px; cursor: pointer; font-size: 16px; }
button:hover { background: #5c0ba8; }
.error { color: red; text-align: center; margin-bottom: 15px; }
.success { color: green; text-align: center; margin-bottom: 15px; }
</style>
</head>
<body>

<div class="container">
  <h2>Submit Fee Payment</h2>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <label>Name</label>
    <input type="text" value="<?= htmlspecialchars($user['name']) ?>" readonly>

    <label>Email</label>
    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

    <label>Phone</label>
    <input type="text" value="<?= htmlspecialchars($user['phone']) ?>" readonly>

    <label>Parent Name</label>
    <input type="text" value="<?= htmlspecialchars($user['parent_name']) ?>" readonly>

    <label>Address</label>
    <textarea readonly style="width:100%;height:60px;border-radius:5px;border:1px solid #ccc;padding:10px;"><?= htmlspecialchars($user['address']) ?></textarea>

    <label>Transaction Number</label>
    <input type="text" name="transaction_number" required value="<?= htmlspecialchars($_POST['transaction_number'] ?? '') ?>">

    <label>Payment Date</label>
    <input type="date" name="payment_date" required value="<?= htmlspecialchars($_POST['payment_date'] ?? '') ?>">

    <label>Payment Time</label>
    <input type="time" name="payment_time" required value="<?= htmlspecialchars($_POST['payment_time'] ?? '') ?>">

    <label>Account Holder Name</label>
    <input type="text" name="account_holder" required value="<?= htmlspecialchars($_POST['account_holder'] ?? '') ?>">

    <label>Bank Name</label>
    <input type="text" name="bank_name" required value="<?= htmlspecialchars($_POST['bank_name'] ?? '') ?>">

    <label>Amount Paid</label>
    <input type="number" step="0.01" name="amount_paid" required value="<?= htmlspecialchars($_POST['amount_paid'] ?? '') ?>">

    <label>Payment Type</label>
    <input type="text" value="Hostel Fees" readonly>

    <button type="submit">Submit Payment</button>
  </form>
</div>

</body>
</html>
