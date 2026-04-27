<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

header('Content-Type: application/json');

try {
    $dbo = new Database();
    
    // Get all faculty members
    $query = "SELECT id, name FROM faculty_details ORDER BY name";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    $faculty = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all courses
    $query = "SELECT id, code, title, credit FROM course_details ORDER BY code";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all sessions
    $query = "SELECT id, year, term FROM session_details ORDER BY year DESC, term";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'faculty' => $faculty,
        'courses' => $courses,
        'sessions' => $sessions
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error: ' . $e->getMessage()
    ]);
}
?>
