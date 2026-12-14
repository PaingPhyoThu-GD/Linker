<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once '../backend/db.php';

if (!isset($_GET['job_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Job ID parameter is required']);
    exit;
}

$job_id = filter_var($_GET['job_id'], FILTER_VALIDATE_INT);
try{
// Verify employer ownership
$stmt = $conn->prepare("
    SELECT j.* 
    FROM jobs j
    WHERE j.id = ? 
");

$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    throw new Exception("Job not found or unauthorized access");
}

$job = $result->fetch_assoc();

echo json_encode([
    'status' => 'success',
    'job' => $job
]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>