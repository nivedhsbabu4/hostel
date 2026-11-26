<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['booking_data'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_data = $_SESSION['booking_data'];

$payment_complete = false;
$message = '';

// Process payment confirmation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transaction_id'])) {
    $transaction_id = trim($_POST['transaction_id']);

    // Insert booking into DB (choose an available room of selected type)
    $room_type = $booking_data['room_type'];
    $get_room = $conn->prepare("SELECT id FROM rooms WHERE room_type = ? AND is_available = 'Yes' LIMIT 1");
    $get_room->bind_param("s", $room_type);
    $get_room->execute();
    $room_result = $get_room->get_result();

    if ($room_result->num_rows > 0) {
        $room = $room_result->fetch_assoc();

        $conn->begin_transaction();

        try {
            // Update room availability
            $update_room = $conn->prepare("UPDATE rooms SET is_available = 'No' WHERE id = ?");
            $update_room->bind_param("i", $room['id']);
            $update_room->execute();

            // Insert booking with transaction id
            $insert_booking = $conn->prepare("INSERT INTO bookings (user_id, room_id, booking_date, transaction_id, status) VALUES (?, ?, NOW(), ?, 'Booked')");
            $insert_booking->bind_param("iis", $user_id, $room['id'], $transaction_id);
            $insert_booking->execute();

            $conn->commit();
            $payment_complete = true;
            $message = "Booking confirmed! We will inform you through call or email shortly.";

            // Unset booking_data so this page can't be re-submitted
            unset($_SESSION['booking_data']);
        } catch (Exception $e) {
            $conn->rollback();
            $message = "Booking failed: " . $e->getMessage();
        }
    } else {
        $message = "No available rooms found for selected type.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Booking & Payment</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        h2 { color: #4B0082; }
        input[type=text], button {
            width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #ccc;
        }
        button { background: #4B0082; color: white; font-weight: bold; border: none; cursor: pointer; }
        button:hover { background: #350061; }
        .message { margin: 10px 0; color: green; font-weight: bold; }
        .hidden { display: none; }
        .qr-code {
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
    <script>
        // Hide message after 20 seconds
        window.onload = function() {
            setTimeout(() => {
                const msg = document.getElementById('confirmation-msg');
                if (msg) msg.style.display = 'none';
            }, 20000);
        };
    </script>
</head>
<body>
<div class="container">
    <h2>Confirm Booking & Payment</h2>

    <div class="qr-code">
        <p><strong>Scan this QR code to pay:</strong></p>
        <!-- Placeholder QR Code Image (replace with dynamic QR code generation if needed) -->
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=Payment+Link" alt="QR Code">
    </div>

    <?php if ($payment_complete): ?>
        <p id="confirmation-msg" class="message"><?= htmlspecialchars($message); ?></p>
        <p>You will be contacted shortly via call or email.</p>
    <?php else: ?>
        <form method="POST">
            <label for="transaction_id">Enter Transaction ID:</label>
            <input type="text" id="transaction_id" name="transaction_id" required placeholder="Transaction ID">

            <button type="submit">Confirm Payment & Book</button>
        </form>
        <?php if ($message): ?>
            <p style="color: red;"><?= htmlspecialchars($message); ?></p>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>
