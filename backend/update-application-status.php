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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method",
        "debug" => $debug_info
    ]);
    exit();
}

try {
    // Validate input
    if (!isset($_POST["application_id"]) || !isset($_POST["status"])) {
        throw new Exception("Missing required parameters");
    }

    $application_id = intval($_POST["application_id"]);
    $status = trim($_POST["status"]);
    $employer_id = $_SESSION['user_id'];

    // Validate status
    $valid_statuses = ['pending', 'reviewing', 'accepted', 'rejected'];
    if (!in_array($status, $valid_statuses)) {
        throw new Exception("Invalid status value");
    }

    // Verify the application belongs to a job posted by this employer
    $verify_query = $conn->prepare("
        SELECT j.employer_id, a.user_id 
        FROM applications a 
        JOIN jobs j ON a.job_id = j.id 
        WHERE a.id = ? AND j.employer_id = ?
    ");

    if (!$verify_query) {
        throw new Exception($conn->error);
    }

    $verify_query->bind_param("ii", $application_id, $employer_id);
    
    if (!$verify_query->execute()) {
        throw new Exception($verify_query->error);
    }

    $result = $verify_query->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Unauthorized action");
    }

    $row = $result->fetch_assoc();
    $applicant_id = $row['user_id'];

    // Update application status
    $update_query = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
    
    if (!$update_query) {
        throw new Exception($conn->error);
    }

    $update_query->bind_param("si", $status, $application_id);
    
    if (!$update_query->execute()) {
        throw new Exception($update_query->error);
    }

    // Create notification for the applicant
    $message = "Your application status has been updated to: " . ucfirst($status);
    $notify_query = $conn->prepare("INSERT INTO notifications (user_id, message, created_at) VALUES (?, ?, NOW())");
    
    if (!$notify_query) {
        throw new Exception($conn->error);
    }

    $notify_query->bind_param("is", $applicant_id, $message);
    
    if (!$notify_query->execute()) {
        throw new Exception($notify_query->error);
    }

    echo json_encode([
        "status" => "success",
        "message" => "Application status updated successfully",
        "debug" => [
            'session_info' => $debug_info,
            'application_id' => $application_id,
            'new_status' => $status
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage(),
        "debug" => [
            'session_info' => $debug_info,
            'error_details' => $e->getMessage(),
            'error_trace' => $e->getTraceAsString()
        ]
    ]);
} finally {
    if (isset($verify_query)) $verify_query->close();
    if (isset($update_query)) $update_query->close();
    if (isset($notify_query)) $notify_query->close();
    if (isset($conn)) $conn->close();
}
?>
