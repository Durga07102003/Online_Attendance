<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
require_once $path."/attendanceapp/database/facultyDetails.php";

$dbo = new Database();

echo "<h2>Sessions</h2>";
$cmd = "SELECT * FROM session_details";
$stm = $dbo->conn->prepare($cmd);
$stm->execute();
$res = $stm->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>" . print_r($res, true) . "</pre>";

echo "<h2>Course Allotments (Faculty 1)</h2>";
$cmd = "SELECT ca.id, ca.course_id, cd.code, ca.session_id FROM course_allotment ca JOIN course_details cd ON ca.course_id = cd.id WHERE ca.faculty_id = 1";
$stm = $dbo->conn->prepare($cmd);
$stm->execute();
$res = $stm->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>" . print_r($res, true) . "</pre>";
?>
