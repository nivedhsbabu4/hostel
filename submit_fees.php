<?php
session_start();

// DEBUG: Enable error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('includes/db.php');  // Your DB connection file

if (!isset($_SESSION['user_id'])) {
    die("Error: You must be logged in to submit fees.");
}

$user_id = $_SESSION['user_id'];

// Initialize messages
$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize POST data
    $transaction_number = trim($_POST['transaction_number'] ?? '');
    $payment_date = trim($_POST['payment_date'] ?? '');
    $payment_time = trim($_POST['payment_time'] ?? '');
    $account_holder = trim($_POST['account_holder'] ?? '');
    $bank_name = trim($_POST['bank_name'] ?? '');
    $amount_paid = trim($_POST['amount_paid'] ?? '');

    // Basic validation
    if (empty($transaction_number) || empty($payment_date) || empty($payment_time) ||
        empty($account_holder) || empty($bank_name) || empty($amount_paid)) {
        $error = "All fields are required.";
    } elseif (!is_numeric($amount_paid)) {
        $error = "Amount paid must be a number.";
    } else {
        // Insert into fees table
        $stmt = $conn->prepare("INSERT INTO fees 
            (user_id, payment_type, bank_transaction_number, payment_date, payment_time, account_holder, bank_name, amount_paid, status, created_at) 
            VALUES (?, 'Hostel Fees', ?, ?, ?, ?, ?, ?, 'Pending', NOW())");

        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("issssssd", $user_id, $transaction_number, $payment_date, $payment_time, $account_holder, $bank_name, $amount_paid);

            if ($stmt->execute()) {
                $success = "Payment details submitted successfully. Await admin approval.";
            } else {
                $error = "Execute failed: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Submit Fee Payment</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; }
        label { display: block; margin-top: 15px; }
        input[type=text], input[type=date], input[type=time], input[type=number] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { margin-top: 20px; padding: 10px 20px; background-color: #4B0082; color: white; border: none; cursor: pointer; }
        .error { color: red; margin-top: 15px; }
        .success { color: green; margin-top: 15px; }
    </style>
</head>
<body>

<h2>Submit Hostel Fee Payment Details</h2>

<?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="post" action="">
    <label>Bank Transaction Number:</label>
    <input type="text" name="transaction_number" required value="<?php echo htmlspecialchars($_POST['transaction_number'] ?? '') ?>" />

    <label>Payment Date:</label>
    <input type="date" name="payment_date" required value="<?php echo htmlspecialchars($_POST['payment_date'] ?? '') ?>" />

    <label>Payment Time:</label>
    <input type="time" name="payment_time" required value="<?php echo htmlspecialchars($_POST['payment_time'] ?? '') ?>" />

    <label>Account Holder Name:</label>
    <input type="text" name="account_holder" required value="<?php echo htmlspecialchars($_POST['account_holder'] ?? '') ?>" />

    <label>Bank Name:</label>
    <input type="text" name="bank_name" required value="<?php echo htmlspecialchars($_POST['bank_name'] ?? '') ?>" />

    <label>Amount Paid (in ₹):</label>
    <input type="number" step="0.01" name="amount_paid" required value="<?php echo htmlspecialchars($_POST['amount_paid'] ?? '') ?>" />

    <button type="submit">Submit Payment Details</button>
</form>

</body>
</html>
