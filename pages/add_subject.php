<?php
/**
 * Add Subject Page
 * ----------------
 * Presents a form to create a new subject record with the following fields:
 *   - Subject Name  (text, e.g. "Mathematics" or "Data Structures")
 *   - Exam Date     (date picker)
 *
 * The form POSTs to ../actions/subject_action.php with action=add.
 * Client-side validation is handled by validateSubjectForm() (defined in footer.php).
 * Server-side validation happens in the action handler.
 */

// --- Bootstrap: DB connection & auth guard ---
require_once '../config/database.php';

// Redirect unauthenticated users to login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Page metadata ---
$page_title   = 'Add Subject';
$current_page = 'subjects';   // Keeps "Subjects" highlighted in the sidebar

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + back navigation -->
    <div class="content-header">
        <h1>📚 Add Subject</h1>
        <a href="subjects.php" class="btn btn-secondary">← Back to Subjects</a>
    </div>

    <div class="content-body">
        <div class="form-container">

            <!--
                Subject creation form
                - method="POST"  → data sent in request body (not URL)
                - onsubmit       → client-side validation before submission
                - hidden 'action' field tells the handler which operation to perform
            -->
            <form action="../actions/subject_action.php" method="POST" onsubmit="return validateSubjectForm(this)">
                <!-- Action identifier for the back-end switch/case -->
                <input type="hidden" name="action" value="add">

                <!-- === Row 1: Subject Name & Exam Date === -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="sub_name">Subject Name</label>
                        <input type="text"
                               id="sub_name"
                               name="sub_name"
                               class="form-control"
                               placeholder="e.g., Mathematics"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="exam_date">Exam Date</label>
                        <input type="date"
                               id="exam_date"
                               name="exam_date"
                               class="form-control"
                               required>
                    </div>
                </div>

                <!-- === Form action buttons === -->
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Add Subject</button>
                    <a href="subjects.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>

        </div>
        <!-- /form-container -->
    </div>
    <!-- /content-body -->
</div>
<!-- /main-content -->

<?php require_once '../includes/footer.php'; ?>
