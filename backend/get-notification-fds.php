<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log session information
error_log("Session data: " . print_r($_SESSION, true));

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Please log in to view notifications",
        "debug" => "No user_id in session"
    ]);
    exit();
}

try {
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['user_role'] ?? 'unknown';
    
    // Log user information
    error_log("User ID: $user_id, Role: $user_role");
    
    // First check if the notifications table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'notifications'");
    if ($table_check->num_rows === 0) {
        throw new Exception("Notifications table does not exist");
    }
    
    // Check table structure
    $columns = $conn->query("SHOW COLUMNS FROM notifications");
    $column_names = [];
    while ($col = $columns->fetch_assoc()) {
        $column_names[] = $col['Field'];
    }
    error_log("Table columns: " . print_r($column_names, true));
    
    // Check table structure
    $table_structure = $conn->query("DESCRIBE notifications");
    $structure = [];
    while ($row = $table_structure->fetch_assoc()) {
        $structure[] = $row;
    }
    error_log("Table structure: " . print_r($structure, true));
    
    // Get unread count
    $stmt = $conn->prepare("SELECT COUNT(*) as unread FROM notifications WHERE user_id = ? AND read_status = 0");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $user_id);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $unread_result = $stmt->get_result();
    $unread_count = $unread_result->fetch_assoc()['unread'];
    $stmt->close();

    // Get all notifications
    $stmt = $conn->prepare("
        SELECT id, message, read_status, created_at 
        FROM notifications 
        WHERE user_id = ? 
        ORDER BY created_at DESC
    ");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $user_id);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();

    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = [
            'id' => $row['id'],
            'message' => $row['message'],
            'read_status' => (int)$row['read_status'],
            'created_at' => $row['created_at']
        ];
    }

    // Log success response
    error_log("Successfully retrieved notifications for user $user_id (Role: $user_role)");
    
    echo json_encode([
        "status" => "success",
        "unread" => $unread_count,
        "notifications" => $notifications,
        "debug" => [
            "user_id" => $user_id,
            "user_role" => $user_role,
            "notification_count" => count($notifications),
            "table_columns" => $column_names,
            "table_structure" => $structure
        ]
    ]);

} catch (Exception $e) {
    error_log("Error in get-notification-fds.php: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => "Failed to load notifications",
        "debug" => [
            "error" => $e->getMessage(),
            "user_id" => $user_id ?? null,
            "user_role" => $user_role ?? null,
            "trace" => $e->getTraceAsString()
        ]
    ]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>