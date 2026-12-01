<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/transaksi_func.php';


$userId    = $_SESSION['user_id'];
$ringkasan = getRingkasanUser($conn, $userId);
$aktif     = getTransaksiByUser($conn, $userId, true);

$pageTitle  = 'Beranda Peminjam';
$activeMenu = 'beranda';
require_once '../includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-box">
            <div class="stat-label">Total Pengajuan</div>
            <div class="stat-value"><?= (int) $ringkasan['total_pengajuan']; ?></div>
            <div class="stat-sub">seluruh riwayat pengajuan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-box stat-top-brown">
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value"><?= (int) $ringkasan['sedang_dipinjam']; ?></div>
            <div class="stat-sub">disetujui / belum kembali</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-box stat-top-deep">
            <div class="stat-label">Sudah Kembali</div>
            <div class="stat-value"><?= (int) $ringkasan['sudah_kembali']; ?></div>
            <div class="stat-sub">peminjaman selesai</div>
        </div>
    </div>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <div class="card-panel">
            <div class="card-panel-header d-flex justify-content-between align-items-center">
                <span>Peminjaman Aktif &amp; Menunggu Persetujuan</span>
                <a href="katalog.php" class="btn btn-sm btn-studio fw-semibold">+ Pinjam Alat</a>
            </div>
            <div class="card-panel-body">
                <div class="table-responsive">
                    <table class="table table-studio table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Alat</th>
                            <th class="text-center">Jml</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($aktif)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">
                                    Anda tidak memiliki peminjaman aktif saat ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($aktif as $row): ?>
                                <tr>
                                    <td class="text-nowrap"><?= aman(formatTanggal($row['tanggal_transaksi'])); ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= aman($row['nama_alat']); ?></div>
                                        <small class="text-muted"><?= aman($row['kode_alat']); ?></small>
                                    </td>
                                    <td class="text-center fw-bold"><?= (int) $row['jumlah']; ?></td>
                                    <td><?= aman($row['keperluan']); ?></td>
                                    <td>
                                        <span class="badge <?= $row['status'] === 'Disetujui' ? 'bg-dark' : 'bg-warning text-dark'; ?>">
                                            <?= aman($row['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-panel">
            <div class="card-panel-header-brown">Profil Peminjam</div>
            <div class="card-panel-body text-center py-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold text-white fs-4"
                    style="width: 64px; height: 64px; background-color: var(--studio-brown);">
                    <?= aman(strtoupper(substr($_SESSION['nama'], 0, 1))); ?>
                </div>
                <h5 class="fw-bold mb-1" style="color: var(--studio-brown-deep);"><?= aman($_SESSION['nama']); ?></h5>
                <div class="small text-secondary mb-2">username: <?= aman($_SESSION['username'] ?? 'user'); ?></div>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Status: Peminjam Aktif</span>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
