<?php
session_start();
include 'db.php'; // Include your database connection file

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User  not logged in."]);
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT sj.*, j.title, j.company FROM saved_jobs sj JOIN jobs j ON sj.job_id = j.id WHERE sj.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$saved_jobs = [];
while ($row = $result->fetch_assoc()) {
    $saved_jobs[] = $row;
}

echo json_encode(["status" => "success", "saved_jobs" => $saved_jobs]);

$stmt->close();
$conn->close();
?>