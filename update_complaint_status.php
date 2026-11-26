<?php
include('includes/db.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complaint_id'])) {
    $complaint_id = intval($_POST['complaint_id']);
    $new_status = $_POST['new_status'];

    $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $complaint_id);

    if ($stmt->execute()) {
        header("Location: handle_complaints.php?status=updated");
        exit();
    } else {
        echo "❌ Failed to update complaint status.";
    }
} else {
    echo "❌ Invalid request.";
}
?>