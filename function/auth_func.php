<?php
function simpanNotifikasi($jenis, $pesan) {
    $_SESSION['notifikasi'] = [
        'jenis' => $jenis,
        'pesan' => $pesan
    ];
}

function ambilNotifikasi() {
    if (!isset($_SESSION['notifikasi'])) {
        return null;
    }
    $notifikasi = $_SESSION['notifikasi'];
    unset($_SESSION['notifikasi']);
    return $notifikasi;
}

function aman($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatTanggal($dateStr) {
    if (empty($dateStr)) {
        return '-';
    }
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateStr, $m)) {
        return $m[3] . '-' . $m[2] . '-' . $m[1];
    }
    return $dateStr;
}

function isValidDateYmd($dateStr) {
    if (!is_string($dateStr) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateStr, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}
