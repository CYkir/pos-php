<?php

declare(strict_types=1);

require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/helpers.php';

require_login();

require __DIR__ . '/Repository/CategoryRepository.php';
require __DIR__ . '/Repository/SatuanRepository.php';
require __DIR__ . '/Repository/ProductRepository.php';

$pdo = Database::pdo();

$categoryRepo = new CategoryRepository($pdo);
$satuanRepo   = new SatuanRepository($pdo);
$productRepo  = new ProductRepository($pdo);

$errors = [];

/* ADD */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku        = trim($_POST['sku'] ?? '');
    $nama       = trim($_POST['nama_produk'] ?? '');
    $kategoriId = (int)($_POST['id_kategori'] ?? 0);
    $satuanId   = (int)($_POST['id_satuan'] ?? 0);
    $harga      = (float)($_POST['harga'] ?? 0);

    if ($sku === '') $errors[] = 'SKU wajib diisi.';
    if ($nama === '') $errors[] = 'Nama produk wajib diisi.';
    if (mb_strlen($sku) > 25) $errors[] = 'SKU maksimal 25 karakter.';
    if (mb_strlen($nama) > 50) $errors[] = 'Nama produk maksimal 50 karakter.';
    if ($kategoriId <= 0) $errors[] = 'Kategori wajib dipilih.';
    if ($satuanId <= 0) $errors[] = 'Satuan wajib dipilih.';
    if ($harga < 0) $errors[] = 'Harga tidak boleh negatif.';

    if (!$errors) {
        try {
            $productRepo->insert($sku, $nama, $kategoriId, $satuanId, $harga);
            flash_set('success', 'Produk berhasil ditambahkan.');
            header('Location: produk.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = ($e->getCode() === '23000')
                ? 'SKU sudah ada (duplikat).'
                : 'Error DB: ' . $e->getMessage();
        }
    }
}

/* DELETE (sementara masih GET) */
if (($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $productRepo->deleteById($id);
        flash_set('success', 'Produk berhasil dihapus.');
    }
    header('Location: produk.php');
    exit;
}

$categories = $categoryRepo->findAll();
$satuans    = $satuanRepo->findAll();
$products   = $productRepo->findAllWithMaster();
$flash      = flash_get();

require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/navbar.php';
?>

<div class="container container-narrow my-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold text-warning">Master Produk</h3>
            <small class="text-muted">SKU, kategori, satuan, harga</small>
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

    <!-- Form Tambah Produk -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-warning text-white fw-semibold">
            Tambah Produk
        </div>
        <div class="card-body">

            <form method="post" class="row g-3">

                <div class="col-md-3">
                    <label class="form-label fw-semibold">SKU</label>
                    <input class="form-control" name="sku" maxlength="25" required>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input class="form-control" name="nama_produk" maxlength="50" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select class="form-select" name="id_kategori" required>
                        <option value="">-- pilih --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id_kategori'] ?>">
                                <?= htmlspecialchars($c['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Satuan</label>
                    <select class="form-select" name="id_satuan" required>
                        <option value="">-- pilih --</option>
                        <?php foreach ($satuans as $s): ?>
                            <option value="<?= (int)$s['id_satuan'] ?>">
                                <?= htmlspecialchars($s['nama_satuan']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Harga</label>
                    <input class="form-control" name="harga" type="number" step="0.01" value="0.00" required>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-warning text-white fw-semibold w-100" type="submit">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Tabel Produk -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-white fw-semibold">
            Daftar Produk
        </div>
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th width="70">ID</th>
                            <th>SKU</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th class="text-end">Harga</th>
                            <th width="70">Aktif</th>
                            <th class="text-end" width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= (int)$p['id_produk'] ?></td>
                                <td><?= htmlspecialchars($p['sku']) ?></td>
                                <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                                <td><?= htmlspecialchars($p['nama_kategori']) ?></td>
                                <td><?= htmlspecialchars($p['nama_satuan']) ?></td>
                                <td class="text-end">
                                    <?= number_format((float)$p['harga'], 2, ',', '.') ?>
                                </td>
                                <td>
                                    <?= ((int)$p['is_active'] === 1) ? 'Ya' : 'Tidak' ?>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-outline-danger btn-sm" href="produk.php?action=delete&id=<?= (int)$p['id_produk'] ?>"
                                        onclick="return confirm('Hapus produk ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (!$products): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">
                                    Belum ada data produk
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