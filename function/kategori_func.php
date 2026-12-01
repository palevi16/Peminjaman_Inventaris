<?php

function getAllKategori($conn) {
    $sql = "SELECT k.*, COUNT(b.id_barang) AS jumlah_alat
            FROM kategori k
            LEFT JOIN barang b ON b.kategori_id = k.id_kategori
            GROUP BY k.id_kategori
            ORDER BY k.id_kategori DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getKategoriById($conn, $id) {
    $id = (int) $id;
    $stmt = mysqli_prepare($conn, "SELECT * FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $data;
}

function validasiKategori($nama, $keterangan) {
    $nama = trim((string) $nama);
    $keterangan = trim((string) $keterangan);

    if ($nama === "") {
        return "Nama kategori wajib diisi.";
    }
    if (mb_strlen($nama) > 50) {
        return "Nama kategori maksimal 50 karakter.";
    }
    if (mb_strlen($keterangan) > 150) {
        return "Keterangan maksimal 150 karakter.";
    }
    return null;
}

function tambahKategori($conn, $nama, $keterangan) {
    $error = validasiKategori($nama, $keterangan);
    if ($error !== null) {
        return $error;
    }

    $nama = trim((string) $nama);
    $ketTrim = trim((string) $keterangan);
    $ketParam = ($ketTrim === "") ? null : $ketTrim;

    $stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $nama, $ketParam);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $berhasil ? true : "Gagal menyimpan data kategori.";
}

function ubahKategori($conn, $id, $nama, $keterangan) {
    $id = (int) $id;
    if ($id <= 0) {
        return "ID kategori tidak valid.";
    }

    $error = validasiKategori($nama, $keterangan);
    if ($error !== null) {
        return $error;
    }

    $nama = trim((string) $nama);
    $ketTrim = trim((string) $keterangan);
    $ketParam = ($ketTrim === "") ? null : $ketTrim;

    $stmt = mysqli_prepare($conn, "UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $nama, $ketParam, $id);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $berhasil ? true : "Gagal mengubah data kategori.";
}

function hapusKategori($conn, $id) {
    $id = (int) $id;
    if ($id <= 0) {
        return "ID kategori tidak valid.";
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    try {
        mysqli_stmt_execute($stmt);
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        return $affected > 0 ? true : "Data kategori tidak ditemukan.";
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        return "Kategori tidak bisa dihapus karena masih digunakan oleh data barang.";
    }
}
