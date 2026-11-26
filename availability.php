<?php
error_reporting(E_ALL);  // Display all errors
ini_set('display_errors', 1);  // Ensure errors are displayed

session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Define total rooms for each type
$total_rooms = [
    'Single' => 10,
    'Double' => 10,
    'Four' => 10,
    'Six' => 20
];

// Fetch booked rooms count for each type
$booked_rooms = [
    'Single' => 0,
    'Double' => 0,
    'Four' => 0,
    'Six' => 0
];

$query = "SELECT room_type, COUNT(*) as count FROM rooms WHERE is_booked = 1 GROUP BY room_type";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    $type = $row['room_type'];
    $count = $row['count'];
    $booked_rooms[$type] = $count;
}

// Calculate available rooms
$available_rooms = [];
foreach ($total_rooms as $type => $total) {
    $available = $total - $booked_rooms[$type];
    $available_rooms[$type] = $available;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Availability | Hostel Booking</title>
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
            max-width: 700px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #4B0082;
            color: white;
        }
        tr:hover {
            background-color: #f2e9ff;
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
    <h2>Room Availability</h2>

    <table>
        <thead>
            <tr>
                <th>Room Type</th>
                <th>Total Rooms</th>
                <th>Available Rooms</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($total_rooms as $type => $total): ?>
                <tr>
                    <td><?php echo htmlspecialchars($type); ?> Sharing</td>
                    <td><?php echo $total; ?></td>
                    <td><?php echo $available_rooms[$type]; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a class="back-link" href="user_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>