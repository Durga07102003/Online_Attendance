<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";
require_once $path."/attendanceapp/database/sessionDetails.php";
require_once $path."/attendanceapp/database/facultyDetails.php";
require_once $path."/attendanceapp/database/courseRegistrationDetails.php";
require_once $path."/attendanceapp/database/attendanceDetails.php";
function createCSVReport($list,$filename)
{
    $error=0;
    $path=$_SERVER['DOCUMENT_ROOT'];
    $finalFileName=$path.$filename;
    try{
        $fp=fopen($finalFileName,"w");
        foreach($list as $line)
        {
            fputcsv($fp,$line);
        }
    }
    catch(Exception $e)
    {
         $error=1;
    }
}
if(isset($_REQUEST['action']))
{
    $action=$_REQUEST['action'];
    if($action=="getSession")
    {
         //fetch the sessions from DB
         //and return to client 
         $dbo=new Database();
         $sobj=new SessionDetails();
         $rv=$sobj->getSessions($dbo);
         //getSessions
         //$rv=["2023 SPRING","2023 AUTUMN"];
         echo json_encode($rv);
    }
    //data:{facid:facid,sessionid:sessionid,action:"getFacultyCourses"},
    if($action=="getFacultyCourses")
    {
        //fetch the courses taken by fac in sess
         $facid=$_POST['facid'];
         $sessionid=$_POST['sessionid'];
         $dbo=new Database();
         $fo=new faculty_details();
         $rv=$fo->getCoursesInASession($dbo,$sessionid,$facid);
         //$rv=[];
         echo json_encode($rv);
    }
    //data:{facid:facid,ondate:ondate,sessionid:sessionid,
    //classid:classid,action:"getStudentList"},
    if($action=="getStudentList")
    {
        //fetch the courses taken by fac in sess
         $classid=$_POST['classid'];
         $sessionid=$_POST['sessionid'];
         $facid=$_POST['facid'];
         $ondate=$_POST['ondate'];
         $startdate = isset($_POST['startdate']) ? $_POST['startdate'] : null;
         $enddate = isset($_POST['enddate']) ? $_POST['enddate'] : null;
         $dbo=new Database();
        $crgo=new CourseRegistrationDetails();
        $allstudents=$crgo->getRegisteredStudents($dbo,$sessionid,$classid);
        
        // --- NEW: aggregated stats ---
        $ado=new attendanceDetails();
        $stats = $ado->getBatchStatistics($dbo, $sessionid, $classid, $facid, $startdate, $enddate);
        $totalSessions = $stats['total_sessions'];
        // -----------------------------

        //lets get the attendance of these students on that day by the fac
        $markedStudents=$ado->getAttendanceStatusOfAClassByAFacOnADate($dbo,$sessionid,$classid,$facid,$ondate);
        
        $isAnyStudentMarked = count($markedStudents) > 0;

        //lets iterate offer all students and mark them present
        //if in presentlist
        for($i=0;$i<count($allstudents);$i++)
        {
            $allstudents[$i]['isPresent'] = $isAnyStudentMarked ? 'NO' : 'NOT_MARKED';//by default NO, or NOT_MARKED if untouched
            
            // Current Day Status
            for($j=0;$j<count($markedStudents);$j++)
            {
                if($allstudents[$i]['id']==$markedStudents[$j]['student_id'])
                {
                    $allstudents[$i]['isPresent']=$markedStudents[$j]['status'];
                    break;
                }
            }

            // Cumulative Stats
            $sid = $allstudents[$i]['id'];
            $attended = isset($stats['student_stats'][$sid]) ? $stats['student_stats'][$sid] : 0;
            $leaves = isset($stats['leave_stats'][$sid]) ? $stats['leave_stats'][$sid] : 0;
            
            $requiredSessionsForThisStudent = $totalSessions - $leaves;

            $percent = "--";
            if ($isAnyStudentMarked) {
                $percent = ($requiredSessionsForThisStudent > 0) ? round(($attended / $requiredSessionsForThisStudent) * 100, 1) : 0;
            }
            
            $allstudents[$i]['attendedCount'] = $attended;
            $allstudents[$i]['leaveCount'] = $leaves;
            $allstudents[$i]['totalSessions'] = $totalSessions;
            $allstudents[$i]['requiredSessions'] = $requiredSessionsForThisStudent;
            $allstudents[$i]['percentage'] = $percent;
        }
         //$rv=[];
         echo json_encode($allstudents);
    }
    //data:{studentid:studentid,courseid:courseid,
    //facultyid:facultyid,sessionid:sessionid,
    //ondate:ondate,action:"saveattendance"},
    if($action=="saveattendance")
    {
        //fetch the courses taken by fac in sess
         $courseid=$_POST['courseid'];
         $sessionid=$_POST['sessionid'];
         $studentid=$_POST['studentid'];
         $facultyid=$_POST['facultyid'];
         $ondate=$_POST['ondate'];
         $status=$_POST['ispresent'];
         $dbo=new Database();
        $ado=new attendanceDetails();
        $rv=$ado->saveAttendance($dbo,$sessionid,$courseid,$facultyid,$studentid,$ondate,$status);
         //$rv=[];
         echo json_encode($rv);
    }

    //data:{sessionid:sessionid,classid:classid,
    //facid:facid,action:"downloadReport"},
    if($action=="downloadReport")
    {
        //fetch the courses taken by fac in sess
         $courseid=$_POST['classid'];
         $sessionid=$_POST['sessionid'];
         $facultyid=$_POST['facid'];
         $startdate = isset($_POST['startdate']) ? $_POST['startdate'] : null;
         $enddate = isset($_POST['enddate']) ? $_POST['enddate'] : null;
        
         $dbo=new Database();
        $ado=new attendanceDetails();
        //$rv=$ado->saveAttendance($dbo,$sessionid,$courseid,$facultyid,$studentid,$ondate,$status);
         //$rv=[];
         //lets first create a dummy csv
         //we need an array of arrays, each array is a line
         $list=[
            [1,"MCJ21001",20.00],
            [2,"BBM21002",30.00],
            [3,"COM21003",40.00]
         ];
         $list=$ado->getAttenDanceReport($dbo,$sessionid,$courseid,$facultyid, $startdate, $enddate);
         //now this list we have to generate, the actual one
         $filename="/attendanceapp/report.csv";
         $rv=["filename"=>$filename];
         createCSVReport($list,$filename);
         echo json_encode($rv);
    }

    if($action=="createClass")
    {
        try {
            $facid = $_POST['facid'];
            $sessionid = $_POST['sessionid'];
            $code = $_POST['code'];
            $title = $_POST['title'];
            $credit = $_POST['credit'];
            $students = json_decode($_POST['students'], true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Invalid Student Data JSON");
            }

            if (!is_array($students)) {
                throw new Exception("Student data must be a list");
            }

            $dbo = new Database();
            
            require_once $path."/attendanceapp/database/courseDetails.php";
            require_once $path."/attendanceapp/database/studentDetails.php";
            
            $co = new CourseDetails();
            $so = new StudentDetails();
            $crgo = new CourseRegistrationDetails();

            // 1. Create Course
            $courseid = $co->createCourse($dbo, $code, $title, $credit);
            
            if($courseid != -1) {
                // 2. Allot Course to Faculty
                $co->allotCourse($dbo, $facid, $courseid, $sessionid);

                // 3. Process Students
                foreach($students as $student) {
                    // Check if keys exist
                    $roll_no = isset($student['Roll No']) ? $student['Roll No'] : '';
                    $name = isset($student['Name']) ? $student['Name'] : '';
                    
                    if($roll_no && $name) {
                        $studentid = $so->saveStudent($dbo, $roll_no, $name);
                        if($studentid != -1) {
                            $crgo->registerStudentToCourse($dbo, $studentid, $courseid, $sessionid);
                        }
                    }
                }
                echo json_encode(["status" => "SUCCESS", "courseid" => $courseid]);
            } else {
                echo json_encode(["status" => "ERROR", "message" => "Failed to create or retrieve course"]);
            }
        } catch (Exception $e) {
            echo json_encode(["status" => "ERROR", "message" => $e->getMessage()]);
        }
    }

    if($action=="downloadSummaryReport")
    {
         $courseid=$_POST['classid'];
         $sessionid=$_POST['sessionid'];
         $facultyid=$_POST['facid'];
         $startdate = isset($_POST['startdate']) ? $_POST['startdate'] : null;
         $enddate = isset($_POST['enddate']) ? $_POST['enddate'] : null;
        
         $dbo=new Database();
         $ado=new attendanceDetails();
         $crgo=new CourseRegistrationDetails();

         // Get Basic Info
         $students = $crgo->getRegisteredStudents($dbo, $sessionid, $courseid);
         $stats = $ado->getBatchStatistics($dbo, $sessionid, $courseid, $facultyid, $startdate, $enddate);
         $totalSessions = $stats['total_sessions'];

         $list = [];
         array_push($list, ["Roll No", "Name", "Total Classes Held", "Classes Attended", "Leave Days", "Required Classes", "Percentage"]);

         foreach($students as $student) {
             $sid = $student['id'];
             $attended = isset($stats['student_stats'][$sid]) ? $stats['student_stats'][$sid] : 0;
             $leaves = isset($stats['leave_stats'][$sid]) ? $stats['leave_stats'][$sid] : 0;
             
             $reqSessions = $totalSessions - $leaves;
             $percent = ($reqSessions > 0) ? round(($attended / $reqSessions) * 100, 2) : 0;
             
             array_push($list, [
                 $student['roll_no'], 
                 $student['name'], 
                 $totalSessions, 
                 $attended, 
                 $leaves,
                 $reqSessions,
                 $percent . "%"
             ]);
         }

         $filename="/attendanceapp/summary_report.csv";
         $rv=["filename"=>$filename];
         createCSVReport($list, $filename);
         echo json_encode($rv);
    }
}
?>