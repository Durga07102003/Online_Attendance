<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
require_once $path."/attendanceapp/database/facultyDetails.php"; // Include the class

$dbo = new Database();

echo "<h2>Sessions</h2>";
$cmd = "SELECT * FROM session_details";
$stm = $dbo->conn->prepare($cmd);
$stm->execute();
$res = $stm->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>" . print_r($res, true) . "</pre>";

echo "<h2>Testing getCoursesInASession(facid=1, sessionid=14)</h2>";
$fo = new faculty_details();
$courses = $fo->getCoursesInASession($dbo, 14, 1); // Note: verify parameter order!

// Method signature: getCoursesInASession($dbo,$sessionid,$facid) in file?
// Let's check the file content from previous step.
// Line 37: public function getCoursesInASession($dbo,$sessionid,$facid)

$courses = $fo->getCoursesInASession($dbo, 14, 1);
echo "<pre>" . print_r($courses, true) . "</pre>";
?>
