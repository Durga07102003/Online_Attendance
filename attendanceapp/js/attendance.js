function getSessionHTML(rv) {
    let x = ``;
    x = `<option value=-1>SELECT ACADEMIC SESSION</option>`;
    let i = 0;
    for (i = 0; i < rv.length; i++) {
        let cs = rv[i];
        x = x + `<option value=${cs['id']}>${cs['year'] + " " + cs['term']}</option>`;
    }
    return x;
}
function loadSessions() {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { action: "getSession" },
        beforeSend: function () { $("#globalLoader").addClass("active"); },
        success: function (rv) {
            let x = getSessionHTML(rv);
            $("#ddlclass").html(x);
            // Auto-load the first session if it exists
            if (rv.length > 0) {
                $("#ddlclass").val(rv[0].id).trigger("change");
            }
        },
        error: function () { alert("Failed to load sessions"); },
        complete: function () { $("#globalLoader").removeClass("active"); }
    });
}
function getCourseCardHTML(classlist) {
    let x = ``;
    for (let i = 0; i < classlist.length; i++) {
        let cc = classlist[i];
        x += `<div class="course-card" data-classobject='${JSON.stringify(cc)}'>
                <div class="course-code">${cc['code']}</div>
              </div>`;
    }
    return x;
}

function fetchFacultyCourses(facid, sessionid) {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { facid: facid, sessionid: sessionid, action: "getFacultyCourses" },
        beforeSend: function () { $("#globalLoader").addClass("active"); },
        success: function (rv) {
            let x = getCourseCardHTML(rv);
            $("#classlistarea").html(x);
            // Removed auto-load of first course to allow manual selection
        },
        error: function () { alert("Failed to fetch courses"); },
        complete: function () { $("#globalLoader").removeClass("active"); }
    });
}

function getClassdetailsAreaHTML(classobject) {
    let dobj = new Date();
    let year = dobj.getFullYear();
    let month = String(dobj.getMonth() + 1).padStart(2, '0');
    let day = String(dobj.getDate()).padStart(2, '0');
    let ondate = `${year}-${month}-${day}`;

    return `<div class="class-info-bar animate-fade-in">
                <div class="class-info-text">
                    <span class="class-info-code">${classobject['code']}</span>
                    <span class="class-info-title">${classobject['title']}</span>
                </div>
            </div>
                <div class="session-selector-wrapper" style="display:flex; gap:10px; align-items:center;">
                     <div class="date-picker-wrapper">
                        <input type="date" value="${ondate}" id="dtpondate">
                    </div>
                    <button id="btnNewSession" class="btn-icon-refresh" title="Start New Session (Refresh)">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </button>
                    <span id="lblSessionDisplay" style="color:#64748b; font-size: 0.8rem; font-weight:700;">S1</span>
                </div>
            </div>`;
}

function getStudentListHTML(studentList) {
    let x = `<div class="student-list-header" style="display:flex;justify-content:space-between;align-items:center;">
                <span>Student Roster</span>
                <button id="btnSaveAttendance" class="btn-primary" style="padding:6px 12px; font-size:0.8rem;">SAVE ATTENDANCE</button>
             </div>`;
    for (let i = 0; i < studentList.length; i++) {
        let cs = studentList[i];
        let checked = cs['isPresent'] == 'YES' ? 'checked' : '';
        let statusClass = cs['isPresent'] == 'YES' ? 'present' : 'absent';

        // Calculate percentages
        let pct = parseFloat(cs['percentage']) || 0;
        let badgeClass = 'pct-low';
        if (pct >= 75) badgeClass = 'pct-high';
        else if (pct >= 60) badgeClass = 'pct-mid';

        x += `<div class="student-row ${statusClass}" id="student${cs['id']}">
                <div class="student-slno">${String(i + 1).padStart(2, '0')}</div>
                <div class="student-roll" title="${cs['roll_no']}">${cs['roll_no']}</div>
                <div class="student-name" title="${cs['name']}">${cs['name']}</div>
                <div class="student-perc"><span class="student-percentage ${badgeClass}">${pct}%</span></div>
                <div class="attendance-toggle">
                    <label class="switch">
                        <input type="checkbox" class="cbpresent" data-studentid="${cs['id']}" ${checked}>
                        <span class="slider"></span>
                    </label>
                </div>
              </div>`;
    }
    x += `<div class="report-footer">
            <button class="btn-report" id="btnReport">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                 Daily Report
            </button>
            <button class="btn-report-summary" id="btnTotalReport">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                 TOTAL ATTENDANCE REPORT
            </button>
            <div id="divReport"></div>
          </div>`;
    return x;
}

