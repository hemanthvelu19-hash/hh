<?php
/**
 * Header Include File
 * ===================
 * This file outputs the opening HTML structure for every page:
 *   - DOCTYPE declaration
 *   - <html> and <head> sections
 *   - Meta tags (charset, viewport, description)
 *   - Page title (dynamic via $page_title variable)
 *   - Google Fonts (Inter) import
 *   - Custom stylesheet link
 *   - Opening <body> tag
 *
 * Usage:
 *   Set $page_title before including this file to customize
 *   the browser tab title. Example:
 *     $page_title = 'Dashboard';
 *     include '../includes/header.php';
 *
 *   Set $is_root = true on pages at the project root (e.g., index.php)
 *   so the CSS path resolves correctly without '../' prefix.
 */

// -------------------------------------------------------
// DEFAULT PAGE TITLE
// If no $page_title was set before including this file,
// fall back to a generic title.
// -------------------------------------------------------
if (!isset($page_title)) {
    $page_title = 'Exam Hall Seating Management';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding for full Unicode support -->
    <meta charset="UTF-8">

    <!-- Responsive viewport for mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO meta description -->
    <meta name="description" content="Exam Hall Seating Management System - Manage and generate exam hall seating arrangements">

    <!-- Dynamic page title: "$page_title | Exam Hall Seating" -->
    <title><?php echo htmlspecialchars($page_title); ?> | Exam Hall Seating</title>

    <!-- ================================================= -->
    <!-- Google Fonts - Inter                              -->
    <!-- Weights: 300 (Light), 400 (Regular), 500 (Medium),-->
    <!--          600 (SemiBold), 700 (Bold)               -->
    <!-- ================================================= -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ================================================= -->
    <!-- Custom Stylesheet                                 -->
    <!-- $is_root flag controls the relative path:         -->
    <!--   Root pages (index.php):  css/style.css          -->
    <!--   Sub pages (pages/*.php): ../css/style.css       -->
    <!-- ================================================= -->
    <link rel="stylesheet" href="<?php echo isset($is_root) ? '' : '../'; ?>css/style.css">
</head>
<body>
