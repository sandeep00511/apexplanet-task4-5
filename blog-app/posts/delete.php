<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id === 0) {
    header("Location: index.php?error=Invalid post ID.");
    exit();
}

try {
    // --- First, fetch the post to check for ownership ---
    $stmt = $conn->prepare("SELECT user_id FROM posts WHERE id = :id");
    $stmt->execute([':id' => $post_id]);
    $post = $stmt->fetch();

    if (!$post) {
        header("Location: index.php?error=Post not found.");
        exit();
    }

    // --- Authorization Check (Task 4) ---
    if ($post['user_id'] !== $_SESSION['user_id'] && $_SESSION['user_role'] !== 'admin') {
        header("Location: index.php?error=Access Denied. You cannot delete this post.");
        exit();
    }

    // --- If authorized, proceed with deletion ---
    $sql = "DELETE FROM posts WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $post_id]);

    header("Location: index.php?success=Post deleted successfully.");
    exit();

} catch (PDOException $e) {
    header("Location: index.php?error=Could not delete post. Please try again.");
    exit();
}
