<?php
// admin/auth_admin.php
// This script ensures that only users with the 'admin' role can access a page.

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in AND if their role is 'admin'
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    // If not an admin, redirect them to the main posts page with an error
    header("Location: ../posts/index.php?error=Access Denied. You must be an admin to view that page.");
    exit();
}
