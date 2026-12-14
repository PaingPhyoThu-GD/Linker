<?php
header('Content-Type: application/json');
include 'db.php';
session_start();

try {
    if (!isset($_GET['job_id'])) {
        throw new Exception("Job ID is required");
    }

    $job_id = $_GET['job_id'];
    
    $query = "SELECT j.*, 
              CASE WHEN b.id IS NOT NULL THEN 1 ELSE 0 END as is_bookmarked,
              CASE WHEN a.id IS NOT NULL THEN 1 ELSE 0 END as is_applied
              FROM jobs j
              LEFT JOIN bookmarks b ON j.id = b.job_id AND b.user_id = ?
              LEFT JOIN applications a ON j.id = a.job_id AND a.user_id = ?
              WHERE j.id = ?";
    
    $stmt = $conn->prepare($query);
    
    // Add user_id to params if logged in
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        $user_id = null;
    }
    
    $stmt->bind_param("iii", $user_id, $user_id, $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $job = $result->fetch_assoc();
    
    if (!$job) {
        http_response_code(404);
        echo json_encode(['error' => 'Job not found']);
        exit;
    }
    
    echo json_encode($job);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?> 