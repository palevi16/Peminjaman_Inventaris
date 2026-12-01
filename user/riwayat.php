<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/transaksi_func.php';


$riwayat = getTransaksiByUser($conn, $_SESSION['user_id'], false);

$pageTitle  = 'Riwayat Peminjaman Saya';
$activeMenu = 'riwayat';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-secondary mb-0">Daftar seluruh pengajuan peminjaman peralatan studio beserta status persetujuannya.</p>
    <a href="katalog.php" class="btn btn-studio fw-semibold">+ Ajukan Peminjaman Baru</a>
</div>

<div class="card-panel">
    <div class="card-panel-header">Riwayat Pengajuan &amp; Peminjaman Saya</div>
    <div class="card-panel-body">
        <div class="table-responsive">
            <table class="table table-studio table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th class="text-center">Jumlah</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($riwayat)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada riwayat pengajuan peminjaman.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($riwayat as $row): ?>
                        <?php
                        $badgeMap = [
                            'Menunggu'     => 'bg-warning text-dark',
                            'Disetujui'    => 'bg-dark text-white',
                            'Ditolak'      => 'bg-danger text-white',
                            'Dikembalikan' => 'bg-success text-white',
                        ];
                        $badgeClass = $badgeMap[$row['status']] ?? 'bg-secondary';
                        ?>
                        <tr>
                            <td class="text-nowrap"><?= aman(formatTanggal($row['tanggal_transaksi'])); ?></td>
                            <td class="font-monospace"><?= aman($row['kode_alat']); ?></td>
                            <td class="fw-semibold"><?= aman($row['nama_alat']); ?></td>
                            <td><?= aman($row['nama_kategori']); ?></td>
                            <td class="text-center fw-bold"><?= (int) $row['jumlah']; ?></td>
                            <td><?= aman($row['keperluan']); ?></td>
                            <td><span class="badge <?= $badgeClass; ?>"><?= aman($row['status']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
