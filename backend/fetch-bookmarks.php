<?php
header('Content-Type: application/json');
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

try {
    // Get bookmarked jobs that haven't been applied to
    $query = "SELECT j.*, b.created_at as bookmarked_at 
              FROM jobs j
              JOIN bookmarks b ON j.id = b.job_id
              LEFT JOIN applications a ON j.id = a.job_id AND a.user_id = ?
              WHERE b.user_id = ? AND a.id IS NULL
              ORDER BY b.created_at DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $_SESSION['user_id'], $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo json_encode([
        'status' => 'success',
        'bookmarks' => $result->fetch_all(MYSQLI_ASSOC)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?> 