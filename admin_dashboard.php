<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/db.php');

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get complaint count
$query = "SELECT COUNT(*) as total FROM complaints WHERE status = 'Pending'";
$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$complaint_count = $result->fetch_assoc()['total'];
$admin_name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | KHMS</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }

        .dashboard-header {
            background: #4B0082;
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .dashboard-header img {
            height: 60px;
        }

        .dashboard-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 40px;
            gap: 30px;
        }

        .dashboard-box {
            background-color: #fff;
            border-radius: 12px;
            padding: 30px;
            width: 250px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: 0.3s;
            position: relative;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: center;
            cursor: pointer;
        }

        .dashboard-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .dashboard-box h3 {
            color: #4B0082;
            margin-bottom: 10px;
        }

        .badge {
            background: red;
            color: white;
            border-radius: 50%;
            padding: 5px 10px;
            font-size: 12px;
            position: absolute;
            top: 10px;
            right: 15px;
        }

        .welcome-text {
            color: #f0e6ff;
            text-align: center;
            margin-top: 10px;
            font-weight: bold;
        }

        /* Ribbon menu styles */
        .ribbon-dropdown {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .ribbon-button {
            background-color: #4B0082;
            color: white;
            border: none;
            padding: 10px 14px;
            font-size: 20px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .ribbon-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 150px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 8px;
        }

        .ribbon-content a {
            color: #4B0082;
            padding: 12px 16px;
            display: block;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }

        .ribbon-content a:hover {
            background-color: #eee;
        }
    </style>
</head>
<body>

<div class="dashboard-header">
    <img src="kimslogo.png" alt="KHMS Logo">
    <h1>Koshys Hostel Management System (KHMS)</h1>
    <p class="welcome-text">Welcome, <?php echo htmlspecialchars($admin_name); ?></p>
</div>

<!-- Ribbon Toggle Button -->
<div class="ribbon-dropdown" id="ribbonDropdown">
    <button class="ribbon-button" onclick="toggleRibbon()">☰</button>
    <div class="ribbon-content" id="ribbonMenu">
        <a href="admin_profile.php">Admin Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="dashboard-container">
    <a href="manage_users.php" class="dashboard-box">
        <h3>Manage Users</h3>
        <p>Control student accounts</p>
    </a>

    <a href="handle_complaints.php" class="dashboard-box">
        <h3>Complaints</h3>
        <p>Handle pending complaints</p>
        <?php if ($complaint_count > 0): ?>
            <span class="badge"><?php echo $complaint_count; ?></span>
        <?php endif; ?>
    </a>

    <a href="manage_fees.php" class="dashboard-box">
        <h3>Fee Management</h3>
        <p>Track and update payments</p>
    </a>

    <a href="admin_view_visitors.php" class="dashboard-box">
        <h3>Visitor Logs</h3>
        <p>See who’s visiting students</p>
    </a>

    <a href="handle_cleaning_requests.php" class="dashboard-box">
        <h3>Cleaning Requests</h3>
        <p>View and manage cleaning requests</p>
    </a>

    <a href="admin_profile.php" class="dashboard-box">
        <h3>Admin Profile</h3>
        <p>Update your details</p>
    </a>
</div>

<!-- JavaScript for Ribbon Toggle -->
<script>
    function toggleRibbon() {
        const menu = document.getElementById('ribbonMenu');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    // Close the ribbon menu if clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('ribbonDropdown');
        const menu = document.getElementById('ribbonMenu');
        if (!dropdown.contains(event.target)) {
            menu.style.display = 'none';
        }
    });
</script>

</body>
</html>
