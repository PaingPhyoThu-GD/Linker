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
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'employer') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_POST['form_type'])) {
    echo json_encode(["status" => "error", "message" => "Form type not specified"]);
    exit();
}

$form_type = $_POST['form_type'];

try {
    $conn->begin_transaction();

    if ($form_type === 'company-info') {

        $company_name = filter_var(trim($_POST['company_name']), FILTER_SANITIZE_STRING);
        $industry = filter_var(trim($_POST['industry']), FILTER_SANITIZE_STRING);
        $company_size = filter_var(trim($_POST['company_size']), FILTER_SANITIZE_STRING);
        $website = filter_var(trim($_POST['website']), FILTER_SANITIZE_URL);
        $about = filter_var(trim($_POST['about']), FILTER_SANITIZE_STRING);

    //update logo
        $logo = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/logos/';
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadDir)) {
                if (!mkdir($uploadDir, 0777, true)) {
                    throw new Exception("Failed to create upload directory");
                }
            }
            
            // Check if directory is writable
            if (!is_writable($uploadDir)) {
                throw new Exception("Upload directory is not writable");
            }
            
            $uploadFile = $uploadDir . basename($_FILES['logo']['name']);
            if (!move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                throw new Exception("Failed to upload file");
            }
            $logo = $uploadFile;
        }
    // Update users table
        $stmt1 = $conn->prepare("
            UPDATE users 
            SET name = ?
            WHERE id = ? AND role = 'employer'
        ");
        $stmt1->bind_param("si", $company_name, $user_id);
        $stmt1->execute();

    // Check if employer profile exists
        $check = $conn->prepare("SELECT user_id FROM employer_profiles WHERE user_id = ?");
        $check->bind_param("i", $user_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            // Update existing profile
            $stmt2 = $conn->prepare("
                UPDATE employer_profiles 
                SET logo = ?,industry = ?, company_size = ?, website = ?, 
                    about = ?
                WHERE user_id = ?
            ");
            $stmt2->bind_param("sssssi", 
                $logo, $industry, $company_size, $website, 
                $about, $user_id
            );
        } else {
            // Insert new profile
            $stmt2 = $conn->prepare("
                INSERT INTO employer_profiles 
                (user_id, logo, industry, company_size, website, about)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt2->bind_param("isssss", 
                $user_id,$logo, $industry, $company_size, $website, 
                $about
            );
        }
        $stmt2->execute();
    }
    elseif($form_type === 'contact-info') {
        // Sanitize inputs
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $phone = filter_var(trim($_POST['phone']), FILTER_SANITIZE_STRING);
        $location = filter_var(trim($_POST['location']), FILTER_SANITIZE_STRING);

        $stmt1 = $conn->prepare("
                UPDATE users 
                SET email = ?
                WHERE id = ? AND role = 'employer'
            ");
            $stmt1->bind_param("si", $email, $user_id);
            $stmt1->execute();

        // Check if employer profile exists
            $check = $conn->prepare("SELECT user_id FROM employer_profiles WHERE user_id = ?");
            $check->bind_param("i", $user_id);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                // Update existing profile
                $stmt2 = $conn->prepare("
                    UPDATE employer_profiles 
                    SET phone = ?, location = ?
                    WHERE user_id = ?
                ");
                $stmt2->bind_param("ssi", 
                    $phone, $location, $user_id
                );


            } else {
                // Insert new profile
                $stmt2 = $conn->prepare("
                    INSERT INTO employer_profiles 
                    (user_id, phone, location)
                    VALUES (?, ?, ?)
                ");
                $stmt2->bind_param("iss", 
                    $user_id, $phone, $location
                );
            }
            $stmt2->execute();

    }
    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Profile updated successfully"
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "status" => "error",
        "message" => "Error updating profile: " . $e->getMessage()
    ]);
} finally {
    if (isset($stmt1)) $stmt1->close();
    if (isset($stmt2)) $stmt2->close();
    if (isset($check)) $check->close();
    $conn->close();
}
?> 