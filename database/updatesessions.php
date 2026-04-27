<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
$dbo=new Database();

// Clear existing sessions to avoid confusion
$c = "DELETE FROM session_details";
$s = $dbo->conn->prepare($c);
try {
    $s->execute();
    echo "Old sessions cleared.<br>";
} catch (PDOException $e) {
    echo "Error clearing sessions: " . $e->getMessage() . "<br>";
}

// Insert new sessions
$c = "INSERT INTO session_details (year, term) VALUES 
(2025, 'EVEN SEMESTER'),
(2025, 'ODD SEMESTER'),
(2026, 'EVEN SEMESTER'),
(2026, 'ODD SEMESTER')";

$s = $dbo->conn->prepare($c);
try {
    $s->execute();
    echo "New sessions for 2025 and 2026 (ODD/EVEN) inserted successfully.<br>";
} catch (PDOException $e) {
    echo "Error inserting sessions: " . $e->getMessage() . "<br>";
}
?>
