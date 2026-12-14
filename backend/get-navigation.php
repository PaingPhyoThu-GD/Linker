<?php
session_start();
header('Content-Type: application/json');

$navigation = [
    'type' => 'normal'  // default navigation type
];

// Check for user_role first (new format)
if(isset($_SESSION['user_role'])) {
    if($_SESSION['user_role'] == 'job_seeker') {
        $navigation['type'] = 'job_seeker';
    } elseif($_SESSION['user_role'] == 'employer') {
        $navigation['type'] = 'employer';
    } elseif($_SESSION['user_role'] == 'admin') {
        $navigation['type'] = 'admin';
    }
}
/*
// Fallback to old format if user_role is not set but role is
else if(isset($_SESSION['role'])) {
    if($_SESSION['role'] == 'job_seeker') {
        $navigation['type'] = 'job_seeker';
    } elseif($_SESSION['role'] == 'employer') {
        $navigation['type'] = 'employer';
    } elseif($_SESSION['role'] == 'admin') {
        $navigation['type'] = 'admin';
    }
}
*/
echo json_encode($navigation);
?> 