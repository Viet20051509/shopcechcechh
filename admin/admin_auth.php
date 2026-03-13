<?php
// admin_auth.php - include this at top of admin pages
if (session_status() === PHP_SESSION_NONE) session_start();

// If user is not logged in or not admin, redirect to login
if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    // Optionally send back to login with message
    header('Location: ../../login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Admin user is available in $_SESSION['user']
?>
