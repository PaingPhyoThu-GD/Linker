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
    $query = "SELECT 
                j.*,
                u.name as employer_name,
                ep.logo as company_logo,
                ep.location as company_location,
                ep.industry as company_industry,
                b.created_at as bookmarked_at,
                CASE WHEN a.id IS NOT NULL THEN 1 ELSE 0 END as is_applied
              FROM bookmarks b
              JOIN jobs j ON b.job_id = j.id
              LEFT JOIN users u ON j.employer_id = u.id
              LEFT JOIN employer_profiles ep ON j.employer_id = ep.user_id
              LEFT JOIN applications a ON j.id = a.job_id AND a.user_id = ?
              WHERE b.user_id = ?
              ORDER BY b.created_at DESC";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $_SESSION['user_id'], $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $bookmarked_jobs = $result->fetch_all(MYSQLI_ASSOC);

    // Process job data
    foreach ($bookmarked_jobs as &$job) {
        // Format dates
        $job['created_at'] = date('c', strtotime($job['created_at']));
        $job['deadline'] = date('c', strtotime($job['deadline']));
        $job['bookmarked_at'] = date('c', strtotime($job['bookmarked_at']));
        
        // Format salary
        $job['salary'] = is_numeric($job['salary']) ? (float)$job['salary'] : null;
        
        // Format skills
        if (isset($job['skills'])) {
            $job['skills'] = array_map('trim', explode(',', $job['skills']));
        }
        
        // Set defaults
        $job['company'] = $job['employer_name'];
        $job['company_logo'] = $job['company_logo'] ?: '../assets/img/company-placeholder.png';
        $job['type'] = $job['type'] ?: 'Full Time';
        $job['location'] = $job['location'] ?: $job['company_location'] ?: 'Location not specified';
    }
    unset($job);

    echo json_encode([
        'status' => 'success',
        'data' => $bookmarked_jobs
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?> 