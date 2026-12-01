<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../koneksi.php';
require_once '../function/auth_func.php';
require_once '../function/kategori_func.php';


$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$data = ['nama_kategori' => '', 'keterangan' => ''];

if ($isEdit) {
    $existing = getKategoriById($conn, $id);
    if (!$existing) {
        simpanNotifikasi('danger', 'Data kategori tidak ditemukan.');
        header("Location: kategori.php");
        exit;
    }
    $data = $existing;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama_kategori'] = trim((string) ($_POST['nama_kategori'] ?? ''));
    $data['keterangan']    = trim((string) ($_POST['keterangan'] ?? ''));

    $hasil = $isEdit
        ? ubahKategori($conn, $id, $data['nama_kategori'], $data['keterangan'])
        : tambahKategori($conn, $data['nama_kategori'], $data['keterangan']);

    if ($hasil === true) {
        simpanNotifikasi('success', $isEdit ? 'Data kategori berhasil diperbarui.' : 'Kategori baru berhasil ditambahkan.');
        header("Location: kategori.php");
        exit;
    }
    $error = $hasil;
}

$pageTitle  = $isEdit ? 'Ubah Kategori' : 'Tambah Kategori';
$activeMenu = 'kategori';
require_once '../includes/header.php';
?>

<p class="text-secondary mb-3">Lengkapi informasi kategori peralatan studio multimedia.</p>

<div class="card-panel" style="max-width: 680px;">
    <div class="card-panel-header"><?= $isEdit ? 'Ubah Kategori Alat' : 'Tambah Kategori Alat'; ?></div>
    <div class="card-panel-body">
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger py-2 small">
            <?= aman($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" maxlength="50"
                value="<?= aman($data['nama_kategori']); ?>" placeholder="Contoh: Kamera &amp; Lensa">
            <div class="form-text">Maksimal 50 karakter, wajib diisi.</div>
        </div>

        <div class="mb-4">
            <label for="keterangan" class="form-label fw-semibold">Keterangan <span class="text-muted fw-normal">(Opsional)</span></label>
            <textarea id="keterangan" name="keterangan" class="form-control" rows="3" maxlength="150"
                    placeholder="Deskripsi singkat cakupan kategori..."><?= aman($data['keterangan'] ?? ''); ?></textarea>
            <div class="form-text">Maksimal 150 karakter, boleh dikosongkan</div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio px-4 fw-semibold">Simpan Data</button>
            <a href="kategori.php" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
