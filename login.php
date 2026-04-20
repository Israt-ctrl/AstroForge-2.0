<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        $user = $repo->loginUser($username, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $repo->logActivity($user['id'], 'Login', 'User authenticated successfully.');
            header("Location: index.php");
            exit;
        } else {
            $error = 'Invalid credentials or user does not exist.';
        }
    } else {
        $error = 'Please fill out all fields.';
    }
}

require_once 'includes/header.php';
?>

<div style="max-width: 400px; margin: 4rem auto; text-align: center;">
    <div style="font-size: 3rem; color: var(--accent-blue); margin-bottom: 1rem;">
        <i class="fa-solid fa-satellite-dish"></i>
    </div>
    <h1 style="margin-bottom: 0.5rem;">Mission Control Login</h1>
    <p style="color: var(--text-secondary); margin-bottom: 2rem;">Access the Near-Earth Asteroid Database</p>
    
    <div class="card" style="text-align: left;">
        <?php if ($error): ?>
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid var(--accent-red); color: #f87171; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Callsign (Username)</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Clearance Code (Password)</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">Authenticate</button>
        </form>
        
        <div style="margin-top: 1.5rem; text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <span style="color: var(--text-secondary);">New researcher?</span> 
            <a href="register.php" style="color: var(--accent-blue); text-decoration: none;">Request Access</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
