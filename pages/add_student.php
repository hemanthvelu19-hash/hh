<?php
/**
 * Add Student Page
 * ----------------
 * Presents a form to create a new student record with the following fields:
 *   - Student ID  (text, e.g. "CSE001")
 *   - Full Name   (text)
 *   - Department  (select: CSE, ECE, EEE, MECH, CIVIL, IT)
 *   - Year        (select: 1–4)
 *
 * The form POSTs to ../actions/student_action.php with action=add.
 * Client-side validation is handled by validateStudentForm() (defined in footer.php).
 * Server-side validation and duplicate-ID checks happen in the action handler.
 */

// --- Bootstrap: DB connection & auth guard ---
require_once '../config/database.php';

// Redirect unauthenticated users to login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Page metadata ---
$page_title   = 'Add Student';
$current_page = 'students';   // Keeps "Students" highlighted in the sidebar

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + back navigation -->
    <div class="content-header">
        <h1>👨‍🎓 Add Student</h1>
        <a href="students.php" class="btn btn-secondary">← Back to Students</a>
    </div>

    <div class="content-body">
        <div class="form-container">

            <!--
                Student creation form
                - method="POST"  → data sent in request body (not URL)
                - onsubmit       → client-side validation before submission
                - hidden 'action' field tells the handler which operation to perform
            -->
            <form action="../actions/student_action.php" method="POST" onsubmit="return validateStudentForm(this)">
                <!-- Action identifier for the back-end switch/case -->
                <input type="hidden" name="action" value="add">

                <!-- === Row 1: Student ID & Full Name === -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <input type="text"
                               id="student_id"
                               name="student_id"
                               class="form-control"
                               placeholder="e.g., CSE001"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control"
                               placeholder="Enter full name"
                               required>
                    </div>
                </div>

                <!-- === Row 2: Department & Year === -->
                <div class="form-row">
                    <!-- Department dropdown — six engineering departments -->
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" class="form-control" required>
                            <option value="">Select Department</option>
                            <option value="CSE">CSE - Computer Science</option>
                            <option value="ECE">ECE - Electronics &amp; Comm.</option>
                            <option value="EEE">EEE - Electrical</option>
                            <option value="MECH">MECH - Mechanical</option>
                            <option value="CIVIL">CIVIL - Civil</option>
                            <option value="IT">IT - Information Technology</option>
                        </select>
                    </div>

                    <!-- Year dropdown — 1st through 4th -->
                    <div class="form-group">
                        <label for="year">Year</label>
                        <select id="year" name="year" class="form-control" required>
                            <option value="">Select Year</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                </div>

                <!-- === Form action buttons === -->
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Add Student</button>
                    <a href="students.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>

        </div>
        <!-- /form-container -->
    </div>
    <!-- /content-body -->
</div>
<!-- /main-content -->

<?php require_once '../includes/footer.php'; ?>
