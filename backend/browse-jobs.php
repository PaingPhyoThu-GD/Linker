<?php
header('Content-Type: application/json');
include '../backend/db.php';
session_start();

$search = $_GET['search'] ?? '';
$region = $_GET['region'] ?? '';
$state = $_GET['state'] ?? '';

try {
    $query = "SELECT j.*, 
              CASE WHEN b.id IS NOT NULL THEN 1 ELSE 0 END as is_bookmarked,
              CASE WHEN a.id IS NOT NULL THEN 1 ELSE 0 END as is_applied
              FROM jobs j
              LEFT JOIN bookmarks b ON j.id = b.job_id AND b.user_id = ?
              LEFT JOIN applications a ON j.id = a.job_id AND a.user_id = ?
              WHERE 1=1";
    
    $params = [];
    $types = '';
    
    // Add user_id to params if logged in
    if (isset($_SESSION['user_id'])) {
        $params[] = $_SESSION['user_id'];
        $params[] = $_SESSION['user_id'];
        $types .= 'ii';
    } else {
        $params[] = null;
        $params[] = null;
        $types .= 'ii';
    }
    
    // Search logic with priority
    if (!empty($search)) {
        $query .= " AND (j.company LIKE CONCAT('%', ?, '%') 
                    OR j.title LIKE CONCAT('%', ?, '%') 
                    OR j.description LIKE CONCAT('%', ?, '%')) 
                  ORDER BY 
                    CASE 
                        WHEN j.company LIKE CONCAT('%', ?, '%') THEN 1 
                        WHEN j.title LIKE CONCAT('%', ?, '%') THEN 2 
                        ELSE 3 
                    END";
        array_push($params, $search, $search, $search, $search, $search);
        $types .= 'sssss';
    }

    // Location filter
    if (!empty($region)) {
        if (empty($state)) {
            // Match locations starting with the region followed by a comma
            $query .= " AND j.location LIKE ?";
            $params[] = $region . ',%';
            $types .= 's';
        } else {
            // Exact match when both region and state are provided
            $query .= " AND j.location = ?";
            $params[] = "$region, $state";
            $types .= 's';
        }
    }
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>




