<?php
/**
 * Database Configuration File
 * ===========================
 * This file handles two critical tasks:
 *   1. Starts a PHP session for user authentication tracking
 *   2. Establishes a MySQLi connection to the exam_hall_seating database
 *
 * Include this file at the top of every PHP page that needs
 * database access or session management.
 *
 * Prerequisites:
 *   - XAMPP Apache & MySQL services must be running
 *   - The 'exam_hall_seating' database must be created
 *     (run database/exam_hall_seating.sql first)
 */

// -------------------------------------------------------
// SESSION INITIALIZATION
// Start session to track logged-in admin user across pages
// -------------------------------------------------------
session_start();

// -------------------------------------------------------
// DATABASE CONNECTION PARAMETERS
// Using XAMPP default credentials (no password for root)
// -------------------------------------------------------
$db_host = 'localhost';           // XAMPP default MySQL host
$db_user = 'root';                // XAMPP default MySQL username
$db_pass = '';                    // XAMPP default password (empty)
$db_name = 'exam_hall_seating';   // Target database name

// -------------------------------------------------------
// CREATE MYSQLI CONNECTION
// Establishes a new connection to the MySQL server
// -------------------------------------------------------
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// -------------------------------------------------------
// CONNECTION ERROR HANDLING
// If the connection fails, display a user-friendly error
// message with troubleshooting tips and stop execution.
// -------------------------------------------------------
if ($conn->connect_error) {
    die('<div style="padding:20px;background:#fee2e2;color:#dc2626;border-radius:8px;margin:20px;font-family:Inter,sans-serif;">
        <h3>Database Connection Failed</h3>
        <p>Error: ' . $conn->connect_error . '</p>
        <p>Make sure XAMPP MySQL is running and the database "exam_hall_seating" exists.</p>
    </div>');
}

// -------------------------------------------------------
// CHARACTER ENCODING
// Set charset to utf8mb4 to support full Unicode
// (including emojis and special characters)
// -------------------------------------------------------
$conn->set_charset('utf8mb4');
?>
