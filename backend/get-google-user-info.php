<?php
session_start();

if (isset($_SESSION['google_signup'])) {
    echo json_encode([
        'status' => 'success',
        'name' => $_SESSION['google_signup']['name'],
        'email' => $_SESSION['google_signup']['email'],
        'picture' => $_SESSION['google_signup']['picture']
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'No Google sign-up session found'
    ]);
}
?> 