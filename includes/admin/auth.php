<?php
// memulai session, memastikan sudah login, lalu menyambungkan database.
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include __DIR__ . '/../../config/koneksi.php';
