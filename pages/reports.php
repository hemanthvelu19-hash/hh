<?php
/**
 * Reports Page
 * =============
 * Displays hall-wise seating arrangements and provides
 * student seat search functionality.
 * 
 * Features:
 * - Search by Student ID or Name across ALL subjects
 * - Subject-specific hall-wise seating report
 * - Print button that links to the print-friendly report_print.php
 * - Responsive tables with badges for seat numbers
 * 
 * DBMS Concepts: Multi-table JOINs (seating + students + halls + subjects),
 * LIKE queries for search, and prepared statements throughout.
 */

// ─── Bootstrap: DB connection & auth check ──────────────────────────────────
require_once '../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../index.php'); exit; }

// ─── Page metadata for header/sidebar includes ─────────────────────────────
$page_title = 'Reports';
$current_page = 'reports';

// ─── Fetch all subjects for the report dropdown ────────────────────────────
$subjects = $conn->query("SELECT * FROM subjects ORDER BY exam_date ASC");

// ─── Get selected subject from query string ─────────────────────────────────
$selected_subject = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;

// ─── Fetch subject details if one is selected ───────────────────────────────
$subject_info = null;
if ($selected_subject > 0) {
    $stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
    $stmt->bind_param('i', $selected_subject);
    $stmt->execute();
    $subject_info = $stmt->get_result()->fetch_assoc();
}

