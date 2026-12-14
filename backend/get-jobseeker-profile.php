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

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access. Please log in.",
        "debug" => $debug_info
    ]);
    exit();
}

try {
    $viewing_user_id = $_SESSION['user_id'];
    $viewing_user_role = $_SESSION['user_role'];
    
    // Get the profile user ID
    $profile_user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : $viewing_user_id;
    
    // If viewing own profile or is an employer
    if ($profile_user_id === $viewing_user_id || $viewing_user_role === 'employer') {
        // Get user profile data
        $query = $conn->prepare("
            SELECT 
                u.id,
                u.name as full_name,
                u.email,
                js.phone,
                js.location,
                js.title,
                js.skills,
                js.experience,
                js.education,
                js.resume,
                COALESCE(js.pfimg, '../assets/img/download.png') as pfimg
            FROM users u
            LEFT JOIN jobseeker_profiles js ON u.id = js.user_id
            WHERE u.id = ? AND (u.role = 'jobseeker' OR u.role = 'job_seeker')
        ");
        
        if (!$query) {
            throw new Exception($conn->error);
        }
        
        $query->bind_param("i", $profile_user_id);
        if (!$query->execute()) {
            throw new Exception($query->error);
        }
        
        $result = $query->get_result();
        
        if ($row = $result->fetch_assoc()) {
            // Convert skills string to array if not null
            $skills = $row['skills'] ? explode(',', $row['skills']) : [];
            
            echo json_encode([
                "status" => "success",
                "profile" => [
                    'user_id' => $row['id'],
                    'full_name' => $row['full_name'],
                    'email' => $row['email'],
                    'phone' => $row['phone'],
                    'location' => $row['location'],
                    'title' => $row['title'],
                    'skills' => $skills,
                    'experience' => $row['experience'],
                    'education' => $row['education'],
                    'resume' => $row['resume'],
                    'pfimg' => $row['pfimg']
                ]
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Profile not found",
                "debug" => [
                    'profile_user_id' => $profile_user_id,
                    'viewing_user_role' => $viewing_user_role
                ]
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "You don't have permission to view this profile",
            "debug" => [
                'profile_user_id' => $profile_user_id,
                'viewing_user_role' => $viewing_user_role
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