<?php
include 'db.php';

try {
    // Check if google_id column exists
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'google_id'");
    
    if ($result->num_rows == 0) {
        // Add google_id column
        $sql = "ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL AFTER role";
        
        if ($conn->query($sql) === TRUE) {
            echo "Added google_id column to users table<br>";
        } else {
            throw new Exception("Error adding google_id column: " . $conn->error);
        }
    } else {
        echo "google_id column already exists<br>";
    }
    
    // Check if profile_picture column exists
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_picture'");
    
    if ($result->num_rows == 0) {
        // Add profile_picture column
        $sql = "ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) NULL AFTER google_id";
        
        if ($conn->query($sql) === TRUE) {
            echo "Added profile_picture column to users table<br>";
        } else {
            throw new Exception("Error adding profile_picture column: " . $conn->error);
        }
    } else {
        echo "profile_picture column already exists<br>";
    }
    
    echo "Users table update completed successfully";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?> 