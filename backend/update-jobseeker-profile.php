<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'job_seeker') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    // Check which form is being submitted
    $form_type = $_POST['form_type'];

    try {
        $conn->begin_transaction();

        if ($form_type === 'personal-info') {
            // Sanitize inputs
            $full_name = filter_var(trim($_POST['full_name']), FILTER_SANITIZE_STRING);
            $title = filter_var(trim($_POST['title']), FILTER_SANITIZE_STRING);
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $phone = filter_var(trim($_POST['phone']), FILTER_SANITIZE_STRING);
            $location = filter_var(trim($_POST['location']), FILTER_SANITIZE_STRING);

            $pfimg  = null;
            if (isset($_FILES['pfimg']) && $_FILES['pfimg']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../uploads/pfimgs/'; // Ensure this directory exists and is writable
                $uploadFile = $uploadDir . basename($_FILES['pfimg']['name']);
                if (move_uploaded_file($_FILES['pfimg']['tmp_name'], $uploadFile)) {
                    $pfimg = $uploadFile;
                }
            }

            // Update users table
            $stmt1 = $conn->prepare("
                UPDATE users 
                SET name = ?, email = ?
                WHERE id = ? 
            ");
            $stmt1->bind_param("ssi", $full_name, $email, $user_id);
            $stmt1->execute();

            // Update jobseeker_profiles table
            // Check if jobseeker profile exists
            $check = $conn->prepare("SELECT user_id FROM jobseeker_profiles WHERE user_id = ?");
            $check->bind_param("i", $user_id);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
            // Update existing profile
                $stmt2 = $conn->prepare("
                    UPDATE jobseeker_profiles 
                    SET pfimg = ?, title = ?, phone = ?, location = ?
                    WHERE user_id = ?
                ");
                $stmt2->bind_param("ssssi", 
                    $pfimg, $title, $phone, $location,
                    $user_id
                );
            } else {
                // Insert new profile
                $stmt2 = $conn->prepare("
                    INSERT INTO jobseeker_profiles 
                    (user_id,pfimg, title, phone, location)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt2->bind_param("issss", 
                    $user_id, $pfimg, $title, $phone, $location
                );
            }    
            $stmt2->execute();            
        } elseif ($form_type === 'professional-info') {
            // Sanitize inputs
            $skills = filter_var(trim($_POST['skills']), FILTER_SANITIZE_STRING);
            $experience = filter_var(trim($_POST['experience']), FILTER_SANITIZE_STRING);
            $education = filter_var(trim($_POST['education']), FILTER_SANITIZE_STRING);

            // Update jobseeker_profiles table
            // Check if jobseeker profile exists
            $check = $conn->prepare("SELECT user_id FROM jobseeker_profiles WHERE user_id = ?");
            $check->bind_param("i", $user_id);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                // Update existing profile
                $stmt2 = $conn->prepare("
                    UPDATE jobseeker_profiles 
                    SET skills = ?, experience = ?, education = ?
                    WHERE user_id = ?
                ");
                    $stmt2->bind_param("sssi", 
                    $skills, $experience, $education, 
                    $user_id
                );
            } else {
                // Insert new profile
                $stmt2 = $conn->prepare("
                    INSERT INTO jobseeker_profiles 
                    (user_id, skills, experience, education)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt2->bind_param("isss", 
                    $user_id,
                    $skills, $experience, $education
                );
            }        
            $stmt2->execute();        
        }

        $conn->commit();
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["status" => "error", "message" => "Error updating profile: " . $e->getMessage()]);
    } finally {
        if (isset($stmt1)) $stmt1->close();
        if (isset($stmt2)) $stmt2->close();
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }
}
?>