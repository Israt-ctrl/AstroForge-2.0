<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        if ($repo->registerUser($username, $password)) {
            $success = "Clearance granted. You may now login.";
        } else {
            $error = "Registration failed. Callsign may already be taken.";
        }
    } else {
        $error = 'Please fill out all fields.';
    }
}

require_once 'includes/header.php';
?>

<div style="max-width: 400px; margin: 4rem auto; text-align: center;">
    <h1 style="margin-bottom: 0.5rem;">Request Access</h1>
    <p style="color: var(--text-secondary); margin-bottom: 2rem;">Register for the Database</p>
    
    <div class="card" style="text-align: left;">
        <?php if ($error): ?>
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid var(--accent-red); color: #f87171; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid var(--accent-green); color: #34d399; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
                <i class="fa-solid fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Desired Callsign (Username)</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Secure Clearance Code (Password)</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">Register Account</button>
        </form>
        
        <div style="margin-top: 1.5rem; text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <a href="login.php" style="color: var(--accent-blue); text-decoration: none;">&laquo; Back to Login</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
