<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    $login = "login.html";
    
    echo json_encode(["status" => "error", "message" => "Please <a href=$login>Login Here.</a>"]);
    exit();
}
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'job_seeker') {
    echo json_encode(["status" => "error", "message" => "You must be a job seeker to apply"]);
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_id = $_POST['job_id'];
    $cover_letter = trim($_POST['cover_letter']);
    $user_id = $_SESSION['user_id'];

    // Validate inputs
    if (empty($job_id) || empty($cover_letter)) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit();
    }

    // Check if job exists
    $stmt = $conn->prepare("SELECT employer_id, title FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "Job not found"]);
        exit();
    }

    $job = $result->fetch_assoc();
    
    // Prevent applying to own job if user is an employer
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'employer' && $job['employer_id'] === $user_id) {
        echo json_encode(["status" => "error", "message" => "You cannot apply to your own job posting"]);
        exit();
    }

    // Check if already applied
    $stmt = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $job_id, $user_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "You have already applied for this job"]);
        exit();
    }

    // Insert application
    $stmt = $conn->prepare("INSERT INTO applications (job_id, user_id, cover_letter, status) VALUES (?, ?, ?, 'pending')");
    $stmt->bind_param("iis", $job_id, $user_id, $cover_letter);

    if ($stmt->execute()) {
        // Create notification for the employer
        $employer_id = $job['employer_id'];
        $message = "New application received for job: " . $job['title'];
        $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $employer_id, $message);
        $stmt->execute();

        echo json_encode(["status" => "success", "message" => "Application submitted successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error submitting application"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
