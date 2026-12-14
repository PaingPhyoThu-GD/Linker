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

    // Get all jobs posted by the employer
    $query = $conn->prepare("
        SELECT 
            id,
            title,
            company,
            location,
            type,
            salary,
            deadline,
            created_at
        FROM jobs 
        WHERE employer_id = ?
        ORDER BY created_at DESC
    ");

    if (!$query) {
        throw new Exception($conn->error);
    }

    $query->bind_param("i", $employer_id);
    if (!$query->execute()) {
        throw new Exception($query->error);
    }

    $result = $query->get_result();
    $jobs = [];

    while ($row = $result->fetch_assoc()) {
        $jobs[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'company' => $row['company'],
            'location' => $row['location'],
            'type' => $row['type'],
            'salary' => $row['salary'],
            'deadline' => $row['deadline'],
            'created_at' => $row['created_at']
        ];
    }

    // Add debug information to response
    echo json_encode([
        "status" => "success",
        "jobs" => $jobs,
        "debug" => [
            'session_info' => $debug_info,
            'employer_id' => $employer_id,
            'job_count' => count($jobs),
            'sql_error' => $conn->error ?? 'none'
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