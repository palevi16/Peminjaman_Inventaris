<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/barang_func.php';
require_once '../function/transaksi_func.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'], $_POST['id_transaksi'])) {
    $idTrx = (int) $_POST['id_transaksi'];
    if ($_POST['aksi'] === 'setujui') {
        $hasil = setujuiPeminjaman($conn, $idTrx);
        simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Pengajuan peminjaman berhasil disetujui dan stok telah dikurangi.' : $hasil);
    } elseif ($_POST['aksi'] === 'tolak') {
        $hasil = tolakPeminjaman($conn, $idTrx);
        simpanNotifikasi($hasil === true ? 'success' : 'danger', $hasil === true ? 'Pengajuan peminjaman berhasil ditolak.' : $hasil);
    }
    header("Location: index.php");
    exit;
}

$ringkasanBarang = getRingkasanBarang($conn);
$peminjamanAktif = countPeminjamanAktif($conn);
$antrean         = getAntreanApproval($conn);
$stokMenipis     = getBarangStokMenipis($conn);

$pageTitle  = 'Ringkasan Inventaris';
$activeMenu = 'beranda';
require_once '../includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-box">
            <div class="stat-label">Total Alat</div>
            <div class="stat-value"><?= (int) $ringkasanBarang['total_jenis']; ?></div>
            <div class="stat-sub">unit peralatan terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-box">
            <div class="stat-label">Stok Tersedia</div>
            <div class="stat-value"><?= (int) $ringkasanBarang['total_stok']; ?></div>
            <div class="stat-sub">unit siap dipinjam</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-box stat-top-brown">
            <div class="stat-label">Peminjaman Aktif</div>
            <div class="stat-value"><?= $peminjamanAktif; ?></div>
            <div class="stat-sub">menunggu / disetujui</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-box stat-top-deep">
            <div class="stat-label">Peringatan Stok</div>
            <div class="stat-value"><?= count($stokMenipis); ?></div>
            <div class="stat-sub">stok &le; minimum</div>
        </div>
    </div>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <div class="card-panel">
            <div class="card-panel-header">
                Antrean Persetujuan Peminjaman
            </div>
            <div class="card-panel-body">
                <div class="table-responsive">
                    <table class="table table-studio table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Nama Alat</th>
                                <th class="text-center">Jml</th>
                                <th>Keperluan</th>
                                <th>Tanggal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($antrean)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        Tidak ada pengajuan peminjaman yang menunggu persetujuan.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($antrean as $row): ?>
                                    <tr>
                                        <td class="fw-medium"><?= aman($row['nama_lengkap']); ?></td>
                                        <td>
                                            <div class="fw-semibold"><?= aman($row['nama_alat']); ?></div>
                                            <small class="text-muted"><?= aman($row['kode_alat']); ?> &bull; Stok: <?= (int) $row['stok_tersedia']; ?></small>
                                        </td>
                                        <td class="text-center fw-bold"><?= (int) $row['jumlah']; ?></td>
                                        <td><?= aman($row['keperluan']); ?></td>
                                        <td class="text-nowrap"><?= aman(formatTanggal($row['tanggal_transaksi'])); ?></td>
                                        <td class="text-center text-nowrap">
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="id_transaksi" value="<?= (int) $row['id_transaksi']; ?>">
                                                <button type="submit" name="aksi" value="setujui" class="btn-aksi-setujui"
                                                        onclick="return confirm('Setujui peminjaman alat ini? Stok akan otomatis berkurang.');">
                                                    &#10003; Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="id_transaksi" value="<?= (int) $row['id_transaksi']; ?>">
                                                <button type="submit" name="aksi" value="tolak" class="btn-aksi-tolak"
                                                        onclick="return confirm('Tolak pengajuan peminjaman ini?');">
                                                    &#10005; Tolak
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
    </div>

    <div class="col-lg-4">
        <div class="card-panel">
            <div class="card-panel-header-brown">
                &#9888; Peringatan Stok Menipis
            </div>
            <div class="card-panel-body">
                <p class="small text-secondary mb-3">Peralatan stok &le; batas minimum</p>

                <?php if (empty($stokMenipis)): ?>
                    <div class="alert alert-success py-2 small mb-0">
                        Seluruh peralatan dalam kondisi stok aman.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <?php foreach ($stokMenipis as $item): ?>
                            <div class="low-stock-item">
                                <div>
                                    <div class="fw-semibold" style="color: #3D2514; font-size: 0.9rem;"><?= aman($item['nama_alat']); ?></div>
                                    <small class="text-muted"><?= aman($item['kode_alat']); ?></small>
                                </div>
                                <span class="low-stock-ratio"><?= (int) $item['stok_tersedia']; ?>/<?= (int) $item['stok_minimum']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="form_masuk.php" class="btn btn-outline-studio btn-sm w-100 fw-semibold">
                        Tambah Barang Masuk &rarr;
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
