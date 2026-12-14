<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit();
}

if (isset($_GET['id'])) {
    $jobseeker_id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    
    try {
        $stmt = $conn->prepare("
            SELECT j.resume, u.name 
            FROM jobseeker_profiles j
            JOIN users u ON j.user_id = u.id
            WHERE j.user_id = ?
        ");
        
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $resumePath = "../uploads/resumes/" . $row['resume'];
            
            if (file_exists($resumePath)) {
                $fileName = $row['name'] . "_resume." . pathinfo($row['resume'], PATHINFO_EXTENSION);
                
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $fileName . '"');
                header('Content-Length: ' . filesize($resumePath));
                header('Cache-Control: no-cache, must-revalidate');
                
                readfile($resumePath);
                exit();
            }
        }
        
        echo json_encode([
            "status" => "error",
            "message" => "Resume not found"
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => "Error downloading resume: " . $e->getMessage()
        ]);
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }
}
?>
