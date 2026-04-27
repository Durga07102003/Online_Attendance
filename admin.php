<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin_v2.css">
    <title>Admin Dashboard - Staff Assignments</title>
</head>
<body class="admin-container">
    <div class="admin-content">
        <div class="admin-header">
            <div class="header-text">
                <h1>Admin Dashboard</h1>
                <p>Staff Subject Assignments Overview</p>
            </div>
            <div class="header-buttons">
                <button class="btn-add-staff" id="btnAddStaff">
                    👤 Add New Staff
                </button>
                <button class="btn-add-course" id="btnAddCourse">
                    📚 Add New Subject
                </button>
                <button class="btn-create" id="btnCreateAssignment">
                    ➕ Create Assignment
                </button>
            </div>
        </div>
        
        <div id="staffContainer">
            <!-- Staff assignments will be loaded here dynamically -->
        </div>
    </div>

    <!-- Create Assignment Modal -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2>Create Subject Assignment</h2>
                <button class="btn-close" id="btnCloseModal">✕</button>
            </div>
            <div class="modal-body">
                <form id="formAssignment">
                    <div class="form-group">
                        <label for="selectStaff">Staff Member</label>
                        <select id="selectStaff" class="form-control" required>
                            <option value="">-- Select Staff --</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="selectCourse">Subject</label>
                        <select id="selectCourse" class="form-control" required>
                            <option value="">-- Select Subject --</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="selectSession">Session</label>
                        <select id="selectSession" class="form-control" required>
                            <option value="">-- Select Session --</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="txtCredits">Credits</label>
                        <input type="text" id="txtCredits" class="form-control" readonly placeholder="Auto-filled">
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" id="btnCancel">Cancel</button>
                        <button type="submit" class="btn-submit">Create Assignment</button>
                    </div>
                </form>
                
                <div class="message-container" id="messageContainer"></div>
            </div>
        </div>
    </div>

    <!-- Add Staff Modal -->
    <div class="modal-overlay" id="modalStaff">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2>Add New Staff Member</h2>
                <button class="btn-close" id="btnCloseStaffModal">✕</button>
            </div>
            <div class="modal-body">
                <form id="formStaff">
                    <div class="form-group">
                        <label for="txtStaffName">Staff Name</label>
                        <input type="text" id="txtStaffName" class="form-control" 
                               required placeholder="Enter full name" autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label for="txtStaffUsername">Username</label>
                        <input type="text" id="txtStaffUsername" class="form-control" 
                               required placeholder="Enter username (unique)" autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label for="txtStaffPassword">Password</label>
                        <input type="password" id="txtStaffPassword" class="form-control" 
                               required placeholder="Enter password" autocomplete="new-password">
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" id="btnCancelStaff">Cancel</button>
                        <button type="submit" class="btn-submit">Add Staff</button>
                    </div>
                </form>
                
                <div class="message-container" id="messageStaffContainer"></div>
            </div>
        </div>
    </div>

    <!-- Add Course Modal -->
    <div class="modal-overlay" id="modalCourse">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2>Add New Course</h2>
                <button class="btn-close" id="btnCloseCourseModal">✕</button>
            </div>
            <div class="modal-body">
                <form id="formCourse">
                    <div class="form-group">
                        <label for="selectCourseSessionInput">Session</label>
                        <select id="selectCourseSessionInput" class="form-control" required>
                            <option value="">-- Select Session --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="txtCourseCode">Course Code</label>
                        <input type="text" id="txtCourseCode" class="form-control" 
                               required placeholder="e.g., CS101" autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label for="txtCourseTitle">Course Title</label>
                        <input type="text" id="txtCourseTitle" class="form-control" 
                               required placeholder="e.g., Introduction to Programming" autocomplete="off">
                    </div>
                    
                    <div class="form-group">
                        <label for="txtCourseCredit">Credits</label>
                        <input type="number" id="txtCourseCredit" class="form-control" 
                               required placeholder="e.g., 3" min="1" max="10" autocomplete="off">
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" id="btnCancelCourse">Cancel</button>
                        <button type="submit" class="btn-submit">Add Course</button>
                    </div>
                </form>
                
                <div class="message-container" id="messageCourseContainer"></div>
            </div>
        </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/admin.js"></script>
</body>
</html>
