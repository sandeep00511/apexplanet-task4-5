<?php
// includes/auth.php

// Start session if it's not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the 'user_id' session variable is NOT set.
// We use 'user_id' because it's more reliable than the username.
if (!isset($_SESSION['user_id'])) {
    // Redirect to the main login page in the root folder.
    header("Location: ../index.php?error=Please log in to access that page.");
    exit();
}
