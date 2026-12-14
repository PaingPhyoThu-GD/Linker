<?php
session_start();
include 'db.php'; // Include your database connection file

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in."]);
    exit();
}

$user_id = $_SESSION['user_id'];
$applicant_id = $_POST['applicant_id'];
$job_title = $_POST['job_title'];
$interview_date = $_POST['interview_date'];
$interview_time = $_POST['interview_time'];
$interview_location = $_POST['interview_location'];

// Insert interview schedule into the database


$stmt = $conn->prepare("INSERT INTO interviews (employer_id, applicant_id, job_title, interview_date, interview_time, interview_location) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissss", $user_id, $applicant_id, $job_title, $interview_date, $interview_time, $interview_location);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Interview scheduled successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Error scheduling interview."]);
}

$stmt->close();
$conn->close();
?>
