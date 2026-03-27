<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | 3-Phase Monitoring</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #20c997);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: white;
      border-radius: 12px;
      padding: 30px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .login-card h3 {
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="login-card">

  <h3>🔐 System Login</h3>

  <!-- Error Message -->
  <?php if (isset($_SESSION['login_error'])): ?>
    <div class="alert alert-danger text-center">
      <?= $_SESSION['login_error']; ?>
    </div>
    <?php unset($_SESSION['login_error']); ?>
  <?php endif; ?>

  <form method="POST" action="login_process.php">

    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" required placeholder="Enter username">
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required placeholder="Enter password">
    </div>

    <button type="submit" class="btn btn-primary w-100">
      Login
    </button>

  </form>

  <div class="text-center mt-3 text-muted">
    © <?= date("Y"); ?> 3-Phase Monitoring System
  </div>

</div>

<!-- Auto-hide error -->
<script>
  setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) alert.style.display = 'none';
  }, 5000);
</script>

</body>
</html>
