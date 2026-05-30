<?php
/**
 * Login Page — Futuristic Cyberpunk UI
 * Entry point for the Exam Hall Seating Management System
 */
require_once 'config/database.php';

// Redirect authenticated users to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: pages/dashboard.php');
    exit;
}

$is_root = true;
$page_title = 'Login';
require_once 'includes/header.php';
?>

<div class="login-page">
    <!-- Floating particles via CSS -->
    <div style="position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:0;">
        <div style="position:absolute;width:3px;height:3px;background:rgba(0,240,255,0.4);border-radius:50%;top:20%;left:30%;animation:particleDrift 12s linear infinite;box-shadow:0 0 6px rgba(0,240,255,0.3);"></div>
        <div style="position:absolute;width:2px;height:2px;background:rgba(191,0,255,0.4);border-radius:50%;top:60%;left:70%;animation:particleDrift 15s linear infinite reverse;box-shadow:0 0 6px rgba(191,0,255,0.3);"></div>
        <div style="position:absolute;width:2px;height:2px;background:rgba(0,240,255,0.3);border-radius:50%;top:80%;left:20%;animation:particleDrift 18s linear infinite;box-shadow:0 0 6px rgba(0,240,255,0.2);"></div>
        <div style="position:absolute;width:3px;height:3px;background:rgba(0,255,136,0.3);border-radius:50%;top:15%;left:80%;animation:particleDrift 10s linear infinite reverse;box-shadow:0 0 6px rgba(0,255,136,0.2);"></div>
        <div style="position:absolute;width:2px;height:2px;background:rgba(255,45,149,0.3);border-radius:50%;top:45%;left:50%;animation:particleDrift 14s linear infinite;box-shadow:0 0 6px rgba(255,45,149,0.2);"></div>
    </div>

    <style>
        @keyframes particleDrift {
            0% { transform: translate(0, 0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translate(100px, -200px); opacity: 0; }
        }
    </style>

    <div class="login-container">
        <div class="login-logo">🎓</div>
        <h1>ExamSeat</h1>
        <p style="text-align:center;color:#4a6a8a;margin-bottom:32px;font-size:0.8rem;font-family:'Orbitron',sans-serif;letter-spacing:2px;text-transform:uppercase;">Seating Management System</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="login-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="actions/login_action.php" method="POST" onsubmit="return validateLoginForm(this)">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control"
                       placeholder="Enter username" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Enter password" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn btn-primary">⚡ Initialize</button>
        </form>

        <p style="text-align:center;color:#4a6a8a;margin-top:24px;font-size:0.65rem;font-family:'Orbitron',sans-serif;letter-spacing:1.5px;">
            DEFAULT: admin / admin123
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
