<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

try {
    $dbo = new Database();
    
    // Check if session_id column already exists
    $query = "SHOW COLUMNS FROM course_details LIKE 'session_id'";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    
    if (!$stmt->fetch()) {
        // Add session_id column
        $query = "ALTER TABLE course_details ADD COLUMN session_id INT";
        $stmt = $dbo->conn->prepare($query);
        $stmt->execute();
        echo "Added 'session_id' column to course_details<br>";
    } else {
        echo "'session_id' column already exists<br>";
    }
    
    echo "Migration completed successfully!";
    
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>
