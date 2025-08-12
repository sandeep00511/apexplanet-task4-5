<?php
// This is the backend endpoint for our live search.

require_once '../includes/auth.php';
require_once '../config/db.php';

// Check if a search term was sent via POST from our JavaScript
if (isset($_POST['query'])) {
    $search_term = trim($_POST['query']);
    $params = [];
    $sql_conditions = [];

    // --- Build SQL and Parameters (New, More Robust Method) ---

    // Add security condition: Non-admins see only their own posts
    if ($_SESSION['user_role'] !== 'admin') {
        $sql_conditions[] = "user_id = ?";
        $params[] = $_SESSION['user_id'];
    }

    // Add search condition if the search term is not empty
    if (!empty($search_term)) {
        // Use two placeholders because we are searching in two columns
        $sql_conditions[] = "(title LIKE ? OR content LIKE ?)";
        $params[] = "%$search_term%";
        $params[] = "%$search_term%"; // Add the parameter twice
    }

    // Construct the WHERE clause from our conditions
    $where_clause = !empty($sql_conditions) ? "WHERE " . implode(' AND ', $sql_conditions) : '';

    // We'll limit the live search results to the top 10 for speed
    $sql = "SELECT * FROM posts " . $where_clause . " ORDER BY created_at DESC LIMIT 10";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params); // This will now work correctly
    $posts = $stmt->fetchAll();

    // --- Generate the HTML for the table rows ---
    if (count($posts) > 0) {
        foreach ($posts as $post) {
            // This HTML structure must match the one in index.php
            echo '<tr>';
            echo '<td>' . htmlspecialchars($post['title']) . '</td>';
            echo '<td>' . date("F j, Y, g:i a", strtotime($post['created_at'])) . '</td>';
            echo '<td>';
            echo '<a class="btn btn-sm btn-info" href="view.php?id=' . $post['id'] . '">View</a> ';
            echo '<a class="btn btn-sm btn-warning" href="edit.php?id=' . $post['id'] . '">Edit</a> ';
            echo '<a class="btn btn-sm btn-danger" href="delete.php?id=' . $post['id'] . '" onclick="return confirm(\'Are you sure?\');">Delete</a>';
            echo '</td>';
            echo '</tr>';
        }
    } else {
        // If no posts are found, show a message
        echo '<tr><td colspan="3" class="text-center text-muted py-4">No posts found matching your search.</td></tr>';
    }
}
