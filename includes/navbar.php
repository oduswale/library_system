<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? null;
$name = $_SESSION['name'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container-fluid">

    <a class="navbar-brand" href="/library_system/public/index.php">
      Mobile Library
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">

        <!-- NOT LOGGED IN -->
        <?php if (!$user_id): ?>
          <li class="nav-item">
            <a class="nav-link" href="/library_system/public/login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/library_system/public/register.php">Register</a>
          </li>

        <!-- LOGGED IN -->
        <?php else: ?>

          <!-- Greeting -->
          <li class="nav-item">
            <span class="nav-link text-muted">
              Hello, <?= htmlspecialchars($name ?? 'User') ?>
            </span>
          </li>

          <!-- ADMIN DASHBOARD LINK -->
          <?php if ($role === 'admin'): ?>
            <li class="nav-item">
              <a class="nav-link" href="/library_system/admin/dashboard.php">Admin</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="/library_system/user/dashboard.php">Dashboard</a>
            </li>
          <?php endif; ?>

          <!-- LOGOUT -->
          <li class="nav-item">
            <a class="nav-link text-danger" href="/library_system/public/logout.php">
              Logout
            </a>
          </li>

        <?php endif; ?>

      </ul>
    </div>

  </div>
</nav>