<?php
include 'db.php';

try {
    // Check if bookmarks table exists
    $result = $conn->query("SHOW TABLES LIKE 'bookmarks'");
    
    if ($result->num_rows == 0) {
        // Create bookmarks table
        $sql = "CREATE TABLE bookmarks (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            user_id INT(11) NOT NULL,
            job_id INT(11) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_bookmark (user_id, job_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
        )";
        
        if ($conn->query($sql) === TRUE) {
            echo "Bookmarks table created successfully";
        } else {
            throw new Exception("Error creating bookmarks table: " . $conn->error);
        }
    } else {
        echo "Bookmarks table already exists";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?> 