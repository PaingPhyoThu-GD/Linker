<?php
// Prevent any error output
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start output buffering to catch any unwanted output
ob_start();

// Ensure clean output
if (ob_get_length()) ob_clean();

header('Content-Type: application/json');

session_start();
require_once 'db.php';

// Debug session information
$debug_info = [
    'session_status' => session_status(),
    'session_id' => session_id(),
    'user_id' => $_SESSION['user_id'] ?? 'not set',
    'user_role' => $_SESSION['user_role'] ?? 'not set'
];

// Check if user is logged in and is an employer
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'employer') {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access. Please log in as an employer.",
        "debug" => $debug_info
    ]);
    exit();
}

try {
    $employer_id = $_SESSION['user_id'];
    
    // Get all applications for jobs posted by this employer
    $query = $conn->prepare("
        SELECT 
            a.id,
            a.job_id,
            a.user_id,
            a.status,
            a.cover_letter,
            a.created_at,
            j.title as job_title,
            u.name as applicant_name,
            u.email as applicant_email
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN users u ON a.user_id = u.id
        WHERE j.employer_id = ?
        ORDER BY a.created_at DESC
    ");
    
    if (!$query) {
        throw new Exception($conn->error);
    }
    
    $query->bind_param("i", $employer_id);
    if (!$query->execute()) {
        throw new Exception($query->error);
    }
    
    $result = $query->get_result();
    $applications = [];
    
    while ($row = $result->fetch_assoc()) {
        $applications[] = [
            'id' => $row['id'],
            'job_id' => $row['job_id'],
            'user_id' => $row['user_id'],
            'job_title' => $row['job_title'],
            'applicant_name' => $row['applicant_name'],
            'applicant_email' => $row['applicant_email'],
            'status' => $row['status'],
            'cover_letter' => $row['cover_letter'],
            'created_at' => $row['created_at']
        ];
    }
    
    echo json_encode([
        "status" => "success",
        "applications" => $applications,
        "debug" => [
            'session_info' => $debug_info,
            'employer_id' => $employer_id,
            'application_count' => count($applications)
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . $e->getMessage(),
        "debug" => [
            'session_info' => $debug_info,
            'error_details' => $e->getMessage(),
            'error_trace' => $e->getTraceAsString()
        ]
    ]);
} finally {
    if (isset($query)) {
        $query->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>
