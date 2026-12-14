<?php
session_start();
include 'db.php';

if (!isset($_SESSION['employer_id'])) {
    exit("Unauthorized");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $application_id = $_POST["application_id"];
    $shortlisted = $_POST["shortlisted"] == "true" ? 1 : 0;

    $stmt = $conn->prepare("UPDATE applications SET shortlisted = ? WHERE id = ?");
    $stmt->bind_param("ii", $shortlisted, $application_id);
    
    if ($stmt->execute()) {
        echo "Application updated!";
    } else {
        echo "Error updating application.";
    }

    $stmt->close();
}

$conn->close();
?>
