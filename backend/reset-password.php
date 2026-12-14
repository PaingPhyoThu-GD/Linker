<?php
header('Content-Type: application/json');
require_once 'db.php';

try {
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        throw new Exception("Invalid request method");
    }

    $token = isset($_POST['token']) ? trim($_POST['token']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

    // Validate input
    if (empty($token)) {
        throw new Exception("Token is required");
    }
    if (empty($password)) {
        throw new Exception("Password is required");
    }
    if (empty($confirm_password)) {
        throw new Exception("Password confirmation is required");
    }
    if ($password !== $confirm_password) {
        throw new Exception("Passwords do not match");
    }

    // Validate password strength
    if (strlen($password) < 8) {
        throw new Exception("Password must be at least 8 characters long");
    }
    if (!preg_match('/[A-Z]/', $password)) {
        throw new Exception("Password must contain at least one uppercase letter");
    }
    if (!preg_match('/[a-z]/', $password)) {
        throw new Exception("Password must contain at least one lowercase letter");
    }
    if (!preg_match('/[0-9]/', $password)) {
        throw new Exception("Password must contain at least one number");
    }

    // Validate token format
    if (!preg_match('/^[a-f0-9]{64}$/i', $token)) {
        throw new Exception("Invalid token format");
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Get token data and check expiry
        $stmt = $conn->prepare("
            SELECT pr.*, u.email,
            UTC_TIMESTAMP() as server_time_utc,
            expiry as expiry_utc,
            TIMESTAMPDIFF(SECOND, 
                UTC_TIMESTAMP(),
                expiry
            ) as seconds_until_expiry
            FROM password_resets pr
            JOIN users u ON pr.user_id = u.id
            WHERE pr.token = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $tokenData = $result->fetch_assoc();

        if (!$tokenData) {
            throw new Exception("Invalid or expired token");
        }

        // Debug logging
        error_log("Token data found:");
        error_log("User ID: " . $tokenData['user_id']);
        error_log("Token expiry (UTC): " . $tokenData['expiry_utc']);
        error_log("Server time (UTC): " . $tokenData['server_time_utc']);
        error_log("Seconds until expiry: " . $tokenData['seconds_until_expiry']);

        if ($tokenData['seconds_until_expiry'] <= 0) {
            throw new Exception("Token has expired");
        }

        // Hash the new password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Update user's password
        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_stmt->bind_param("si", $hashed_password, $tokenData['user_id']);
        
        if (!$update_stmt->execute()) {
            throw new Exception("Failed to update password");
        }

        // Delete all reset tokens for this user
        $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
        $delete_stmt->bind_param("i", $tokenData['user_id']);
        $delete_stmt->execute();

        // Commit transaction
        $conn->commit();

        // Send success response
        echo json_encode([
            "status" => "success",
            "message" => "Password has been successfully reset"
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        throw $e;
    }

} catch (Exception $e) {
    error_log("Exception in reset-password.php: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage(),
        "debug" => "Exception caught: " . $e->getMessage()
    ]);
}
?> 