function fetchStudentList(sessionid, classid, facid, ondate) {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { facid: facid, ondate: ondate, sessionid: sessionid, classid: classid, action: "getStudentList" },
        beforeSend: function () { $("#globalLoader").addClass("active"); },
        success: function (rv) {
            let x = getStudentListHTML(rv);
            $("#studentlistarea").html(x);
        },
        error: function () { alert("Failed to fetch student list"); },
        complete: function () { $("#globalLoader").removeClass("active"); }
    });
}
function saveAttendance(studentid, courseid, facultyid, sessionid, ondate, ispresent) {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { studentid: studentid, courseid: courseid, facultyid: facultyid, sessionid: sessionid, ondate: ondate, ispresent: ispresent, action: "saveattendance" },
        success: function (rv) {
            if (ispresent == "YES") {
                $("#student" + studentid).removeClass('absent').addClass('present');
            }
            else {
                $("#student" + studentid).removeClass('present').addClass('absent');
            }
        },
        error: function () { alert("Failed to save attendance"); }
    });
}

function downloadCSV(sessionid, classid, facid) {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { sessionid: sessionid, classid: classid, facid: facid, action: "downloadReport" },
        beforeSend: function () { $("#globalLoader").addClass("active"); },
        success: function (rv) {
            let x = `<object data=${rv['filename']} type="text/html" target="_parent"></object>`;
            $("#divReport").html(x);
            window.location.href = rv['filename'];
        },
        error: function () { alert("Failed to download report"); },
        complete: function () { $("#globalLoader").removeClass("active"); }
    });
}

function downloadSummaryCSV(sessionid, classid, facid) {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { sessionid: sessionid, classid: classid, facid: facid, action: "downloadSummaryReport" },
        beforeSend: function () { $("#globalLoader").addClass("active"); },
        success: function (rv) {
            let x = `<object data=${rv['filename']} type="text/html" target="_parent"></object>`;
            $("#divReport").html(x);
            window.location.href = rv['filename'];
        },
        error: function () { alert("Failed to download summary report"); },
        complete: function () { $("#globalLoader").removeClass("active"); }
    });
}

