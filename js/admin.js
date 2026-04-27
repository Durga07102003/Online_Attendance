let coursesData = []; // Store courses for credit lookup

$(document).ready(function () {
    loadStaffAssignments();
    loadDropdownData();
    setupEventHandlers();
});

function setupEventHandlers() {
    // Open modal
    $('#btnCreateAssignment').click(function () {
        $('#modalOverlay').addClass('active');
        $('#messageContainer').removeClass('success error').hide();
        $('#formAssignment')[0].reset();
        $('#txtCredits').val('');
    });

    // Close modal
    $('#btnCloseModal, #btnCancel').click(function () {
        $('#modalOverlay').removeClass('active');
    });

    // Close modal on overlay click
    $('#modalOverlay').click(function (e) {
        if (e.target === this) {
            $(this).removeClass('active');
        }
    });

    // Auto-fill credits when course is selected
    $('#selectCourse').change(function () {
        const courseId = $(this).val();
        if (courseId) {
            const course = coursesData.find(c => c.id == courseId);
            if (course) {
                $('#txtCredits').val(course.credit + ' Credit' + (course.credit != 1 ? 's' : ''));
            }
        } else {
            $('#txtCredits').val('');
        }
    });

    // Handle form submission
    $('#formAssignment').submit(function (e) {
        e.preventDefault();
        submitAssignment();
    });

    // Staff Modal - Open
    $('#btnAddStaff').click(function () {
        $('#modalStaff').addClass('active');
        $('#messageStaffContainer').removeClass('success error').hide();
        $('#formStaff')[0].reset();
    });

    // Staff Modal - Close
    $('#btnCloseStaffModal, #btnCancelStaff').click(function () {
        $('#modalStaff').removeClass('active');
    });

    // Close staff modal on overlay click
    $('#modalStaff').click(function (e) {
        if (e.target === this) {
            $(this).removeClass('active');
        }
    });

    // Handle staff form submission
    $('#formStaff').submit(function (e) {
        e.preventDefault();
        submitStaff();
    });

    // Course Modal - Open
    $('#btnAddCourse').click(function () {
        $('#modalCourse').addClass('active');
        $('#messageCourseContainer').removeClass('success error').hide();
        $('#formCourse')[0].reset();
    });

    // Course Modal - Close
    $('#btnCloseCourseModal, #btnCancelCourse').click(function () {
        $('#modalCourse').removeClass('active');
    });

    // Close course modal on overlay click
    $('#modalCourse').click(function (e) {
        if (e.target === this) {
            $(this).removeClass('active');
        }
    });

    // Handle course form submission
    $('#formCourse').submit(function (e) {
        e.preventDefault();
        submitCourse();
    });
}

function loadDropdownData() {
    $.ajax({
        url: 'ajaxhandler/get_dropdown_data.php',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                populateDropdowns(response);
            } else {
                console.error('Failed to load dropdown data:', response.error);
            }
        },
        error: function (xhr, status, error) {
            console.error('Error loading dropdown data:', error);
        }
    });
}

function populateDropdowns(data) {
    // Store courses for later use
    coursesData = data.courses;

    // Populate staff dropdown
    const staffSelect = $('#selectStaff');
    staffSelect.find('option:not(:first)').remove();
    data.faculty.forEach(faculty => {
        staffSelect.append(`<option value="${faculty.id}">${escapeHtml(faculty.name)}</option>`);
    });

    // Populate course dropdown
    const courseSelect = $('#selectCourse');
    courseSelect.find('option:not(:first)').remove();
    data.courses.forEach(course => {
        courseSelect.append(
            `<option value="${course.id}">${escapeHtml(course.code)} - ${escapeHtml(course.title)}</option>`
        );
    });

    // Populate session dropdown
    const sessionSelect = $('#selectSession');
    const courseSessionSelect = $('#selectCourseSessionInput'); // New dropdown in Add Course modal

    sessionSelect.find('option:not(:first)').remove();
    courseSessionSelect.find('option:not(:first)').remove();

    data.sessions.forEach(session => {
        const optionHtml = `<option value="${session.id}">${session.year} ${escapeHtml(session.term)}</option>`;
        sessionSelect.append(optionHtml);
        courseSessionSelect.append(optionHtml);
    });
}

