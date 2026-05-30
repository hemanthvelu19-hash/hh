<?php
/**
 * Edit Subject Page
 * -----------------
 * Loads an existing subject by `id` (passed via query string) and displays
 * a pre-filled form so the admin can modify:
 *   - Subject Name
 *   - Exam Date
 *
 * On submit, the form POSTs to ../actions/subject_action.php with action=edit.
 * The hidden `id` field tells the handler which record to UPDATE.
 *
 * If the ID is missing, invalid, or points to a nonexistent record, the user
 * is redirected back to the subject listing with an error flash message.
 */

// --- Bootstrap: DB connection & auth guard ---
require_once '../config/database.php';

// Redirect unauthenticated users to login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Validate the incoming subject ID from the URL ---
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    // Invalid or missing ID — redirect with error
    $_SESSION['error'] = 'Invalid subject ID.';
    header('Location: subjects.php');
    exit;
}

// --- Fetch the subject record using a prepared statement ---
$stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

// If no matching record exists, bail out
if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Subject not found.';
    header('Location: subjects.php');
    exit;
}

// Store the subject data for use in the form below
$subject = $result->fetch_assoc();

// --- Page metadata ---
$page_title   = 'Edit Subject';
$current_page = 'subjects';   // Keeps "Subjects" highlighted in the sidebar

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + back navigation -->
    <div class="content-header">
        <h1>✏️ Edit Subject</h1>
        <a href="subjects.php" class="btn btn-secondary">← Back to Subjects</a>
    </div>

    <div class="content-body">
        <div class="form-container">

            <!--
                Subject edit form
                - Identical layout to the add form, but every field is pre-filled
                  with the current values from $subject.
                - A hidden 'id' field is included so the action handler knows
                  which record to update.
            -->
            <form action="../actions/subject_action.php" method="POST" onsubmit="return validateSubjectForm(this)">
                <!-- Action identifier for the back-end switch/case -->
                <input type="hidden" name="action" value="edit">
                <!-- Primary key of the record being edited -->
                <input type="hidden" name="id" value="<?php echo $subject['id']; ?>">

                <!-- === Row 1: Subject Name & Exam Date (pre-filled) === -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="sub_name">Subject Name</label>
                        <input type="text"
                               id="sub_name"
                               name="sub_name"
                               class="form-control"
                               value="<?php echo htmlspecialchars($subject['sub_name']); ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="exam_date">Exam Date</label>
                        <!--
                            The date input expects YYYY-MM-DD format, which is
                            exactly how MySQL stores DATE values, so we can use
                            the raw value directly from the database.
                        -->
                        <input type="date"
                               id="exam_date"
                               name="exam_date"
                               class="form-control"
                               value="<?php echo $subject['exam_date']; ?>"
                               required>
                    </div>
                </div>

                <!-- === Form action buttons === -->
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Update Subject</button>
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
