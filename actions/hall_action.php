<?php
/**
 * Hall Action Handler
 * ===================
 * Central back-end controller for all Hall CRUD operations.
 *
 * Supported actions (determined by POST 'action' or GET 'action'):
 *   add    — INSERT a new hall (POST)
 *   edit   — UPDATE an existing hall (POST)
 *   delete — DELETE a hall by id (GET)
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
    // ADD — Insert a new hall record
    // =========================================================================
    case 'add':
        // Retrieve and sanitize form inputs
        $hall_name = trim($_POST['hall_name'] ?? '');
        $capacity  = intval($_POST['capacity'] ?? 0);

        // --- Server-side validation ---
        // Ensure hall_name is not empty and capacity is at least 1
        if (empty($hall_name) || $capacity < 1) {
            $_SESSION['error'] = 'All fields are required and must be valid.';
            header('Location: ../pages/add_hall.php');
            exit;
        }

        // --- Duplicate check ---
        // Prevent two halls from sharing the same hall_name
        $check = $conn->prepare("SELECT id FROM halls WHERE hall_name = ?");
        $check->bind_param('s', $hall_name);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $_SESSION['error'] = 'A hall with this name already exists.';
            header('Location: ../pages/add_hall.php');
            exit;
        }

        // --- INSERT the new record ---
        $stmt = $conn->prepare("INSERT INTO halls (hall_name, capacity) VALUES (?, ?)");
        $stmt->bind_param('si', $hall_name, $capacity);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Hall added successfully!';
        } else {
            // Include the DB error for debugging (consider hiding in production)
            $_SESSION['error'] = 'Failed to add hall: ' . $conn->error;
        }

        header('Location: ../pages/halls.php');
        break;

    // =========================================================================
    // EDIT — Update an existing hall record
    // =========================================================================
    case 'edit':
        // Retrieve and sanitize form inputs (id comes from a hidden field)
        $id        = intval($_POST['id'] ?? 0);
        $hall_name = trim($_POST['hall_name'] ?? '');
        $capacity  = intval($_POST['capacity'] ?? 0);

        // --- Server-side validation ---
        if ($id <= 0 || empty($hall_name) || $capacity < 1) {
            $_SESSION['error'] = 'All fields are required and must be valid.';
            header('Location: ../pages/edit_hall.php?id=' . $id);
            exit;
        }

        // --- Duplicate check (exclude the current record) ---
        // A different hall must not already own this hall_name
        $check = $conn->prepare("SELECT id FROM halls WHERE hall_name = ? AND id != ?");
        $check->bind_param('si', $hall_name, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $_SESSION['error'] = 'A hall with this name already exists.';
            header('Location: ../pages/edit_hall.php?id=' . $id);
            exit;
        }

        // --- UPDATE the record ---
        $stmt = $conn->prepare("UPDATE halls SET hall_name = ?, capacity = ? WHERE id = ?");
        $stmt->bind_param('sii', $hall_name, $capacity, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Hall updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update hall: ' . $conn->error;
        }

        header('Location: ../pages/halls.php');
        break;

    // =========================================================================
    // DELETE — Remove a hall record
    // =========================================================================
    case 'delete':
        // The id comes from the URL query string (GET request)
        $id = intval($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'Invalid hall ID.';
            header('Location: ../pages/halls.php');
            exit;
        }

        // --- DELETE the record ---
        // Note: If the halls table has ON DELETE CASCADE foreign keys
        // (e.g., in seating_arrangements), related rows are automatically removed.
        $stmt = $conn->prepare("DELETE FROM halls WHERE id = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Hall deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete hall: ' . $conn->error;
        }

        header('Location: ../pages/halls.php');
        break;

    // =========================================================================
    // DEFAULT — Unknown or missing action
    // =========================================================================
    default:
        $_SESSION['error'] = 'Invalid action.';
        header('Location: ../pages/halls.php');
        break;
}

// Ensure no further code executes after the redirect
exit;
