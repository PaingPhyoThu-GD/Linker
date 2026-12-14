<?php
/**
 * Send an email using PHP's built-in mail() function
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $message Email body (HTML)
 * @param string $from_name Sender name
 * @param string $from_email Sender email
 * @return array Status and message
 */
function sendSimpleEmail($to, $subject, $html_message, $from_name = 'Linker', $from_email = 'noreply@linker.com') {
    // Set content-type header for sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$from_name} <{$from_email}>" . "\r\n";
    $headers .= "Reply-To: {$from_email}" . "\r\n";
    
    // Send email
    $mail_sent = mail($to, $subject, $html_message, $headers);
    
    if ($mail_sent) {
        return [
            'success' => true,
            'message' => 'Email has been sent successfully'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Failed to send email. Check your server\'s mail configuration.'
        ];
    }
}
?> 