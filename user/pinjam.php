<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/barang_func.php';
require_once '../function/transaksi_func.php';


$barangId = (int) ($_GET['id'] ?? $_POST['barang_id'] ?? 0);
$barang   = getBarangById($conn, $barangId);

if (!$barang) {
    simpanNotifikasi('danger', 'Peralatan yang dipilih tidak ditemukan.');
    header("Location: katalog.php");
    exit;
}

if ((int) $barang['stok_tersedia'] <= 0) {
    simpanNotifikasi('danger', 'Stok peralatan sedang habis.');
    header("Location: katalog.php");
    exit;
}

$form = [
    'jumlah'            => 1,
    'tanggal_transaksi' => date('Y-m-d'),
    'keperluan'         => '',
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['jumlah']            = $_POST['jumlah'] ?? '';
    $form['tanggal_transaksi'] = trim((string) ($_POST['tanggal_transaksi'] ?? ''));
    $form['keperluan']         = trim((string) ($_POST['keperluan'] ?? ''));

    $hasil = ajukanPeminjaman(
        $conn,
        $_SESSION['user_id'],
        $barangId,
        $form['jumlah'],
        $form['tanggal_transaksi'],
        $form['keperluan']
    );

    if ($hasil === true) {
        simpanNotifikasi('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan koordinator.');
        header("Location: riwayat.php");
        exit;
    }
    $error = $hasil;
}

$pageTitle  = 'Form Pengajuan Peminjaman';
$activeMenu = 'katalog';
require_once '../includes/header.php';
?>

<p class="text-secondary mb-3">Jumlah pinjam harus &ge; 1 dan tidak boleh melebihi stok tersedia.</p>

<div class="card-panel" style="max-width: 760px;">
    <div class="card-panel-header">Form Pengajuan Peminjaman Alat</div>
    <div class="card-panel-body">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 small">
            <?= aman($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="barang_id" value="<?= (int) $barang['id_barang']; ?>">

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Alat Dipilih (Readonly)</label>
                <input type="text" class="form-control bg-light" readonly
                    value="<?= aman($barang['kode_alat'] . ' - ' . $barang['nama_alat'] . ' (Stok: ' . (int) $barang['stok_tersedia'] . ')'); ?>">
            </div>
            <div class="col-md-3">
                <label for="jumlah" class="form-label fw-semibold">Jumlah Pinjam <span class="text-danger">*</span></label>
                <input type="number" id="jumlah" name="jumlah" class="form-control" min="1"
                    value="<?= aman($form['jumlah']); ?>">
            </div>
            <div class="col-md-3">
                <label for="tanggal_transaksi" class="form-label fw-semibold">Tanggal Pinjam <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control"
                    value="<?= aman($form['tanggal_transaksi']); ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="keperluan" class="form-label fw-semibold">Keperluan Kegiatan (Wajib diisi) <span class="text-danger">*</span></label>
            <input type="text" id="keperluan" name="keperluan" class="form-control" maxlength="200"
                value="<?= aman($form['keperluan']); ?>" placeholder="Contoh: Dokumentasi Seminar Nasional Kampus">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio px-4 fw-semibold">Kirim Pengajuan</button>
            <a href="katalog.php" class="btn btn-outline-secondary px-4">Kembali</a>
        </div>
    </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
