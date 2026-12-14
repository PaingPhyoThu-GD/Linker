<?php
session_start();
include 'db.php';

// Add debugging
error_log("Complete Google Signup called. Method: " . $_SERVER['REQUEST_METHOD']);

// Check if the users table has the required columns
try {
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'google_id'");
    if ($result->num_rows == 0) {
        throw new Exception('The users table is missing the google_id column. Please run the update-users-table.php script first.');
    }
    
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_picture'");
    if ($result->num_rows == 0) {
        throw new Exception('The users table is missing the profile_picture column. Please run the update-users-table.php script first.');
    }
} catch (Exception $e) {
    error_log("Database structure error: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}

// Check if we have Google sign-up data in the session
if (!isset($_SESSION['google_signup'])) {
    error_log("No Google sign-up session found");
    echo json_encode(['status' => 'error', 'message' => 'No Google sign-up session found']);
    exit;
}

// Get the role from the request
$data = json_decode(file_get_contents('php://input'), true);
$role = $data['role'] ?? null;

error_log("Role from request: " . ($role ? $role : "Not provided"));

if (!$role) {
    error_log("Role is required");
    echo json_encode(['status' => 'error', 'message' => 'Role is required']);
    exit;
}

try {
    // Extract user data from session
    $google_id = $_SESSION['google_signup']['google_id'];
    $name = $_SESSION['google_signup']['name'];
    $email = $_SESSION['google_signup']['email'];
    $picture = $_SESSION['google_signup']['picture'];
    
    error_log("Processing signup for: $email, Role: $role");
    
    // Generate a random password (user will never use this as they'll login with Google)
    $random_password = bin2hex(random_bytes(16));
    $hashed_password = password_hash($random_password, PASSWORD_DEFAULT);
    
    // Insert new user into the database
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, google_id, profile_picture) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $hashed_password, $role, $google_id, $picture);
    
    if ($stmt->execute()) {
        // Set session variables
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = $role;
        
        // Clear the Google sign-up session data
        unset($_SESSION['google_signup']);
        
        // Determine redirect URL based on role
        $redirect_url = ($role === 'job_seeker') ? '../public/job-seeker-dashboard.html' : '../public/employer-dashboard.html';
        
        error_log("User created successfully. Redirecting to: $redirect_url");
        echo json_encode(['status' => 'success', 'redirect' => $redirect_url]);
    } else {
        throw new Exception("Error creating user: " . $stmt->error);
    }
    
    $stmt->close();
} catch (Exception $e) {
    $error_message = $e->getMessage();
    error_log("Error in complete Google signup: " . $error_message);
    
    echo json_encode(['status' => 'error', 'message' => $error_message]);
}
?> 