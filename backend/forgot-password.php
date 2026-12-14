<?php
if (session_status() === PHP_SESSION_NONE) {
session_start();
}

header('Content-Type: application/json');
require_once 'db.php';

// Function to generate a random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length)); // This will generate a 64-character hex string
}

// Function to validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to check if email exists in database
function emailExists($conn, $email) {
    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Function to check rate limiting
function checkRateLimit($conn, $ip_address) {
    // Clean up old entries (older than 1 hour)
    $stmt = $conn->prepare("DELETE FROM password_resets WHERE created_at < NOW() - INTERVAL 1 HOUR");
    $stmt->execute();
    
    // Count recent attempts from this IP
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM password_resets WHERE ip_address = ? AND created_at > NOW() - INTERVAL 1 HOUR");
    $stmt->bind_param("s", $ip_address);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['count'];
    
    return $count < 3; // Allow up to 3 attempts per hour
}

// Function to send reset email
function sendResetEmail($email, $name, $token) {
    // Get the current domain and protocol
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
    $domain = $_SERVER['HTTP_HOST'];
    $resetLink = $protocol . $domain . "/aaa/linker_v01.9.2(recover)/public/reset-password.html?token=" . urlencode($token);
    
    // Debug: Log the reset link
    error_log("Reset link generated: " . $resetLink);
    
    $subject = "Password Reset Request";
    $message = "
    <html>
    <head>
        <title>Password Reset Request</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; background-color: #f4f4f4; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            .button { 
                display: inline-block;
                padding: 12px 24px;
                background-color: #007bff;
                color: white !important;
                text-decoration: none;
                border-radius: 5px;
                margin: 20px 0;
                font-weight: bold;
                text-align: center;
            }
            .button:hover {
                background-color: #0056b3;
            }
            .header { text-align: center; margin-bottom: 30px; }
            .footer { font-size: 12px; color: #666; margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 20px; }
            .warning { color: #dc3545; margin: 15px 0; }
            .link { word-break: break-all; color: #007bff; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Password Reset Request</h2>
            </div>
            <p>Hello " . htmlspecialchars($name) . ",</p>
            <p>We received a request to reset your password. If you didn't make this request, please ignore this email or contact support if you have concerns.</p>
            <p>To reset your password, click the button below:</p>
            <p style='text-align: center;'><a href='" . $resetLink . "' class='button'>Reset Password</a></p>
            <p>Or copy and paste this URL into your browser:</p>
            <p class='link'>" . $resetLink . "</p>
            <p class='warning'>This link will expire in 1 hour for security reasons.</p>
            <div class='footer'>
                <p>Best regards,<br>Your Job Portal Team</p>
                <small>If you did not request this password reset, please disregard this email.</small>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: Job Portal <noreply@jobportal.com>' . "\r\n";
    
    // Debug: Log email details
    error_log("Attempting to send email to: " . $email);
    error_log("Email subject: " . $subject);
    error_log("Email headers: " . $headers);
    
    // Try to send the email
    $mail_sent = mail($email, $subject, $message, $headers);
    
    // Debug: Log the result
    error_log("Mail send result: " . ($mail_sent ? "Success" : "Failed"));
    
    if (!$mail_sent) {
        error_log("PHP mail() function failed. Check your server's mail configuration.");
    }
    
    return $mail_sent;
}

try {
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        throw new Exception("Invalid request method");
    }

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $ip_address = $_SERVER['REMOTE_ADDR'];

    // Validate email format
    if (!isValidEmail($email)) {
        throw new Exception("Please enter a valid email address");
    }

    // Check rate limiting
    if (!checkRateLimit($conn, $ip_address)) {
        throw new Exception("Too many reset attempts. Please try again later");
    }

    // Check if email exists and get user details
    $user = emailExists($conn, $email);
    if (!$user) {
        // For security, don't reveal if email exists
        echo json_encode([
            "status" => "success",
            "message" => "If your email is registered, you will receive a password reset link shortly."
        ]);
        exit;
    }

    // Generate token and expiry time
    $token = generateToken();
    error_log("Generated token: " . $token);
    error_log("Token length: " . strlen($token));
    
    // Store expiry time in UTC
    $expiry = gmdate('Y-m-d H:i:s', strtotime('+1 hour'));
    
    // Delete any existing reset tokens for this user
    $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
    $delete_stmt->bind_param("i", $user['id']);
    $delete_stmt->execute();
    
    // Insert new reset token
    $insert_stmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expiry, ip_address) VALUES (?, ?, ?, ?)");
    $insert_stmt->bind_param("isss", $user['id'], $token, $expiry, $ip_address);
    
    if (!$insert_stmt->execute()) {
        error_log("Failed to insert token: " . $insert_stmt->error);
        throw new Exception("Failed to generate reset token");
    }

    error_log("Token successfully stored in database");

    // Send reset email
    if (sendResetEmail($email, $user['name'], $token)) {
        echo json_encode([
            "status" => "success",
            "message" => "Password reset instructions have been sent to your email."
        ]);
    } else {
        throw new Exception("Failed to send reset email. Please try again later.");
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?> 