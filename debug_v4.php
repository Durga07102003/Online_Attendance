<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
require_once $path."/attendanceapp/database/facultyDetails.php";

$dbo = new Database();

echo "<h2>Faculty List</h2>";
$cmd = "SELECT * FROM faculty_details";
$stm = $dbo->conn->prepare($cmd);
$stm->execute();
$res = $stm->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>" . print_r($res, true) . "</pre>";

echo "<h2>Simulating getCoursesInASession(session=16, faculty=7)</h2>";
$fo = new faculty_details();
$courses = $fo->getCoursesInASession($dbo, 16, 7);
echo "<pre>" . print_r($courses, true) . "</pre>";
?>
