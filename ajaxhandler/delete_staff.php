<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Get POST data
$faculty_id = isset($_POST['faculty_id']) ? $_POST['faculty_id'] : '';

// Validate input
if (empty($faculty_id)) {
    echo json_encode(['success' => false, 'error' => 'Faculty ID is required']);
    exit;
}

try {
    $dbo = new Database();
    
    // Check if faculty exists
    $query = "SELECT id FROM faculty_details WHERE id = :id";
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute([':id' => $faculty_id]);
    
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Faculty member not found']);
        exit;
    }

    // Begin transaction
    $dbo->conn->beginTransaction();

    try {
        // Delete assignments (if foreign keys don't cascade)
        $query = "DELETE FROM course_allotment WHERE faculty_id = :id";
        $stmt = $dbo->conn->prepare($query);
        $stmt->execute([':id' => $faculty_id]);

        // Delete faculty member
        $query = "DELETE FROM faculty_details WHERE id = :id";
        $stmt = $dbo->conn->prepare($query);
        $stmt->execute([':id' => $faculty_id]);

        $dbo->conn->commit();
        echo json_encode(['success' => true, 'message' => 'Staff member deleted successfully']);
        
    } catch (Exception $e) {
        $dbo->conn->rollBack();
        echo json_encode(['success' => false, 'error' => 'Failed to delete staff: ' . $e->getMessage()]);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error: ' . $e->getMessage()]);
}
?>
