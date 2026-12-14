<?php
// This file provides a function to send emails using PHPMailer
// For manual installation (without Composer):
// 1. Download PHPMailer from https://github.com/PHPMailer/PHPMailer/releases
// 2. Extract to a folder called 'phpmailer' in your project root

/**
 * Send an email using PHPMailer
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $message Email body (HTML)
 * @param string $from_name Sender name
 * @param string $from_email Sender email
 * @return array Status and message
 */
function sendEmail($to, $subject, $message, $from_name = 'Linker', $from_email = 'noreply@linker.com') {
    // Check if PHPMailer is installed manually
    $phpmailer_path = __DIR__ . '/../phpmailer/src/PHPMailer.php';
    $exception_path = __DIR__ . '/../phpmailer/src/Exception.php';
    $smtp_path = __DIR__ . '/../phpmailer/src/SMTP.php';
    
    if (!file_exists($phpmailer_path) || !file_exists($exception_path) || !file_exists($smtp_path)) {
        // Fallback to PHP mail() function
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$from_name} <{$from_email}>" . "\r\n";
        $headers .= "Reply-To: {$from_email}" . "\r\n";
        
        $mail_sent = mail($to, $subject, $message, $headers);
        
        if ($mail_sent) {
            return [
                'success' => true,
                'message' => 'Email sent successfully using PHP mail() function'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'PHPMailer not found and PHP mail() function failed'
            ];
        }
    }
    
    // Include PHPMailer files
    require_once $exception_path;
    require_once $phpmailer_path;
    require_once $smtp_path;
    
    // Import PHPMailer classes
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        // $mail->SMTPDebug = 2;                      // Enable verbose debug output
        $mail->isSMTP();                              // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';         // SMTP server address (using Gmail as example)
        $mail->SMTPAuth   = true;                     // Enable SMTP authentication
        $mail->Username   = 'your_email@gmail.com';   // SMTP username
        $mail->Password   = 'your_app_password';      // SMTP password (use App Password for Gmail)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port       = 587;                      // TCP port to connect to
        
        // Recipients
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($to);                       // Add a recipient
        $mail->addReplyTo($from_email, $from_name);
        
        // Content
        $mail->isHTML(true);                          // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags(str_replace(['<br>', '</p>'], ["\n", "\n\n"], $message));
        
        $mail->send();
        return [
            'success' => true,
            'message' => 'Email has been sent successfully'
        ];
    } catch (Exception $e) {
        // Try fallback to PHP mail() function
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$from_name} <{$from_email}>" . "\r\n";
        $headers .= "Reply-To: {$from_email}" . "\r\n";
        
        $mail_sent = mail($to, $subject, $message, $headers);
        
        if ($mail_sent) {
            return [
                'success' => true,
                'message' => 'Email sent successfully using PHP mail() function (PHPMailer failed: ' . $mail->ErrorInfo . ')'
            ];
        } else {
            return [
                'success' => false,
                'message' => "Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}, PHP mail() also failed."
            ];
        }
    }
}
?> 