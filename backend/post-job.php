<?php
// Set headers to prevent HTML errors from being displayed
header('Content-Type: application/json');
error_reporting(0); // Disable error reporting to prevent HTML errors

session_start();
include '../backend/db.php';

// Check authentication with detailed error messages
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error", 
        "message" => "Please log in to post a job",
        "debug" => "No user_id in session"
    ]);
    exit();
}

if (!isset($_SESSION['user_role'])) {
    echo json_encode([
        "status" => "error", 
        "message" => "Invalid user role",
        "debug" => "No user_role in session"
    ]);
    exit();
}

if ($_SESSION['user_role'] !== 'employer') {
    echo json_encode([
        "status" => "error", 
        "message" => "Only employers can post jobs",
        "debug" => "User role is: " . $_SESSION['user_role']
    ]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Validate required fields
        $required = ['title', 'company', 'description', 'type', 'experience_level', 'region'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Missing required field: $field");
            }
        }

        // Process location
        $region = $_POST['region'];
        $state = $_POST['state'] ?? null;
        $location = $state ? "$region, $state" : $region;

        // Process job type and time range
        $type = $_POST['type'];
        $time_range = $_POST['time-range'] ?? null;
        $type_com = (!empty($time_range)) ? "$type, $time_range" : $type;
        
        // Prepare job data
        $job_data = [
            'employer_id' => $_SESSION['user_id'],
            'title' => filter_var($_POST['title'], FILTER_SANITIZE_STRING),
            'company' => filter_var($_POST['company'], FILTER_SANITIZE_STRING),
            'description' => filter_var($_POST['description'], FILTER_SANITIZE_STRING),
            'type' => $type_com,
            'experience_level' => $_POST['experience_level'],
            'location' => $location,
            'skills' => $_POST['skills'] ?? null,
            'salary' => !empty($_POST['salary']) ? (float)$_POST['salary'] : null,
            'deadline' => !empty($_POST['deadline']) ? $_POST['deadline'] : null
        ];

        // Handle edit mode
        $is_edit = !empty($_POST['job_id']);
        if ($is_edit) {
            $job_id = (int)$_POST['job_id'];
            // Verify ownership
            $stmt = $conn->prepare("SELECT employer_id FROM jobs WHERE id = ?");
            if (!$stmt) {
                throw new Exception("Database prepare error: " . $conn->error);
            }
            $stmt->bind_param("i", $job_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows === 0 || $result->fetch_assoc()['employer_id'] != $job_data['employer_id']) {
                throw new Exception("Unauthorized to edit this job");
            }
            $stmt->close();
        }

        // Build SQL query
        $columns = array_keys($job_data);
        $placeholders = array_fill(0, count($columns), '?');
        $types = 'i' . str_repeat('s', count($columns) - 1); // employer_id (i) + others (s)

        if ($is_edit) {
            $set_clause = implode(' = ?, ', $columns) . ' = ?';
            $sql = "UPDATE jobs SET $set_clause WHERE id = ?";
            $types .= 'i'; // Add 'i' for job_id
            $job_data['id'] = $job_id;
        } else {
            $sql = "INSERT INTO jobs (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        }

        // Execute query
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Database prepare error: " . $conn->error);
        }
        $values = array_values($job_data);
        $stmt->bind_param($types, ...$values);
        
        if (!$stmt->execute()) {
            throw new Exception("Database error: " . $stmt->error);
        }

        echo json_encode([
            "status" => "success",
            "job_id" => $is_edit ? $job_id : $stmt->insert_id
        ]);

    } catch (Exception $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode([
            "status" => "error", 
            "message" => $e->getMessage()
        ]);
    } finally {
        if (isset($stmt)) $stmt->close();
        if (isset($conn)) $conn->close();
    }
} else {
    http_response_code(405);
    echo json_encode([
        "status" => "error", 
        "message" => "Invalid request method"
    ]);
}
?>