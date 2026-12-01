<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/transaksi_func.php';


$defaultAwal  = date('Y-m-d', strtotime('-30 days'));
$defaultAkhir = date('Y-m-d');

$tanggalAwal  = trim((string) ($_GET['awal'] ?? $defaultAwal));
$tanggalAkhir = trim((string) ($_GET['akhir'] ?? $defaultAkhir));
$error = '';

if (!isValidDateYmd($tanggalAwal) || !isValidDateYmd($tanggalAkhir)) {
    $error = 'Format rentang tanggal tidak valid.';
    $tanggalAwal  = $defaultAwal;
    $tanggalAkhir = $defaultAkhir;
} elseif ($tanggalAwal > $tanggalAkhir) {
    $error = 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.';
}

$laporan = $error === '' ? getLaporanRekap($conn, $tanggalAwal, $tanggalAkhir) : [
    'rows'    => [],
    'summary' => ['total_masuk_unit' => 0, 'total_masuk_trx' => 0, 'total_keluar_unit' => 0, 'total_keluar_trx' => 0],
];

$pageTitle  = 'Laporan Rekapitulasi';
$activeMenu = 'laporan';
require_once '../includes/header.php';
?>

<div class="d-none d-print-block mb-3 pb-2 border-bottom">
    <h4 class="mb-1">STUDIO INV — Laporan Rekapitulasi Arus Barang</h4>
    <p class="mb-0 small text-secondary">Periode: <?= aman(formatTanggal($tanggalAwal)); ?> s/d <?= aman(formatTanggal($tanggalAkhir)); ?></p>
</div>

<div class="mb-3 no-print">
    <p class="text-secondary mb-0">Periode aktif: <strong><?= aman(formatTanggal($tanggalAwal)); ?></strong> s/d <strong><?= aman(formatTanggal($tanggalAkhir)); ?></strong></p>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger py-2 small no-print">
        <strong>Validasi PHP:</strong> <?= aman($error); ?>
    </div>
<?php endif; ?>

<div class="card-panel mb-4 no-print">
    <div class="card-panel-header">Filter Periode Laporan</div>
    <div class="card-panel-body">
        <form method="GET" action="" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="awal" class="form-label small fw-semibold mb-1">Tanggal Awal</label>
                <input type="date" id="awal" name="awal" class="form-control" value="<?= aman($tanggalAwal); ?>">
            </div>
            <div class="col-md-4">
                <label for="akhir" class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
                <input type="date" id="akhir" name="akhir" class="form-control" value="<?= aman($tanggalAkhir); ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-studio flex-grow-1 fw-semibold">Tampilkan</button>
                <button type="button" onclick="window.print();" class="btn btn-outline-studio fw-semibold">Cetak Laporan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-box">
            <div class="stat-label">Total Barang Masuk (Periode)</div>
            <div class="stat-value">
                <?= (int) $laporan['summary']['total_masuk_unit']; ?> Unit
                <span class="fs-6 fw-normal text-secondary" style="font-family: var(--font-body);">
                    (<?= (int) $laporan['summary']['total_masuk_trx']; ?> Transaksi)
                </span>
            </div>
            <div class="stat-sub">Pengadaan / penambahan stok disetujui</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-box stat-top-brown">
            <div class="stat-label">Total Barang Keluar / Dipinjam</div>
            <div class="stat-value">
                <?= (int) $laporan['summary']['total_keluar_unit']; ?> Unit
                <span class="fs-6 fw-normal text-secondary" style="font-family: var(--font-body);">
                    (<?= (int) $laporan['summary']['total_keluar_trx']; ?> Transaksi)
                </span>
            </div>
            <div class="stat-sub">Peminjaman disetujui &amp; dikembalikan</div>
        </div>
    </div>
</div>

<div class="card-panel">
    <div class="card-panel-header">Rekapitulasi Arus Barang</div>
    <div class="card-panel-body">
        <div class="table-responsive">
            <table class="table table-studio table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelaku</th>
                        <th>Nama Alat</th>
                        <th>Jenis</th>
                        <th class="text-center">Jumlah</th>
                        <th>Status</th>
                        <th>Keperluan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporan['rows'])): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Tidak ada transaksi disetujui atau dikembalikan pada rentang tanggal ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($laporan['rows'] as $row): ?>
                            <tr>
                                <td class="text-nowrap"><?= aman(formatTanggal($row['tanggal_transaksi'])); ?></td>
                                <td><?= aman($row['nama_lengkap']); ?></td>
                                <td>
                                    <div class="fw-semibold"><?= aman($row['nama_alat']); ?></div>
                                    <small class="text-muted font-monospace"><?= aman($row['kode_alat']); ?></small>
                                </td>
                                <td>
                                    <span class="badge <?= $row['jenis_transaksi'] === 'Masuk' ? 'bg-info-subtle text-info-emphasis border' : 'bg-light text-dark border'; ?>">
                                        <?= aman($row['jenis_transaksi']); ?>
                                    </span>
                                </td>
                                <td class="text-center fw-semibold"><?= (int) $row['jumlah']; ?> Unit</td>
                                <td>
                                    <span class="badge <?= $row['status'] === 'Dikembalikan' ? 'bg-success text-white' : 'bg-dark text-white'; ?>">
                                        <?= aman($row['status']); ?>
                                    </span>
                                </td>
                                <td><?= aman($row['keperluan']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
