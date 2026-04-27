<?php
session_start();
    if(isset($_SESSION["current_user"]))
        {
          $facid=$_SESSION["current_user"];
        }
    else{
        header("location:"."login.php");
        die();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/attendance_v2.css">
    <title>Attendance Dashboard</title>
</head>
<body>
    <div class="attendance-page">
        <header class="attendance-header">
            <div class="header-branding">
                <img src="bdu_logo.png" alt="BDU Logo" class="brand-logo">
                <h1>BDU ONLINE ATTENDANCE SYSTEM</h1>
            </div>
            <button class="btn-logout" id="btnLogout">LOGOUT</button>
        </header>

        <section class="session-control">
            <div class="session-header">
                <label for="ddlclass">Session</label>
                <button class="btn-add-class" id="btnAddClass">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    ADD NEW CLASS
                </button>
            </div>
            <select class="custom-select" id="ddlclass"></select>
        </section>

        <section class="course-grid" id="classlistarea"></section>
        <section id="classdetailsarea"></section>
        <section class="student-list-container" id="studentlistarea"></section>
    </div>

    <!-- Add Class Modal -->
    <div class="modal-overlay" id="addClassModal">
        <div class="modal-content animate-pop">
            <div class="modal-header">
                <h3>Create New Class</h3>
                <button class="btn-close-modal" id="btnCloseModal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="input-group">
                    <label>Session</label>
                    <select id="ddlModalSession" class="custom-select" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                        <option value="-1">-- Select Session --</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Subject Code</label>
                    <input type="text" id="txtCourseCode" placeholder="e.g. CS101">
                </div>
                <div class="input-group">
                    <label>Subject Title</label>
                    <input type="text" id="txtCourseTitle" placeholder="e.g. Introduction to Programming">
                </div>
                <div class="input-group">
                    <label>Credits</label>
                    <input type="number" id="txtCredits" placeholder="3">
                </div>
                <div class="input-group">
                    <label>Import Students (Excel)</label>
                    <input type="file" id="fileStudentImport" accept=".xlsx, .xls">
                    <small>File should have 'Roll No' and 'Name' columns</small>
                </div>
                <div id="importStatus" class="import-status"></div>
            </div>
            <div class="modal-footer">
                <button class="btn-primary" id="btnSubmitClass">CREATE CLASS</button>
            </div>
        </div>
    </div>

    <!-- Hidden Inputs for State -->
    <input type="hidden" id="hiddenFacId" value="<?php echo($facid) ?>">
    <input type="hidden" id="hiddenSelectedCourseID" value=-1>

    <!-- Professional Loader Overlay -->
    <div class="loader-overlay" id="globalLoader">
        <div class="custom-spinner"></div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
    <script src="js/attendance.js?v=<?php echo time(); ?>"></script>
</body>
</html>
