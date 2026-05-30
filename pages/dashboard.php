<?php
/**
 * Admin Dashboard
 * Displays an overview of the system with live statistics pulled from
 * the database and quick-action navigation cards for common tasks.
 *
 * Statistics shown:
 *  - Total Students   (from `students` table)
 *  - Exam Halls       (from `halls` table)
 *  - Subjects         (from `subjects` table)
 *  - Seat Allocations (from `seating` table)
 *
 * Quick Actions:
 *  - Manage Students, Halls, Subjects
 *  - Generate Seating
 *  - View Reports
 */

// ------------------------------------------------------------------
// Bootstrap: load database connection & start session
// ------------------------------------------------------------------
require_once '../config/database.php';

// ------------------------------------------------------------------
// Auth guard: redirect unauthenticated users to the login page
// ------------------------------------------------------------------
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// ------------------------------------------------------------------
// Page metadata consumed by header.php and sidebar.php
// $current_page highlights the active link in the sidebar navigation
// ------------------------------------------------------------------
$page_title  = 'Dashboard';
$current_page = 'dashboard';

// ------------------------------------------------------------------
// Fetch live statistics from the database
// Each query counts all rows in its respective table.
// ------------------------------------------------------------------
$total_students    = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_halls       = $conn->query("SELECT COUNT(*) as count FROM halls")->fetch_assoc()['count'];
$total_subjects    = $conn->query("SELECT COUNT(*) as count FROM subjects")->fetch_assoc()['count'];
$total_allocations = $conn->query("SELECT COUNT(*) as count FROM seating")->fetch_assoc()['count'];

// ------------------------------------------------------------------
// Include shared layout partials (header with <head>, sidebar nav)
// ------------------------------------------------------------------
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ================================================================
     MAIN CONTENT AREA
     Everything inside .main-content sits to the right of the sidebar.
     ================================================================ -->
<div class="main-content">

    <!-- ------------------------------------------------------------
         Content Header: page title and welcome greeting
         ------------------------------------------------------------ -->
    <div class="content-header">
        <h1>📊 Dashboard</h1>
        <p style="color:#64748b;">
            Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!
        </p>
    </div>

    <div class="content-body">

        <!-- ========================================================
             STATISTICS CARDS
             Four cards displayed in a responsive grid.
             Each card shows an icon, numeric value, and label.
             ======================================================== -->
        <div class="stats-grid">

            <!-- Students card -->
            <div class="stat-card">
                <span class="stat-icon">👨‍🎓</span>
                <div class="stat-value"><?php echo $total_students; ?></div>
                <div class="stat-label">Total Students</div>
            </div>

            <!-- Halls card -->
            <div class="stat-card">
                <span class="stat-icon">🏛️</span>
                <div class="stat-value"><?php echo $total_halls; ?></div>
                <div class="stat-label">Exam Halls</div>
            </div>

            <!-- Subjects card -->
            <div class="stat-card">
                <span class="stat-icon">📚</span>
                <div class="stat-value"><?php echo $total_subjects; ?></div>
                <div class="stat-label">Subjects</div>
            </div>

            <!-- Seat Allocations card -->
            <div class="stat-card">
                <span class="stat-icon">💺</span>
                <div class="stat-value"><?php echo $total_allocations; ?></div>
                <div class="stat-label">Seat Allocations</div>
            </div>
        </div>
        <!-- /stats-grid -->

        <!-- ========================================================
             QUICK ACTIONS
             Navigation shortcut cards linking to the main CRUD pages.
             Each card is an anchor wrapping an icon and label.
             ======================================================== -->
        <h2 style="font-size:1.25rem;font-weight:600;margin-bottom:16px;color:#1e293b;">
            Quick Actions
        </h2>

        <div class="quick-actions">

            <!-- Manage Students -->
            <a href="students.php" class="action-card">
                <span class="action-icon">👨‍🎓</span>
                <span class="action-label">Manage Students</span>
            </a>

            <!-- Manage Halls -->
            <a href="halls.php" class="action-card">
                <span class="action-icon">🏛️</span>
                <span class="action-label">Manage Halls</span>
            </a>

            <!-- Manage Subjects -->
            <a href="subjects.php" class="action-card">
                <span class="action-icon">📚</span>
                <span class="action-label">Manage Subjects</span>
            </a>

            <!-- Generate Seating -->
            <a href="seating.php" class="action-card">
                <span class="action-icon">💺</span>
                <span class="action-label">Generate Seating</span>
            </a>

            <!-- View Reports -->
            <a href="reports.php" class="action-card">
                <span class="action-icon">📋</span>
                <span class="action-label">View Reports</span>
            </a>
        </div>
        <!-- /quick-actions -->

    </div>
    <!-- /content-body -->
</div>
<!-- /main-content -->

<?php
// Include the shared footer (closing tags, scripts, etc.)
require_once '../includes/footer.php';
?>
