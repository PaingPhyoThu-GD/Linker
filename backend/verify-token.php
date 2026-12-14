<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get token from request
    $token = isset($_POST['token']) ? trim($_POST['token']) : '';
    
    if (empty($token)) {
        echo json_encode(["status" => "invalid", "message" => "Token is required."]);
        exit();
    }
    
    // Check if token exists and is not expired
    $stmt = $conn->prepare("SELECT pr.id, pr.user_id, pr.expiry, u.email 
                           FROM password_resets pr 
                           JOIN users u ON pr.user_id = u.id 
                           WHERE pr.token = ? AND pr.expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows === 0) {
        echo json_encode(["status" => "invalid", "message" => "Invalid or expired token."]);
    } else {
        $stmt->bind_result($reset_id, $user_id, $expiry, $email);
        $stmt->fetch();
        echo json_encode([
            "status" => "valid", 
            "message" => "Token is valid.",
            "user_id" => $user_id,
            "email" => $email
        ]);
    }
    
    $stmt->close();
    $conn->close();
}
?> 