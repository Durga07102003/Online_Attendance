<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Get POST data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validate inputs
if (empty($name) || empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'error' => 'All fields are required']);
    exit;
}

// Validate name length
if (strlen($name) < 3) {
    echo json_encode(['success' => false, 'error' => 'Name must be at least 3 characters']);
    exit;
}

// Validate username length and format
if (strlen($username) < 3) {
    echo json_encode(['success' => false, 'error' => 'Username must be at least 3 characters']);
    exit;
}

if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    echo json_encode(['success' => false, 'error' => 'Username can only contain letters, numbers, and underscores']);
    exit;
}

// Validate password length
if (strlen($password) < 3) {
    echo json_encode(['success' => false, 'error' => 'Password must be at least 3 characters']);
    exit;
}

try {
    $dbo = new Database();
    
    // Check if username already exists
    $query = "SELECT id FROM faculty_details WHERE user_name = :username";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':username' => $username]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Username already exists. Please choose a different username.']);
        exit;
    }
    
    // Insert new staff member
    $query = "INSERT INTO faculty_details (name, user_name, password) 
              VALUES (:name, :username, :password)";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([
        ':name' => $name,
        ':username' => $username,
        ':password' => $password
    ]);
    
    $newStaffId = $dbo->conn->lastInsertId();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Staff member added successfully',
        'staff_id' => $newStaffId
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error: ' . $e->getMessage()]);
}
?>
