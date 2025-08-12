<?php
// Start session at the very beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If the user is already logged in, redirect them to the posts page.
if (isset($_SESSION['user_id'])) {
    header("Location: posts/index.php");
    exit();
}

// Determine which tab to show ('login' or 'register'). Defaults to 'login'.
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'login';

// Capture any error or success messages from the URL for display.
$error_message = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
$success_message = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GadgetGyan Blog | Welcome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background-color: #eef1f5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .welcome-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s;
    }
    .nav-pills .nav-link {
        border-radius: 8px;
    }
    .nav-pills .nav-link.active {
        background-color: #0d6efd;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .switch-tab-link {
        cursor: pointer;
        color: #0d6efd;
        text-decoration: underline;
    }
  </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="card shadow-lg p-4 p-md-5 welcome-card" style="width: 100%; max-width: 500px;">
    <h2 class="text-center mb-2 text-primary">Welcome to <strong>GadgetGyan Blog</strong></h2>
    <p class="text-center text-muted mb-4">
        Your daily dose of tech news, reviews, and insights. <br>
        Login or create an account to join the conversation.
    </p>

    <!-- Alert messages section -->
    <?php if ($error_message): ?>
        <div class="alert alert-danger" role="alert"><?= $error_message ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success" role="alert"><?= $success_message ?></div>
    <?php endif; ?>

    <!-- Login/Register Tabs -->
    <ul class="nav nav-pills nav-fill mb-4" id="authTabs" role="tablist">
      <li class="nav-item">
        <button class="nav-link <?= $tab === 'login' ? 'active' : '' ?>" id="login-tab" data-bs-toggle="pill" data-bs-target="#login" type="button" role="tab">Login</button>
      </li>
      <li class="nav-item">
        <button class="nav-link <?= $tab === 'register' ? 'active' : '' ?>" id="register-tab" data-bs-toggle="pill" data-bs-target="#register" type="button" role="tab">Register</button>
      </li>
    </ul>

    <div class="tab-content" id="authTabsContent">
      <!-- Login Tab -->
      <div class="tab-pane fade <?= $tab === 'login' ? 'show active' : '' ?>" id="login" role="tabpanel">
        <form method="post" action="auth/login.php">
          <div class="mb-3">
            <label for="login-username" class="form-label">Username</label>
            <input id="login-username" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="login-password" class="form-label">Password</label>
            <input id="login-password" name="password" type="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
        </form>
        <p class="text-center mt-3">Don't have an account? <span class="switch-tab-link" data-tab-target="#register-tab">Register here</span></p>
      </div>

      <!-- Register Tab -->
      <div class="tab-pane fade <?= $tab === 'register' ? 'show active' : '' ?>" id="register" role="tabpanel">
        <form method="post" action="auth/register.php">
          <div class="mb-3">
            <label for="register-username" class="form-label">Username</label>
            <input id="register-username" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="register-password" class="form-label">Password</label>
            <input id="register-password" name="password" type="password" class="form-control" required minlength="8">
            <div class="form-text">Password must be at least 8 characters long.</div>
          </div>
          <button type="submit" class="btn btn-success w-100 py-2">Register</button>
        </form>
        <p class="text-center mt-3">Already have an account? <span class="switch-tab-link" data-tab-target="#login-tab">Login here</span></p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSwitchers = document.querySelectorAll('.switch-tab-link');
    tabSwitchers.forEach(function(switcher) {
        switcher.addEventListener('click', function() {
            const targetTabId = switcher.getAttribute('data-tab-target');
            const targetTabButton = document.querySelector(targetTabId);
            if (targetTabButton) {
                const tab = new bootstrap.Tab(targetTabButton);
                tab.show();
            }
        });
    });
});
</script>
</body>
</html>
