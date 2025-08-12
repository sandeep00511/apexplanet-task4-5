<?php
// auth/register.php

// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include the database connection file
require_once '../config/db.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. Input Validation (Task 4) ---
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $errors = [];

    // Validate username
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        // Ensures username is safe and has a reasonable length
        $errors[] = "Username must be 3-20 characters and contain only letters, numbers, and underscores.";
    }

    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    // If there are no validation errors, proceed
    if (empty($errors)) {
        try {
            // --- 2. Check if username already exists ---
            $sql = "SELECT id FROM users WHERE username = :username";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':username' => $username]);

            if ($stmt->fetch()) {
                header("Location: ../index.php?tab=register&error=Username already taken. Please choose another.");
                exit();
            }

            // --- 3. Hash the password for security ---
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // --- 4. Insert the new user into the database ---
            $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':password' => $hashed_password
            ]);

            // Redirect to the login page with a success message
            header("Location: ../index.php?tab=login&success=Registration successful! You can now log in.");
            exit();

        } catch (PDOException $e) {
            header("Location: ../index.php?tab=register&error=An error occurred during registration.");
            exit();
        }
    } else {
        // If there are validation errors, redirect back with the first error message
        header("Location: ../index.php?tab=register&error=" . urlencode($errors[0]));
        exit();
    }
} else {
    // If accessed directly, redirect to homepage
    header("Location: ../index.php");
    exit();
}
