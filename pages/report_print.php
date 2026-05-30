<?php
/**
 * Print-friendly Seating Report
 * ===============================
 * Generates a clean, printable version of the hall-wise seating arrangement.
 * 
 * This is a STANDALONE page — it does NOT include the sidebar or navigation.
 * It has its own self-contained HTML structure and CSS, optimized for printing.
 * 
 * Features:
 * - Clean, minimal layout with no distractions
 * - Print button and back link (hidden when printing via @media print)
 * - Hall-wise tables with alternating row colors
 * - Footer with generation timestamp
 * - page-break-inside: avoid on hall sections to keep tables together
 * 
 * Access: Requires admin session and a valid subject_id query parameter
 */

// ─── Bootstrap: DB connection & auth check ──────────────────────────────────
require_once '../config/database.php';
if (!isset($_SESSION['admin_id'])) { header('Location: ../index.php'); exit; }

// ─── Validate subject_id from query string ──────────────────────────────────
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
if ($subject_id <= 0) {
    header('Location: reports.php');
    exit;
}

// ─── Fetch subject details ──────────────────────────────────────────────────
$stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->bind_param('i', $subject_id);
$stmt->execute();
$subject = $stmt->get_result()->fetch_assoc();

// Redirect if subject not found
if (!$subject) {
    header('Location: reports.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seating Report - <?php echo htmlspecialchars($subject['sub_name']); ?></title>
    <!-- Google Fonts: Inter for clean, professional typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ─── Reset & Base Styles ──────────────────────────────────────── */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            padding: 24px; 
            color: #1e293b; 
        }

        /* ─── Report Header ────────────────────────────────────────────── */
        .header { 
            text-align: center; 
            margin-bottom: 32px; 
            padding-bottom: 16px; 
            border-bottom: 2px solid #1e293b; 
        }
        .header h1 { font-size: 1.5rem; margin-bottom: 8px; }
        .header p { color: #64748b; font-size: 0.9rem; }

        /* ─── Hall Section ─────────────────────────────────────────────── */
        /* page-break-inside: avoid keeps each hall's table together on one page */
        .hall-section { 
            margin-bottom: 32px; 
            page-break-inside: avoid; 
        }
        .hall-section h3 { 
            font-size: 1.1rem; 
            margin-bottom: 12px; 
            padding: 8px 12px; 
            background: #f1f5f9; 
            border-radius: 4px; 
        }

        /* ─── Table Styles ─────────────────────────────────────────────── */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            font-size: 0.85rem; 
        }
        th { 
            background: #1e293b; 
            color: white; 
            padding: 10px 12px; 
            text-align: left; 
            font-weight: 600; 
        }
        td { 
            padding: 8px 12px; 
            border-bottom: 1px solid #e2e8f0; 
        }
        /* Zebra striping for readability */
        tr:nth-child(even) { background: #f8fafc; }

        /* ─── Print Button ─────────────────────────────────────────────── */
        .btn-print { 
            display: inline-block; 
            padding: 10px 24px; 
            background: #4f46e5; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 0.9rem; 
            font-weight: 500; 
            margin-bottom: 24px; 
        }
        .btn-print:hover { background: #4338ca; }

        /* ─── Print Media Query ────────────────────────────────────────── */
        /* Hides navigation elements and removes padding when printing */
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <!-- ─── Action Bar (hidden when printing) ────────────────────────────── -->
    <div class="no-print" style="margin-bottom:16px;">
        <button class="btn-print" onclick="window.print()">🖨️ Print Report</button>
        <a href="reports.php?subject_id=<?php echo $subject_id; ?>" style="margin-left:12px;color:#4f46e5;text-decoration:none;font-weight:500;">← Back to Reports</a>
    </div>
    
    <!-- ─── Report Header ────────────────────────────────────────────────── -->
    <div class="header">
        <h1>Exam Hall Seating Arrangement</h1>
        <p>
            <strong>Subject:</strong> <?php echo htmlspecialchars($subject['sub_name']); ?> | 
            <strong>Date:</strong> <?php echo date('d M Y', strtotime($subject['exam_date'])); ?>
        </p>
    </div>
    
    <!-- ─── Hall-wise Seating Tables ─────────────────────────────────────── -->
    <?php
    // Fetch all halls ordered alphabetically
    $halls = $conn->query("SELECT * FROM halls ORDER BY hall_name ASC");
    
    while ($hall = $halls->fetch_assoc()) {
        // For each hall, get the seating assignments for this subject
        // JOIN with students table to get student details
        $stmt = $conn->prepare("
            SELECT s.seat_number, st.student_id, st.name, st.department, st.year
            FROM seating s
            JOIN students st ON s.student_id = st.id
            WHERE s.hall_id = ? AND s.subject_id = ?
            ORDER BY s.seat_number ASC
        ");
        $stmt->bind_param('ii', $hall['id'], $subject_id);
        $stmt->execute();
        $seats = $stmt->get_result();
        
        // Only render halls that have allocated seats for this subject
        if ($seats->num_rows > 0) {
            echo '<div class="hall-section">';
            echo '<h3>' . htmlspecialchars($hall['hall_name']) . ' (Allocated: ' . $seats->num_rows . ' / ' . $hall['capacity'] . ')</h3>';
            echo '<table>';
            echo '<thead><tr><th>Seat No.</th><th>Student ID</th><th>Name</th><th>Department</th><th>Year</th></tr></thead>';
            echo '<tbody>';
            
            while ($seat = $seats->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($seat['seat_number']) . '</td>';
                echo '<td>' . htmlspecialchars($seat['student_id']) . '</td>';
                echo '<td>' . htmlspecialchars($seat['name']) . '</td>';
                echo '<td>' . htmlspecialchars($seat['department']) . '</td>';
                echo '<td>Year ' . $seat['year'] . '</td>';
                echo '</tr>';
            }
            
            echo '</tbody></table></div>';
        }
    }
    ?>
    
    <!-- ─── Report Footer with Timestamp ─────────────────────────────────── -->
    <div class="header" style="margin-top:32px;border-top:2px solid #1e293b;border-bottom:none;padding-top:16px;">
        <p style="font-size:0.8rem;">Generated on: <?php echo date('d M Y, h:i A'); ?> | Exam Hall Seating Management System</p>
    </div>
</body>
</html>
