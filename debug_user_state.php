<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";

$dbo = new Database();

echo "<h2>Searching for Course ID 14 (cs101) in Allotment</h2>";
$cmd = "SELECT * FROM course_allotment WHERE course_id = 14";
$stm = $dbo->conn->prepare($cmd);
$stm->execute();
$res = $stm->fetchAll(PDO::FETCH_ASSOC);

if(count($res) > 0) {
    echo "FOUND IT!<br>";
    echo "<pre>" . print_r($res, true) . "</pre>";
} else {
    echo "NOT FOUND in course_allotment table.<br>";
}

echo "<h2>Latest 5 Allotments</h2>";
$cmd = "SELECT * FROM course_allotment ORDER BY id DESC LIMIT 5";
$stm = $dbo->conn->prepare($cmd);
$stm->execute();
$res = $stm->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>" . print_r($res, true) . "</pre>";
?>
