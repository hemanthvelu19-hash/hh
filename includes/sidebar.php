<?php
/**
 * Sidebar Navigation Include File
 * ================================
 * Renders the left-side navigation sidebar used on all
 * authenticated pages (dashboard, students, halls, etc.).
 *
 * Features:
 *   - Responsive: collapses on mobile with hamburger toggle
 *   - Brand area with graduation cap emoji and app name
 *   - Admin username display from session
 *   - Navigation links with emoji icons and active state
 *   - Mobile overlay to close sidebar on outside tap
 *
 * Usage:
 *   Set $current_page before including this file to highlight
 *   the correct nav item. Example:
 *     $current_page = 'dashboard';
 *     include '../includes/sidebar.php';
 *
 * Path Notes:
 *   This file is included from pages/ directory, so all
 *   nav links are relative to that folder:
 *     - Page links: "dashboard.php", "students.php", etc.
 *     - Logout link: "../actions/logout.php"
 */

// Ensure $current_page has a default value to prevent undefined variable warnings
if (!isset($current_page)) {
    $current_page = '';
}
?>

<!-- ===================================================== -->
<!-- MOBILE HAMBURGER TOGGLE BUTTON                        -->
<!-- Fixed position button (top-left) that appears on      -->
<!-- small screens to open/close the sidebar.              -->
<!-- Three <span> elements form the hamburger icon lines.  -->
<!-- ===================================================== -->
<button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
    <span></span>
    <span></span>
    <span></span>
</button>

<!-- ===================================================== -->
<!-- SIDEBAR OVERLAY (Mobile Only)                         -->
<!-- Semi-transparent overlay that appears behind the      -->
<!-- sidebar on mobile. Clicking it closes the sidebar.    -->
<!-- ===================================================== -->
<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<!-- ===================================================== -->
<!-- SIDEBAR NAVIGATION                                    -->
<!-- Main sidebar container with brand, admin info, and    -->
<!-- navigation links.                                     -->
<!-- ===================================================== -->
<aside class="sidebar">

    <!-- ------------------------------------------------- -->
    <!-- BRAND / LOGO AREA                                 -->
    <!-- Displays the app name with a graduation cap emoji -->
    <!-- ------------------------------------------------- -->
    <div class="sidebar-brand">
        <span class="brand-icon">🎓</span>
        <h2>ExamSeat</h2>
    </div>

    <!-- ------------------------------------------------- -->
    <!-- ADMIN INFO SECTION                                -->
    <!-- Shows the logged-in admin's username from session. -->
    <!-- Only renders if the admin is authenticated.        -->
    <!-- ------------------------------------------------- -->
    <?php if (isset($_SESSION['admin_username'])): ?>
    <div class="admin-info">
        <span class="admin-avatar">👤</span>
        <span class="admin-name"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
    </div>
    <?php endif; ?>

    <!-- ------------------------------------------------- -->
    <!-- NAVIGATION LINKS                                  -->
    <!-- Each link has:                                     -->
    <!--   - An emoji icon (nav-icon span)                 -->
    <!--   - Text label                                    -->
    <!--   - 'active' class when $current_page matches     -->
    <!-- ------------------------------------------------- -->
    <nav class="sidebar-nav">

        <!-- Dashboard: Overview and statistics -->
        <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
            <span class="nav-icon">📊</span> Dashboard
        </a>

        <!-- Students: Manage student records -->
        <a href="students.php" class="nav-item <?php echo ($current_page == 'students') ? 'active' : ''; ?>">
            <span class="nav-icon">👨‍🎓</span> Students
        </a>

        <!-- Halls: Manage examination halls -->
        <a href="halls.php" class="nav-item <?php echo ($current_page == 'halls') ? 'active' : ''; ?>">
            <span class="nav-icon">🏛️</span> Halls
        </a>

        <!-- Subjects: Manage subjects and exam dates -->
        <a href="subjects.php" class="nav-item <?php echo ($current_page == 'subjects') ? 'active' : ''; ?>">
            <span class="nav-icon">📚</span> Subjects
        </a>

        <!-- Seating: Allocate and manage seat assignments -->
        <a href="seating.php" class="nav-item <?php echo ($current_page == 'seating') ? 'active' : ''; ?>">
            <span class="nav-icon">💺</span> Seating
        </a>

        <!-- Reports: Generate and view seating reports -->
        <a href="reports.php" class="nav-item <?php echo ($current_page == 'reports') ? 'active' : ''; ?>">
            <span class="nav-icon">📋</span> Reports
        </a>

        <!-- Logout: Destroy session and redirect to login -->
        <a href="../actions/logout.php" class="nav-item">
            <span class="nav-icon">🚪</span> Logout
        </a>

    </nav>
</aside>
