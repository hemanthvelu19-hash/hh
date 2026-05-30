/**
 * ============================================================
 * Exam Hall Seating Management System
 * Client-side JavaScript
 * ============================================================
 *
 * Modules:
 *   1. Sidebar Toggle (Mobile)
 *   2. Form Validation
 *   3. Toast Notification System
 *   4. Delete Confirmation Modal
 *   5. Table Search / Filter
 *   6. Print Functionality
 *   7. Auto-dismiss Alerts
 * ============================================================
 */

// ==========================================
// 1. Sidebar Toggle (Mobile)
// ==========================================

/**
 * Toggles the sidebar and backdrop overlay visibility.
 * Called by the hamburger button on mobile viewports.
 */
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    // Toggle .active on both the sidebar and overlay
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

/**
 * Close the sidebar when the user presses the Escape key.
 * Prevents the sidebar from remaining open accidentally.
 */
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.sidebar-overlay');

        if (sidebar && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }
    }
});

// ==========================================
// 2. Form Validation
// ==========================================

/**
 * Validates the Add / Edit Student form.
 *
 * Rules:
 *   - Student ID: 3-20 alphanumeric characters
 *   - Name:       2-100 characters (letters, spaces, dots)
 *   - Department: must be selected
 *   - Year:       integer between 1 and 4
 *
 * @param {HTMLFormElement} form - The form element to validate.
 * @returns {boolean} True if all fields pass validation.
 */
function validateStudentForm(form) {
    const studentId  = form.querySelector('[name="student_id"]');
    const name       = form.querySelector('[name="name"]');
    const department = form.querySelector('[name="department"]');
    const year       = form.querySelector('[name="year"]');

    // --- Student ID: alphanumeric, 3-20 chars ---
    if (studentId && !/^[A-Za-z0-9]{3,20}$/.test(studentId.value.trim())) {
        showToast('Student ID must be 3-20 alphanumeric characters', 'error');
        studentId.focus();
        return false;
    }

    // --- Name: letters, spaces, dots, 2-100 chars ---
    if (name && !/^[A-Za-z\s.]{2,100}$/.test(name.value.trim())) {
        showToast('Name must contain only letters and spaces (2-100 chars)', 'error');
        name.focus();
        return false;
    }

    // --- Department: must not be empty / default ---
    if (department && !department.value) {
        showToast('Please select a department', 'error');
        department.focus();
        return false;
    }

    // --- Year: 1 through 4 ---
    if (year && (!year.value || year.value < 1 || year.value > 4)) {
        showToast('Year must be between 1 and 4', 'error');
        year.focus();
        return false;
    }

    return true;
}

/**
 * Validates the Add / Edit Hall form.
 *
 * Rules:
 *   - Hall name: at least 2 characters
 *   - Capacity:  positive integer
 *
 * @param {HTMLFormElement} form - The form element to validate.
 * @returns {boolean} True if all fields pass validation.
 */
function validateHallForm(form) {
    const hallName = form.querySelector('[name="hall_name"]');
    const capacity = form.querySelector('[name="capacity"]');

    // --- Hall name: minimum 2 chars ---
    if (hallName && hallName.value.trim().length < 2) {
        showToast('Hall name must be at least 2 characters', 'error');
        hallName.focus();
        return false;
    }

    // --- Capacity: positive number ---
    if (capacity && (isNaN(capacity.value) || parseInt(capacity.value) < 1)) {
        showToast('Capacity must be a positive number', 'error');
        capacity.focus();
        return false;
    }

    return true;
}

/**
 * Validates the Add / Edit Subject form.
 *
 * Rules:
 *   - Subject name: at least 2 characters
 *   - Exam date:    must be selected
 *
 * @param {HTMLFormElement} form - The form element to validate.
 * @returns {boolean} True if all fields pass validation.
 */
