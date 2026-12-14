<?php
session_start();
include '../backend/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : null;

try {
    // Verify ownership
    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ? AND employer_id = ?");
    $stmt->bind_param("ii", $job_id, $_SESSION['user_id']);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Job not found or unauthorized"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error deleting job"]);
}