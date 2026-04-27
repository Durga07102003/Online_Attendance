<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
$dbo=new Database();

// 1. Get New Session IDs
$c="select id from session_details";
$s=$dbo->conn->prepare($c);
$s->execute();
$sessions=$s->fetchAll(PDO::FETCH_COLUMN);

if(count($sessions) == 0) {
    echo "No sessions found! Run updatesessions.php first.";
    exit;
}

echo "Found Sessions: " . implode(", ", $sessions) . "<br>";

// 2. Clear Course Allotment and Registration
function clearTable($dbo,$tabName)
{
    $c="delete from $tabName";
    $s=$dbo->conn->prepare($c);
    try{
        $s->execute();
        echo "$tabName cleared.<br>";
    }
    catch(PDOException $oo){
        echo "Error clearing $tabName: ".$oo->getMessage()."<br>";
    }
}

clearTable($dbo, "course_registration");
clearTable($dbo, "course_allotment");

// 3. Re-populate Course Registration (Students)
// Get all student IDs
$c="select id from student_details";
$s=$dbo->conn->prepare($c);
$s->execute();
$student_ids=$s->fetchAll(PDO::FETCH_COLUMN);

// Get all course IDs
$c="select id from course_details";
$s=$dbo->conn->prepare($c);
$s->execute();
$course_ids=$s->fetchAll(PDO::FETCH_COLUMN);

$c="insert into course_registration (student_id,course_id,session_id) values (:sid,:cid,:sessid)";
$s=$dbo->conn->prepare($c);

foreach($sessions as $sess_id) {
    foreach($student_ids as $sid) {
        // Assign 3 random courses to each student for this session
        $random_courses = array_rand(array_flip($course_ids), 3);
        if(!is_array($random_courses)) $random_courses = [$random_courses];
        
        foreach($random_courses as $cid) {
            try {
                $s->execute([":sid"=>$sid, ":cid"=>$cid, ":sessid"=>$sess_id]);
            } catch(PDOException $pe) {}
        }
    }
}
echo "Course Registration re-populated for all sessions.<br>";

// 4. Re-populate Course Allotment (Faculty)
// Get all faculty IDs
$c="select id from faculty_details";
$s=$dbo->conn->prepare($c);
$s->execute();
$faculty_ids=$s->fetchAll(PDO::FETCH_COLUMN);

$c="insert into course_allotment (faculty_id,course_id,session_id) values (:fid,:cid,:sessid)";
$s=$dbo->conn->prepare($c);

foreach($sessions as $sess_id) {
    foreach($faculty_ids as $fid) {
        // Assign 4 random courses to each faculty for this session (example data)
        $random_courses = array_rand(array_flip($course_ids), 4);
        if(!is_array($random_courses)) $random_courses = [$random_courses];

        foreach($random_courses as $cid) {
            try {
                $s->execute([":fid"=>$fid, ":cid"=>$cid, ":sessid"=>$sess_id]);
            } catch(PDOException $pe) {}
        }
    }
}
echo "Course Allotment re-populated for all sessions.<br>";

?>
