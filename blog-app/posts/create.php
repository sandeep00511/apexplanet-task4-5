<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$title = '';
$content = '';
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    // IMPORTANT: Don't trim the content, as it can contain HTML formatting
    $content = $_POST['content'];

    if (empty($title)) {
        $errors[] = 'Title is required.';
    }
    // The editor might submit a p tag even if empty
    if (empty($content) || $content === '<p>&nbsp;</p>') {
        $errors[] = 'Content is required.';
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO posts (title, content, user_id) VALUES (:title, :content, :user_id)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':content' => $content, // Storing HTML content now
                ':user_id' => $_SESSION['user_id']
            ]);
            header("Location: index.php?success=Post created successfully!");
            exit();
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

$page_title = "Add New Post";
?>
<?php require_once '../includes/header.php'; ?>
<!-- ✨ TinyMCE Rich Text Editor Script -->
<!-- API Key has been added. The warning will now disappear. -->
<script src="https://cdn.tiny.cloud/1/1tdjlmx9s9d2i47gx34yf7aq1qtlmbgggdxmqji6hql3zsyc/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: 'textarea#content-editor',
    plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
    menubar: 'file edit view insert format tools table help',
    toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
    height: 500,
  });
</script>

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 900px;">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Create a New Masterpiece</h2>
        </div>
        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="content-editor" class="form-label">Content</label>
                    <!-- This textarea will be replaced by TinyMCE -->
                    <textarea id="content-editor" name="content"><?= htmlspecialchars($content) ?></textarea>
                </div>
                <div class="d-flex justify-content-end">
                    <a href="index.php" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Publish Post</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
