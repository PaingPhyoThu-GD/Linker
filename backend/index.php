<?php
header('Content-Type: application/json');
session_start();
include 'db.php';

try {
    $response = [
        'latest_jobs' => [],
        'top_companies' => [],
        'featured_jobs' => []
    ];

    // Get latest jobs
    $query = "SELECT 
                j.*,
                u.name as employer_name,
                ep.logo as company_logo,
                ep.location as company_location,
                ep.industry as company_industry
              FROM jobs j
              LEFT JOIN users u ON j.employer_id = u.id
              LEFT JOIN employer_profiles ep ON j.employer_id = ep.user_id
              ORDER BY j.created_at DESC 
              LIMIT 6";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $response['latest_jobs'] = $result->fetch_all(MYSQLI_ASSOC);

    // Get top companies (employers with most job postings)
    $query = "SELECT 
                u.name as company_name,
                ep.*,
                COUNT(j.id) as job_count,
                GROUP_CONCAT(DISTINCT j.title ORDER BY j.created_at DESC SEPARATOR ', ') as recent_jobs
              FROM users u
              JOIN employer_profiles ep ON u.id = ep.user_id
              LEFT JOIN jobs j ON u.id = j.employer_id
              WHERE u.role = 'employer'
              GROUP BY u.id
              ORDER BY job_count DESC
              LIMIT 4";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $response['top_companies'] = $result->fetch_all(MYSQLI_ASSOC);

    // Get featured jobs (most recent jobs with higher salaries)
    $query = "SELECT 
                j.*,
                u.name as employer_name,
                ep.logo as company_logo,
                ep.location as company_location,
                ep.industry as company_industry
              FROM jobs j
              LEFT JOIN users u ON j.employer_id = u.id
              LEFT JOIN employer_profiles ep ON j.employer_id = ep.user_id
              WHERE j.deadline >= CURDATE()
              ORDER BY j.salary DESC, j.created_at DESC
              LIMIT 3";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $response['featured_jobs'] = $result->fetch_all(MYSQLI_ASSOC);

    // Add user role information
    $response['user'] = [
        'is_logged_in' => isset($_SESSION['role']),
        'role' => $_SESSION['role'] ?? 'guest'
    ];

    // Process the job data to ensure proper formatting
    foreach (['latest_jobs', 'featured_jobs'] as $jobType) {
        foreach ($response[$jobType] as &$job) {
            // Ensure salary is numeric
            $job['salary'] = is_numeric($job['salary']) ? (float)$job['salary'] : null;
            
            // Format dates
            $job['created_at'] = date('c', strtotime($job['created_at']));
            if (isset($job['deadline'])) {
                $job['deadline'] = date('c', strtotime($job['deadline']));
            }
            
            // Set company name from employer_name if not set
            if (empty($job['company'])) {
                $job['company'] = $job['employer_name'];
            }
            
            // Clean up description
            $job['description'] = strip_tags($job['description']);

            // Format skills as array
            if (isset($job['skills'])) {
                $job['skills'] = array_map('trim', explode(',', $job['skills']));
            }

            // Ensure all required fields exist
            $job['type'] = $job['type'] ?: 'Full Time';
            $job['location'] = $job['location'] ?: $job['company_location'] ?: 'Location not specified';
            $job['company_logo'] = $job['company_logo'] ?: '../assets/img/company-placeholder.png';
        }
        unset($job);
    }

    // Process company data
    foreach ($response['top_companies'] as &$company) {
        // Ensure logo exists
        $company['logo_url'] = $company['logo'] ?: '../assets/img/company-placeholder.png';
        unset($company['logo']); // Remove the original logo field
        
        // Format company name
        $company['name'] = $company['company_name'];
        unset($company['company_name']);
        
        // Limit recent jobs list
        if (isset($company['recent_jobs'])) {
            $jobs = explode(', ', $company['recent_jobs']);
            $company['recent_jobs'] = implode(', ', array_slice($jobs, 0, 3));
        }
        
        // Format job count
        $company['job_count'] = (int)($company['job_count'] ?? 0);
        
        // Add company size if available
        if (isset($company['company_size'])) {
            $company['size'] = $company['company_size'];
            unset($company['company_size']);
        }
    }
    unset($company);

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'status' => 'error'
    ]);
}
?> 