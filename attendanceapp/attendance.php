<?php
session_start();
    if(isset($_SESSION["current_user"]))
        {
          $facid=$_SESSION["current_user"];
        }
    else{
        header("location:"."/attendanceapp/login.php");
        die();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/attendance_final.css">
    <title>Attendance Dashboard</title>
</head>
<body>
    <div class="attendance-page">
        <header class="attendance-header">
            <h2>ATTENDANCE SYSTEM</h2>
            <button class="btn-logout" id="btnLogout">LOGOUT</button>
        </header>

        <section class="session-control">
            <label for="ddlclass">Session</label>
            <select class="custom-select" id="ddlclass"></select>
        </section>

        <section class="course-grid" id="classlistarea"></section>
        <section id="classdetailsarea"></section>
        <section class="student-list-container" id="studentlistarea"></section>
    </div>

    <!-- Hidden Inputs for State -->
    <input type="hidden" id="hiddenFacId" value="<?php echo($facid) ?>">
    <input type="hidden" id="hiddenSelectedCourseID" value=-1>

    <!-- Professional Loader Overlay -->
    <div class="loader-overlay" id="globalLoader">
        <div class="custom-spinner"></div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/attendance.js"></script>
</body>
</html>