<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

header('Content-Type: application/json');

try {
    $dbo = new Database();
    
    // Query to get all faculty with their course assignments
    $query = "
        SELECT 
            f.id as faculty_id,
            f.name as faculty_name,
            f.user_name,
            c.id as course_id,
            c.code as course_code,
            c.title as course_title,
            c.credit as course_credit,
            s.id as session_id,
            s.year as session_year,
            s.term as session_term
        FROM faculty_details f
        LEFT JOIN course_allotment ca ON f.id = ca.faculty_id
        LEFT JOIN course_details c ON ca.course_id = c.id
        LEFT JOIN session_details s ON ca.session_id = s.id
        ORDER BY f.name, s.year DESC, s.term, c.code
    ";
    
    $stmt = $dbo->conn->prepare($query);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Group results by faculty
    $staffAssignments = [];
    
    foreach ($results as $row) {
        $facultyId = $row['faculty_id'];
        
        if (!isset($staffAssignments[$facultyId])) {
            $staffAssignments[$facultyId] = [
                'faculty_id' => $row['faculty_id'],
                'faculty_name' => $row['faculty_name'],
                'user_name' => $row['user_name'],
                'assignments' => []
            ];
        }
        
        // Only add assignment if course exists (handles LEFT JOIN null cases)
        if ($row['course_id'] !== null) {
            $staffAssignments[$facultyId]['assignments'][] = [
                'course_id' => $row['course_id'],
                'course_code' => $row['course_code'],
                'course_title' => $row['course_title'],
                'course_credit' => $row['course_credit'],
                'session_id' => $row['session_id'],
                'session_year' => $row['session_year'],
                'session_term' => $row['session_term']
            ];
        }
    }
    
    // Convert to indexed array
    $staffAssignments = array_values($staffAssignments);
    
    echo json_encode([
        'success' => true,
        'data' => $staffAssignments,
        'count' => count($staffAssignments)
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
