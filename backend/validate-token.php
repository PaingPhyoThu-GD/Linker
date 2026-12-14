<?php
header('Content-Type: application/json');
require_once 'db.php';

// Set timezone to match your server
date_default_timezone_set('Asia/Bangkok');

try {
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        throw new Exception("Invalid request method");
    }

    $token = isset($_POST['token']) ? trim($_POST['token']) : '';
    
    if (empty($token)) {
        throw new Exception("Token is required");
    }

    // Debug: Log the received token and current time
    error_log("Received token: " . $token);
    error_log("Token length: " . strlen($token));
    error_log("Token format check: " . (preg_match('/^[a-f0-9]{64}$/i', $token) ? "Valid" : "Invalid"));

    // Get server's MySQL time
    $time_query = $conn->query("SELECT NOW() as current_server_time");
    $mysql_time = $time_query->fetch_assoc()['current_server_time'];
    error_log("MySQL server time: " . $mysql_time);

    // Validate token format (should be 64 characters hexadecimal)
    if (!preg_match('/^[a-f0-9]{64}$/i', $token)) {
        error_log("Token format validation failed. Expected 64 hex characters, got " . strlen($token));
        echo json_encode([
            "valid" => false,
            "message" => "Invalid token format",
            "debug" => "Token format validation failed"
        ]);
        exit;
    }

    // Get token data and compare with MySQL time directly
    $stmt = $conn->prepare("
        SELECT pr.*,
        UTC_TIMESTAMP() as server_time_utc,
        expiry as expiry_utc,
        TIMESTAMPDIFF(SECOND, 
            UTC_TIMESTAMP(),
            expiry
        ) as seconds_until_expiry
        FROM password_resets pr
        WHERE pr.token = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $tokenData = $result->fetch_assoc();

    if (!$tokenData) {
        error_log("Token not found in database");
        echo json_encode([
            "valid" => false,
            "message" => "Token not found",
            "debug" => "Token does not exist in database"
        ]);
        exit;
    }

    // Debug: Log all timing information
    error_log("Token found in database:");
    error_log("Token ID: " . $tokenData['id']);
    error_log("User ID: " . $tokenData['user_id']);
    error_log("Token expiry (UTC): " . $tokenData['expiry_utc']);
    error_log("Server time (UTC): " . $tokenData['server_time_utc']);
    error_log("Seconds until expiry: " . $tokenData['seconds_until_expiry']);

    if ($tokenData['seconds_until_expiry'] <= 0) {
        error_log("Token has expired (MySQL time comparison)");
        echo json_encode([
            "valid" => false,
            "message" => "Token has expired",
            "debug" => [
                "server_time_utc" => $tokenData['server_time_utc'],
                "expiry_time_utc" => $tokenData['expiry_utc'],
                "seconds_until_expiry" => $tokenData['seconds_until_expiry']
            ]
        ]);
        exit;
    }

    // If we get here, token is valid
    echo json_encode([
        "valid" => true,
        "message" => "Token is valid",
        "debug" => [
            "token_id" => $tokenData['id'],
            "user_id" => $tokenData['user_id'],
            "expiry" => $tokenData['expiry_utc'],
            "server_time" => $tokenData['server_time_utc'],
            "seconds_until_expiry" => $tokenData['seconds_until_expiry']
        ]
    ]);

} catch (Exception $e) {
    error_log("Exception in validate-token.php: " . $e->getMessage());
    echo json_encode([
        "valid" => false,
        "message" => $e->getMessage(),
        "debug" => "Exception caught: " . $e->getMessage()
    ]);
}
?> 