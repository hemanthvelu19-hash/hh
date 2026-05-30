<?php
/**
 * Subject Action Handler
 * ======================
 * Central back-end controller for all Subject CRUD operations.
 *
 * Supported actions (determined by POST 'action' or GET 'action'):
 *   add    — INSERT a new subject (POST)
 *   edit   — UPDATE an existing subject (POST)
 *   delete — DELETE a subject by id (GET)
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
    // ADD — Insert a new subject record
    // =========================================================================
    case 'add':
        // Retrieve and sanitize form inputs
        $sub_name  = trim($_POST['sub_name'] ?? '');
        $exam_date = trim($_POST['exam_date'] ?? '');

        // --- Server-side validation ---
        // Ensure both fields are provided and the date is in a valid format
        if (empty($sub_name) || empty($exam_date)) {
            $_SESSION['error'] = 'All fields are required and must be valid.';
            header('Location: ../pages/add_subject.php');
            exit;
        }

        // Validate date format (YYYY-MM-DD expected from HTML date input)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $exam_date)) {
            $_SESSION['error'] = 'Invalid date format. Please use the date picker.';
            header('Location: ../pages/add_subject.php');
            exit;
        }

        // --- INSERT the new record ---
        $stmt = $conn->prepare("INSERT INTO subjects (sub_name, exam_date) VALUES (?, ?)");
        $stmt->bind_param('ss', $sub_name, $exam_date);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Subject added successfully!';
        } else {
            // Include the DB error for debugging (consider hiding in production)
            $_SESSION['error'] = 'Failed to add subject: ' . $conn->error;
        }

        header('Location: ../pages/subjects.php');
        break;

    // =========================================================================
    // EDIT — Update an existing subject record
    // =========================================================================
    case 'edit':
        // Retrieve and sanitize form inputs (id comes from a hidden field)
        $id        = intval($_POST['id'] ?? 0);
        $sub_name  = trim($_POST['sub_name'] ?? '');
        $exam_date = trim($_POST['exam_date'] ?? '');

        // --- Server-side validation ---
        if ($id <= 0 || empty($sub_name) || empty($exam_date)) {
            $_SESSION['error'] = 'All fields are required and must be valid.';
            header('Location: ../pages/edit_subject.php?id=' . $id);
            exit;
        }

        // Validate date format (YYYY-MM-DD expected from HTML date input)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $exam_date)) {
            $_SESSION['error'] = 'Invalid date format. Please use the date picker.';
            header('Location: ../pages/edit_subject.php?id=' . $id);
            exit;
        }

        // --- UPDATE the record ---
        $stmt = $conn->prepare("UPDATE subjects SET sub_name = ?, exam_date = ? WHERE id = ?");
        $stmt->bind_param('ssi', $sub_name, $exam_date, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Subject updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update subject: ' . $conn->error;
        }

        header('Location: ../pages/subjects.php');
        break;

    // =========================================================================
    // DELETE — Remove a subject record
    // =========================================================================
    case 'delete':
        // The id comes from the URL query string (GET request)
        $id = intval($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'Invalid subject ID.';
            header('Location: ../pages/subjects.php');
            exit;
        }

        // --- DELETE the record ---
        // Note: If the subjects table has ON DELETE CASCADE foreign keys
        // (e.g., in seating_arrangements), related rows are automatically removed.
        $stmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Subject deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete subject: ' . $conn->error;
        }

        header('Location: ../pages/subjects.php');
        break;

    // =========================================================================
    // DEFAULT — Unknown or missing action
    // =========================================================================
    default:
        $_SESSION['error'] = 'Invalid action.';
        header('Location: ../pages/subjects.php');
        break;
}

// Ensure no further code executes after the redirect
exit;
