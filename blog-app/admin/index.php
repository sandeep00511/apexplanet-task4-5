<?php
// admin/index.php
require_once 'auth_admin.php'; // First, check if user is an admin
require_once '../config/db.php';

// --- Fetch Stats for the Dashboard Cards ---
try {
    // Total Users
    $total_users = $conn->query("SELECT COUNT(id) FROM users")->fetchColumn();
    // Total Posts
    $total_posts = $conn->query("SELECT COUNT(id) FROM posts")->fetchColumn();
    // Posts Today
    $posts_today = $conn->query("SELECT COUNT(id) FROM posts WHERE DATE(created_at) = CURDATE()")->fetchColumn();
} catch (PDOException $e) {
    die("Database error fetching stats: " . $e->getMessage());
}

$page_title = "Admin Dashboard";
?>
<?php require_once '../includes/header.php'; // We can reuse the same header ?>

<div class="container-fluid mt-4">
    <h2 class="mb-4">Admin Dashboard</h2>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-primary shadow-lg">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text fs-1 fw-bold"><?= $total_users ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-success shadow-lg">
                <div class="card-body">
                    <h5 class="card-title">Total Posts</h5>
                    <p class="card-text fs-1 fw-bold"><?= $total_posts ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-info shadow-lg">
                <div class="card-body">
                    <h5 class="card-title">Posts Today</h5>
                    <p class="card-text fs-1 fw-bold"><?= $posts_today ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg">
                <div class="card-header">
                    Recent Post Activity
                </div>
                <div class="card-body">
                    <canvas id="postsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {
    // Fetch data for the chart using AJAX
    $.ajax({
        url: 'chart_data.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            const ctx = document.getElementById('postsChart').getContext('2d');
            new Chart(ctx, {
                type: 'line', // You can change this to 'bar' for a bar chart
                data: {
                    labels: response.labels, // Dates from our PHP script
                    datasets: [{
                        label: '# of Posts',
                        data: response.data, // Post counts from our PHP script
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2,
                        tension: 0.3 // Makes the line curvy
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        },
        error: function() {
            console.error('Failed to load chart data.');
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
