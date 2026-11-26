<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Services | Hostel Booking</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/services-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            max-width: 900px;
            margin: 50px auto;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h1 {
            color: #4B0082;
            text-align: center;
            margin-bottom: 30px;
        }
        .service-item {
            margin-bottom: 20px;
        }
        .service-item h3 {
            color: #5c0ba8;
            margin-bottom: 10px;
        }
        .service-item p {
            font-size: 16px;
            line-height: 1.7;
        }
        .back-btn {
            display: block;
            text-align: center;
            margin-top: 30px;
        }
        .back-btn a {
            background: #4B0082;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .back-btn a:hover {
            background: #5c0ba8;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Our Services</h1>

    <div class="service-item">
        <h3>Complaint Management</h3>
        <p>Register maintenance complaints and track the resolution progress through your dashboard.</p>
    </div>

    <div class="service-item">
        <h3>Visitor Management</h3>
        <p>Manage your visitors by pre-registering their details and stay updated with visit approvals.</p>
    </div>

    <div class="service-item">
        <h3>Secure Login System</h3>
        <p>Access control with role-based secure login system for students and admins, with strong password protection and session management.</p>
    </div>

    <div class="service-item">
        <h3>24/7 Support</h3>
        <p>We offer round-the-clock support to assist students with any hostel-related concerns.</p>
    </div>

    <div class="back-btn">
        <a href="login.php" class="back-button">← Back to Login</a>
    </div>
</div>

</body>
</html>
