<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
$dbo=new Database();
// Change on_date from DATE to VARCHAR to support "2023-01-29 1" format for multiple sessions
$c = "ALTER TABLE attendance_details MODIFY on_date VARCHAR(50)";
$s = $dbo->conn->prepare($c);
try {
    $s->execute();
    echo "Table altered successfully. on_date is now VARCHAR(50).";
} catch (PDOException $e) {
    echo "Error altering table: " . $e->getMessage();
}
?>
