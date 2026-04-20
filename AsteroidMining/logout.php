<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isLoggedIn()) {
    $repo->logActivity($_SESSION['user_id'], 'Logout', 'User ended session.');
}

session_destroy();
header("Location: login.php");
exit;
