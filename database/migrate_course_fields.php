<?php
// Migration script to add year and semester columns to course_details table
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

try {
    $dbo = new Database();
    
    // Check if columns already exist
    $query = "SHOW COLUMNS FROM course_details LIKE 'year'";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    
    if (!$stmt->fetch()) {
        // Add year column
        $query = "ALTER TABLE course_details ADD COLUMN year INT AFTER credit";
        $stmt = $dbo->conn->prepare($query);
        $stmt->execute();
        echo "Added 'year' column to course_details<br>";
    } else {
        echo "'year' column already exists<br>";
    }
    
    // Check if semester column exists
    $query = "SHOW COLUMNS FROM course_details LIKE 'semester'";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    
    if (!$stmt->fetch()) {
        // Add semester column
        $query = "ALTER TABLE course_details ADD COLUMN semester INT AFTER year";
        $stmt = $dbo->conn->prepare($query);
        $stmt->execute();
        echo "Added 'semester' column to course_details<br>";
    } else {
        echo "'semester' column already exists<br>";
    }
    
    // Update existing courses with default values (1st year, semester 1)
    $query = "UPDATE course_details SET year = 1, semester = 1 WHERE year IS NULL OR semester IS NULL";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    $affected = $stmt->rowCount();
    
    echo "<br>Migration completed successfully!<br>";
    echo "Updated $affected existing courses with default values (1st Year, Semester 1)<br>";
    echo "<br><a href='../admin.php'>Go to Admin Dashboard</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
