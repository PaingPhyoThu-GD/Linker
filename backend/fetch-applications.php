<?php
session_start();
include 'db.php'; // Include your database connection file

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT 
        a.id as application_id,
        a.status,
        a.cover_letter,
        a.created_at as date_applied,
        j.title,
        j.company,
        j.location,
        j.salary
    FROM applications a 
    JOIN jobs j ON a.job_id = j.id 
    WHERE a.user_id = ?
    ORDER BY a.created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$applications = [];
while ($row = $result->fetch_assoc()) {
    $row['date_applied'] = date('M d, Y', strtotime($row['date_applied']));
    $applications[] = $row;
}

echo json_encode(["status" => "success", "applications" => $applications]);
$stmt->close();
$conn->close();
?>