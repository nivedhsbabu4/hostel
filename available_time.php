<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Time | Hostel Booking</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/time-bg.jpg') no-repeat center center fixed;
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
        .time-info {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 20px;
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
    <h1>Available Time</h1>

    <div class="time-info">
        <h3>Hostel Office Hours:</h3>
        <p><strong>Monday to Friday:</strong> 9:00 AM to 6:00 PM</p>
        <p><strong>Saturday:</strong> 10:00 AM to 4:00 PM</p>
        <p><strong>Sunday:</strong> Closed</p>
    </div>

    <div class="time-info">
        <h3>Visitor Timings:</h3>
        <p><strong>Monday to Friday:</strong> 4:00 PM to 7:00 PM</p>
        <p><strong>Saturday & Sunday:</strong> 10:00 AM to 1:00 PM</p>
    </div>

    <div class="time-info">
        <h3>Check-In/Check-Out Timings:</h3>
        <p><strong>Check-In:</strong> 12:00 PM to 6:00 PM</p>
        <p><strong>Check-Out:</strong> 8:00 AM to 11:00 AM</p>
    </div>

    <div class="back-btn">
    <a href="login.php" class="back-button">← Back to Login</a>
    </div>
</div>

</body>
</html>