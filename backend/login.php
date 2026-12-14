<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate form data
    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Email and password are required."]);
        exit();
    }

    // Check if the user exists
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $name, $email_result, $hashed_password, $role);
    $stmt->fetch();

    if ($stmt->num_rows === 0 || !password_verify($password, $hashed_password)) {
        echo json_encode(["status" => "error", "message" => "Invalid email or password."]);
        exit();
    }

    // Set session variables
    $_SESSION['user_id'] = $id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email_result;
    $_SESSION['user_role'] = $role;

    // Redirect based on user role
    if ($role == "employer") {
        echo json_encode(["status" => "success", "redirect" => "employer-profile.html"]);
    } else {
        echo json_encode(["status" => "success", "redirect" => "jobseeker-profile.html"]);
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
