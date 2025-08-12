<?php
// logout.php

// Always start the session on any page that deals with session data.
session_start();

// Unset all of the session variables.
$_SESSION = [];

// Destroy the session completely.
// This part helps in clearing the session cookie as well.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Redirect the user to the homepage with a success message.
header("Location: index.php?success=You have been logged out successfully.");
exit();
