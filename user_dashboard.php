<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Removed booking-related code here

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }

        .dashboard-header {
            background: #4B0082;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .logo-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo-title img {
            height: 80px;
            width: 80px;
            object-fit: contain;
            border-radius: 8px;
        }

        .dashboard-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 30px;
            gap: 30px; /* increased gap */
        }

        .dashboard-box {
            background: #fff;
            border-radius: 12px;
            padding: 40px 30px;  /* increased padding */
            width: 280px;        /* increased width */
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s;
            cursor: pointer;
        }

        .dashboard-box:hover {
            transform: translateY(-7px);
        }

        a {
            text-decoration: none;
        }

        .dashboard-box h3 {
            margin: 0;
            color: #4B0082;
            font-size: 24px;    /* bigger heading */
        }

        .dashboard-box p {
            margin: 12px 0 0;
            color: #555;
            font-size: 16px;    /* bigger subtext */
        }

        .ribbon-menu {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4B0082;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-direction: column;
            padding: 8px;
        }

        .menu-icon {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-icon div {
            width: 20px;
            height: 2px;
            background-color: white;
        }

        .menu-content {
            position: fixed;
            top: 70px;
            right: 20px;
            background: #4B0082;
            width: 200px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            display: none;
            padding: 15px;
            z-index: 998;
            flex-direction: column;
            gap: 12px;
        }

        .menu-content a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            display: block;
        }

        .menu-content a:hover {
            color: #FFD700;
        }

        .show-menu {
            display: flex;
            flex-direction: column;
        }
    </style>
</head>
<body>

<div class="dashboard-header">
    <div class="logo-title">
        <img src="kimslogo.png" alt="KHMS Logo">
        <h1>Koshys Hostel Management System (KHMS)</h1>
    </div>
</div>

<div class="dashboard-container">
    <a href="account_details.php">
        <div class="dashboard-box">
            <h3>Account Details</h3>
            <p>Bank info</p>
        </div>
    </a>

    <a href="student_profile.php">
        <div class="dashboard-box">
            <h3>Student Profile</h3>
            <p>View personal details</p>
        </div>
    </a>

    <a href="register_complaint.php">
        <div class="dashboard-box">
            <h3>Register Complaint</h3>
            <p>Report issue</p>
        </div>
    </a>

    <a href="request_cleaning.php">
        <div class="dashboard-box">
            <h3>Request Cleaning</h3>
            <p>Room cleaning</p>
        </div>
    </a>

    <a href="view_complaints.php">
        <div class="dashboard-box">
            <h3>View Complaints</h3>
            <p>Complaint status</p>
        </div>
    </a>

    <a href="fees.php">
        <div class="dashboard-box">
            <h3>Fees Details</h3>
            <p>Hostel fees</p>
        </div>
    </a>

    <a href="visitor_logs.php">
        <div class="dashboard-box">
            <h3>Visitor Log</h3>
            <p>Who visited you</p>
        </div>
    </a>
</div>

<!-- Ribbon Menu -->
<div class="ribbon-menu" id="ribbon-toggle">
    <div class="menu-icon"><div></div><div></div></div>
</div>

<div class="menu-content" id="menu-content">
    <a href="about_us.php">About Us</a>
    <a href="contact_us.php">Contact Us</a>
    <a href="available_time.php">Available Time</a>
    <a href="services.php">Our Services</a>
    <a href="account_details.php">Account Details</a>
    <a href="fees.php">Fees</a>
    <a href="logout.php">Logout</a>
</div>

<script>
    document.getElementById('ribbon-toggle').addEventListener('click', () => {
        document.getElementById('menu-content').classList.toggle('show-menu');
    });
</script>

</body>
</html>