function validateSubjectForm(form) {
    const subName  = form.querySelector('[name="sub_name"]');
    const examDate = form.querySelector('[name="exam_date"]');

    // --- Subject name: minimum 2 chars ---
    if (subName && subName.value.trim().length < 2) {
        showToast('Subject name must be at least 2 characters', 'error');
        subName.focus();
        return false;
    }

    // --- Exam date: required ---
    if (examDate && !examDate.value) {
        showToast('Please select an exam date', 'error');
        examDate.focus();
        return false;
    }

    return true;
}

/**
 * Validates the login form.
 *
 * Rules:
 *   - Username: required (non-empty)
 *   - Password: required (non-empty)
 *
 * @param {HTMLFormElement} form - The login form element.
 * @returns {boolean} True if both fields are filled.
 */
function validateLoginForm(form) {
    const username = form.querySelector('[name="username"]');
    const password = form.querySelector('[name="password"]');

    // --- Username: not empty ---
    if (username && username.value.trim().length < 1) {
        showToast('Please enter username', 'error');
        username.focus();
        return false;
    }

    // --- Password: not empty ---
    if (password && password.value.length < 1) {
        showToast('Please enter password', 'error');
        password.focus();
        return false;
    }

    return true;
}

// ==========================================
// 3. Toast Notification System
// ==========================================

/**
 * Displays a small, auto-dismissing toast notification in the
 * top-right corner of the viewport.
 *
 * @param {string} message - The message to display.
 * @param {'success'|'error'} type - Toast variant (default: 'success').
 */
function showToast(message, type = 'success') {
    // Lazily create the container on first call
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    // Build the toast element with an emoji prefix
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<span>${type === 'success' ? '✅' : '❌'}</span> ${message}`;
    container.appendChild(toast);

    // Auto-dismiss after 4 seconds with a fade-out animation
    setTimeout(() => {
        toast.classList.add('fade-out');
        // Remove from DOM once the CSS animation completes (400ms)
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}

// ==========================================
// 4. Delete Confirmation Modal
// ==========================================

/**
 * Shows a confirmation modal before deleting a record.
 * The user can cancel or confirm; confirming navigates to the
 * supplied URL which triggers the server-side delete.
 *
 * @param {string} url      - The delete endpoint URL.
 * @param {string} itemName - Human-readable name of the item
 *                            being deleted (shown in the dialog).
 */
function confirmDelete(url, itemName) {
    // Build the modal overlay and inner card
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay active';
    overlay.innerHTML = `
        <div class="modal-content">
            <h3>⚠️ Confirm Delete</h3>
            <p>Are you sure you want to delete <strong>${itemName}</strong>? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="this.closest('.modal-overlay').remove()">Cancel</button>
                <a href="${url}" class="btn btn-danger">Delete</a>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);

    // Allow closing by clicking the dark backdrop area
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) overlay.remove();
    });
}

// ==========================================
// 5. Table Search / Filter
// ==========================================

/**
 * Filters visible rows of a data table based on a text query.
 * Searches across ALL <td> cells in each row for a match.
 *
 * @param {string} inputId - The ID of the search <input>.
 * @param {string} tableId - The ID of the <table> to filter.
 */
function searchTable(inputId, tableId) {
    const input  = document.getElementById(inputId);
    const filter = input.value.toUpperCase();
    const table  = document.getElementById(tableId);
    const rows   = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;

        // Check every cell in the row for a substring match
        for (let j = 0; j < cells.length; j++) {
            if (cells[j].textContent.toUpperCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }

        // Show or hide the row based on the search result
        rows[i].style.display = found ? '' : 'none';
    }
}

// ==========================================
// 6. Print Functionality
// ==========================================

/**
 * Opens the browser's native print dialog.
 * Print-specific CSS rules in style.css handle layout changes
 * (hiding sidebar, buttons, search boxes, etc.).
 */
function printReport() {
    window.print();
}

// ==========================================
// 7. Auto-dismiss Alerts
// ==========================================

/**
 * On page load, find all .alert elements and fade them out
 * after 5 seconds so they don't clutter the screen permanently.
 */
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {
        setTimeout(function () {
            // Animate out with CSS transition
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';

            // Remove from DOM once the transition finishes
            setTimeout(function () {
                alert.remove();
            }, 300);
        }, 5000);
    });
});