function submitAssignment() {
    const formData = {
        faculty_id: $('#selectStaff').val(),
        course_id: $('#selectCourse').val(),
        session_id: $('#selectSession').val()
    };

    // Clear previous messages
    $('#messageContainer').removeClass('success error').hide();

    $.ajax({
        url: 'ajaxhandler/add_assignment.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                showMessage(response.message || 'Assignment created successfully!', 'success');
                $('#formAssignment')[0].reset();
                $('#txtCredits').val('');

                // Refresh staff list after 1.5 seconds
                setTimeout(function () {
                    loadStaffAssignments();
                    $('#modalOverlay').removeClass('active');
                }, 1500);
            } else {
                showMessage(response.error || 'Failed to create assignment', 'error');
            }
        },
        error: function (xhr, status, error) {
            showMessage('Unable to connect to server: ' + error, 'error');
        }
    });
}

function showMessage(message, type) {
    const container = $('#messageContainer');
    container.text(message);
    container.removeClass('success error');
    container.addClass(type);
    container.show();
}

function submitStaff() {
    const formData = {
        name: $('#txtStaffName').val().trim(),
        username: $('#txtStaffUsername').val().trim(),
        password: $('#txtStaffPassword').val()
    };

    // Clear previous messages
    $('#messageStaffContainer').removeClass('success error').hide();

    $.ajax({
        url: 'ajaxhandler/add_staff.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                showStaffMessage(response.message || 'Staff member added successfully!', 'success');
                $('#formStaff')[0].reset();

                // Refresh staff list and dropdown after 1.5 seconds
                setTimeout(function () {
                    loadStaffAssignments();
                    loadDropdownData(); // Refresh dropdowns to include new staff
                    $('#modalStaff').removeClass('active');
                }, 1500);
            } else {
                showStaffMessage(response.error || 'Failed to add staff member', 'error');
            }
        },
        error: function (xhr, status, error) {
            showStaffMessage('Unable to connect to server: ' + error, 'error');
        }
    });
}

function showStaffMessage(message, type) {
    const container = $('#messageStaffContainer');
    container.text(message);
    container.removeClass('success error');
    container.addClass(type);
    container.show();
}

function submitCourse() {
    const formData = {
        code: $('#txtCourseCode').val().trim(),
        title: $('#txtCourseTitle').val().trim(),
        credit: $('#txtCourseCredit').val(),
        session_id: $('#selectCourseSessionInput').val()
    };

    // Clear previous messages
    $('#messageCourseContainer').removeClass('success error').hide();

    $.ajax({
        url: 'ajaxhandler/add_course.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                showCourseMessage(response.message || 'Course added successfully!', 'success');
                $('#formCourse')[0].reset();

                // Refresh dropdown data after 1.5 seconds
                setTimeout(function () {
                    loadDropdownData(); // Refresh dropdowns to include new course
                    $('#modalCourse').removeClass('active');
                }, 1500);
            } else {
                showCourseMessage(response.error || 'Failed to add course', 'error');
            }
        },
        error: function (xhr, status, error) {
            showCourseMessage('Unable to connect to server: ' + error, 'error');
        }
    });
}

function showCourseMessage(message, type) {
    const container = $('#messageCourseContainer');
    container.text(message);
    container.removeClass('success error');
    container.addClass(type);
    container.show();
}

function loadStaffAssignments() {
    // Show loading state
    $('#staffContainer').html(`
        <div class="loading-container">
            <div class="spinner"></div>
        </div>
    `);

    $.ajax({
        url: 'ajaxhandler/get_staff_assignments.php',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                renderStaffAssignments(response.data);
            } else {
                showError(response.error || 'Failed to load staff assignments');
            }
        },
        error: function (xhr, status, error) {
            showError('Unable to connect to server: ' + error);
        }
    });
}

