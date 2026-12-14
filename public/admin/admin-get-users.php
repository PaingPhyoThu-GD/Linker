<?php
session_start();
include 'db.php';

// Ensure only admin can access
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$result = $conn->query("SELECT id, email FROM users");
$users = $result->fetch_all(MYSQLI_ASSOC);

header('Content-Type: application/json');
echo json_encode($users);
$conn->close();
?>
