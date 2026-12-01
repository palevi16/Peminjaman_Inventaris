<?php
date_default_timezone_set('Asia/Jakarta');

$host     = "localhost";
$username = "root";
$password = "";
$dbname   = "db_inventaris";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $username, $password, $dbname);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die("Gagal terhubung ke database.");
}

?>
