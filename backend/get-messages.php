<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("Unauthorized");
}

$receiver_id = $_GET["receiver_id"];
$sender_id = $_SESSION["user_id"];

// Connect to Memcached
$memcached = new Memcached();
$memcached->addServer("localhost", 11211);

// Create a unique cache key for this conversation
$cacheKey = "chat_" . min($sender_id, $receiver_id) . "_" . max($sender_id, $receiver_id);
$messages = $memcached->get($cacheKey);

if (!$messages) {
    // If not in cache, fetch from database using prepared statement
    $stmt = $conn->prepare("SELECT sender_id, message, sent_at FROM messages WHERE 
    (sender_id = ? AND receiver_id = ?) OR 
    (sender_id = ? AND receiver_id = ?) ORDER BY sent_at ASC");
    $stmt->bind_param("iiii", $sender_id, $receiver_id, $receiver_id, $sender_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = ["sender" => $row["sender_id"], "message" => $row["message"]];
    }

    // Cache the results for 10 seconds
    $memcached->set($cacheKey, $messages, 10);
    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($messages);
$conn->close();
?>
