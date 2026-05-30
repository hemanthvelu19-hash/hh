<?php
/**
 * Subjects Listing Page
 * ---------------------
 * Displays all subjects in a searchable data table with options to:
 *   - Add a new subject (links to add_subject.php)
 *   - Edit an existing subject (links to edit_subject.php?id=...)
 *   - Delete a subject (triggers confirmDelete() JS, calls subject_action.php)
 *
 * Subjects are sorted by exam_date ascending so upcoming exams appear first.
 * The exam_date is formatted as "dd Mon YYYY" (e.g., "15 Jun 2026") for readability.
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
$page_title   = 'Subjects';
$current_page = 'subjects';   // Highlights the correct sidebar link

// --- Fetch every subject, ordered by exam date ascending ---
$result = $conn->query("SELECT * FROM subjects ORDER BY exam_date ASC");

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + primary action button -->
    <div class="content-header">
        <h1>📚 Subjects</h1>
        <a href="add_subject.php" class="btn btn-success">+ Add Subject</a>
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

        <!-- ===== Subject Data Table ===== -->
        <div class="table-container">

            <!-- Table toolbar: title + live search input -->
            <div class="table-header">
                <h2>All Subjects</h2>
                <div class="search-box">
                    <!-- searchTable() is a global JS helper defined in footer.php -->
                    <input type="text"
                           id="searchInput"
                           placeholder="Search subjects..."
                           onkeyup="searchTable('searchInput', 'subjectsTable')">
                </div>
            </div>

            <div class="table-responsive">
                <?php if ($result->num_rows > 0): ?>
                <!-- Render the table only when rows exist -->
                <table class="data-table" id="subjectsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject Name</th>
                            <th>Exam Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <!-- Sequential row number -->
                            <td><?php echo $i++; ?></td>

                            <!-- Subject name — escaped with htmlspecialchars to prevent XSS -->
                            <td><?php echo htmlspecialchars($row['sub_name']); ?></td>

                            <!-- Exam date formatted as "dd Mon YYYY" for readability -->
                            <td>
                                <span class="badge badge-primary">
                                    <?php echo date('d M Y', strtotime($row['exam_date'])); ?>
                                </span>
                            </td>

                            <!-- Action buttons: Edit (GET) and Delete (JS confirmation) -->
                            <td>
                                <div class="btn-group">
                                    <a href="edit_subject.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <!-- confirmDelete() shows a confirmation dialog before proceeding -->
                                    <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete('../actions/subject_action.php?action=delete&id=<?php echo $row['id']; ?>', '<?php echo htmlspecialchars($row['sub_name']); ?>')">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <?php else: ?>
                <!-- Empty-state placeholder when no subjects exist yet -->
                <div class="empty-state">
                    <span class="empty-icon">📚</span>
                    <p>No subjects found. Add your first subject!</p>
                    <a href="add_subject.php" class="btn btn-primary">+ Add Subject</a>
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
