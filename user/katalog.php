<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/kategori_func.php';
require_once '../function/barang_func.php';


$keyword      = trim((string) ($_GET['q'] ?? ''));
$kategoriId   = (int) ($_GET['kategori'] ?? 0);
$daftarBarang = getAllBarang($conn, $keyword, $kategoriId);
$daftarKat    = getAllKategori($conn);

$pageTitle  = 'Katalog Alat Tersedia';
$activeMenu = 'katalog';
require_once '../includes/header.php';
?>

<p class="text-secondary mb-3">Cari peralatan studio dan ajukan peminjaman sesuai kebutuhan kegiatan dokumentasi.</p>

<div class="card-studio p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control" value="<?= aman($keyword); ?>"
                placeholder="Cari nama atau kode alat...">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="0">Kategori: Semua Kategori</option>
                <?php foreach ($daftarKat as $kat): ?>
                    <option value="<?= (int) $kat['id_kategori']; ?>" <?= $kategoriId === (int) $kat['id_kategori'] ? 'selected' : ''; ?>>
                        <?= aman($kat['nama_kategori']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-studio flex-grow-1">Cari Alat</button>
            <?php if ($keyword !== '' || $kategoriId > 0): ?>
                <a href="katalog.php" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card-panel">
    <div class="card-panel-header">Daftar Katalog Peralatan Studio</div>
    <div class="card-panel-body">
        <div class="table-responsive">
            <table class="table table-studio table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok</th>
                    <th>Kondisi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarBarang)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Tidak ada alat yang ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarBarang as $brg): ?>
                        <tr>
                            <td class="fw-semibold font-monospace"><?= aman($brg['kode_alat']); ?></td>
                            <td class="fw-semibold"><?= aman($brg['nama_alat']); ?></td>
                            <td><?= aman($brg['nama_kategori']); ?></td>
                            <td class="text-center fw-semibold"><?= (int) $brg['stok_tersedia']; ?> Unit</td>
                            <td>
                                <?php if ($brg['kondisi'] === 'Baik'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Baik</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Perlu Perawatan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ((int) $brg['stok_tersedia'] > 0): ?>
                                    <a href="pinjam.php?id=<?= (int) $brg['id_barang']; ?>" class="btn btn-sm btn-studio">
                                        Ajukan Pinjam
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-secondary" disabled>Stok Habis</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
