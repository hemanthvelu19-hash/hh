<?php
/**
 * Login Action Handler
 * Processes the login form submission from index.php
 *
 * Security measures:
 *  - Only accepts POST requests; GET requests are redirected back.
 *  - Input is trimmed and validated before any database query.
 *  - Uses a prepared statement to prevent SQL injection.
 *  - Passwords are verified with password_verify() against bcrypt hashes.
 *  - Provides a generic error message on failure to avoid leaking
 *    whether a username exists.
 */

// ------------------------------------------------------------------
// Bootstrap: load database connection & start session
// ------------------------------------------------------------------
require_once '../config/database.php';

// ------------------------------------------------------------------
// Method guard: only POST requests are allowed.
// Any other HTTP method is silently redirected to the login page.
// ------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// ------------------------------------------------------------------
// Retrieve and sanitise form inputs
// trim() removes accidental leading/trailing whitespace from username.
// Password is left as-is (whitespace may be intentional).
// ------------------------------------------------------------------
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// ------------------------------------------------------------------
// Basic validation: both fields are required.
// ------------------------------------------------------------------
if (empty($username) || empty($password)) {
    $_SESSION['error'] = 'Please enter both username and password.';
    header('Location: ../index.php');
    exit;
}

// ------------------------------------------------------------------
// Database lookup using a prepared statement.
// We SELECT id, username, and the hashed password for verification.
// ------------------------------------------------------------------
$stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

// ------------------------------------------------------------------
// Credential verification
// We expect exactly one matching row. password_verify() compares
// the plain-text password against the stored bcrypt hash.
// ------------------------------------------------------------------
if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();

    if (password_verify($password, $admin['password'])) {
        // ----- Authentication successful -----

        // Store admin details in the session for use across pages
        $_SESSION['admin_id']       = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        // Redirect to the main dashboard
        header('Location: ../pages/dashboard.php');
        exit;
    }
}

// ------------------------------------------------------------------
// If execution reaches here, either the username was not found or
// the password did not match. We use a single generic message so
// attackers cannot enumerate valid usernames.
// ------------------------------------------------------------------
$_SESSION['error'] = 'Invalid username or password.';
header('Location: ../index.php');
exit;
