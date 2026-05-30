<?php
/**
 * Seating Allocation Action Handler
 * ==================================
 * Implements the seating arrangement algorithm:
 * 
 * Algorithm Overview:
 * 1. Fetches all students and groups them by department
 * 2. Interleaves students via round-robin across departments
 *    so that students from the same department are NOT adjacent
 * 3. Distributes interleaved students across halls based on capacity
 * 4. Generates unique seat numbers in format: H{hall_id}-S{sequence}
 *    e.g., H1-S001, H1-S002, H2-S001, etc.
 * 
 * DBMS Concepts Demonstrated:
 * - Transactions (BEGIN, COMMIT, ROLLBACK) for atomic batch inserts
 * - Prepared Statements with bind_param for SQL injection prevention
 * - Foreign Key constraints ensure referential integrity between
 *   seating → students, seating → halls, seating → subjects
 * 
 * Supported Actions:
 * - 'generate': Create new seating arrangement for a subject
 * - 'clear':    Remove all seating records for a subject
 */

// ─── Bootstrap: DB connection & auth check ──────────────────────────────────
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// ─── Extract POST parameters ────────────────────────────────────────────────
$action = $_POST['action'] ?? '';
$subject_id = intval($_POST['subject_id'] ?? 0);

// ─── Validate subject_id ────────────────────────────────────────────────────
if ($subject_id <= 0) {
    $_SESSION['error'] = 'Please select a valid subject.';
    header('Location: ../pages/seating.php');
    exit;
}

// ─── Verify the subject actually exists in the database ─────────────────────
$stmt = $conn->prepare("SELECT id FROM subjects WHERE id = ?");
$stmt->bind_param('i', $subject_id);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    $_SESSION['error'] = 'Subject not found.';
    header('Location: ../pages/seating.php');
    exit;
}

