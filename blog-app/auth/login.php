<?php
// auth/login.php

// Start the session to manage user login state
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include the database connection file
require_once '../config/db.php';

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. Input Validation ---
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header("Location: ../index.php?tab=login&error=Username and password are required.");
        exit();
    }

    try {
        // --- 2. Fetch user from database using Prepared Statements ---
        $sql = "SELECT id, username, password, role FROM users WHERE username = :username";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        // --- 3. Verify user and password ---
        if ($user && password_verify($password, $user['password'])) {
            // Password is correct, login successful!

            // --- 4. Store user data in the session ---
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];

            // Redirect to the main posts page
            header("Location: ../posts/index.php");
            exit();
        } else {
            // If user not found or password is a mismatch
            header("Location: ../index.php?tab=login&error=Invalid username or password.");
            exit();
        }

    } catch (PDOException $e) {
        // In case of a database error
        header("Location: ../index.php?tab=login&error=An error occurred. Please try again.");
        exit();
    }
} else {
    // If accessed directly, redirect to homepage
    header("Location: ../index.php");
    exit();
}
