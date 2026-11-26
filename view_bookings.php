<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include('includes/db.php');

// Fetch user data (e.g., user name or role)
$user_id = $_SESSION['user_id'];

// Fetch user's previous bookings
$bookings_sql = "SELECT * FROM booking WHERE user_id = ?";
$stmt = $conn->prepare($bookings_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Bookings | Hostel Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Your Bookings</h2>

        <?php if ($bookings_result->num_rows > 0): ?>
            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <tr>
                    <th>Room Number</th>
                    <th>Room Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                </tr>
                <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $booking['room_number']; ?></td>
                        <td><?php echo $booking['room_type']; ?></td>
                        <td><?php echo $booking['start_date']; ?></td>
                        <td><?php echo $booking['end_date']; ?></td>
                        <td><?php echo $booking['status']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>You have no bookings yet.</p>
        <?php endif; ?>

        <hr>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>