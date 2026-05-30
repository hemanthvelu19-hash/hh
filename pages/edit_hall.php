<?php
/**
 * Edit Hall Page
 * --------------
 * Loads an existing hall by `id` (passed via query string) and displays
 * a pre-filled form so the admin can modify:
 *   - Hall Name
 *   - Capacity
 *
 * On submit, the form POSTs to ../actions/hall_action.php with action=edit.
 * The hidden `id` field tells the handler which record to UPDATE.
 *
 * If the ID is missing, invalid, or points to a nonexistent record, the user
 * is redirected back to the hall listing with an error flash message.
 */

// --- Bootstrap: DB connection & auth guard ---
require_once '../config/database.php';

// Redirect unauthenticated users to login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Validate the incoming hall ID from the URL ---
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    // Invalid or missing ID — redirect with error
    $_SESSION['error'] = 'Invalid hall ID.';
    header('Location: halls.php');
    exit;
}

// --- Fetch the hall record using a prepared statement ---
$stmt = $conn->prepare("SELECT * FROM halls WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

// If no matching record exists, bail out
if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Hall not found.';
    header('Location: halls.php');
    exit;
}

// Store the hall data for use in the form below
$hall = $result->fetch_assoc();

// --- Page metadata ---
$page_title   = 'Edit Hall';
$current_page = 'halls';   // Keeps "Halls" highlighted in the sidebar

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + back navigation -->
    <div class="content-header">
        <h1>✏️ Edit Hall</h1>
        <a href="halls.php" class="btn btn-secondary">← Back to Halls</a>
    </div>

    <div class="content-body">
        <div class="form-container">

            <!--
                Hall edit form
                - Identical layout to the add form, but every field is pre-filled
                  with the current values from $hall.
                - A hidden 'id' field is included so the action handler knows
                  which record to update.
            -->
            <form action="../actions/hall_action.php" method="POST" onsubmit="return validateHallForm(this)">
                <!-- Action identifier for the back-end switch/case -->
                <input type="hidden" name="action" value="edit">
                <!-- Primary key of the record being edited -->
                <input type="hidden" name="id" value="<?php echo $hall['id']; ?>">

                <!-- === Row 1: Hall Name & Capacity (pre-filled) === -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="hall_name">Hall Name</label>
                        <input type="text"
                               id="hall_name"
                               name="hall_name"
                               class="form-control"
                               value="<?php echo htmlspecialchars($hall['hall_name']); ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="capacity">Capacity</label>
                        <input type="number"
                               id="capacity"
                               name="capacity"
                               class="form-control"
                               value="<?php echo htmlspecialchars($hall['capacity']); ?>"
                               min="1"
                               required>
                    </div>
                </div>

                <!-- === Form action buttons === -->
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Update Hall</button>
                    <a href="halls.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>

        </div>
        <!-- /form-container -->
    </div>
    <!-- /content-body -->
</div>
<!-- /main-content -->

<?php require_once '../includes/footer.php'; ?>
