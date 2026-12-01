<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/transaksi_func.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'], $_POST['id_transaksi'])) {
    $idTrx = (int) $_POST['id_transaksi'];
    $aksi  = $_POST['aksi'];

    if ($aksi === 'setujui') {
        $hasil = setujuiPeminjaman($conn, $idTrx);
        simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Peminjaman disetujui & stok dikurangi.' : $hasil);
    } elseif ($aksi === 'tolak') {
        $hasil = tolakPeminjaman($conn, $idTrx);
        simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Peminjaman berhasil ditolak.' : $hasil);
    } elseif ($aksi === 'kembalikan') {
        $hasil = kembalikanPeminjaman($conn, $idTrx);
        simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Alat ditandai dikembalikan & stok telah bertambah kembali.' : $hasil);
    } elseif ($aksi === 'hapus') {
        $hasil = hapusTransaksi($conn, $idTrx);
        simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Transaksi berhasil dihapus & stok disinkronkan (rollback).' : $hasil);
    }

    header("Location: transaksi.php");
    exit;
}

$filterJenis  = trim((string) ($_GET['jenis'] ?? ''));
$filterStatus = trim((string) ($_GET['status'] ?? ''));
$daftarTrx    = getAllTransaksi($conn, $filterJenis, $filterStatus);

$pageTitle  = 'Riwayat Transaksi Sirkulasi';
$activeMenu = 'transaksi';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-secondary mb-0">Kelola persetujuan, pengembalian barang, barang masuk, serta penghapusan dengan rollback stok.</p>
    <a href="form_masuk.php" class="btn btn-studio fw-semibold">+ Input Barang Masuk</a>
</div>

<div class="card-studio p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-4">
            <select name="jenis" class="form-select">
                <option value="">Filter Jenis: Semua</option>
                <option value="Masuk" <?= $filterJenis === 'Masuk' ? 'selected' : ''; ?>>Masuk (Restock)</option>
                <option value="Keluar" <?= $filterJenis === 'Keluar' ? 'selected' : ''; ?>>Keluar (Pinjam)</option>
            </select>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Filter Status: Semua</option>
                <?php foreach (['Menunggu', 'Disetujui', 'Ditolak', 'Dikembalikan'] as $st): ?>
                    <option value="<?= $st; ?>" <?= $filterStatus === $st ? 'selected' : ''; ?>><?= $st; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-studio flex-grow-1">Terapkan Filter</button>
            <?php if ($filterJenis !== '' || $filterStatus !== ''): ?>
                <a href="transaksi.php" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card-panel">
    <div class="card-panel-header">Riwayat Transaksi Sirkulasi</div>
    <div class="card-panel-body">
        <div class="table-responsive">
            <table class="table table-studio table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pelaku</th>
                    <th>Nama Alat</th>
                    <th>Jenis</th>
                    <th class="text-center">Jml</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarTrx)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Belum ada data transaksi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarTrx as $trx): ?>
                        <?php
                        $badgeMap = [
                            'Menunggu'     => 'bg-warning text-dark',
                            'Disetujui'    => 'bg-dark text-white',
                            'Ditolak'      => 'bg-danger text-white',
                            'Dikembalikan' => 'bg-success text-white',
                        ];
                        $badgeClass = $badgeMap[$trx['status']] ?? 'bg-secondary';
                        ?>
                        <tr>
                            <td class="text-nowrap"><?= aman(formatTanggal($trx['tanggal_transaksi'])); ?></td>
                            <td><?= aman($trx['nama_lengkap']); ?></td>
                            <td>
                                <div class="fw-semibold"><?= aman($trx['nama_alat']); ?></div>
                                <small class="text-muted"><?= aman($trx['kode_alat']); ?></small>
                            </td>
                            <td>
                                <span class="badge <?= $trx['jenis_transaksi'] === 'Masuk' ? 'bg-info-subtle text-info-emphasis border' : 'bg-light text-dark border'; ?>">
                                    <?= aman($trx['jenis_transaksi']); ?>
                                </span>
                            </td>
                            <td class="text-center fw-bold"><?= (int) $trx['jumlah']; ?></td>
                            <td><?= aman($trx['keperluan']); ?></td>
                            <td><span class="badge <?= $badgeClass; ?>"><?= aman($trx['status']); ?></span></td>
                            <td class="text-center text-nowrap">
                                <?php if ($trx['jenis_transaksi'] === 'Keluar' && $trx['status'] === 'Menunggu'): ?>
                                    <form method="POST" action="" class="d-inline">
                                        <input type="hidden" name="id_transaksi" value="<?= (int) $trx['id_transaksi']; ?>">
                                        <button type="submit" name="aksi" value="setujui" class="btn btn-sm btn-studio"
                                                onclick="return confirm('Setujui peminjaman ini?');">Setujui</button>
                                    </form>
                                    <form method="POST" action="" class="d-inline">
                                        <input type="hidden" name="id_transaksi" value="<?= (int) $trx['id_transaksi']; ?>">
                                        <button type="submit" name="aksi" value="tolak" class="btn btn-sm btn-outline-secondary"
                                                onclick="return confirm('Tolak pengajuan ini?');">Tolak</button>
                                    </form>
                                <?php elseif ($trx['jenis_transaksi'] === 'Keluar' && $trx['status'] === 'Disetujui'): ?>
                                    <form method="POST" action="" class="d-inline">
                                        <input type="hidden" name="id_transaksi" value="<?= (int) $trx['id_transaksi']; ?>">
                                        <button type="submit" name="aksi" value="kembalikan" class="btn btn-sm btn-outline-studio"
                                                onclick="return confirm('Tandai alat sudah dikembalikan? Stok akan bertambah.');">
                                            Dikembalikan
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form method="POST" action="" class="d-inline">
                                    <input type="hidden" name="id_transaksi" value="<?= (int) $trx['id_transaksi']; ?>">
                                    <button type="submit" name="aksi" value="hapus" class="btn btn-sm btn-dark"
                                            onclick="return confirm('Hapus transaksi ini? Jika berstatus Disetujui, stok akan di-rollback otomatis.');">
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
