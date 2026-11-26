<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/db.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle visitor form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $visitor_name = $conn->real_escape_string($_POST['visitor_name']);
    $visitor_relation = $conn->real_escape_string($_POST['visitor_relation']);
    $purpose = $conn->real_escape_string($_POST['purpose']);
    $visit_date = $_POST['visit_date'];
    $visit_time = $_POST['visit_time'];

    // Check for duplicate
    $check_duplicate = "SELECT * FROM visitors 
                        WHERE user_id = '$user_id' 
                        AND visitor_name = '$visitor_name' 
                        AND visit_date = '$visit_date'";
    $check_result = $conn->query($check_duplicate);

    if ($check_result && $check_result->num_rows > 0) {
        $error_message = "Visitor already added for the selected date.";
    } else {
        $insert_query = "INSERT INTO visitors (user_id, visitor_name, visitor_relation, purpose, visit_date, visit_time)
                         VALUES ('$user_id', '$visitor_name', '$visitor_relation', '$purpose', '$visit_date', '$visit_time')";
        if ($conn->query($insert_query)) {
            $success_message = "Visitor added successfully!";
        } else {
            $error_message = "Error adding visitor. Please try again.";
        }
    }
}

// Fetch visitor logs for the logged-in student only
$visitor_logs = [];
$query = "SELECT * FROM visitors 
          WHERE user_id = '$user_id' 
          GROUP BY visitor_name, visit_date 
          ORDER BY created_at DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $visitor_logs[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Logs</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #4B0082;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .form-container {
            background: #fff;
            margin: 30px auto;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 400px;
        }

        .form-container h2 {
            color: #4B0082;
            margin-bottom: 20px;
        }

        .form-container input, .form-container textarea, .form-container button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .form-container button {
            background: #4B0082;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .form-container button:hover {
            background: #6A0DAD;
        }

        .message {
            text-align: center;
            font-weight: bold;
            color: green;
            margin-top: 10px;
        }

        .error {
            color: red;
        }

        .logs-container {
            margin: 30px auto;
            width: 90%;
            max-width: 1000px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        table thead {
            background: #4B0082;
            color: white;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background: #f1f1f1;
        }

        .back-btn {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background: #4B0082;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #6A0DAD;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Visitor Logs</h1>
</div>

<!-- Visitor Form -->
<div class="form-container">
    <h2>Add Visitor</h2>
    <form method="POST" action="visitor_logs.php">
        <input type="text" name="visitor_name" placeholder="Visitor Name" required>
        <input type="text" name="visitor_relation" placeholder="Relation" required>
        <textarea name="purpose" placeholder="Purpose of Visit" rows="3" required></textarea>
        <input type="date" name="visit_date" required>
        <input type="time" name="visit_time" value="00:00" required>
        <button type="submit">Add Visitor</button>
    </form>

    <?php if (isset($success_message)): ?>
        <div class="message"><?= htmlspecialchars($success_message ?? '') ?></div>
    <?php elseif (isset($error_message)): ?>
        <div class="message error"><?= htmlspecialchars($error_message ?? '') ?></div>
    <?php endif; ?>
</div>

<!-- Visitor List -->
<div class="logs-container">
    <h2 style="text-align: center; color: #4B0082;">Your Visitor Entries</h2>
    <?php if (count($visitor_logs) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Visitor Name</th>
                <th>Relation</th>
                <th>Purpose</th>
                <th>Visit Date</th>
                <th>Visit Time</th>
                <th>Logged At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($visitor_logs as $log): ?>
                <tr>
                    <td><?= htmlspecialchars($log['visitor_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($log['visitor_relation'] ?? '') ?></td>
                    <td><?= htmlspecialchars($log['purpose'] ?? '') ?></td>
                    <td><?= htmlspecialchars($log['visit_date'] ?? '') ?></td>
                    <td><?= htmlspecialchars($log['visit_time'] ?? '') ?></td>
                    <td><?= htmlspecialchars($log['created_at'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center; font-weight: bold;">No visitor entries yet.</p>
    <?php endif; ?>
</div>

<a href="user_dashboard.php" class="back-btn">← Back</a>

</body>
</html>
