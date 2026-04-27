<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Get POST data
$code = isset($_POST['code']) ? trim($_POST['code']) : '';
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$credit = isset($_POST['credit']) ? trim($_POST['credit']) : '';
$session_id = isset($_POST['session_id']) ? trim($_POST['session_id']) : '';

// Validate inputs
if (empty($code) || empty($title) || empty($credit) || empty($session_id)) {
    echo json_encode(['success' => false, 'error' => 'All fields are required']);
    exit;
}

// Validate code length
if (strlen($code) < 3 || strlen($code) > 20) {
    echo json_encode(['success' => false, 'error' => 'Course code must be between 3 and 20 characters']);
    exit;
}

// Validate title length
if (strlen($title) < 5) {
    echo json_encode(['success' => false, 'error' => 'Course title must be at least 5 characters']);
    exit;
}

// Validate credit is a number
if (!is_numeric($credit)) {
    echo json_encode(['success' => false, 'error' => 'Credits must be a valid number']);
    exit;
}

$credit = intval($credit);

// Validate credit range
if ($credit < 1 || $credit > 10) {
    echo json_encode(['success' => false, 'error' => 'Credits must be between 1 and 10']);
    exit;
}

try {
    $dbo = new Database();
    
    // Check if course code already exists
    // Note: If you want to allow same code for different sessions, you should check for code + session_id combination
    // For now, keeping unique code constraint as per schema
    $query = "SELECT id FROM course_details WHERE code = :code";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':code' => $code]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Course code already exists. Please choose a different code.']);
        exit;
    }
    
    // Insert new course
    $query = "INSERT INTO course_details (code, title, credit, session_id) 
              VALUES (:code, :title, :credit, :session_id)";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([
        ':code' => $code,
        ':title' => $title,
        ':credit' => $credit,
        ':session_id' => $session_id
    ]);
    
    $newCourseId = $dbo->conn->lastInsertId();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Course added successfully',
        'course_id' => $newCourseId
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error: ' . $e->getMessage()]);
}
?>
