<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('../includes/db.php'); // Adjust path if needed

if (!isset($_SESSION['user_id'])) {
    echo "Session expired. Please login again.";
    exit();
}

if (!isset($_FILES['receipt'])) {
    echo "No file uploaded.";
    exit();
}

if ($_FILES['receipt']['error'] !== 0) {
    echo "File upload error code: " . $_FILES['receipt']['error'];
    exit();
}

$allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
$file_tmp = $_FILES['receipt']['tmp_name'];
$file_name = basename($_FILES['receipt']['name']);
$file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

if (!in_array($file_ext, $allowed_ext)) {
    echo "Invalid file type. Only JPG, PNG, and PDF allowed.";
    exit();
}

$upload_dir = realpath(__DIR__ . '/../uploads/receipts/');

if ($upload_dir === false) {
    echo "Upload directory does not exist.";
    exit();
}

if (!is_writable($upload_dir)) {
    echo "Upload directory is not writable.";
    exit();
}

$new_file_name = "receipt_" . $_SESSION['user_id'] . "_" . time() . "." . $file_ext;
$file_path = $upload_dir . DIRECTORY_SEPARATOR . $new_file_name;

if (move_uploaded_file($file_tmp, $file_path)) {
    $stmt = $conn->prepare("INSERT INTO fee_receipts (user_id, file_name) VALUES (?, ?)");
    if (!$stmt) {
        echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
        exit();
    }
    $stmt->bind_param("is", $_SESSION['user_id'], $new_file_name);
    if ($stmt->execute()) {
        // Show success message and redirect after 7 seconds
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8" />
            <title>Upload Success</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: #f4f4f9;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    color: #4B0082;
                }
                .message-box {
                    background: white;
                    padding: 30px 40px;
                    border-radius: 12px;
                    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
                    text-align: center;
                    max-width: 400px;
                }
                h1 {
                    margin-bottom: 15px;
                }
                p {
                    font-size: 18px;
                }
            </style>
            <script>
                setTimeout(function() {
                    window.location.href = 'admin_dashboard.php'; // Change this to your admin dashboard URL
                }, 7000);
            </script>
        </head>
        <body>
            <div class="message-box">
                <h1>Success!</h1>
                <p>Your fee receipt has been uploaded successfully.</p>
                <p>You will be redirected shortly...</p>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Failed to save receipt to database: (" . $stmt->errno . ") " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "Failed to move uploaded file.";
}
?>
