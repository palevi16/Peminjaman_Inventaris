<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/kategori_func.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hasil = hapusKategori($conn, (int) $_POST['hapus_id']);
    simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Kategori berhasil dihapus.' : $hasil);
    header("Location: kategori.php");
    exit;
}

$daftarKategori = getAllKategori($conn);
$pageTitle  = 'Manajemen Kategori Alat';
$activeMenu = 'kategori';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-secondary mb-0">Kelola pengelompokan peralatan studio. Kategori yang masih memiliki alat tidak dapat dihapus.</p>
    <a href="form_kategori.php" class="btn btn-studio fw-semibold">+ Tambah Kategori</a>
</div>

<div class="card-panel">
    <div class="card-panel-header">Daftar Kategori Peralatan</div>
    <div class="card-panel-body">
        <div class="table-responsive">
            <table class="table table-studio table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-center">Jumlah Alat</th>
                    <th class="text-center" style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarKategori)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">Belum ada data kategori.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarKategori as $i => $kat): ?>
                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td class="fw-semibold"><?= aman($kat['nama_kategori']); ?></td>
                            <td class="text-secondary"><?= $kat['keterangan'] !== null && $kat['keterangan'] !== '' ? aman($kat['keterangan']) : '<span class="fst-italic text-muted">-</span>'; ?></td>
                            <td class="text-center"><span class="badge bg-secondary"><?= (int) $kat['jumlah_alat']; ?> Alat</span></td>
                            <td class="text-center text-nowrap">
                                <a href="form_kategori.php?id=<?= (int) $kat['id_kategori']; ?>" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form method="POST" action="" class="d-inline">
                                    <input type="hidden" name="hapus_id" value="<?= (int) $kat['id_kategori']; ?>">
                                    <button type="submit" class="btn btn-sm btn-dark"
                                            onclick="return confirm('Yakin ingin menghapus kategori ini?');">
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
