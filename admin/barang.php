<?php

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/kategori_func.php';
require_once '../function/barang_func.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hasil = hapusBarang($conn, (int) $_POST['hapus_id']);
    simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Data peralatan berhasil dihapus.' : $hasil);
    header("Location: barang.php");
    exit;
}

$keyword      = trim((string) ($_GET['q'] ?? ''));
$kategoriId   = (int) ($_GET['kategori'] ?? 0);
$daftarBarang = getAllBarang($conn, $keyword, $kategoriId);
$daftarKat    = getAllKategori($conn);

$pageTitle  = 'Data Peralatan Studio';
$activeMenu = 'barang';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-secondary mb-0">Daftar inventaris peralatan, stok minimum, dan kondisi fisik alat.</p>
    <a href="form_barang.php" class="btn btn-studio fw-semibold">+ Tambah Alat</a>
</div>

<div class="card-studio p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control" value="<?= aman($keyword); ?>"
                placeholder="Cari kode atau nama alat...">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="0">Semua Kategori</option>
                <?php foreach ($daftarKat as $kat): ?>
                    <option value="<?= (int) $kat['id_kategori']; ?>" <?= $kategoriId === (int) $kat['id_kategori'] ? 'selected' : ''; ?>>
                        <?= aman($kat['nama_kategori']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-studio flex-grow-1">Cari</button>
            <?php if ($keyword !== '' || $kategoriId > 0): ?>
                <a href="barang.php" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card-panel">
    <div class="card-panel-header">Daftar Peralatan Studio</div>
    <div class="card-panel-body">
        <div class="table-responsive">
            <table class="table table-studio table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Peralatan</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok / Min</th>
                    <th>Kondisi</th>
                    <th class="text-center" style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarBarang)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Tidak ada data peralatan yang sesuai.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarBarang as $brg): ?>
                        <?php $menipis = ((int) $brg['stok_tersedia'] <= (int) $brg['stok_minimum']); ?>
                        <tr>
                            <td class="fw-semibold font-monospace"><?= aman($brg['kode_alat']); ?></td>
                            <td class="fw-semibold"><?= aman($brg['nama_alat']); ?></td>
                            <td><?= aman($brg['nama_kategori']); ?></td>
                            <td class="text-center">
                                <span class="badge <?= $menipis ? 'bg-warning text-dark' : 'bg-light text-dark border'; ?>">
                                    <?= (int) $brg['stok_tersedia']; ?> / <?= (int) $brg['stok_minimum']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($brg['kondisi'] === 'Baik'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Baik</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Perlu Perawatan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="form_barang.php?id=<?= (int) $brg['id_barang']; ?>" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form method="POST" action="" class="d-inline">
                                    <input type="hidden" name="hapus_id" value="<?= (int) $brg['id_barang']; ?>">
                                    <button type="submit" class="btn btn-sm btn-dark"
                                            onclick="return confirm('Hapus alat ini beserta riwayat transaksinya?');">
                                        Hapus
                                    </button>
                                </form>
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
