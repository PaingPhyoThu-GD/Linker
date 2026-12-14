<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once 'db.php';
session_start();

if (!isset($_GET['job_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Job ID parameter is required']);
    exit;
}

$job_id = filter_var($_GET['job_id'], FILTER_VALIDATE_INT);

try {
    // Get job details with employer information
    $query = "SELECT j.*, 
              u.name as employer_name,
              ep.company_size,
              ep.industry,
              ep.about as company_description
              FROM jobs j
              JOIN users u ON j.employer_id = u.id
              LEFT JOIN employer_profiles ep ON u.id = ep.user_id
              WHERE j.id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Job not found");
    }

    $job = $result->fetch_assoc();

    // Format the response
    $response = [
        'status' => 'success',
        'job' => [
            'employer_id' => $job['employer_id'],
            'id' => $job['id'],
            'title' => $job['title'],
            'company' => $job['company'],
            'description' => $job['description'],
            'location' => $job['location'],
            'salary' => $job['salary'],
            'type' => $job['type'],
            'experience_level' => $job['experience_level'],
            'skills' => $job['skills'],
            'deadline' => $job['deadline'],
            'employer_name' => $job['employer_name'],
            'company_size' => $job['company_size'],
            'industry' => $job['industry'],
            'company_description' => $job['company_description']
        ]
    ];

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'error' => $e->getMessage()
    ]);
}
?> 