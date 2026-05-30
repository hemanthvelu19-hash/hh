<?php
/**
 * Add Hall Page
 * -------------
 * Presents a form to create a new exam hall record with the following fields:
 *   - Hall Name  (text, e.g. "Hall A" or "Main Auditorium")
 *   - Capacity   (number, minimum 1)
 *
 * The form POSTs to ../actions/hall_action.php with action=add.
 * Client-side validation is handled by validateHallForm() (defined in footer.php).
 * Server-side validation and duplicate-name checks happen in the action handler.
 */

// --- Bootstrap: DB connection & auth guard ---
require_once '../config/database.php';

// Redirect unauthenticated users to login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Page metadata ---
$page_title   = 'Add Hall';
$current_page = 'halls';   // Keeps "Halls" highlighted in the sidebar

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + back navigation -->
    <div class="content-header">
        <h1>🏛️ Add Hall</h1>
        <a href="halls.php" class="btn btn-secondary">← Back to Halls</a>
    </div>

    <div class="content-body">
        <div class="form-container">

            <!--
                Hall creation form
                - method="POST"  → data sent in request body (not URL)
                - onsubmit       → client-side validation before submission
                - hidden 'action' field tells the handler which operation to perform
            -->
            <form action="../actions/hall_action.php" method="POST" onsubmit="return validateHallForm(this)">
                <!-- Action identifier for the back-end switch/case -->
                <input type="hidden" name="action" value="add">

                <!-- === Row 1: Hall Name & Capacity === -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="hall_name">Hall Name</label>
                        <input type="text"
                               id="hall_name"
                               name="hall_name"
                               class="form-control"
                               placeholder="e.g., Hall A"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="capacity">Capacity</label>
                        <input type="number"
                               id="capacity"
                               name="capacity"
                               class="form-control"
                               placeholder="e.g., 60"
                               min="1"
                               required>
                    </div>
                </div>

                <!-- === Form action buttons === -->
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Add Hall</button>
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
