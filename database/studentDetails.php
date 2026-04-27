<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";

class StudentDetails
{
    public function saveStudent($dbo, $roll_no, $name)
    {
        $c = "insert into student_details (roll_no, name) values (:roll_no, :name)";
        $s = $dbo->conn->prepare($c);
        try {
            $s->execute([":roll_no" => $roll_no, ":name" => $name]);
            return $dbo->conn->lastInsertId();
        } catch (Exception $e) {
            // If student exists, try to get its ID
            $c = "select id from student_details where roll_no=:roll_no";
            $s = $dbo->conn->prepare($c);
            $s->execute([":roll_no" => $roll_no]);
            $res = $s->fetchAll(PDO::FETCH_ASSOC);
            if (count($res) > 0) {
                return $res[0]['id'];
            }
            return -1;
        }
    }
}
?>
