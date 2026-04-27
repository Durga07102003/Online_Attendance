<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
$dbo=new Database();

echo "<h3>Current Sessions:</h3>";
$c="select * from session_details";
$s=$dbo->conn->prepare($c);
$s->execute();
$result=$s->fetchAll(PDO::FETCH_ASSOC);
foreach($result as $row){
    echo "ID: ".$row['id']." - ".$row['year']." ".$row['term']."<br>";
}

echo "<h3>Courses (First 10):</h3>";
$c="select * from course_details limit 10";
$s=$dbo->conn->prepare($c);
$s->execute();
$result=$s->fetchAll(PDO::FETCH_ASSOC);
foreach($result as $row){
    echo "Course: ".$row['code']." - Session ID: ".$row['session_id']."<br>";
}
?>
