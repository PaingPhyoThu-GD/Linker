<?php
session_start();
include 'db.php';

// Ensure proper error handling
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'job_seeker') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("No file uploaded or upload error occurred");
        }

        $file = $_FILES['resume'];
        $fileName = basename($file['name']);
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Validate file type
        $allowedTypes = ['pdf', 'doc', 'docx'];
        if (!in_array($fileType, $allowedTypes)) {
            throw new Exception("Invalid file type. Only PDF, DOC, and DOCX files are allowed.");
        }

        // Validate file size (5MB max)
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception("File is too large. Maximum size is 5MB.");
        }

        // Create upload directory if it doesn't exist
        $uploadDir = '../uploads/resumes/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Generate unique filename
        $uniqueFileName = uniqid() . '_' . $fileName;
        $uploadPath = $uploadDir . $uniqueFileName;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception("Failed to save the file.");
        }

        // Update database
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("UPDATE jobseeker_profiles SET resume = ? WHERE user_id = ?");
        if (!$stmt) {
            throw new Exception("Database preparation failed: " . $conn->error);
        }

        $stmt->bind_param("si", $uniqueFileName, $user_id);
        if (!$stmt->execute()) {
            throw new Exception("Database update failed: " . $stmt->error);
        }

        echo json_encode([
            "status" => "success",
            "message" => "Resume uploaded successfully",
            "filename" => $uniqueFileName
        ]);

    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    } finally {
        if (isset($stmt)) $stmt->close();
        if (isset($conn)) $conn->close();
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method"
    ]);
}
?>
