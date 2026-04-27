<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";

class CourseDetails
{
    public function createCourse($dbo, $code, $title, $credit)
    {
        $c = "insert into course_details (code, title, credit) values (:code, :title, :credit)";
        $s = $dbo->conn->prepare($c);
        try {
            $s->execute([":code" => $code, ":title" => $title, ":credit" => $credit]);
            return $dbo->conn->lastInsertId();
        } catch (Exception $e) {
            // If course exists, try to get its ID
            $c = "select id from course_details where code=:code";
            $s = $dbo->conn->prepare($c);
            $s->execute([":code" => $code]);
            $res = $s->fetchAll(PDO::FETCH_ASSOC);
            if (count($res) > 0) {
                return $res[0]['id'];
            }
            return -1;
        }
    }

    public function allotCourse($dbo, $facid, $courseid, $sessionid)
    {
        $c = "insert into course_allotment (faculty_id, course_id, session_id) values (:facid, :courseid, :sessionid)";
        $s = $dbo->conn->prepare($c);
        try {
            $s->execute([":facid" => $facid, ":courseid" => $courseid, ":sessionid" => $sessionid]);
            return 1;
        } catch (Exception $e) {
            return -1;
        }
    }
}
?>
