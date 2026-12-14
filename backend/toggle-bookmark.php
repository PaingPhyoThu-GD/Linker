<?php
header('Content-Type: application/json');
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $job_id = $data['job_id'] ?? null;
    
    if (!$job_id) {
        throw new Exception('Job ID is required');
    }

    // Check if job exists
    $stmt = $conn->prepare("SELECT id FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        throw new Exception('Job not found');
    }

    // Check if already bookmarked
    $stmt = $conn->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND job_id = ?");
    $stmt->bind_param("ii", $_SESSION['user_id'], $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Remove bookmark
        $stmt = $conn->prepare("DELETE FROM bookmarks WHERE user_id = ? AND job_id = ?");
        $stmt->bind_param("ii", $_SESSION['user_id'], $job_id);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'action' => 'removed']);
    } else {
        // Check if user has already applied for this job
        $stmt = $conn->prepare("SELECT id FROM applications WHERE user_id = ? AND job_id = ?");
        $stmt->bind_param("ii", $_SESSION['user_id'], $job_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Cannot bookmark a job you have already applied for');
        }

        // Add bookmark
        $stmt = $conn->prepare("INSERT INTO bookmarks (user_id, job_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $_SESSION['user_id'], $job_id);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'action' => 'added']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?> 