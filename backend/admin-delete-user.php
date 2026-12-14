<?php
session_start();
include 'db.php';

// Ensure only admin can access
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    exit("Unauthorized");
}

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
