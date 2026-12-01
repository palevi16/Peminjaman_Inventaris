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


$daftarBarang = getAllBarang($conn);
$form = [
    'barang_id'         => 0,
    'jumlah'            => 1,
    'tanggal_transaksi' => date('Y-m-d'),
    'keperluan'         => '',
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['barang_id']         = (int) ($_POST['barang_id'] ?? 0);
    $form['jumlah']            = $_POST['jumlah'] ?? '';
    $form['tanggal_transaksi'] = trim((string) ($_POST['tanggal_transaksi'] ?? ''));
    $form['keperluan']         = trim((string) ($_POST['keperluan'] ?? ''));

    $hasil = tambahBarangMasuk(
        $conn,
        $_SESSION['user_id'],
        $form['barang_id'],
        $form['jumlah'],
        $form['tanggal_transaksi'],
        $form['keperluan']
    );

    if ($hasil === true) {
        simpanNotifikasi('success', 'Barang masuk berhasil dicatat dan stok peralatan otomatis bertambah.');
        header("Location: transaksi.php");
        exit;
    }
    $error = $hasil;
}

$pageTitle  = 'Input Barang Masuk';
$activeMenu = 'masuk';
require_once '../includes/header.php';
?>

<p class="text-secondary mb-3">Penambahan unit peralatan baru atau restock pengadaan studio.</p>

<div class="card-panel" style="max-width: 700px;">
    <div class="card-panel-header">Form Input Barang Masuk</div>
    <div class="card-panel-body">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 small">
            <?= aman($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="barang_id" class="form-label fw-semibold">Pilih Peralatan <span class="text-danger">*</span></label>
            <select id="barang_id" name="barang_id" class="form-select">
                <option value="">-- Pilih Peralatan Studio --</option>
                <?php foreach ($daftarBarang as $brg): ?>
                    <option value="<?= (int) $brg['id_barang']; ?>" <?= (int) $form['barang_id'] === (int) $brg['id_barang'] ? 'selected' : ''; ?>>
                        <?= aman($brg['kode_alat']); ?> - <?= aman($brg['nama_alat']); ?> (Stok saat ini: <?= (int) $brg['stok_tersedia']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="jumlah" class="form-label fw-semibold">Jumlah Masuk <span class="text-danger">*</span></label>
                <input type="number" id="jumlah" name="jumlah" class="form-control" min="1"
                    value="<?= aman($form['jumlah']); ?>">
            </div>
            <div class="col-md-6">
                <label for="tanggal_transaksi" class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control"
                    value="<?= aman($form['tanggal_transaksi']); ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="keperluan" class="form-label fw-semibold">Keterangan / Sumber Pengadaan <span class="text-danger">*</span></label>
            <input type="text" id="keperluan" name="keperluan" class="form-control" maxlength="200"
                value="<?= aman($form['keperluan']); ?>" placeholder="Contoh: Pengadaan Rutin Studio Semester Ganjil">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio px-4 fw-semibold">Simpan Barang Masuk</button>
            <a href="transaksi.php" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
