<?php
/**
 * Student Action Handler
 * ======================
 * Central back-end controller for all Student CRUD operations.
 *
 * Supported actions (determined by POST 'action' or GET 'action'):
 *   add    — INSERT a new student (POST)
 *   edit   — UPDATE an existing student (POST)
 *   delete — DELETE a student by id (GET)
 *
 * Security:
 *   - Session-based authentication check (admin_id must be set)
 *   - All database queries use MySQLi prepared statements to prevent SQL injection
 *   - Server-side validation ensures data integrity even if JS is bypassed
 *
 * Flow:
 *   1. Authenticate the user
 *   2. Determine the requested action
 *   3. Validate inputs
 *   4. Execute the appropriate database operation
 *   5. Set a flash message ($_SESSION['success'] or $_SESSION['error'])
 *   6. Redirect back to the relevant page
 */

// --- Bootstrap: DB connection (also starts the session) ---
require_once '../config/database.php';

// --- Auth guard: only logged-in admins may perform actions ---
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// --- Determine which action to perform ---
// POST actions: add, edit  |  GET actions: delete
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // =========================================================================
    // ADD — Insert a new student record
    // =========================================================================
    case 'add':
        // Retrieve and sanitize form inputs
        $student_id = trim($_POST['student_id'] ?? '');
        $name       = trim($_POST['name'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $year       = intval($_POST['year'] ?? 0);

        // --- Server-side validation ---
        // Ensure no field is empty and year is within the valid range (1–4)
        if (empty($student_id) || empty($name) || empty($department) || $year < 1 || $year > 4) {
            $_SESSION['error'] = 'All fields are required and must be valid.';
            header('Location: ../pages/add_student.php');
            exit;
        }

        // --- Duplicate check ---
        // Prevent two students from sharing the same student_id
        $check = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
        $check->bind_param('s', $student_id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $_SESSION['error'] = 'Student ID already exists.';
            header('Location: ../pages/add_student.php');
            exit;
        }

        // --- INSERT the new record ---
        $stmt = $conn->prepare("INSERT INTO students (student_id, name, department, year) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $student_id, $name, $department, $year);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Student added successfully!';
        } else {
            // Include the DB error for debugging (consider hiding in production)
            $_SESSION['error'] = 'Failed to add student: ' . $conn->error;
        }

        header('Location: ../pages/students.php');
        break;

    // =========================================================================
    // EDIT — Update an existing student record
    // =========================================================================
    case 'edit':
        // Retrieve and sanitize form inputs (id comes from a hidden field)
        $id         = intval($_POST['id'] ?? 0);
        $student_id = trim($_POST['student_id'] ?? '');
        $name       = trim($_POST['name'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $year       = intval($_POST['year'] ?? 0);

        // --- Server-side validation ---
        if ($id <= 0 || empty($student_id) || empty($name) || empty($department) || $year < 1 || $year > 4) {
            $_SESSION['error'] = 'All fields are required and must be valid.';
            header('Location: ../pages/edit_student.php?id=' . $id);
            exit;
        }

        // --- Duplicate check (exclude the current record) ---
        // A different student must not already own this student_id
        $check = $conn->prepare("SELECT id FROM students WHERE student_id = ? AND id != ?");
        $check->bind_param('si', $student_id, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $_SESSION['error'] = 'Student ID already exists for another student.';
            header('Location: ../pages/edit_student.php?id=' . $id);
            exit;
        }

        // --- UPDATE the record ---
        $stmt = $conn->prepare("UPDATE students SET student_id = ?, name = ?, department = ?, year = ? WHERE id = ?");
        $stmt->bind_param('sssii', $student_id, $name, $department, $year, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Student updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update student: ' . $conn->error;
        }

        header('Location: ../pages/students.php');
        break;

    // =========================================================================
    // DELETE — Remove a student record
    // =========================================================================
    case 'delete':
        // The id comes from the URL query string (GET request)
        $id = intval($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'Invalid student ID.';
            header('Location: ../pages/students.php');
            exit;
        }

        // --- DELETE the record ---
        // Note: If the students table has ON DELETE CASCADE foreign keys
        // (e.g., in seating_arrangements), related rows are automatically removed.
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Student deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete student: ' . $conn->error;
        }

        header('Location: ../pages/students.php');
        break;

    // =========================================================================
    // DEFAULT — Unknown or missing action
    // =========================================================================
    default:
        $_SESSION['error'] = 'Invalid action.';
        header('Location: ../pages/students.php');
        break;
}

// Ensure no further code executes after the redirect
exit;
