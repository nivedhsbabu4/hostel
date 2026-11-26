<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$message = '';

if (isset($_GET['book']) && isset($_GET['room_id'])) {
    $room_id = intval($_GET['room_id']);
    $user_id = $_SESSION['user_id'];

    // Check if room is already booked
    $check = $conn->prepare("SELECT is_booked FROM rooms WHERE id = ?");
    $check->bind_param("i", $room_id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();

    if ($result && $result['is_booked'] == 0) {
        // Mark the room as booked
        $update = $conn->prepare("UPDATE rooms SET is_booked = 1 WHERE id = ?");
        $update->bind_param("i", $room_id);
        $update->execute();

        // Insert booking record
        $insert = $conn->prepare("INSERT INTO bookings (user_id, room_id) VALUES (?, ?)");
        $insert->bind_param("ii", $user_id, $room_id);
        $insert->execute();

        $message = "Room booked successfully!";
    } else {
        $message = "Room already booked!";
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
    <title>Book My Room | Hostel Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/login-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .container {
            background: rgba(255, 255, 255, 0.95);
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 0px 10px #999;
        }
        h2 {
            text-align: center;
            color: #4B0082;
            margin-bottom: 30px;
        }
        .message {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .rooms {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .room {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 2px solid #ddd;
            transition: 0.3s;
        }
        .room:hover {
            background: #e2d9f3;
            transform: translateY(-5px);
        }
        .room h3 {
            margin: 0;
            color: #4B0082;
        }
        .btn-book {
            margin-top: 15px;
            display: inline-block;
            padding: 10px 20px;
            background: #4B0082;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s, transform 0.3s;
        }
        .btn-book:hover {
            background: #5c0ba8;
            transform: scale(1.05);
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            text-decoration: none;
            color: #4B0082;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book My Room</h2>

    <?php if ($message) echo "<div class='message'>$message</div>"; ?>

    <div class="rooms">
        <?php foreach ($rooms as $room): ?>
            <div class="room">
                <h3>Room No: <?php echo htmlspecialchars($room['room_number']); ?></h3>
                <p>Type: <?php echo htmlspecialchars($room['room_type']); ?> Sharing</p>
                <a class="btn-book" href="book_my_room.php?book=1&room_id=<?php echo $room['id']; ?>">Book Now</a>
            </div>
        <?php endforeach; ?>
    </div>

    <a class="back-link" href="user_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>