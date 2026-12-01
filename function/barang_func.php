<?php
function getAllBarang($conn, $keyword = '', $kategoriId = 0) {
    $keyword = trim((string) $keyword);
    $kategoriId = (int) $kategoriId;

    $sql = "SELECT b.*, k.nama_kategori
            FROM barang b
            INNER JOIN kategori k ON k.id_kategori = b.kategori_id
            WHERE 1=1";
    $types = "";
    $params = [];

    if ($keyword !== "") {
        $sql .= " AND (b.kode_alat LIKE ? OR b.nama_alat LIKE ?)";
        $like = "%" . $keyword . "%";
        $types .= "ss";
        $params[] = $like;
        $params[] = $like;
    }

    if ($kategoriId > 0) {
        $sql .= " AND b.kategori_id = ?";
        $types .= "i";
        $params[] = $kategoriId;
    }

    $sql .= " ORDER BY b.id_barang DESC";

    $stmt = mysqli_prepare($conn, $sql);
    if ($types !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $rows;
}

function getBarangById($conn, $id) {
    $id = (int) $id;
    $stmt = mysqli_prepare($conn, "SELECT b.*, k.nama_kategori FROM barang b INNER JOIN kategori k ON k.id_kategori = b.kategori_id WHERE b.id_barang = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $data;
}

function getBarangStokMenipis($conn) {
    $sql = "SELECT b.*, k.nama_kategori
            FROM barang b
            INNER JOIN kategori k ON k.id_kategori = b.kategori_id
            WHERE b.stok_tersedia <= b.stok_minimum
            ORDER BY b.stok_tersedia ASC, b.nama_alat ASC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getRingkasanBarang($conn) {
    $sql = "SELECT COUNT(*) AS total_jenis, SUM(stok_tersedia) AS total_stok FROM barang";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);
    return [
        'total_jenis' => (int) ($data['total_jenis'] ?? 0),
        'total_stok'  => (int) ($data['total_stok'] ?? 0),
    ];
}

function validasiBarang($conn, $data, $excludeId = 0) {
    $kategoriId   = (int) ($data['kategori_id'] ?? 0);
    $kodeAlat     = trim((string) ($data['kode_alat'] ?? ''));
    $namaAlat     = trim((string) ($data['nama_alat'] ?? ''));
    $stokTersedia = $data['stok_tersedia'] ?? '';
    $stokMinimum  = $data['stok_minimum'] ?? '';
    $kondisi      = trim((string) ($data['kondisi'] ?? ''));

    if ($kodeAlat === '' || $namaAlat === '' || $kategoriId <= 0 || $stokTersedia === '' || $stokMinimum === '') {
        return "Semua field wajib diisi.";
    }
    if (mb_strlen($kodeAlat) > 20) {
        return "Kode alat maksimal 20 karakter.";
    }
    if (mb_strlen($namaAlat) > 100) {
        return "Nama alat maksimal 100 karakter.";
    }
    if (filter_var($stokTersedia, FILTER_VALIDATE_INT) === false || (int) $stokTersedia < 0) {
        return "Stok tersedia harus berupa angka bulat >= 0.";
    }
    if (filter_var($stokMinimum, FILTER_VALIDATE_INT) === false || (int) $stokMinimum < 0) {
        return "Stok minimum harus berupa angka bulat >= 0.";
    }
    if (!in_array($kondisi, ['Baik', 'Perlu Perawatan'], true)) {
        return "Pilihan kondisi alat tidak valid.";
    }

    $stmtKat = mysqli_prepare($conn, "SELECT id_kategori FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmtKat, "i", $kategoriId);
    mysqli_stmt_execute($stmtKat);
    $resKat = mysqli_stmt_get_result($stmtKat);
    $katExists = mysqli_fetch_assoc($resKat);
    mysqli_stmt_close($stmtKat);
    if (!$katExists) {
        return "Kategori yang dipilih tidak ditemukan.";
    }

    $excludeId = (int) $excludeId;
    $stmtKode = mysqli_prepare($conn, "SELECT id_barang FROM barang WHERE kode_alat = ? AND id_barang != ?");
    mysqli_stmt_bind_param($stmtKode, "si", $kodeAlat, $excludeId);
    mysqli_stmt_execute($stmtKode);
    $resKode = mysqli_stmt_get_result($stmtKode);
    $dupKode = mysqli_fetch_assoc($resKode);
    mysqli_stmt_close($stmtKode);
    if ($dupKode) {
        return "Kode alat '$kodeAlat' sudah digunakan. Gunakan kode unik lain.";
    }

    return null;
}

function tambahBarang($conn, $data) {
    $error = validasiBarang($conn, $data, 0);
    if ($error !== null) {
        return $error;
    }

    $kategoriId   = (int) $data['kategori_id'];
    $kodeAlat     = trim((string) $data['kode_alat']);
    $namaAlat     = trim((string) $data['nama_alat']);
    $stokTersedia = (int) $data['stok_tersedia'];
    $stokMinimum  = (int) $data['stok_minimum'];
    $kondisi      = trim((string) $data['kondisi']);

    $stmt = mysqli_prepare($conn, "INSERT INTO barang (kategori_id, kode_alat, nama_alat, stok_tersedia, stok_minimum, kondisi) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issiis", $kategoriId, $kodeAlat, $namaAlat, $stokTersedia, $stokMinimum, $kondisi);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? true : "Gagal menyimpan data peralatan.";
}

function ubahBarang($conn, $id, $data) {
    $id = (int) $id;
    if ($id <= 0) {
        return "ID peralatan tidak valid.";
    }

    $error = validasiBarang($conn, $data, $id);
    if ($error !== null) {
        return $error;
    }

    $kategoriId   = (int) $data['kategori_id'];
    $kodeAlat     = trim((string) $data['kode_alat']);
    $namaAlat     = trim((string) $data['nama_alat']);
    $stokTersedia = (int) $data['stok_tersedia'];
    $stokMinimum  = (int) $data['stok_minimum'];
    $kondisi      = trim((string) $data['kondisi']);

    $stmt = mysqli_prepare($conn, "UPDATE barang SET kategori_id = ?, kode_alat = ?, nama_alat = ?, stok_tersedia = ?, stok_minimum = ?, kondisi = ? WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmt, "issiisi", $kategoriId, $kodeAlat, $namaAlat, $stokTersedia, $stokMinimum, $kondisi, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? true : "Gagal mengubah data peralatan.";
}

function hapusBarang($conn, $id) {
    $id = (int) $id;
    if ($id <= 0) {
        return "ID peralatan tidak valid.";
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM barang WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected > 0 ? true : "Data peralatan tidak ditemukan.";
}
