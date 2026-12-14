<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access"
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Update all unread notifications to read
$query = $conn->prepare("
    UPDATE notifications 
    SET read_status = 1 
    WHERE user_id = ? 
    AND read_status = 0
");

$query->bind_param("i", $user_id);
$success = $query->execute();

// Set JSON header and return response
header('Content-Type: application/json');
echo json_encode([
    "status" => $success ? "success" : "error",
    "message" => $success ? "All notifications marked as read" : "Failed to update notifications"
]);

$query->close();
$conn->close();
?> 