<?php
// Ensures the user is logged in before they can see this page.
require_once '../includes/auth.php';
// Provides the $conn variable for database connection.
require_once '../config/db.php';

// 1. Get the post ID from the URL.
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Redirect if the ID is invalid.
if ($post_id === 0) {
    header("Location: index.php?error=Invalid post ID.");
    exit();
}

// 2. Fetch the post and the author's username using a JOIN.
try {
    // We join the 'posts' table with the 'users' table to get the username.
    $sql = "SELECT posts.*, users.username 
            FROM posts 
            JOIN users ON posts.user_id = users.id 
            WHERE posts.id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $post_id]);
    $post = $stmt->fetch();

    // If no post is found with that ID, redirect.
    if (!$post) {
        header("Location: index.php?error=Post not found.");
        exit();
    }

    // 3. Authorization Check (Task 4): Allow if the user is the owner OR an admin.
    if ($post['user_id'] !== $_SESSION['user_id'] && $_SESSION['user_role'] !== 'admin') {
        header("Location: index.php?error=Access Denied. You do not have permission to view this post.");
        exit();
    }

} catch (PDOException $e) {
    // In case of a database error, show a generic error.
    die("Database error: " . $e->getMessage());
}

$page_title = htmlspecialchars($post['title']); // Set page title for the header
?>
<?php require_once '../includes/header.php'; ?>

<div class="container mt-5">
    <div class="card shadow-lg mx-auto" style="max-width: 800px;">
        <div class="card-header bg-dark text-white">
            <!-- Post Title -->
            <h1 class="mb-0 h3"><?= htmlspecialchars($post['title']) ?></h1>
        </div>
        <div class="card-body p-4">
            <!-- Post Meta Information -->
            <div class="text-muted mb-3">
                <span>Posted by: <strong><?= htmlspecialchars($post['username']) ?></strong></span>
                <span class="mx-2">|</span>
                <span>On: <?= date("F j, Y, g:i a", strtotime($post['created_at'])) ?></span>
            </div>
            <hr>
            <!-- Post Content -->
            <div class="post-content" style="line-height: 1.7;">
                <?php
                // ✨ CORRECTED: We directly echo the content to render the HTML.
                // This will show bold, italics, images, etc. from the rich text editor.
                // NOTE: For a real production website, it is VERY IMPORTANT to use a library
                // like HTML Purifier here to clean the HTML and prevent XSS attacks.
                echo $post['content'];
                ?>
            </div>
        </div>
        <div class="card-footer bg-light d-flex justify-content-between align-items-center">
            <a href="index.php" class="btn btn-secondary">&larr; Back to All Posts</a>
            <div>
                <?php
                // 4. Conditional Buttons: Only show Edit/Delete if authorized.
                if ($post['user_id'] === $_SESSION['user_id'] || $_SESSION['user_role'] === 'admin'):
                ?>
                    <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