// ─── Route to the appropriate action ────────────────────────────────────────
switch ($action) {

    // ═══════════════════════════════════════════════════════════════════════
    // GENERATE: Create seating arrangement
    // ═══════════════════════════════════════════════════════════════════════
    case 'generate':

        // Step 1: Guard — check if seating already exists for this subject
        // We don't allow re-generation without clearing first to prevent
        // duplicate/orphan records
        $check = $conn->prepare("SELECT COUNT(*) as count FROM seating WHERE subject_id = ?");
        $check->bind_param('i', $subject_id);
        $check->execute();
        $existing = $check->get_result()->fetch_assoc()['count'];
        
        if ($existing > 0) {
            $_SESSION['error'] = 'Seating already generated for this subject. Clear existing seating first.';
            header('Location: ../pages/seating.php?subject_id=' . $subject_id);
            exit;
        }
        
        // Step 2: Fetch all students grouped by department
        // Sorting by department first ensures students within each department
        // are in a consistent order (by student_id)
        $students_result = $conn->query("SELECT * FROM students ORDER BY department, student_id");
        $departments = [];
        while ($student = $students_result->fetch_assoc()) {
            $departments[$student['department']][] = $student;
        }
        
        // Guard — no students in the system
        if (empty($departments)) {
            $_SESSION['error'] = 'No students found. Please add students first.';
            header('Location: ../pages/seating.php');
            exit;
        }
        
        // Step 3: Interleave students from different departments (round-robin)
        // ─────────────────────────────────────────────────────────────────────
        // Example with 3 departments (A, B, C):
        //   Original:  A1 A2 A3 | B1 B2 | C1 C2 C3 C4
        //   Interleaved: A1 B1 C1 A2 B2 C2 A3 C3 C4
        // This prevents same-department students from sitting next to each other
        $interleaved = [];
        $dept_arrays = array_values($departments);
        $max_len = max(array_map('count', $dept_arrays));
        
        for ($i = 0; $i < $max_len; $i++) {
            foreach ($dept_arrays as $dept_students) {
                if (isset($dept_students[$i])) {
                    $interleaved[] = $dept_students[$i];
                }
            }
        }
        
        // Step 4: Fetch all available halls
        $halls_result = $conn->query("SELECT * FROM halls ORDER BY hall_name ASC");
        $halls = [];
        while ($hall = $halls_result->fetch_assoc()) {
            $halls[] = $hall;
        }
        
        // Guard — no halls configured
        if (empty($halls)) {
            $_SESSION['error'] = 'No halls found. Please add halls first.';
            header('Location: ../pages/seating.php');
            exit;
        }
        
        // Step 5: Capacity check — ensure we have enough seats for all students
        $total_capacity = array_sum(array_column($halls, 'capacity'));
        $total_students = count($interleaved);
        
        if ($total_students > $total_capacity) {
            $_SESSION['error'] = "Not enough hall capacity! Students: $total_students, Total Capacity: $total_capacity. Please add more halls.";
            header('Location: ../pages/seating.php');
            exit;
        }
        
        // Step 6: Begin database transaction for atomic operation
        // ─────────────────────────────────────────────────────────────────────
        // All INSERT statements are wrapped in a transaction so that:
        // - If any insert fails, ALL inserts are rolled back (atomicity)
        // - We don't end up with partial seating arrangements
        $conn->begin_transaction();
        
        try {
            $student_index = 0;
            
            // Prepare the INSERT statement once, bind & execute in loop
            // This is more efficient than preparing inside the loop
            $stmt = $conn->prepare("INSERT INTO seating (student_id, hall_id, subject_id, seat_number) VALUES (?, ?, ?, ?)");
            
            // Distribute students across halls sequentially
            foreach ($halls as $hall) {
                $seats_in_hall = 0;
                
                // Fill this hall up to its capacity or until we run out of students
                while ($seats_in_hall < $hall['capacity'] && $student_index < $total_students) {
                    $student = $interleaved[$student_index];
                    
                    // Generate seat number: H{hall_id}-S{3-digit-sequence}
                    // e.g., H1-S001, H1-S002, H2-S001
                    $seat_num = 'H' . $hall['id'] . '-S' . str_pad($seats_in_hall + 1, 3, '0', STR_PAD_LEFT);
                    
                    // Bind parameters: student.id (int), hall.id (int),
                    // subject_id (int), seat_number (string)
                    $stmt->bind_param('iiis', $student['id'], $hall['id'], $subject_id, $seat_num);
                    $stmt->execute();
                    
                    $seats_in_hall++;
                    $student_index++;
                }
                
                // Early exit: all students have been seated
                if ($student_index >= $total_students) break;
            }
            
            // All inserts succeeded — commit the transaction
            $conn->commit();
            
            $_SESSION['success'] = "Seating arrangement generated successfully! $student_index students allocated across " . count($halls) . " halls.";
        } catch (Exception $e) {
            // Something went wrong — rollback ALL inserts
            $conn->rollback();
            $_SESSION['error'] = 'Failed to generate seating: ' . $e->getMessage();
        }
        
        header('Location: ../pages/seating.php?subject_id=' . $subject_id);
        break;
    

    // ═══════════════════════════════════════════════════════════════════════
    // CLEAR: Remove all seating for a subject
    // ═══════════════════════════════════════════════════════════════════════
    case 'clear':
        // Delete all seating records for the given subject
        // Uses prepared statement to prevent SQL injection
        $stmt = $conn->prepare("DELETE FROM seating WHERE subject_id = ?");
        $stmt->bind_param('i', $subject_id);
        
        if ($stmt->execute()) {
            $deleted = $stmt->affected_rows;
            $_SESSION['success'] = "Seating cleared! $deleted allocation(s) removed.";
        } else {
            $_SESSION['error'] = 'Failed to clear seating: ' . $conn->error;
        }
        
        header('Location: ../pages/seating.php?subject_id=' . $subject_id);
        break;
    

    // ═══════════════════════════════════════════════════════════════════════
    // DEFAULT: Unknown action — redirect with error
    // ═══════════════════════════════════════════════════════════════════════
    default:
        $_SESSION['error'] = 'Invalid action.';
        header('Location: ../pages/seating.php');
        break;
}

exit;
