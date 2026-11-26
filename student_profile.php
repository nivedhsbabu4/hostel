<?php
session_start();
include('includes/db.php');

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Profile not found.");
}

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .profile-container {
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #4B0082;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-top: 30px;
        }

        .profile-item {
            background: #f0f0f0;
            padding: 20px;
            border-left: 6px solid #4B0082;
            border-radius: 10px;
        }

        .profile-item strong {
            color: #4B0082;
        }

        .back-button {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 20px;
            background: #4B0082;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }

        .back-button:hover {
            background: #6a0dad;
        }

        .back-container {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Your Student Profile</h2>

    <div class="profile-grid">
        <div class="profile-item"><strong>Name:</strong> <?= htmlspecialchars($student['name']) ?></div>
        <div class="profile-item"><strong>Register Number:</strong> <?= htmlspecialchars($student['register_number']) ?></div>
        <div class="profile-item"><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></div>
        <div class="profile-item"><strong>Phone:</strong> <?= htmlspecialchars($student['phone']) ?></div>
        <div class="profile-item"><strong>Course:</strong> <?= htmlspecialchars($student['course']) ?></div>
        <div class="profile-item"><strong>Year:</strong> <?= htmlspecialchars($student['year']) ?></div>
        <div class="profile-item"><strong>Parent Name:</strong> <?= htmlspecialchars($student['parent_name']) ?></div>
        <div class="profile-item"><strong>Parent Phone:</strong> <?= htmlspecialchars($student['parent_phone']) ?></div>
        <div class="profile-item"><strong>Guardian:</strong> <?= htmlspecialchars($student['guardian']) ?></div>
        <div class="profile-item"><strong>Guardian Phone:</strong> <?= htmlspecialchars($student['guardian_phone']) ?></div>
        <div class="profile-item" style="grid-column: span 2;"><strong>Address:</strong> <?= htmlspecialchars($student['address']) ?></div>
    </div>

    <div class="back-container">
        <a href="user_dashboard.php" class="back-button">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
