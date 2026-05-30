<?php
/**
 * Footer Include File
 * ====================
 * This file closes out every page by:
 *   1. Loading the custom JavaScript file (js/script.js)
 *   2. Closing the <body> and <html> tags
 *
 * Usage:
 *   Include this file at the bottom of every page:
 *     include '../includes/footer.php';
 *
 * Path Notes:
 *   Uses the $is_root flag (set on root-level pages like index.php)
 *   to determine the correct relative path to the JS file:
 *     - Root pages:  js/script.js
 *     - Sub pages:   ../js/script.js
 */
?>

    <!-- ================================================= -->
    <!-- Custom JavaScript                                 -->
    <!-- Contains sidebar toggle, form validation, modal   -->
    <!-- handling, and other interactive functionality.     -->
    <!-- Path adjusts based on whether page is at root.    -->
    <!-- ================================================= -->
    <script src="<?php echo isset($is_root) ? '' : '../'; ?>js/script.js"></script>

</body>
</html>