// ─── Student Search Logic ───────────────────────────────────────────────────
// Searches across ALL subjects — returns every seat assignment for matching students
$search_result = null;
$search_query = trim($_GET['search'] ?? '');
if (!empty($search_query)) {
    $search_param = '%' . $search_query . '%';
    
    // 4-table JOIN: seating → students, halls, subjects
    // Allows searching by student_id or student name
    $stmt = $conn->prepare("
        SELECT s.seat_number, st.student_id, st.name, st.department, st.year,
               h.hall_name, sub.sub_name, sub.exam_date
        FROM seating s
        JOIN students st ON s.student_id = st.id
        JOIN halls h ON s.hall_id = h.id
        JOIN subjects sub ON s.subject_id = sub.id
        WHERE st.student_id LIKE ? OR st.name LIKE ?
        ORDER BY sub.exam_date, h.hall_name, s.seat_number
    ");
    $stmt->bind_param('ss', $search_param, $search_param);
    $stmt->execute();
    $search_result = $stmt->get_result();
}

// ─── Include layout partials ────────────────────────────────────────────────
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="main-content">
    <!-- ─── Page Header with Print Button ────────────────────────────────── -->
    <div class="content-header">
        <h1>📋 Reports</h1>
        <?php if ($selected_subject > 0 && $subject_info): ?>
            <!-- Print button links to the standalone print-friendly page -->
            <a href="report_print.php?subject_id=<?php echo $selected_subject; ?>" class="btn btn-primary" target="_blank">🖨️ Print Report</a>
        <?php endif; ?>
    </div>
    
    <div class="content-body">

        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- SECTION 1: Student Search                                      -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="seating-controls no-print" style="margin-bottom:24px;">
            <h2 style="font-size:1.1rem;font-weight:600;margin-bottom:16px;">🔍 Search Student Seat</h2>
            <form method="GET" action="reports.php">
                <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                    <!-- Search input: accepts Student ID or Name -->
                    <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0;">
                        <label for="search">Student ID or Name</label>
                        <input type="text" id="search" name="search" class="form-control" placeholder="Enter Student ID or Name..." value="<?php echo htmlspecialchars($search_query); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-bottom:0;">Search</button>
                    <!-- Clear button only shows when there's an active search -->
                    <?php if (!empty($search_query)): ?>
                        <a href="reports.php" class="btn btn-secondary" style="margin-bottom:0;">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- ─── Search Results Table ─────────────────────────────────────── -->
        <?php if ($search_result !== null): ?>
            <div class="table-container" style="margin-bottom:24px;">
                <div class="table-header">
                    <h2>Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h2>
                </div>
                <?php if ($search_result->num_rows > 0): ?>
                <!-- Results table: shows all seat assignments across all subjects -->
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Subject</th>
                                <th>Exam Date</th>
                                <th>Hall</th>
                                <th>Seat No.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $search_result->fetch_assoc()): ?>
                            <tr>
                                <td><span class="badge badge-primary"><?php echo htmlspecialchars($row['student_id']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['department']); ?></td>
                                <td><?php echo htmlspecialchars($row['sub_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['exam_date'])); ?></td>
                                <td><?php echo htmlspecialchars($row['hall_name']); ?></td>
                                <td><span class="badge badge-success"><?php echo htmlspecialchars($row['seat_number']); ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <!-- No results found for the search query -->
                <div class="empty-state">
                    <span class="empty-icon">🔍</span>
                    <p>No results found for "<?php echo htmlspecialchars($search_query); ?>"</p>
                </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        

        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- SECTION 2: Subject Selection for Hall-wise Report              -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="seating-controls no-print">
            <h2 style="font-size:1.1rem;font-weight:600;margin-bottom:16px;">📊 Hall-wise Seating Report</h2>
            <form method="GET" action="reports.php">
                <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                    <!-- Subject dropdown for selecting which exam's report to view -->
                    <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0;">
                        <label for="subject_id">Select Subject / Exam</label>
                        <select id="subject_id" name="subject_id" class="form-control" required>
                            <option value="">Choose a subject...</option>
                            <?php
                            // Reset result pointer so we can iterate subjects again
                            $subjects->data_seek(0);
                            while ($sub = $subjects->fetch_assoc()):
                            ?>
                                <option value="<?php echo $sub['id']; ?>" <?php echo ($selected_subject == $sub['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sub['sub_name']); ?> (<?php echo date('d M Y', strtotime($sub['exam_date'])); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-bottom:0;">View Report</button>
                </div>
            </form>
        </div>
        

        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- SECTION 3: Hall-wise Seating Report Display                    -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <?php if ($selected_subject > 0 && $subject_info): ?>
            <div style="margin-top:24px;">
                <!-- Print Header: hidden on screen, shown only when printing via CSS -->
                <div class="print-header" style="display:none;text-align:center;margin-bottom:24px;">
                    <h1 style="font-size:1.5rem;margin-bottom:4px;">Exam Hall Seating Arrangement</h1>
                    <h2 style="font-size:1.1rem;font-weight:400;color:#64748b;">Subject: <?php echo htmlspecialchars($subject_info['sub_name']); ?> | Date: <?php echo date('d M Y', strtotime($subject_info['exam_date'])); ?></h2>
                </div>
                
                <?php
                // Fetch all halls and display seating for each
                $halls = $conn->query("SELECT * FROM halls ORDER BY hall_name ASC");
                $found_any = false;
                
                while ($hall = $halls->fetch_assoc()) {
                    // Query seating + student details for this hall & subject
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
                    
                    // Only render halls that have allocated seats
                    if ($seats->num_rows > 0) {
                        $found_any = true;
                        ?>
                        <div class="hall-section">
                            <h3>🏛️ <?php echo htmlspecialchars($hall['hall_name']); ?> (Capacity: <?php echo $hall['capacity']; ?> | Allocated: <?php echo $seats->num_rows; ?>)</h3>
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Seat No.</th>
                                            <th>Student ID</th>
                                            <th>Name</th>
                                            <th>Department</th>
                                            <th>Year</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($seat = $seats->fetch_assoc()): ?>
                                        <tr>
                                            <td><span class="badge badge-primary"><?php echo htmlspecialchars($seat['seat_number']); ?></span></td>
                                            <td><?php echo htmlspecialchars($seat['student_id']); ?></td>
                                            <td><?php echo htmlspecialchars($seat['name']); ?></td>
                                            <td><?php echo htmlspecialchars($seat['department']); ?></td>
                                            <td>Year <?php echo htmlspecialchars($seat['year']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php
                    }
                }
                
                // If no hall had any seating for this subject, show empty state
                if (!$found_any) {
                    echo '<div class="empty-state">';
                    echo '<span class="empty-icon">📋</span>';
                    echo '<p>No seating arrangements found for this subject. Generate seating first.</p>';
                    echo '<a href="seating.php" class="btn btn-primary">Go to Seating</a>';
                    echo '</div>';
                }
                ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ─── Print-specific CSS ───────────────────────────────────────────────── -->
<!-- Makes the print header visible and hides no-print elements when printing -->
<style>
    @media print {
        .print-header { display: block !important; }
    }
</style>

<?php require_once '../includes/footer.php'; ?>
