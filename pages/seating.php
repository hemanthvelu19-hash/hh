<?php
/**
 * Seating Allocation Page
 * Allows admin to generate and manage seating arrangements
 * for exams by selecting a subject and triggering the allocation algorithm.
 * 
 * Features:
 * - Overview stats (total students, halls, capacity, allocated seats)
 * - Subject selection dropdown with auto-submit on change
 * - Generate and clear seating controls
 * - Hall-wise allocation display with student details
 * 
 * DBMS Concepts: Uses prepared statements for parameterized queries,
 * JOIN operations across seating/students tables, and aggregate COUNT queries.
 */

// ─── Bootstrap: DB connection & auth check ──────────────────────────────────
require_once '../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../index.php'); exit; }

// ─── Page metadata for header/sidebar includes ─────────────────────────────
$page_title = 'Seating Allocation';
$current_page = 'seating';

// ─── Fetch all subjects for the dropdown selector ──────────────────────────
// Ordered by exam date so upcoming exams appear first
$subjects = $conn->query("SELECT * FROM subjects ORDER BY exam_date ASC");

// ─── Fetch all halls and compute total seating capacity ─────────────────────
$halls = $conn->query("SELECT * FROM halls ORDER BY hall_name ASC");
$total_capacity = 0;
$hall_list = [];
while ($h = $halls->fetch_assoc()) {
    $total_capacity += $h['capacity'];
    $hall_list[] = $h;
}

// ─── Get total student count for the stats overview ─────────────────────────
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];

// ─── Check if a subject is selected via query string ────────────────────────
// If selected, count how many seats have already been allocated for it
$selected_subject = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
$allocated_count = 0;
if ($selected_subject > 0) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM seating WHERE subject_id = ?");
    $stmt->bind_param('i', $selected_subject);
    $stmt->execute();
    $allocated_count = $stmt->get_result()->fetch_assoc()['count'];
}

// ─── Include layout partials ────────────────────────────────────────────────
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="main-content">
    <!-- ─── Page Header ──────────────────────────────────────────────────── -->
    <div class="content-header">
        <h1>💺 Seating Allocation</h1>
    </div>
    
    <div class="content-body">
        <!-- ─── Flash Messages ───────────────────────────────────────────── -->
        <!-- Display success/error messages set by seating_action.php -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">✅ <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">❌ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <!-- ─── Overview Stats Grid ──────────────────────────────────────── -->
        <!-- Shows key metrics at a glance: students, halls, capacity, and
             allocated seats (only when a subject is selected) -->
        <div class="stats-grid" style="margin-bottom:24px;">
            <div class="stat-card">
                <span class="stat-icon">👨🎓</span>
                <div class="stat-value"><?php echo $total_students; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon">🏛️</span>
                <div class="stat-value"><?php echo count($hall_list); ?></div>
                <div class="stat-label">Available Halls</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon">💺</span>
                <div class="stat-value"><?php echo $total_capacity; ?></div>
                <div class="stat-label">Total Capacity</div>
            </div>
            <?php if ($selected_subject > 0): ?>
            <!-- This card only appears when viewing a specific subject -->
            <div class="stat-card">
                <span class="stat-icon">✅</span>
                <div class="stat-value"><?php echo $allocated_count; ?></div>
                <div class="stat-label">Seats Allocated</div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- ─── Seating Controls Panel ───────────────────────────────────── -->
        <!-- Subject selector + Generate/Clear buttons -->
        <div class="seating-controls">
            <h2 style="font-size:1.1rem;font-weight:600;margin-bottom:16px;">Generate Seating Arrangement</h2>
            <form action="../actions/seating_action.php" method="POST">
                <div class="form-row" style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap;">
                    <!-- Subject dropdown: lists all subjects with their exam dates -->
                    <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0;">
                        <label for="subject_id">Select Subject / Exam</label>
                        <select id="subject_id" name="subject_id" class="form-control" required>
                            <option value="">Choose a subject...</option>
                            <?php
                            // Reset the result pointer to iterate subjects again
                            $subjects->data_seek(0);
                            while ($sub = $subjects->fetch_assoc()):
                            ?>
                                <option value="<?php echo $sub['id']; ?>" <?php echo ($selected_subject == $sub['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sub['sub_name']); ?> (<?php echo date('d M Y', strtotime($sub['exam_date'])); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <!-- Action buttons: Generate creates new seating, Clear removes existing -->
                    <div style="display:flex;gap:8px;margin-bottom:0;">
                        <button type="submit" name="action" value="generate" class="btn btn-primary">🔄 Generate Seating</button>
                        <button type="submit" name="action" value="clear" class="btn btn-danger" onclick="return confirm('Are you sure you want to clear all seating for this subject?')">🗑️ Clear Seating</button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- ─── Current Allocation Display ───────────────────────────────── -->
        <!-- When a subject is selected and has allocations, show hall-wise tables -->
        <?php if ($selected_subject > 0 && $allocated_count > 0): ?>
            <?php
            // Iterate through each hall and display students allocated to it
            foreach ($hall_list as $hall) {
                // JOIN seating with students to get student details for each seat
                $stmt = $conn->prepare("
                    SELECT s.seat_number, st.student_id, st.name, st.department, st.year
                    FROM seating s
                    JOIN students st ON s.student_id = st.id
                    WHERE s.hall_id = ? AND s.subject_id = ?
                    ORDER BY s.seat_number ASC
                ");
                $stmt->bind_param('ii', $hall['id'], $selected_subject);
                $stmt->execute();
                $seats = $stmt->get_result();
                
                // Only render a hall section if it has allocated seats
                if ($seats->num_rows > 0) {
                    echo '<div class="hall-section">';
                    echo '<h3>🏛️ ' . htmlspecialchars($hall['hall_name']) . ' (Capacity: ' . $hall['capacity'] . ' | Allocated: ' . $seats->num_rows . ')</h3>';
                    echo '<div class="table-responsive"><table class="data-table"><thead><tr><th>Seat No.</th><th>Student ID</th><th>Name</th><th>Department</th><th>Year</th></tr></thead><tbody>';
                    while ($seat = $seats->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td><span class="badge badge-primary">' . htmlspecialchars($seat['seat_number']) . '</span></td>';
                        echo '<td>' . htmlspecialchars($seat['student_id']) . '</td>';
                        echo '<td>' . htmlspecialchars($seat['name']) . '</td>';
                        echo '<td>' . htmlspecialchars($seat['department']) . '</td>';
                        echo '<td>Year ' . htmlspecialchars($seat['year']) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div></div>';
                }
            }
            ?>
        <?php elseif ($selected_subject > 0): ?>
            <!-- Empty state: subject selected but no seating generated yet -->
            <div class="empty-state">
                <span class="empty-icon">💺</span>
                <p>No seating allocated for this subject yet. Click "Generate Seating" to create the arrangement.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ─── Auto-submit on subject change ────────────────────────────────────── -->
<!-- When the user picks a different subject from the dropdown,
     automatically navigate to show that subject's allocation status -->
<script>
document.getElementById('subject_id').addEventListener('change', function() {
    if (this.value) window.location.href = 'seating.php?subject_id=' + this.value;
});
</script>

<?php require_once '../includes/footer.php'; ?>
