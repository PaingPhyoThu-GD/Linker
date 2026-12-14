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

// Debug information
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
    
    // Get employer profile data
    $query = $conn->prepare("
        SELECT 
            u.id,
            u.name as company_name,
            u.email,
            COALESCE(e.logo, '../assets/img/download.png') as logo,
            e.industry,
            e.company_size,
            e.website,
            e.about,
            e.phone,
            e.location
        FROM users u
        LEFT JOIN employer_profiles e ON u.id = e.user_id
        WHERE u.id = ? AND u.role = 'employer'
    ");
    
    if (!$query) {
        throw new Exception($conn->error);
    }
    
    $query->bind_param("i", $employer_id);
    if (!$query->execute()) {
        throw new Exception($query->error);
    }
    
    $result = $query->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            "status" => "success",
            "profile" => [
                'user_id' => $row['id'],
                'company_name' => $row['company_name'],
                'email' => $row['email'],
                'logo' => $row['logo'],
                'industry' => $row['industry'] ?? '',
                'company_size' => $row['company_size'] ?? '',
                'website' => $row['website'] ?? '',
                'about' => $row['about'] ?? '',
                'phone' => $row['phone'] ?? '',
                'location' => $row['location'] ?? ''
            ]
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Profile not found",
            "debug" => [
                'employer_id' => $employer_id
            ]
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . $e->getMessage(),
        "debug" => [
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