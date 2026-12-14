<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("Unauthorized");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $preferences = $_POST['preferences'];

    $stmt = $conn->prepare("UPDATE users SET preferences = ? WHERE id = ?");
    $stmt->bind_param("si", $preferences, $user_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
