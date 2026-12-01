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


$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;

$data = [
    'kategori_id'   => '',
    'kode_alat'     => '',
    'nama_alat'     => '',
    'stok_tersedia' => 0,
    'stok_minimum'  => 1,
    'kondisi'       => 'Baik',
];

if ($isEdit) {
    $existing = getBarangById($conn, $id);
    if (!$existing) {
        simpanNotifikasi('danger', 'Data peralatan tidak ditemukan.');
        header("Location: barang.php");
        exit;
    }
    $data = $existing;
}

$daftarKategori = getAllKategori($conn);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'kategori_id'   => (int) ($_POST['kategori_id'] ?? 0),
        'kode_alat'     => trim((string) ($_POST['kode_alat'] ?? '')),
        'nama_alat'     => trim((string) ($_POST['nama_alat'] ?? '')),
        'stok_tersedia' => $_POST['stok_tersedia'] ?? '',
        'stok_minimum'  => $_POST['stok_minimum'] ?? '',
        'kondisi'       => trim((string) ($_POST['kondisi'] ?? 'Baik')),
    ];

    $hasil = $isEdit ? ubahBarang($conn, $id, $data) : tambahBarang($conn, $data);
    if ($hasil === true) {
        simpanNotifikasi('success', $isEdit ? 'Data peralatan berhasil diperbarui.' : 'Peralatan baru berhasil ditambahkan.');
        header("Location: barang.php");
        exit;
    }
    $error = $hasil;
}

$pageTitle  = $isEdit ? 'Ubah Peralatan' : 'Tambah Peralatan';
$activeMenu = 'barang';
require_once '../includes/header.php';
?>

<p class="text-secondary mb-3">Kode alat wajib unik, field tidak boleh kosong, stok &ge; 0.</p>

<div class="card-panel" style="max-width: 780px;">
    <div class="card-panel-header"><?= $isEdit ? 'Ubah Data Peralatan' : 'Tambah Data Peralatan'; ?></div>
    <div class="card-panel-body">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 small">
            <?= aman($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="row g-3">
            <div class="col-md-4">
                <label for="kode_alat" class="form-label fw-semibold">Kode Alat <span class="text-danger">*</span></label>
                <input type="text" id="kode_alat" name="kode_alat" class="form-control" maxlength="20"
                    value="<?= aman($data['kode_alat']); ?>" placeholder="STD-CAM-01">
            </div>

            <div class="col-md-4">
                <label for="nama_alat" class="form-label fw-semibold">Nama Peralatan <span class="text-danger">*</span></label>
                <input type="text" id="nama_alat" name="nama_alat" class="form-control" maxlength="100"
                    value="<?= aman($data['nama_alat']); ?>" placeholder="Sony A6400 Body">
            </div>

            <div class="col-md-4">
                <label for="kategori_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select id="kategori_id" name="kategori_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($daftarKategori as $kat): ?>
                        <option value="<?= (int) $kat['id_kategori']; ?>"
                            <?= (int) $data['kategori_id'] === (int) $kat['id_kategori'] ? 'selected' : ''; ?>>
                            <?= aman($kat['nama_kategori']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="stok_tersedia" class="form-label fw-semibold">Stok Tersedia <span class="text-danger">*</span></label>
                <input type="number" id="stok_tersedia" name="stok_tersedia" class="form-control" min="0"
                    value="<?= aman($data['stok_tersedia']); ?>">
            </div>

            <div class="col-md-4">
                <label for="stok_minimum" class="form-label fw-semibold">Stok Minimum <span class="text-danger">*</span></label>
                <input type="number" id="stok_minimum" name="stok_minimum" class="form-control" min="0"
                    value="<?= aman($data['stok_minimum']); ?>">
            </div>

            <div class="col-md-4">
                <label for="kondisi" class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                <select id="kondisi" name="kondisi" class="form-select">
                    <option value="Baik" <?= $data['kondisi'] === 'Baik' ? 'selected' : ''; ?>>Baik</option>
                    <option value="Perlu Perawatan" <?= $data['kondisi'] === 'Perlu Perawatan' ? 'selected' : ''; ?>>Perlu Perawatan</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-studio px-4 fw-semibold">Simpan Data</button>
            <a href="barang.php" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
