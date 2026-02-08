<?php

declare(strict_types=1);

require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/Repository/UserRepository.php';

$repo = new UserRepository(Database::pdo());
$errors = [];

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!csrf_validate((string)($_POST['csrf'] ?? ''))) {
        $errors[] = 'CSRF token tidak valid.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $errors[] = 'Username dan password wajib diisi.';
        } else {
            $user = $repo->verifyLogin($username, $password);
            if ($user) {
                $_SESSION['user'] = $user; // id_user, username, role
                flash_set('success', 'Login berhasil.');
                header('Location: index.php');
                exit;
            }
            $errors[] = 'Login gagal. Username/password salah.';
        }
    }
}

$flash = flash_get();

require __DIR__ . '/inc/header.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-body p-4">

            <div class="text-center mb-4">
              <h4 class="fw-bold text-warning mb-1">POS Login</h4>
              <p class="text-muted small">Silakan masuk untuk melanjutkan</p>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> small">
              <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>

            <?php if ($errors): ?>
            <div class="alert alert-danger small">
              <ul class="mb-0 ps-3">
                <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <?php endif; ?>

            <form method="post" class="vstack gap-3">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

              <div>
                <label class="form-label small fw-semibold">Username</label>
                <input class="form-control rounded-3" name="username" required autofocus>
              </div>

              <div>
                <label class="form-label small fw-semibold">Password</label>
                <input class="form-control rounded-3" name="password" type="password" required>
              </div>

              <button class="btn btn-warning text-white fw-semibold rounded-3 py-2" type="submit">
                Login
              </button>
            </form>

            <hr class="my-4">

            <p class="text-muted small text-center mb-0">
              Jika belum ada admin, buat 1 user admin langsung dari database (sekali saja).
            </p>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>