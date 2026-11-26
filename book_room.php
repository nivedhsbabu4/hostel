<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle booking
if (isset($_GET['book']) && isset($_GET['room_id'])) {
    $room_id = intval($_GET['room_id']);

    // Check if the room is available
    $check = $conn->prepare("SELECT is_booked FROM rooms WHERE id = ?");
    $check->bind_param("i", $room_id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();

    if ($result && $result['is_booked'] == 0) {
        // Update room status to booked
        $update = $conn->prepare("UPDATE rooms SET is_booked = 1 WHERE id = ?");
        $update->bind_param("i", $room_id);
        $update_success = $update->execute();

        // Insert booking record
        $insert = $conn->prepare("INSERT INTO bookings (user_id, room_id, booking_date) VALUES (?, ?, CURDATE())");
        $insert->bind_param("ii", $user_id, $room_id);
        $insert_success = $insert->execute();

        if ($update_success && $insert_success) {
            $message = "Room booked successfully!";
        } else {
            $message = "Failed to book the room. Please try again.";
        }
    } else {
        $message = "This room is already booked.";
    }
}

// Fetch available rooms
$rooms = [];
$result = $conn->query("SELECT * FROM rooms WHERE is_booked = 0");
while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Room | Hostel Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            background: #fff;
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
        }
        h2 {
            text-align: center;
            color: #4B0082;
        }
        .message {
            text-align: center;
            font-weight: bold;
            margin: 20px 0;
            color: green;
        }
        .rooms {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .room {
            background: #f9f9f9;
            padding: 20px;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
        }
        .room h3 {
            margin-top: 0;
            color: #4B0082;
        }
        .btn-book {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #4B0082;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s ease;
        }
        .btn-book:hover {
            background: #5c0ba8;
        }
        .back-link {
            text-align: center;
            margin-top: 30px;
            display: block;
            font-weight: bold;
            color: #4B0082;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Your Room</h2>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="rooms">
        <?php if (count($rooms) > 0): ?>
            <?php foreach ($rooms as $room): ?>
                <div class="room">
                    <h3>Room No: <?php echo htmlspecialchars($room['room_number']); ?></h3>
                    <p>Type: <?php echo htmlspecialchars($room['room_type']); ?> Sharing</p>
                    <p>Monthly Fee: ₹<?php echo htmlspecialchars($room['room_fees']); ?></p>
                    <a class="btn-book" href="book_room.php?book=1&room_id=<?php echo $room['id']; ?>">Book Now</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No available rooms at the moment.</p>
        <?php endif; ?>
    </div>

    <a class="back-link" href="user_dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
