<?php
session_start();
include 'db.php';

// Add debugging
error_log("Google Sign-In handler called. Method: " . $_SERVER['REQUEST_METHOD']);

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

// Get the credential from the request
$data = json_decode(file_get_contents('php://input'), true);
$credential = $data['credential'] ?? null;

error_log("Credential from JSON: " . ($credential ? "Present" : "Not present"));

if (!$credential) {
    error_log("No credential provided");
    echo json_encode(['status' => 'error', 'message' => 'No credential provided']);
    exit;
}

try {
    error_log("Processing credential");
    // Decode the JWT token
    $jwt_parts = explode('.', $credential);
    if (count($jwt_parts) !== 3) {
        throw new Exception('Invalid JWT token format');
    }
    
    // Decode the payload (second part of the JWT)
    $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $jwt_parts[1])), true);
    
    if (!$payload) {
        throw new Exception('Invalid JWT payload');
    }
    
    error_log("JWT payload decoded successfully");
    
    // Extract user information
    $google_id = $payload['sub'] ?? null;
    $email = $payload['email'] ?? null;
    $name = $payload['name'] ?? null;
    $picture = $payload['picture'] ?? null;
    
    error_log("User info - Email: $email, Name: $name");
    
    if (!$google_id || !$email || !$name) {
        throw new Exception('Missing required user information');
    }
    
    // Check if user already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR google_id = ?");
    $stmt->bind_param("ss", $email, $google_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        error_log("User exists in database");
        // User exists, update their Google ID if needed
        $user = $result->fetch_assoc();
        
        if (empty($user['google_id'])) {
            $update_stmt = $conn->prepare("UPDATE users SET google_id = ?, profile_picture = ? WHERE id = ?");
            $update_stmt->bind_param("ssi", $google_id, $picture, $user['id']);
            $update_stmt->execute();
            $update_stmt->close();
        }
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        error_log("Session set - User ID: {$_SESSION['user_id']}, Role: {$_SESSION['user_role']}");
        
        // Determine redirect URL based on role
        $redirect_url = ($user['role'] === 'job_seeker') ? '../public/job-seeker-dashboard.html' : '../public/employer-dashboard.html';
        
        error_log("Returning success JSON with redirect to: $redirect_url");
        echo json_encode(['status' => 'success', 'redirect' => $redirect_url]);
    } else {
        error_log("New user - storing in session and redirecting to role selection");
        // New user, ask for role selection
        $_SESSION['google_signup'] = [
            'google_id' => $google_id,
            'email' => $email,
            'name' => $name,
            'picture' => $picture
        ];
        
        error_log("Returning role_needed JSON with redirect to role selection");
        echo json_encode(['status' => 'role_needed', 'redirect' => '../public/google-role-selection.html']);
    }
    
    $stmt->close();
} catch (Exception $e) {
    $error_message = $e->getMessage();
    error_log("Error in Google Sign-In: " . $error_message);
    
    echo json_encode(['status' => 'error', 'message' => $error_message]);
}
?> 