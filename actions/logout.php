<?php
/**
 * Logout Handler
 * Destroys the current session and redirects the user to the login page.
 *
 * Flow:
 *  1. Start (or resume) the session so we can access it.
 *  2. Unset all session variables ($_SESSION is cleared).
 *  3. Destroy the session on the server side.
 *  4. Redirect to the root login page (index.php).
 *
 * This file does NOT require database.php because it performs
 * no database operations — it only manages the session.
 */

// ------------------------------------------------------------------
// Resume the existing session so we can manipulate it
// ------------------------------------------------------------------
session_start();

// ------------------------------------------------------------------
// Clear all session variables (admin_id, admin_username, flash msgs)
// ------------------------------------------------------------------
session_unset();

// ------------------------------------------------------------------
// Destroy the session data on the server and invalidate the cookie
// ------------------------------------------------------------------
session_destroy();

// ------------------------------------------------------------------
// Send the user back to the login page
// ------------------------------------------------------------------
header('Location: ../index.php');
exit;
?>
