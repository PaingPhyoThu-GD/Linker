<?php
include 'db.php';

try {
    // Check if the password_resets table exists
    $result = $conn->query("SHOW TABLES LIKE 'password_resets'");
    
    if ($result->num_rows == 0) {
        // First, check the structure of the users table to get the correct data type
        $userTableResult = $conn->query("SHOW COLUMNS FROM users WHERE Field = 'id'");
        $userIdColumn = $userTableResult->fetch_assoc();
        $userIdType = $userIdColumn ? $userIdColumn['Type'] : 'INT(11)';
        
        // Create the password_resets table without foreign key first
        $sql = "CREATE TABLE password_resets (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            user_id $userIdType NOT NULL,
            token VARCHAR(255) NOT NULL,
            expiry DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if ($conn->query($sql) === TRUE) {
            echo "Table 'password_resets' created successfully.<br>";
            
            // Now try to add the foreign key
            $alterSql = "ALTER TABLE password_resets
                         ADD CONSTRAINT fk_password_resets_user
                         FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE";
            
            if ($conn->query($alterSql) === TRUE) {
                echo "Foreign key constraint added successfully.<br>";
            } else {
                echo "Warning: Table created but foreign key constraint could not be added: " . $conn->error . "<br>";
                echo "The password reset functionality will still work, but without referential integrity.<br>";
            }
        } else {
            echo "Error creating table: " . $conn->error . "<br>";
        }
    } else {
        echo "Table 'password_resets' already exists.<br>";
    }
    
    echo "Database update completed successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

$conn->close();
?> 