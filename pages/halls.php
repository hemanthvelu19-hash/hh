<?php
/**
 * Halls Listing Page
 * ------------------
 * Displays all exam halls in a searchable data table with options to:
 *   - Add a new hall (links to add_hall.php)
 *   - Edit an existing hall (links to edit_hall.php?id=...)
 *   - Delete a hall (triggers confirmDelete() JS, calls hall_action.php)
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
$page_title   = 'Halls';
$current_page = 'halls';   // Highlights the correct sidebar link

// --- Fetch every hall, ordered alphabetically by hall_name ---
$result = $conn->query("SELECT * FROM halls ORDER BY hall_name ASC");

// --- Include shared layout partials ---
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- ========== MAIN CONTENT AREA ========== -->
<div class="main-content">

    <!-- Page heading + primary action button -->
    <div class="content-header">
        <h1>🏛️ Halls</h1>
        <a href="add_hall.php" class="btn btn-success">+ Add Hall</a>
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

        <!-- ===== Hall Data Table ===== -->
        <div class="table-container">

            <!-- Table toolbar: title + live search input -->
            <div class="table-header">
                <h2>All Halls</h2>
                <div class="search-box">
                    <!-- searchTable() is a global JS helper defined in footer.php -->
                    <input type="text"
                           id="searchInput"
                           placeholder="Search halls..."
                           onkeyup="searchTable('searchInput', 'hallsTable')">
                </div>
            </div>

            <div class="table-responsive">
                <?php if ($result->num_rows > 0): ?>
                <!-- Render the table only when rows exist -->
                <table class="data-table" id="hallsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Hall Name</th>
                            <th>Capacity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <!-- Sequential row number -->
                            <td><?php echo $i++; ?></td>

                            <!-- Hall name — escaped with htmlspecialchars to prevent XSS -->
                            <td><?php echo htmlspecialchars($row['hall_name']); ?></td>

                            <!-- Capacity displayed as a badge for visual distinction -->
                            <td>
                                <span class="badge badge-primary">
                                    <?php echo htmlspecialchars($row['capacity']); ?>
                                </span>
                            </td>

                            <!-- Action buttons: Edit (GET) and Delete (JS confirmation) -->
                            <td>
                                <div class="btn-group">
                                    <a href="edit_hall.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <!-- confirmDelete() shows a confirmation dialog before proceeding -->
                                    <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete('../actions/hall_action.php?action=delete&id=<?php echo $row['id']; ?>', '<?php echo htmlspecialchars($row['hall_name']); ?>')">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <?php else: ?>
                <!-- Empty-state placeholder when no halls exist yet -->
                <div class="empty-state">
                    <span class="empty-icon">🏛️</span>
                    <p>No halls found. Add your first hall!</p>
                    <a href="add_hall.php" class="btn btn-primary">+ Add Hall</a>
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
