<?php

// Pengaturan koneksi database (sesuaikan dengan XAMPP)
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "dapur_rizalesh";

// Supaya error MySQL (termasuk pesan dari trigger) bisa ditangkap dengan try-catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// membuat koneksi
try {
    $conn = mysqli_connect($servername, $username, $password, $database);
    mysqli_set_charset($conn, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi Gagal: " . $e->getMessage() .
        "<br>Pastikan MySQL di XAMPP sudah berjalan.");
}

// session dipakai untuk keranjang belanja visitor dan login admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// fungsi-fungsi bantu dipakai di semua halaman
require_once __DIR__ . '/fungsi.php';

?>