function renderStaffAssignments(staffData) {
    const container = $('#staffContainer');

    if (!staffData || staffData.length === 0) {
        container.html(`
            <div class="empty-state">
                <h3>No Staff Found</h3>
                <p>There are currently no staff members in the system.</p>
            </div>
        `);
        return;
    }

    let html = '<div class="staff-grid">';

    staffData.forEach(staff => {
        const assignmentCount = staff.assignments.length;

        html += `
            <div class="staff-card">
                <div class="staff-header">
                    <div class="header-top">
                        <h2 class="staff-name">${escapeHtml(staff.faculty_name)}</h2>
                        <button class="btn-delete-staff" data-id="${staff.faculty_id}" title="Delete Staff Member">🗑️</button>
                    </div>
                    <div class="staff-username">@${escapeHtml(staff.user_name)}</div>
                    <div class="assignment-count">
                        ${assignmentCount} Subject${assignmentCount !== 1 ? 's' : ''} Assigned
                    </div>
                </div>
        `;

        if (assignmentCount > 0) {
            html += '<div class="assignments-list">';

            staff.assignments.forEach(assignment => {
                html += `
                    <div class="assignment-item" 
                         data-faculty-id="${staff.faculty_id}" 
                         data-course-id="${assignment.course_id}"
                         data-session-id="${assignment.session_id}">
                        <button class="btn-delete-assignment" title="Delete Assignment">🗑️</button>
                        <div class="course-code">${escapeHtml(assignment.course_code)}</div>
                        <div class="course-title">${escapeHtml(assignment.course_title)}</div>
                        <div class="course-meta">
                            <span class="session-badge">${assignment.session_year} ${escapeHtml(assignment.session_term)}</span>
                            <span class="credit-badge">${assignment.course_credit} Credit${assignment.course_credit !== 1 ? 's' : ''}</span>
                        </div>
                    </div>
                `;
            });

            html += '</div>';
        } else {
            html += `
                <div class="no-assignments">
                    <p>No subject assignments yet</p>
                </div>
            `;
        }

        html += '</div>';
    });

    html += '</div>';

    container.html(html);

    // Handle staff deletion
    $(document).off('click', '.btn-delete-staff').on('click', '.btn-delete-staff', function (e) {
        e.stopPropagation();
        const facultyId = $(this).data('id');
        const facultyName = $(this).closest('.staff-header').find('.staff-name').text();

        if (confirm(`Are you sure you want to delete ${facultyName}?\n\nThis will permanently remove the staff member and ALL their course assignments.\n\nType 'DELETE' to confirm.`)) {
            deleteStaff(facultyId);
        }
    });

    // Handle assignment deletion
    $(document).off('click', '.btn-delete-assignment').on('click', '.btn-delete-assignment', function (e) {
        e.stopPropagation();
        const item = $(this).closest('.assignment-item');
        const facultyId = item.data('faculty-id');
        const courseId = item.data('course-id');
        const sessionId = item.data('session-id');

        if (confirm('Are you sure you want to delete this assignment?')) {
            deleteAssignment(facultyId, courseId, sessionId);
        }
    });
}

function showError(message) {
    $('#staffContainer').html(`
        <div class="error-message">
            <strong>Error:</strong> ${escapeHtml(message)}
        </div>
    `);
}

function deleteAssignment(facultyId, courseId, sessionId) {
    // Confirm deletion
    if (!confirm('Are you sure you want to delete this assignment?')) {
        return;
    }

    $.ajax({
        url: 'ajaxhandler/delete_assignment.php',
        type: 'POST',
        data: {
            faculty_id: facultyId,
            course_id: courseId,
            session_id: sessionId
        },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                // Show success message briefly
                alert(response.message || 'Assignment deleted successfully!');
                // Refresh the staff list
                loadStaffAssignments();
            } else {
                alert('Error: ' + (response.error || 'Failed to delete assignment'));
            }
        },
        error: function (xhr, status, error) {
            alert('Unable to connect to server: ' + error);
        }
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, m => map[m]);
}

function deleteStaff(facultyId) {
    $.ajax({
        url: 'ajaxhandler/delete_staff.php',
        type: 'POST',
        data: { faculty_id: facultyId },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                // Refresh list
                loadStaffAssignments();
                loadDropdownData();
            } else {
                alert(response.error || 'Failed to delete staff member');
            }
        },
        error: function (xhr, status, error) {
            alert('Unable to connect to server: ' + error);
        }
    });
}
