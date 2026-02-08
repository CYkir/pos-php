<?php

declare(strict_types=1);

require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/helpers.php';

//require_login(); // kalau kategori wajib login, kalau belum pakai login bisa hapus baris ini

require __DIR__ . '/Repository/CategoryRepository.php';

$repo = new CategoryRepository(Database::pdo());
$errors = [];

/* ADD */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama_kategori'] ?? '');

  if ($nama === '') {
    $errors[] = 'Nama kategori wajib diisi.';
  } elseif (mb_strlen($nama) > 50) {
    $errors[] = 'Nama kategori maksimal 50 karakter.';
  }

  if (!$errors) {
    try {
      $repo->insert($nama);
      flash_set('success', 'Kategori berhasil ditambahkan.');
      header('Location: kategori.php'); // PRG
      exit;
    } catch (PDOException $e) {
      $errors[] = ($e->getCode() === '23000')
        ? 'Kategori sudah ada (duplikat).'
        : 'Error DB: ' . $e->getMessage();
    }
  }
}

/* DELETE (sementara masih GET, nanti bisa kita upgrade jadi POST+CSRF) */
if (($_GET['action'] ?? '') === 'delete') {
  $id = (int)($_GET['id'] ?? 0);
  if ($id > 0) {
    $repo->deleteById($id);
    flash_set('success', 'Kategori berhasil dihapus.');
  }
  header('Location: kategori.php');
  exit;
}

$rows  = $repo->findAll();
$flash = flash_get();

require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/navbar.php';
?>

<div class="container container-narrow my-4">



  <div class="container container-narrow my-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="mb-0 fw-bold text-warning">Master Kategori</h3>
        <small class="text-muted">Pengelolaan kategori produk</small>
      </div>
    </div>

    <?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> shadow-sm">
      <?= htmlspecialchars($flash['message']) ?>
    </div>
    <?php endif; ?>

    <?php if ($errors): ?>
    <div class="alert alert-danger shadow-sm">
      <ul class="mb-0 ps-3">
        <?php foreach ($errors as $err): ?>
        <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <!-- Form Tambah -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-warning text-white fw-semibold">
        Tambah Kategori
      </div>
      <div class="card-body">
        <form method="post" class="row g-2">
          <div class="col-md-10">
            <input class="form-control" name="nama_kategori" maxlength="50" placeholder="Masukkan nama kategori"
              required>
          </div>
          <div class="col-md-2">
            <button class="btn btn-warning text-white fw-semibold w-100" type="submit">
              Simpan
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm border-0">
      <div class="card-header bg-warning text-white fw-semibold">
        Daftar Kategori
      </div>
      <div class="card-body p-0">

        <div class="table-responsive">
          <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th width="60">No</th>
                <th width="80">ID</th>
                <th>Nama Kategori</th>
                <th class="text-end" width="120">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1 ?>
              <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= (int)$r['id_kategori'] ?></td>
                <td><?= htmlspecialchars($r['nama_kategori']) ?></td>
                <td class="text-end">
                  <a class="btn btn-outline-danger btn-sm"
                    href="kategori.php?action=delete&id=<?= (int)$r['id_kategori'] ?>"
                    onclick="return confirm('Hapus kategori ini?')">
                    Hapus
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>

              <?php if (!$rows): ?>
              <tr>
                <td colspan="4" class="text-center text-muted py-3">
                  Belum ada data kategori
                </td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>


  <?php require __DIR__ . '/inc/footer.php'; ?>