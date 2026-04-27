let filterStartDate = '';
let filterEndDate = '';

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
            $("#ddlModalSession").html(x); // Populate modal dropdown too

            // Auto-load the first session if it exists
            if (rv.length > 0) {
                $("#ddlclass").val(rv[0].id).trigger("change");
                $("#ddlModalSession").val(rv[0].id); // Auto-select in modal too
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
    let x = `<div class="student-list-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:20px; padding: 25px 30px;">
                <span style="font-size:1.1rem;">Student Roster</span>
                <div style="display:flex; gap:16px; align-items:center; flex-wrap:wrap; font-size: 0.85rem;">
                    <label style="display:flex; align-items:center; gap:8px; color:#475569; font-weight:700;">FROM <input type="date" id="filterStartDate" style="padding:10px 14px; font-size:0.85rem; border:1px solid #cbd5e1; border-radius:8px; color:#0f172a;" value="${filterStartDate}"></label>
                    <label style="display:flex; align-items:center; gap:8px; color:#475569; font-weight:700;">TO <input type="date" id="filterEndDate" style="padding:10px 14px; font-size:0.85rem; border:1px solid #cbd5e1; border-radius:8px; color:#0f172a;" value="${filterEndDate}"></label>
                    <div style="display:flex; gap:10px; margin-left:10px;">
                        <button id="btnApplyDateFilter" class="btn-primary" style="padding:10px 20px; font-size:0.85rem; border-radius:8px;">Filter</button>
                        <button id="btnClearDateFilter" style="padding:10px 20px; font-size:0.85rem; background-color: #f1f5f9; border: 1px solid #cbd5e1; border-radius:8px; cursor: pointer; font-weight:700; color:#475569; transition:all 0.2s;">Clear</button>
                    </div>
                    <button id="btnDownloadFiltered" style="padding:10px 20px; font-size:0.85rem; background-color: #10b981; color: white; border: none; border-radius:8px; cursor: pointer; font-weight: 700; display:flex; align-items:center; gap:8px; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3); transition:all 0.2s; margin-left:10px;" title="Download Filtered Data">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        CSV
                    </button>
                </div>
                <button id="btnSaveAttendance" class="btn-primary" style="padding:12px 24px; font-size:0.9rem; border-radius:10px; box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.3);">SAVE ATTENDANCE</button>
             </div>`;
    for (let i = 0; i < studentList.length; i++) {
        let cs = studentList[i];
        let statusClass = 'absent';
        let checked = '';
        if (cs['isPresent'] == 'YES') {
            statusClass = 'present';
            checked = 'checked';
        }
        else if (cs['isPresent'] == 'LEAVE') statusClass = 'leave';
        else if (cs['isPresent'] == 'NOT_MARKED') statusClass = '';

        let percentStr = cs['percentage'];
        let pctClass = 'pct-high';

        if (percentStr !== "--") {
            let percentVal = parseFloat(percentStr);
            if (percentVal < 75) pctClass = 'pct-mid';
            if (percentVal < 60) pctClass = 'pct-low';
            percentStr = percentStr + "%";
        } else {
            pctClass = 'pct-mid'; // Neutral color for --
        }

        x += `<div class="student-row ${statusClass}" id="student${cs['id']}">
                <div class="student-slno">${String(i + 1).padStart(2, '0')}</div>
                <div class="student-roll">${cs['roll_no']}</div>
                <div class="student-name">${cs['name']}</div>
                <div class="student-percent">
                    <span class="student-percentage ${pctClass}">${percentStr}</span>
                </div>
                <div class="attendance-toggle" style="display:flex; align-items:center; gap:20px; justify-content:flex-end;">
                    <label class="switch">
                        <input type="checkbox" class="cbpresent" data-studentid="${cs['id']}" ${checked}>
                        <span class="slider"></span>
                    </label>
                    <button class="btn-leave" data-studentid="${cs['id']}" style="padding:6px 12px; font-size:0.75rem; font-weight:700; border-radius:6px; border:2px solid #eab308; background:${cs['isPresent'] == 'LEAVE' ? '#fef08a' : '#fff'}; color:#ca8a04; cursor:pointer; width:75px; transition:all 0.2s;">LEAVE</button>
                </div>
              </div>`;
    }
    x += `<div class="report-footer">
            <button class="btn-report" id="btnReport">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Report
            </button>
            <button class="btn-report-summary" id="btnReportSummary">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right:8px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Total Attendance Report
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
        data: { facid: facid, ondate: ondate, sessionid: sessionid, classid: classid, action: "getStudentList", startdate: filterStartDate, enddate: filterEndDate },
        beforeSend: function () { $("#globalLoader").addClass("active"); },
        success: function (rv) {
            let x = getStudentListHTML(rv);
            $("#studentlistarea").html(x);
        },
        error: function () { alert("Failed to fetch student list"); },
        complete: function () { $("#globalLoader").removeClass("active"); }
    });
}
function saveAttendance(studentid, courseid, facultyid, sessionid, ondate, ispresent, isLeave = false) {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { studentid: studentid, courseid: courseid, facultyid: facultyid, sessionid: sessionid, ondate: ondate, ispresent: ispresent, action: "saveattendance" },
        success: function (rv) {
            let row = $("#student" + studentid);
            row.removeClass('absent present leave');
            let btnLeave = row.find('.btn-leave');
            let cb = row.find('.cbpresent');

            if (ispresent == "YES") {
                row.addClass('present');
                btnLeave.css({ 'background': '#fff' });
                cb.prop('checked', true);
            }
            else if (ispresent == "LEAVE") {
                row.addClass('leave');
                btnLeave.css({ 'background': '#fef08a' });
                cb.prop('checked', false);
            }
            else { // NO
                row.addClass('absent');
                btnLeave.css({ 'background': '#fff' });
                cb.prop('checked', false);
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
        data: { sessionid: sessionid, classid: classid, facid: facid, action: "downloadReport", startdate: filterStartDate, enddate: filterEndDate },
        beforeSend: function () { $("#globalLoader").addClass("active"); },
        success: function (rv) {
            let x = `<object data=${rv['filename']} type="text/html" target="_parent"></object>`;
            $("#divReport").html(x);
            // Pro-tip: maybe trigger download directly
            window.location.href = rv['filename'];
        },
        error: function () { alert("Failed to download report"); },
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

    $(document).on("click", ".btn-leave", function (e) {
        let studentid = $(this).data('studentid');
        let courseid = $("#hiddenSelectedCourseID").val();
        let facultyid = $("#hiddenFacId").val();
        let sessionid = $("#ddlclass").val();
        let ondate = getCompositeDate();
        saveAttendance(studentid, courseid, facultyid, sessionid, ondate, "LEAVE", true);
    });

    $(document).on("click", "#btnSaveAttendance", function () {
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        let ondate = getCompositeDate();

        if (sessionid != -1) {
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

    $(document).on("click", "#btnApplyDateFilter", function () {
        filterStartDate = $("#filterStartDate").val();
        filterEndDate = $("#filterEndDate").val();

        if (!filterStartDate || !filterEndDate) {
            alert("Please select both From and To dates to apply filter.");
            return;
        }

        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        let ondate = getCompositeDate();

        if (sessionid != -1) {
            fetchStudentList(sessionid, classid, facid, ondate);
        }
    });

    $(document).on("click", "#btnClearDateFilter", function () {
        filterStartDate = '';
        filterEndDate = '';

        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        let ondate = getCompositeDate();

        if (sessionid != -1) {
            fetchStudentList(sessionid, classid, facid, ondate);
        }
    });

    $(document).on("click", "#btnDownloadFiltered", function () {
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        downloadCSV(sessionid, classid, facid);
    });

    $(document).on("click", "#btnReport", function () {
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();
        downloadCSV(sessionid, classid, facid);
    });

    $(document).on("click", "#btnReportSummary", function () {
        let sessionid = $("#ddlclass").val();
        let classid = $("#hiddenSelectedCourseID").val();
        let facid = $("#hiddenFacId").val();

        $.ajax({
            url: "ajaxhandler/attendanceAJAX.php",
            type: "POST",
            dataType: "json",
            data: { sessionid: sessionid, classid: classid, facid: facid, action: "downloadSummaryReport", startdate: filterStartDate, enddate: filterEndDate },
            beforeSend: function () { $("#globalLoader").addClass("active"); },
            success: function (rv) {
                if (rv['filename']) {
                    window.location.href = rv['filename'];
                }
            },
            error: function () { alert("Failed to download summary report"); },
            complete: function () { $("#globalLoader").removeClass("active"); }
        });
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
                const rawJson = XLSX.utils.sheet_to_json(worksheet);

                if (rawJson.length === 0) {
                    alert("Excel file is empty.");
                    return;
                }

                // Flexible Parsing Logic
                let rollKey = null;
                let nameKey = null;
                const sample = rawJson[0];
                const keys = Object.keys(sample);

                // Strategy 1: Look for keywords
                keys.forEach(k => {
                    const lowerK = k.toLowerCase();
                    if (!rollKey && (lowerK.includes('roll') || lowerK.includes('id') || lowerK.includes('reg') || lowerK.includes('no'))) {
                        rollKey = k;
                    }
                    if (!nameKey && (lowerK.includes('name') || lowerK.includes('student'))) {
                        nameKey = k;
                    }
                });

                // Strategy 2: Fallback to first 2 columns
                if (!rollKey) rollKey = keys[0];
                if (!nameKey) nameKey = keys[1] || keys[0]; // Fallback to 0 if 1 doesn't exist

                // Normalize Data
                importedStudentData = rawJson.map(row => ({
                    'Roll No': row[rollKey],
                    'Name': row[nameKey]
                })).filter(row => row['Roll No'] && row['Name']); // Remove empty rows

                if (importedStudentData.length > 0) {
                    $("#importStatus").text(`${importedStudentData.length} students loaded.`).css("color", "#22c55e");
                } else {
                    alert("Could not interpret student data. Please ensure the file has columns for Roll No and Name.");
                    importedStudentData = [];
                    $("#importStatus").text("Data extraction failed.").css("color", "#ef4444");
                }
            } catch (err) {
                console.error(err);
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
        const sessionid = $("#ddlModalSession").val();
        const facid = $("#hiddenFacId").val();

        if (!code || !title || !credit || sessionid == -1 || !sessionid) {
            let missing = [];
            if (!code) missing.push("Subject Code");
            if (!title) missing.push("Subject Title");
            if (!credit) missing.push("Credits");
            if (sessionid == -1 || !sessionid) missing.push("Session");

            alert("Please fill the following details: " + missing.join(", ") + ". (Session ID: " + sessionid + ")");
            return;
        }

        if (importedStudentData.length === 0) {
            alert("Please upload an Excel file with students.");
            return;
        }

        // Show processing state
        const btn = $(this);
        const originalText = btn.text();
        btn.text("Creating...").prop("disabled", true);

        $.ajax({
            url: "ajaxhandler/attendanceAJAX.php",
            type: "POST",
            // dataType: "json", // Changed to text to catch PHP errors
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
            success: function (responseRaw) {
                try {
                    // Try to extract JSON if mixed with HTML
                    let jsonPart = responseRaw;
                    const braceIndex = responseRaw.indexOf('{');
                    if (braceIndex !== -1) {
                        jsonPart = responseRaw.substring(braceIndex);
                    }

                    const rv = JSON.parse(jsonPart);

                    if (rv.status === "SUCCESS") {
                        let sessionName = $("#ddlModalSession option:selected").text();
                        alert("Class created successfully in " + sessionName + "!");
                        $("#addClassModal").removeClass("active");

                        // Switch view to the session where class was created
                        if ($("#ddlclass").val() != sessionid) {
                            $("#ddlclass").val(sessionid).trigger("change");
                        } else {
                            fetchFacultyCourses(facid, sessionid);
                        }

                        $("#txtCourseCode, #txtCourseTitle, #txtCredits, #fileStudentImport").val("");
                        $("#importStatus").text("");
                        importedStudentData = [];
                    } else {
                        alert("Failed: " + (rv.message || "Unknown error"));
                    }
                } catch (e) {
                    console.error("Server Error:", responseRaw);
                    alert("Server Error! This might be due to invalid data format.\nDetails: " + responseRaw.substring(0, 100));
                }
            },
            error: function (xhr, status, error) {
                alert("Network/Server Error: " + error);
            },
            complete: function () {
                $("#globalLoader").removeClass("active");
                $("#btnSubmitClass").text("CREATE CLASS").prop("disabled", false);
            }
        });
    });
});