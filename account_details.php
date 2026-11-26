<?php
session_start();
include('includes/db.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Details</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }

        .container {
            width: 600px;
            margin: 50px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            color: #4B0082;
            margin-bottom: 20px;
        }

        .details {
            text-align: left;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .details p {
            margin: 8px 0;
            color: #555;
        }

        .pay-button {
            background-color: #4B0082;
            color: white;
            padding: 12px 24px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .pay-button:hover {
            background-color: #5D3FD3;
        }

        .qr-code {
            margin-top: 20px;
            display: none;
        }

        .qr-code img {
            width: 300px;
            height: 300px;
            border-radius: 10px;
        }

        .upi-text {
            margin-top: 10px;
            color: #555;
        }
    </style>

    <script>
        function showQRCode() {
            document.getElementById('qr-section').style.display = 'block';
        }
    </script>

</head>
<body>

<div class="container">
    <h2>Hostel Account Details</h2>

    <div class="details">
        <p><strong>Bank Name:</strong> State Bank of India</p>
        <p><strong>Account Number:</strong> 1234567890</p>
        <p><strong>IFSC Code:</strong> SBIN0001234</p>
        <p><strong>Account Holder:</strong> KIMS HOSTEL</p>
        <p><strong>UPI ID:</strong> kimshostel@upi</p>
    </div>

    <button class="pay-button" onclick="showQRCode()">Pay Now</button>

    <div id="qr-section" class="qr-code">
    <h3>Scan to Pay</h3>
    <img src="qrcode.jpeg" alt="UPI QR Code">
    <p class="upi-text">UPI ID: kimshostel@upi</p>

    <br><br>
    <a href="user_dashboard.php">
        <button class="pay-button">Back to Dashboard</button>
    </a>
</div>
</div>

</body>
</html>