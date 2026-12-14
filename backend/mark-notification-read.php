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

// Check if notification ID is provided
if (!isset($_GET['id'])) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "error",
        "message" => "Notification ID is required"
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];
$notification_id = $_GET['id'];

// Verify the notification belongs to the user and update it
$query = $conn->prepare("
    UPDATE notifications 
    SET read_status = 1 
    WHERE id = ? AND user_id = ? AND read_status = 0
");

$query->bind_param("ii", $notification_id, $user_id);
$success = $query->execute();

// Check if the update was successful
$affected_rows = $query->affected_rows;

// Set JSON header and return response
header('Content-Type: application/json');
echo json_encode([
    "status" => ($success && $affected_rows > 0) ? "success" : "error",
    "message" => ($success && $affected_rows > 0) 
        ? "Notification marked as read" 
        : "Failed to mark notification as read or notification already read"
]);

$query->close();
$conn->close();
?> 