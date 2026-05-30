<?php
/**
 * Students Listing Page
 * ---------------------
 * Displays all students in a searchable data table with options to:
 *   - Add a new student (links to add_student.php)
 *   - Edit an existing student (links to edit_student.php?id=...)
 *   - Delete a student (triggers confirmDelete() JS, calls student_action.php)
 *
 * Flash messages ($_SESSION['success'] / $_SESSION['error']) are displayed
 * at the top and then cleared so they only show once.
 */

// --- Bootstrap: DB connection & auth guard ---
require_once '../config/database.php';

// Redirect unauthenticated users to login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Page metadata (used by header.php for <title> etc.) ---
$page_title  = 'Students';
$current_page = 'students';   // Highlights the correct sidebar link

// --- Fetch every student, ordered by their student_id for consistency ---
$result = $conn->query("SELECT * FROM students ORDER BY student_id ASC");

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + primary action button -->
    <div class="content-header">
        <h1>👨‍🎓 Students</h1>
        <a href="add_student.php" class="btn btn-success">+ Add Student</a>
    </div>

    <div class="content-body">

        <!-- ===== Flash Messages ===== -->
        <!-- Success message (green) — shown once, then removed from session -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                ✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <!-- Error message (red) — shown once, then removed from session -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                ❌ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- ===== Student Data Table ===== -->
        <div class="table-container">

            <!-- Table toolbar: title + live search input -->
            <div class="table-header">
                <h2>All Students</h2>
                <div class="search-box">
                    <!-- searchTable() is a global JS helper defined in footer.php -->
                    <input type="text"
                           id="searchInput"
                           placeholder="Search students..."
                           onkeyup="searchTable('searchInput', 'studentsTable')">
                </div>
            </div>

            <div class="table-responsive">
                <?php if ($result->num_rows > 0): ?>
                <!-- Render the table only when rows exist -->
                <table class="data-table" id="studentsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <!-- Sequential row number -->
                            <td><?php echo $i++; ?></td>

                            <!-- Student ID displayed as a badge for visual distinction -->
                            <td>
                                <span class="badge badge-primary">
                                    <?php echo htmlspecialchars($row['student_id']); ?>
                                </span>
                            </td>

                            <!-- All text outputs are escaped with htmlspecialchars to prevent XSS -->
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td>Year <?php echo htmlspecialchars($row['year']); ?></td>

                            <!-- Action buttons: Edit (GET) and Delete (JS confirmation) -->
                            <td>
                                <div class="btn-group">
                                    <a href="edit_student.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <!-- confirmDelete() shows a confirmation dialog before proceeding -->
                                    <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete('../actions/student_action.php?action=delete&id=<?php echo $row['id']; ?>', '<?php echo htmlspecialchars($row['name']); ?>')">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <?php else: ?>
                <!-- Empty-state placeholder when no students exist yet -->
                <div class="empty-state">
                    <span class="empty-icon">👨‍🎓</span>
                    <p>No students found. Add your first student!</p>
                    <a href="add_student.php" class="btn btn-primary">+ Add Student</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- /table-container -->

    </div>
    <!-- /content-body -->
</div>
<!-- /main-content -->

<?php require_once '../includes/footer.php'; ?>
