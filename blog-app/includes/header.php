<?php
// This file assumes that auth.php has already been included, which starts the session.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'GadgetGyan Blog' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .pagination .page-link { color: #0d6efd; }
    .pagination .page-item.active .page-link { background-color: #0d6efd; border-color: #0d6efd; }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid px-4">
    <!-- This link will now always take you to the main posts page -->
    <a class="navbar-brand" href="../posts/index.php"><strong>GadgetGyan</strong> Blog</a>
    <div class="d-flex align-items-center">
      
      <!-- ✨ NEW: Show Dashboard link only to admins -->
      <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
        <a href="../admin/index.php" class="btn btn-warning me-3">Admin Dashboard</a>
      <?php endif; ?>

      <span class="navbar-text me-3">
        Welcome, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>!
      </span>
      <a href="../logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>
