<?php
// admin/chart_data.php
header('Content-Type: application/json');

require_once 'auth_admin.php';
require_once '../config/db.php';

try {
    // Query to count posts grouped by the date they were created
    $sql = "SELECT DATE(created_at) as post_date, COUNT(id) as post_count 
            FROM posts 
            GROUP BY DATE(created_at) 
            ORDER BY post_date ASC 
            LIMIT 15"; // Get data for the last 15 days with posts

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $data = $stmt->fetchAll();

    $labels = [];
    $counts = [];

    foreach ($data as $row) {
        $labels[] = date("M d", strtotime($row['post_date'])); // Format date like "Aug 05"
        $counts[] = (int)$row['post_count'];
    }

    // Send the data back in JSON format, which JavaScript can understand
    echo json_encode([
        'labels' => $labels,
        'data' => $counts,
    ]);

} catch (PDOException $e) {
    // Handle potential errors
    echo json_encode(['error' => $e->getMessage()]);
}
