<?php

declare(strict_types=1);

$user = current_user();
$role = $user['role'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm bg-warning">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
      <?= htmlspecialchars(APP_NAME ?? 'POS') ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link fw-bold" href="kategori.php">Kategori</a>
        </li>

        <li class="nav-item">
          <a class="nav-link fw-bold" href="satuan.php">Satuan</a>
        </li>

        <li class="nav-item">
          <a class="nav-link fw-bold" href="produk.php">Produk</a>
        </li>

        <?php if ($role === 'ADMIN'): ?>
        <li class="nav-item">
          <a class="nav-link fw-semibold" href="users.php">Users</a>
        </li>
        <?php endif; ?>

      </ul>

      <div class="d-flex align-items-center gap-3">
        <?php if ($user): ?>
        <div class="text-white small text-end">
          <div class="fw-semibold"><?= htmlspecialchars($user['username']) ?></div>
          <span class="badge bg-dark"><?= htmlspecialchars($role) ?></span>
        </div>
        <a class="btn btn-outline-light btn-sm rounded-3" href="logout.php">
          Logout
        </a>
        <?php else: ?>
        <a class="btn btn-outline-light btn-sm rounded-3" href="login.php">
          Login
        </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>