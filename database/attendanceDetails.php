<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendanceapp/database/database.php";

class attendanceDetails
{
     public function saveAttendance($dbo,$session,$course,$fac,$student,$ondate,$status)
     {
        $rv=[-1];
        $c="insert into attendance_details
        (session_id,course_id,faculty_id,student_id,on_date,status)
        values
        (:session_id,:course_id,:faculty_id,:student_id,:on_date,:status)";
        $s=$dbo->conn->prepare($c);
        try{
              $s->execute([":session_id"=>$session,":course_id"=>$course,":faculty_id"=>$fac,":student_id"=>$student,":on_date"=>$ondate,":status"=>$status]);
              $s->execute();
              $rv=[1];
        }
        catch(Exception $e)
        {
             //$rv=[$e->getMessage()];
             //it might happen that the entry is there, we just have to set reset the status
             $c="update attendance_details set status=:status
                where 
                session_id=:session_id and course_id=:course_id and faculty_id=:faculty_id
                and student_id=:student_id and on_date=:on_date";
                $s=$dbo->conn->prepare($c);
                try{
                    $s->execute([":session_id"=>$session,":course_id"=>$course,":faculty_id"=>$fac,":student_id"=>$student,":on_date"=>$ondate,":status"=>$status]);
                    $s->execute();
                    $rv=[1];
                }
                catch(Exception $ee)
                {
                    $rv=[$e->getMessage()];
                }

        }
        return $rv;
     }
     public function getAttendanceStatusOfAClassByAFacOnADate($dbo,$session,$course,$fac,$ondate)
     {
        $rv=[];
        $c="select student_id, status from attendance_details 
        where session_id=:session_id and course_id=:course_id
        and faculty_id=:faculty_id and on_date=:on_date";
        $s=$dbo->conn->prepare($c);
        try
        {
            $s->execute([":session_id"=>$session,":course_id"=>$course,":faculty_id"=>$fac,":on_date"=>$ondate]);
            $rv=$s->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(Exception $e)
        {

        }
        return $rv;
     }

     public function getAttenDanceReport($dbo,$session,$course,$fac,$startDate=null,$endDate=null)
     {
        $report=[];
        $sessionName='';
        $facname='';
        $courseName='';
        //get session fac and course names
        $c="select * from session_details where id=:id";
        $s=$dbo->conn->prepare($c);
        try{
         $s->execute([":id"=>$session]);
         $sd=$s->fetchAll(PDO::FETCH_ASSOC)[0];
         $sessionName=$sd['year']." ".$sd['term'];
        }
        catch(Exception $e)
        {

        }

        $c="select * from faculty_details where id=:id";
        $s=$dbo->conn->prepare($c);
        try{
         $s->execute([":id"=>$fac]);
         $sd=$s->fetchAll(PDO::FETCH_ASSOC)[0];
         $facname=$sd['name'];
        }
        catch(Exception $e)
        {

        }


        $c="select * from course_details where id=:id";
        $s=$dbo->conn->prepare($c);
        try{
         $s->execute([":id"=>$course]);
         $sd=$s->fetchAll(PDO::FETCH_ASSOC)[0];
         $courseName=$sd['code']."-".$sd['title'];
        }
        catch(Exception $e)
        {

        }

        array_push($report,["Session:",$sessionName]);
        array_push($report,["Course:",$courseName]);
        array_push($report,["Faculty:",$facname]);

        $dateFilterTotal = "";
        $params = [":session_id"=>$session,":course_id"=>$course,":faculty_id"=>$fac];
        
        if(!empty($startDate) && !empty($endDate)) {
            $dateFilterTotal = " and on_date >= :start_date and on_date <= :end_date";
            $params[":start_date"] = $startDate;
            $params[":end_date"] = $endDate;
        }

        //first get the total number of classses by the fac
        $total=0;
        $start='';
        $end='';
        $c="select distinct on_date from attendance_details where 
        session_id=:session_id and course_id=:course_id and faculty_id=:faculty_id" . $dateFilterTotal . "
        order by on_date";
        $s=$dbo->conn->prepare($c);
        try{
          $s->execute($params);
          $rv=$s->fetchAll(PDO::FETCH_ASSOC);
          $total=count($rv);
          if($total>0)
          {
            $start=$rv[0]['on_date'];
            $end=$rv[$total-1]['on_date'];
          }

        }
        catch(Exception $ee)
        {

        }
        
        array_push($report,["total",$total]);
        array_push($report,["start",$start]);
        array_push($report,["end",$end]);
        //get the number of attended classes for each registered student
        /*
        
        */
        $dateFilterAttended = "";
        if(!empty($startDate) && !empty($endDate)) {
            $dateFilterAttended = " and ad.on_date >= :start_date and ad.on_date <= :end_date";
        }

        $c="select rsd.id,rsd.roll_no,rsd.name,count(ad.on_date) as attended from 
        (
           select sd.id,sd.roll_no,sd.name,crd.session_id,
           crd.course_id from student_details as sd,course_registration as crd
           where sd.id=crd.student_id and crd.session_id=:session_id and 
           crd.course_id=:course_id
        ) as rsd left join attendance_details as ad 
        on rsd.id=ad.student_id AND
        rsd.session_id=ad.session_id and 
        rsd.course_id =ad.course_id
        and status='YES'
        and 
        ad.faculty_id=:faculty_id" . $dateFilterAttended . "
        group by rsd.id;";
        $s=$dbo->conn->prepare($c);
        try{
          $s->execute($params);
          $rv=$s->fetchAll(PDO::FETCH_ASSOC);
          
        }
        catch(Exception $ee)
        {

        }
         //compute the percent and prepare report rows
        array_push($report, ["slno", "rollno", "name", "attended", "percent"]);
        
        $counter = 1;
        foreach($rv as $row)
        {
            $percent = 0.00;
            if($total > 0)
            {
                $percent = round($row['attended'] / $total * 100.0, 2);
            }
            array_push($report, [$counter, $row['roll_no'], $row['name'], $row['attended'], $percent]);
            $counter++;
        }

        //return the result
        return $report;
     }

     public function getBatchStatistics($dbo, $session, $course, $fac, $startDate=null, $endDate=null) {
        $stats = ["total_sessions" => 0, "student_stats" => [], "leave_stats" => []];

        $dateFilter = "";
        $params = [":sid" => $session, ":cid" => $course, ":fid" => $fac];
        if(!empty($startDate) && !empty($endDate)) {
            $dateFilter = " and on_date >= :start_date and on_date <= :end_date";
            $params[":start_date"] = $startDate;
            $params[":end_date"] = $endDate;
        }

        // 1. Get Total Unique Sessions (Dates)
        $c = "select count(distinct on_date) as total from attendance_details 
              where session_id=:sid and course_id=:cid and faculty_id=:fid" . $dateFilter;
        $s = $dbo->conn->prepare($c);
        try {
            $s->execute($params);
            $res = $s->fetch(PDO::FETCH_ASSOC);
            $stats['total_sessions'] = $res['total'];
        } catch(Exception $e) {}

        // 2. Get Attended Count and Leave Count for Each Student
        $c = "select student_id, 
                     SUM(CASE WHEN status='YES' THEN 1 ELSE 0 END) as attended,
                     SUM(CASE WHEN status='LEAVE' THEN 1 ELSE 0 END) as on_leave
              from attendance_details 
              where session_id=:sid and course_id=:cid and faculty_id=:fid 
              " . $dateFilter . " group by student_id";
        $s = $dbo->conn->prepare($c);
        try {
            $s->execute($params);
            $res = $s->fetchAll(PDO::FETCH_ASSOC);
            foreach($res as $row) {
                $stats['student_stats'][$row['student_id']] = $row['attended'];
                $stats['leave_stats'][$row['student_id']] = $row['on_leave'];
            }
        } catch(Exception $e) {}

        return $stats;
      }
}
?>