$(function (e) {
    $(document).on("click", "#btnLogout", function (ee) {
        $.ajax({
            url: "ajaxhandler/logoutAjax.php",
            type: "POST",
            dataType: "json",
            data: { id: 1 },
            beforeSend: function () { $("#globalLoader").addClass("active"); },
            success: function (e) { document.location.replace("login.php"); },
            error: function () { alert("Logout failed"); },
            complete: function () { $("#globalLoader").removeClass("active"); }
        });
    });
    loadSessions();
    $(document).on("change", "#ddlclass", function (e) {
        $("#classlistarea").html(``);
        $("#classdetailsarea").html(``);
        $("#studentlistarea").html(``);
        let si = $("#ddlclass").val();
        if (si != -1) {
            let sessionid = si;
            let facid = $("#hiddenFacId").val();
            fetchFacultyCourses(facid, sessionid);
        }
    });
    $(document).on("click", ".course-card", function (e) {
        let classobject = $(this).data('classobject');
        $(".course-card").removeClass("active");
        $(this).addClass("active");

        $("#hiddenSelectedCourseID").val(classobject['id']);
        let x = getClassdetailsAreaHTML(classobject);
        $("#classdetailsarea").html(x);

        let sessionid = $("#ddlclass").val();
        let classid = classobject['id'];
        let facid = $("#hiddenFacId").val();

        // Default to S1 on new class selection
        currentSessionIdx = 1;

        let ondate = getCompositeDate();
        if (sessionid != -1) {
            fetchStudentList(sessionid, classid, facid, ondate);
        }
    });

    // Refresh Logic
    let currentSessionIdx = 1;
    function getCompositeDate() {
        let rawDate = $("#dtpondate").val();
        return rawDate + " S" + currentSessionIdx;
    }

    $(document).on("click", "#btnNewSession", function () {
        currentSessionIdx++;
        $("#lblSessionDisplay").text("S" + currentSessionIdx);

        // Trigger fetch with new session
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        let ondate = getCompositeDate();

        if (sessionid != -1) {
            fetchStudentList(sessionid, classid, facid, ondate);
        }
    });

    $(document).on("click", ".cbpresent", function (e) {
        let ispresent = this.checked ? "YES" : "NO";
        let studentid = $(this).data('studentid');
        let courseid = $("#hiddenSelectedCourseID").val();
        let facultyid = $("#hiddenFacId").val();
        let sessionid = $("#ddlclass").val();

        let ondate = getCompositeDate();

        saveAttendance(studentid, courseid, facultyid, sessionid, ondate, ispresent);
    });

    $(document).on("click", "#btnSaveAttendance", function () {
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        let ondate = getCompositeDate();

        if (sessionid != -1) {
            // Re-fetch list to "Calculate" and show new percentages
            fetchStudentList(sessionid, classid, facid, ondate);
            alert("Attendance Saved & Calculated Successfully!");
        }
    });

    $(document).on("change", "#dtpondate", function (e) {
        // Reset session index on date change
        currentSessionIdx = 1;
        $("#lblSessionDisplay").text("S" + currentSessionIdx);

        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();

        let ondate = getCompositeDate();

        if (sessionid != -1) {
            fetchStudentList(sessionid, classid, facid, ondate);
        }
    });
    $(document).on("click", "#btnReport", function () {
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        downloadCSV(sessionid, classid, facid);
    });

    $(document).on("click", "#btnTotalReport", function () {
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        downloadSummaryCSV(sessionid, classid, facid);
    });

    // --- Class Creation & Excel Import Logic ---
    let importedStudentData = [];

    $(document).on("click", "#btnAddClass", function () {
        $("#addClassModal").addClass("active");
    });

    $(document).on("click", "#btnCloseModal", function () {
        $("#addClassModal").removeClass("active");
    });

    $(document).on("change", "#fileStudentImport", function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            try {
                const data = new Uint8Array(e.target.result);
                const workbook = XLSX.read(data, { type: 'array' });
                const firstSheetName = workbook.SheetNames[0];
                const worksheet = workbook.Sheets[firstSheetName];
                const json = XLSX.utils.sheet_to_json(worksheet);

                // Basic validation
                if (json.length > 0 && json[0]['Roll No'] && json[0]['Name']) {
                    importedStudentData = json;
                    $("#importStatus").text(`${json.length} students loaded.`).css("color", "#22c55e");
                } else {
                    // Try to map first two columns if names don't match
                    const firstRow = json[0];
                    const keys = Object.keys(firstRow);
                    if (keys.length >= 2) {
                        const mappedData = json.map(row => ({
                            'Roll No': row[keys[0]],
                            'Name': row[keys[1]]
                        }));
                        importedStudentData = mappedData;
                        $("#importStatus").text(`${json.length} students loaded (Auto-mapped).`).css("color", "#22c55e");
                    } else {
                        alert("Invalid Excel format. Ensure 'Roll No' and 'Name' columns exist.");
                        importedStudentData = [];
                        $("#importStatus").text("Invalid format.").css("color", "#ef4444");
                    }
                }
            } catch (err) {
                alert("Error reading Excel file.");
                $("#importStatus").text("Error reading file.").css("color", "#ef4444");
            }
        };
        reader.readAsArrayBuffer(file);
    });

    $(document).on("click", "#btnSubmitClass", function () {
        const code = $("#txtCourseCode").val();
        const title = $("#txtCourseTitle").val();
        const credit = $("#txtCredits").val();
        const sessionid = $("#ddlclass").val();
        const facid = $("#hiddenFacId").val();

        if (!code || !title || !credit || sessionid == -1) {
            alert("Please fill all class details and select a session.");
            return;
        }

        if (importedStudentData.length === 0) {
            alert("Please upload an Excel file with students.");
            return;
        }

        $.ajax({
            url: "ajaxhandler/attendanceAJAX.php",
            type: "POST",
            dataType: "json",
            data: {
                action: "createClass",
                facid: facid,
                sessionid: sessionid,
                code: code,
                title: title,
                credit: credit,
                students: JSON.stringify(importedStudentData)
            },
            beforeSend: function () { $("#globalLoader").addClass("active"); },
            success: function (rv) {
                if (rv.status === "SUCCESS") {
                    alert("Class created successfully!");
                    $("#addClassModal").removeClass("active");
                    // Refresh courses
                    fetchFacultyCourses(facid, sessionid);
                    // Clear inputs
                    $("#txtCourseCode, #txtCourseTitle, #txtCredits, #fileStudentImport").val("");
                    $("#importStatus").text("");
                    importedStudentData = [];
                } else {
                    alert("Failed to create class.");
                }
            },
            error: function () { alert("Error creating class."); },
            complete: function () { $("#globalLoader").removeClass("active"); }
        });
    });
});