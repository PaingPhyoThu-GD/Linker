<?php
session_start();
include 'db.php'; // Include your database connection file

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User  not logged in."]);
    exit();
}

$user_id = $_SESSION['user_id'];
$job_type = $_POST['job_type'];
$location = $_POST['location'];
$expected_salary = $_POST['expected_salary'];

// Check if preferences already exist
$stmt = $conn->prepare("SELECT * FROM preferences WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing preferences
    $stmt = $conn->prepare("UPDATE preferences SET job_type = ?, location = ?, expected_salary = ? WHERE user_id = ?");
    $stmt->bind_param("ssdi", $job_type, $location, $expected_salary, $user_id);
} else {
    // Insert new preferences
    $stmt = $conn->prepare("INSERT INTO preferences (user_id, job_type, location, expected_salary) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issd", $user_id, $job_type, $location, $expected_salary);
}

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Preferences saved successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Error saving preferences."]);
}

$stmt->close();
$conn->close();
?>