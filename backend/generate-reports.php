<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in."]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch job performance data
$stmt = $conn->prepare("SELECT j.title, COUNT(a.id) AS applications_count FROM jobs j LEFT JOIN applications a ON j.id = a.job_id WHERE j.employer_id = ? GROUP BY j.id");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reports.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Job Title', 'Applications Count']);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$stmt->close();
$conn->close();
?>
