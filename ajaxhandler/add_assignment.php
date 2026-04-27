<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Get POST data
$faculty_id = isset($_POST['faculty_id']) ? trim($_POST['faculty_id']) : '';
$course_id = isset($_POST['course_id']) ? trim($_POST['course_id']) : '';
$session_id = isset($_POST['session_id']) ? trim($_POST['session_id']) : '';

// Validate inputs
if (empty($faculty_id) || empty($course_id) || empty($session_id)) {
    echo json_encode(['success' => false, 'error' => 'All fields are required']);
    exit;
}

try {
    $dbo = new Database();
    
    // Check if faculty exists
    $query = "SELECT id FROM faculty_details WHERE id = :fid";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':fid' => $faculty_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Invalid faculty selected']);
        exit;
    }
    
    // Check if course exists
    $query = "SELECT id FROM course_details WHERE id = :cid";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':cid' => $course_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Invalid course selected']);
        exit;
    }
    
    // Check if session exists
    $query = "SELECT id FROM session_details WHERE id = :sid";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':sid' => $session_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Invalid session selected']);
        exit;
    }
    
    // Check if assignment already exists
    $query = "SELECT * FROM course_allotment 
              WHERE faculty_id = :fid AND course_id = :cid AND session_id = :sid";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':fid' => $faculty_id, ':cid' => $course_id, ':sid' => $session_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'This assignment already exists']);
        exit;
    }
    
    // Insert new assignment
    $query = "INSERT INTO course_allotment (faculty_id, course_id, session_id) 
              VALUES (:fid, :cid, :sid)";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':fid' => $faculty_id, ':cid' => $course_id, ':sid' => $session_id]);
    
    echo json_encode(['success' => true, 'message' => 'Assignment created successfully']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error: ' . $e->getMessage()]);
}
?>
