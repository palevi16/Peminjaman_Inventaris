<?php

function getAllTransaksi($conn, $jenis = '', $status = '') {
    $jenis  = trim((string) $jenis);
    $status = trim((string) $status);

    $sql = "SELECT t.*, u.nama_lengkap, u.username, b.kode_alat, b.nama_alat
            FROM transaksi_barang t
            INNER JOIN users u ON u.id_user = t.user_id
            INNER JOIN barang b ON b.id_barang = t.barang_id
            WHERE 1=1";
    $types  = "";
    $params = [];

    if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
        $sql .= " AND t.jenis_transaksi = ?";
        $types .= "s";
        $params[] = $jenis;
    }

    if (in_array($status, ['Menunggu', 'Disetujui', 'Ditolak', 'Dikembalikan'], true)) {
        $sql .= " AND t.status = ?";
        $types .= "s";
        $params[] = $status;
    }

    $sql .= " ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC";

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

function getAntreanApproval($conn) {
    $sql = "SELECT t.*, u.nama_lengkap, u.username, b.kode_alat, b.nama_alat, b.stok_tersedia
            FROM transaksi_barang t
            INNER JOIN users u ON u.id_user = t.user_id
            INNER JOIN barang b ON b.id_barang = t.barang_id
            WHERE t.jenis_transaksi = 'Keluar' AND t.status = 'Menunggu'
            ORDER BY t.tanggal_transaksi ASC, t.id_transaksi ASC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function countAntreanApproval($conn) {
    $sql = "SELECT COUNT(*) AS total FROM transaksi_barang WHERE jenis_transaksi = 'Keluar' AND status = 'Menunggu'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return (int) ($row['total'] ?? 0);
}

function countPeminjamanAktif($conn) {
    $sql = "SELECT COUNT(*) AS total FROM transaksi_barang WHERE jenis_transaksi = 'Keluar' AND status IN ('Menunggu', 'Disetujui')";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return (int) ($row['total'] ?? 0);
}

function getTransaksiByUser($conn, $userId, $hanyaAktif = false) {
    $userId = (int) $userId;
    $sql = "SELECT t.*, b.kode_alat, b.nama_alat, k.nama_kategori
            FROM transaksi_barang t
            INNER JOIN barang b ON b.id_barang = t.barang_id
            INNER JOIN kategori k ON k.id_kategori = b.kategori_id
            WHERE t.user_id = ? AND t.jenis_transaksi = 'Keluar'";

    if ($hanyaAktif) {
        $sql .= " AND t.status IN ('Menunggu', 'Disetujui')";
    }

    $sql .= " ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $rows;
}

function getRingkasanUser($conn, $userId) {
    $userId = (int) $userId;
    $stmt = mysqli_prepare($conn, "SELECT status FROM transaksi_barang WHERE user_id = ? AND jenis_transaksi = 'Keluar'");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $ringkasan = [
        'total_pengajuan' => count($rows),
        'sedang_dipinjam' => 0,
        'sudah_kembali'   => 0,
    ];
    foreach ($rows as $row) {
        if ($row['status'] === 'Disetujui') {
            $ringkasan['sedang_dipinjam']++;
        } elseif ($row['status'] === 'Dikembalikan') {
            $ringkasan['sudah_kembali']++;
        }
    }
    return $ringkasan;
}

function ajukanPeminjaman($conn, $userId, $barangId, $jumlah, $tanggal, $keperluan) {
    $userId    = (int) $userId;
    $barangId  = (int) $barangId;
    $keperluan = trim((string) $keperluan);
    $tanggal   = trim((string) $tanggal);

    if ($barangId <= 0) {
        return "Peralatan belum dipilih.";
    }
    if (filter_var($jumlah, FILTER_VALIDATE_INT) === false || (int) $jumlah < 1) {
        return "Jumlah pinjam harus minimal 1 unit.";
    }
    $jumlah = (int) $jumlah;

    if (!isValidDateYmd($tanggal)) {
        return "Format tanggal pinjam tidak valid.";
    }
    if ($keperluan === '') {
        return "Keperluan kegiatan wajib diisi.";
    }
    if (mb_strlen($keperluan) > 200) {
        return "Keperluan kegiatan maksimal 200 karakter.";
    }

    $stmtBarang = mysqli_prepare($conn, "SELECT id_barang, nama_alat, stok_tersedia FROM barang WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmtBarang, "i", $barangId);
    mysqli_stmt_execute($stmtBarang);
    $resBarang = mysqli_stmt_get_result($stmtBarang);
    $barang = mysqli_fetch_assoc($resBarang);
    mysqli_stmt_close($stmtBarang);

    if (!$barang) {
        return "Data peralatan tidak ditemukan.";
    }
    if ((int) $barang['stok_tersedia'] <= 0) {
        return "Stok alat saat ini sedang habis.";
    }
    if ($jumlah > (int) $barang['stok_tersedia']) {
        return "Jumlah pinjam ($jumlah) melebihi stok tersedia ({$barang['stok_tersedia']}).";
    }

    $jenis  = 'Keluar';
    $status = 'Menunggu';
    $stmt = mysqli_prepare($conn, "INSERT INTO transaksi_barang (user_id, barang_id, jenis_transaksi, jumlah, keperluan, tanggal_transaksi, status)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iisisss", $userId, $barangId, $jenis, $jumlah, $keperluan, $tanggal, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? true : "Gagal mengirim pengajuan peminjaman.";
}

function setujuiPeminjaman($conn, $idTransaksi) {
    $idTransaksi = (int) $idTransaksi;
    if ($idTransaksi <= 0) {
        return "ID transaksi tidak valid.";
    }

    $stmt = mysqli_prepare($conn, "SELECT id_transaksi, barang_id, jenis_transaksi, jumlah, status FROM transaksi_barang WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "i", $idTransaksi);
    mysqli_stmt_execute($stmt);
    $trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$trx) {
        return "Transaksi tidak ditemukan.";
    }
    if ($trx['jenis_transaksi'] !== 'Keluar' || $trx['status'] !== 'Menunggu') {
        return "Hanya pengajuan berstatus Menunggu yang dapat disetujui.";
    }

    $stmtBrg = mysqli_prepare($conn, "SELECT stok_tersedia, nama_alat FROM barang WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmtBrg, "i", $trx['barang_id']);
    mysqli_stmt_execute($stmtBrg);
    $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtBrg));
    mysqli_stmt_close($stmtBrg);

    if (!$barang) {
        return "Data peralatan terkait tidak ditemukan.";
    }

    if ((int) $trx['jumlah'] > (int) $barang['stok_tersedia']) {
        return "Pengajuan ditolak: jumlah pinjam ({$trx['jumlah']}) melebihi stok tersedia {$barang['nama_alat']} ({$barang['stok_tersedia']}).";
    }

    $stmtUpdBrg = mysqli_prepare($conn, "UPDATE barang SET stok_tersedia = stok_tersedia - ? WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmtUpdBrg, "ii", $trx['jumlah'], $trx['barang_id']);
    $okBrg = mysqli_stmt_execute($stmtUpdBrg);
    mysqli_stmt_close($stmtUpdBrg);

    if (!$okBrg) {
        return "Gagal mengurangi stok peralatan.";
    }

    $stmtUpdTrx = mysqli_prepare($conn, "UPDATE transaksi_barang SET status = 'Disetujui' WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmtUpdTrx, "i", $idTransaksi);
    $okTrx = mysqli_stmt_execute($stmtUpdTrx);
    mysqli_stmt_close($stmtUpdTrx);

    return $okTrx ? true : "Gagal memperbarui status transaksi.";
}

function tolakPeminjaman($conn, $idTransaksi) {
    $idTransaksi = (int) $idTransaksi;
    if ($idTransaksi <= 0) {
        return "ID transaksi tidak valid.";
    }

    $stmt = mysqli_prepare($conn, "UPDATE transaksi_barang SET status = 'Ditolak' WHERE id_transaksi = ? AND jenis_transaksi = 'Keluar' AND status = 'Menunggu'");
    mysqli_stmt_bind_param($stmt, "i", $idTransaksi);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $affected > 0 ? true : "Pengajuan tidak ditemukan atau sudah diproses.";
}

function kembalikanPeminjaman($conn, $idTransaksi) {
    $idTransaksi = (int) $idTransaksi;
    if ($idTransaksi <= 0) {
        return "ID transaksi tidak valid.";
    }

    $stmt = mysqli_prepare($conn, "SELECT id_transaksi, barang_id, jenis_transaksi, jumlah, status FROM transaksi_barang WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "i", $idTransaksi);
    mysqli_stmt_execute($stmt);
    $trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$trx) {
        return "Transaksi tidak ditemukan.";
    }
    if ($trx['jenis_transaksi'] !== 'Keluar' || $trx['status'] !== 'Disetujui') {
        return "Hanya peminjaman berstatus Disetujui yang dapat ditandai dikembalikan.";
    }

    $stmtUpdBrg = mysqli_prepare($conn, "UPDATE barang SET stok_tersedia = stok_tersedia + ? WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmtUpdBrg, "ii", $trx['jumlah'], $trx['barang_id']);
    $okBrg = mysqli_stmt_execute($stmtUpdBrg);
    mysqli_stmt_close($stmtUpdBrg);

    if (!$okBrg) {
        return "Gagal menambah stok peralatan.";
    }

    $stmtUpdTrx = mysqli_prepare($conn, "UPDATE transaksi_barang SET status = 'Dikembalikan' WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmtUpdTrx, "i", $idTransaksi);
    $okTrx = mysqli_stmt_execute($stmtUpdTrx);
    mysqli_stmt_close($stmtUpdTrx);

    return $okTrx ? true : "Gagal memperbarui status pengembalian.";
}

function tambahBarangMasuk($conn, $userId, $barangId, $jumlah, $tanggal, $keperluan) {
    $userId    = (int) $userId;
    $barangId  = (int) $barangId;
    $tanggal   = trim((string) $tanggal);
    $keperluan = trim((string) $keperluan);

    if ($barangId <= 0) {
        return "Peralatan wajib dipilih.";
    }
    if (filter_var($jumlah, FILTER_VALIDATE_INT) === false || (int) $jumlah < 1) {
        return "Jumlah barang masuk harus minimal 1 unit.";
    }
    $jumlah = (int) $jumlah;

    if (!isValidDateYmd($tanggal)) {
        return "Format tanggal transaksi tidak valid.";
    }
    if ($keperluan === '') {
        return "Keterangan/keperluan barang masuk wajib diisi.";
    }
    if (mb_strlen($keperluan) > 200) {
        return "Keterangan maksimal 200 karakter.";
    }

    $stmtBrg = mysqli_prepare($conn, "SELECT id_barang FROM barang WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmtBrg, "i", $barangId);
    mysqli_stmt_execute($stmtBrg);
    $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtBrg));
    mysqli_stmt_close($stmtBrg);

    if (!$barang) {
        return "Peralatan tidak ditemukan.";
    }

    $jenis  = 'Masuk';
    $status = 'Disetujui';
    $stmtIns = mysqli_prepare($conn, "INSERT INTO transaksi_barang (user_id, barang_id, jenis_transaksi, jumlah, keperluan, tanggal_transaksi, status)
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmtIns, "iisisss", $userId, $barangId, $jenis, $jumlah, $keperluan, $tanggal, $status);
    $okIns = mysqli_stmt_execute($stmtIns);
    mysqli_stmt_close($stmtIns);

    if (!$okIns) {
        return "Gagal mencatat barang masuk.";
    }

    $stmtUpd = mysqli_prepare($conn, "UPDATE barang SET stok_tersedia = stok_tersedia + ? WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmtUpd, "ii", $jumlah, $barangId);
    $okUpd = mysqli_stmt_execute($stmtUpd);
    mysqli_stmt_close($stmtUpd);

    return $okUpd ? true : "Gagal memperbarui stok peralatan.";
}

function hapusTransaksi($conn, $idTransaksi) {
    $idTransaksi = (int) $idTransaksi;
    if ($idTransaksi <= 0) {
        return "ID transaksi tidak valid.";
    }

    $stmt = mysqli_prepare($conn, "SELECT id_transaksi, barang_id, jenis_transaksi, jumlah, status FROM transaksi_barang WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "i", $idTransaksi);
    mysqli_stmt_execute($stmt);
    $trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$trx) {
        return "Transaksi tidak ditemukan.";
    }

    $stmtBrg = mysqli_prepare($conn, "SELECT stok_tersedia FROM barang WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmtBrg, "i", $trx['barang_id']);
    mysqli_stmt_execute($stmtBrg);
    $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtBrg));
    mysqli_stmt_close($stmtBrg);

    if ($barang) {
        if ($trx['jenis_transaksi'] === 'Keluar' && $trx['status'] === 'Disetujui') {
            $stmtRb = mysqli_prepare($conn, "UPDATE barang SET stok_tersedia = stok_tersedia + ? WHERE id_barang = ?");
            mysqli_stmt_bind_param($stmtRb, "ii", $trx['jumlah'], $trx['barang_id']);
            mysqli_stmt_execute($stmtRb);
            mysqli_stmt_close($stmtRb);
        } elseif ($trx['jenis_transaksi'] === 'Masuk' && $trx['status'] === 'Disetujui') {
            if ((int) $barang['stok_tersedia'] < (int) $trx['jumlah']) {
                return "Transaksi masuk tidak dapat dihapus karena stok tersedia saat ini ({$barang['stok_tersedia']}) lebih kecil dari jumlah rollback ({$trx['jumlah']}).";
            }
            $stmtRb = mysqli_prepare($conn, "UPDATE barang SET stok_tersedia = stok_tersedia - ? WHERE id_barang = ?");
            mysqli_stmt_bind_param($stmtRb, "ii", $trx['jumlah'], $trx['barang_id']);
            mysqli_stmt_execute($stmtRb);
            mysqli_stmt_close($stmtRb);
        }
    }

    $stmtDel = mysqli_prepare($conn, "DELETE FROM transaksi_barang WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmtDel, "i", $idTransaksi);
    $okDel = mysqli_stmt_execute($stmtDel);
    mysqli_stmt_close($stmtDel);

    return $okDel ? true : "Gagal menghapus transaksi.";
}

function getLaporanRekap($conn, $tanggalAwal, $tanggalAkhir) {
    $stmt = mysqli_prepare($conn, "SELECT t.*, u.nama_lengkap, b.kode_alat, b.nama_alat
                                    FROM transaksi_barang t
                                    INNER JOIN users u ON u.id_user = t.user_id
                                    INNER JOIN barang b ON b.id_barang = t.barang_id
                                    WHERE t.tanggal_transaksi BETWEEN ? AND ?
                                        AND t.status IN ('Disetujui', 'Dikembalikan')
                                    ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC");
    mysqli_stmt_bind_param($stmt, "ss", $tanggalAwal, $tanggalAkhir);
    mysqli_stmt_execute($stmt);
    $rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $summary = [
        'total_masuk_unit'  => 0,
        'total_masuk_trx'   => 0,
        'total_keluar_unit' => 0,
        'total_keluar_trx'  => 0,
    ];

    foreach ($rows as $row) {
        if ($row['jenis_transaksi'] === 'Masuk') {
            $summary['total_masuk_unit'] += (int) $row['jumlah'];
            $summary['total_masuk_trx']++;
        } else {
            $summary['total_keluar_unit'] += (int) $row['jumlah'];
            $summary['total_keluar_trx']++;
        }
    }

    return [
        'rows'    => $rows,
        'summary' => $summary,
    ];
}