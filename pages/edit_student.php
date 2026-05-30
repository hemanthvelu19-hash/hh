<?php
/**
 * Edit Student Page
 * -----------------
 * Loads an existing student by `id` (passed via query string) and displays
 * a pre-filled form so the admin can modify:
 *   - Student ID
 *   - Full Name
 *   - Department
 *   - Year
 *
 * On submit, the form POSTs to ../actions/student_action.php with action=edit.
 * The hidden `id` field tells the handler which record to UPDATE.
 *
 * If the ID is missing, invalid, or points to a nonexistent record, the user
 * is redirected back to the student listing with an error flash message.
 */

// --- Bootstrap: DB connection & auth guard ---
require_once '../config/database.php';

// Redirect unauthenticated users to login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Validate the incoming student ID from the URL ---
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    // Invalid or missing ID — redirect with error
    $_SESSION['error'] = 'Invalid student ID.';
    header('Location: students.php');
    exit;
}

// --- Fetch the student record using a prepared statement ---
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

// If no matching record exists, bail out
if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Student not found.';
    header('Location: students.php');
    exit;
}

// Store the student data for use in the form below
$student = $result->fetch_assoc();

// --- Page metadata ---
$page_title   = 'Edit Student';
$current_page = 'students';   // Keeps "Students" highlighted in the sidebar

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + back navigation -->
    <div class="content-header">
        <h1>✏️ Edit Student</h1>
        <a href="students.php" class="btn btn-secondary">← Back to Students</a>
    </div>

    <div class="content-body">
        <div class="form-container">

            <!--
                Student edit form
                - Identical layout to the add form, but every field is pre-filled
                  with the current values from $student.
                - A hidden 'id' field is included so the action handler knows
                  which record to update.
            -->
            <form action="../actions/student_action.php" method="POST" onsubmit="return validateStudentForm(this)">
                <!-- Action identifier for the back-end switch/case -->
                <input type="hidden" name="action" value="edit">
                <!-- Primary key of the record being edited -->
                <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

                <!-- === Row 1: Student ID & Full Name (pre-filled) === -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <input type="text"
                               id="student_id"
                               name="student_id"
                               class="form-control"
                               value="<?php echo htmlspecialchars($student['student_id']); ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control"
                               value="<?php echo htmlspecialchars($student['name']); ?>"
                               required>
                    </div>
                </div>

                <!-- === Row 2: Department & Year (pre-selected) === -->
                <div class="form-row">
                    <!--
                        Department dropdown — we loop through a key=>label map
                        and mark the matching option as 'selected'.
                    -->
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" class="form-control" required>
                            <option value="">Select Department</option>
                            <?php
                            // Department code => human-readable label
                            $departments = [
                                'CSE'   => 'CSE - Computer Science',
                                'ECE'   => 'ECE - Electronics & Comm.',
                                'EEE'   => 'EEE - Electrical',
                                'MECH'  => 'MECH - Mechanical',
                                'CIVIL' => 'CIVIL - Civil',
                                'IT'    => 'IT - Information Technology',
                            ];

                            foreach ($departments as $key => $label) {
                                // Compare against the stored department value
                                $selected = ($student['department'] == $key) ? 'selected' : '';
                                echo "<option value=\"$key\" $selected>$label</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!--
                        Year dropdown — loop 1–4 and mark the matching value
                        as 'selected'. Ordinal suffixes (st/nd/rd/th) are
                        computed inline.
                    -->
                    <div class="form-group">
                        <label for="year">Year</label>
                        <select id="year" name="year" class="form-control" required>
                            <option value="">Select Year</option>
                            <?php for ($y = 1; $y <= 4; $y++): ?>
                                <option value="<?php echo $y; ?>"
                                        <?php echo ($student['year'] == $y) ? 'selected' : ''; ?>>
                                    <?php
                                    // Build ordinal suffix: 1st, 2nd, 3rd, 4th
                                    echo $y;
                                    echo ($y == 1) ? 'st' : (($y == 2) ? 'nd' : (($y == 3) ? 'rd' : 'th'));
                                    ?> Year
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <!-- === Form action buttons === -->
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Update Student</button>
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
