<?php
// Ensures the user is logged in before they can see this page.
require_once '../includes/auth.php';
// Provides the $conn variable for database connection.
require_once '../config/db.php';

// --- This PHP part is now simpler. It just loads the initial page view. ---
// --- The live search is handled by ajax_search.php and JavaScript. ---

$posts_per_page = 5;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

$sql_conditions = [];
$params = [];

if ($_SESSION['user_role'] !== 'admin') {
    $sql_conditions[] = "user_id = ?";
    $params[] = $_SESSION['user_id'];
}

$where_clause = !empty($sql_conditions) ? "WHERE " . implode(' AND ', $sql_conditions) : '';

$count_sql = "SELECT COUNT(id) FROM posts " . $where_clause;
$total_posts_stmt = $conn->prepare($count_sql);
$total_posts_stmt->execute($params);
$total_posts = (int)$total_posts_stmt->fetchColumn();
$total_pages = ceil($total_posts / $posts_per_page);

$offset = ($current_page - 1) * $posts_per_page;
$posts_sql = "SELECT * FROM posts " . $where_clause . " ORDER BY created_at DESC LIMIT ? OFFSET ?";

$posts_params = $params;
$posts_params[] = $posts_per_page;
$posts_params[] = $offset;

$posts_stmt = $conn->prepare($posts_sql);
$posts_stmt->execute($posts_params);
$posts = $posts_stmt->fetchAll();

$page_title = "All Blog Posts";
?>
<?php require_once '../includes/header.php'; ?>

<!-- Main Content -->
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <?= $_SESSION['user_role'] === 'admin' ? 'All Blog Posts' : 'My Blog Posts' ?>
    </h2>
    <a class="btn btn-success" href="create.php">+ Add New Post</a>
  </div>

  <!-- Search Form -->
  <div class="card card-body mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-12">
        <label for="live-search" class="form-label"><strong>Live Search</strong> (Start typing to filter posts)</label>
        <!-- This is the input for our live search -->
        <input id="live-search" type="text" name="search" class="form-control form-control-lg" placeholder="Search by title or content...">
      </div>
    </div>
  </div>
  
  <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
  <?php endif; ?>
  <?php if(isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <!-- Posts Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Title</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <!-- This is the table body that our JavaScript will update -->
      <tbody id="posts-table-body">
      <?php if (count($posts) === 0): ?>
        <tr><td colspan="3" class="text-center text-muted py-4">No posts found.</td></tr>
      <?php else: ?>
        <?php foreach ($posts as $post): ?>
        <tr>
          <td><?= htmlspecialchars($post['title']) ?></td>
          <td><?= date("F j, Y, g:i a", strtotime($post['created_at'])) ?></td>
          <td>
            <a class="btn btn-sm btn-info" href="view.php?id=<?= $post['id'] ?>">View</a>
            <a class="btn btn-sm btn-warning" href="edit.php?id=<?= $post['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $post['id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination Links (These will work for the initial page load) -->
  <?php if ($total_pages > 1): ?>
  <nav aria-label="Page navigation" class="mt-4 d-flex justify-content-center">
    <ul class="pagination">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>
</div>

<!-- ✨ We need jQuery library for AJAX -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- ✨ Live Search JavaScript -->
<script>
$(document).ready(function() {
    // This function runs when the user types in the search box
    $('#live-search').on('keyup', function() {
        var query = $(this).val(); // Get the current text from the search box

        // Show a loading message while we fetch results
        $('#posts-table-body').html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');

        // Send the search query to our PHP backend using AJAX
        $.ajax({
            url: 'ajax_search.php', // The PHP file that handles the search
            method: 'POST',
            data: { query: query }, // Send the search term as 'query'
            success: function(data) {
                // When we get a response from the server,
                // replace the table body with the new data
                $('#posts-table-body').html(data);
            },
            error: function() {
                // If there's an error, show a message
                $('#posts-table-body').html('<tr><td colspan="3" class="text-center text-danger">An error occurred.</td></tr>');
            }
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
