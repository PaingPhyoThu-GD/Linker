<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once '../backend/db.php';



if (!isset($_GET['employer_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Employer ID parameter is required']);
    exit;
}

$employer_id = filter_var($_GET['employer_id'], FILTER_VALIDATE_INT);

try {
    $stmt = $conn->prepare("
        SELECT * 
        from employer_profiles 
        where user_id = ?

    ");

    $stmt->bind_param("i", $employer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($employer = $result->fetch_assoc()) {
        echo json_encode([
            "status" => "success",
            "employer" => $employer
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Profile not found"
        ]);
    }
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>