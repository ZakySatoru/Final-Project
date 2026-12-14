<?php
// Variabel yang diisi oleh halaman pemanggil:
//   $judul_halaman : judul di tab browser dan di bar atas
//   $menu_admin    : menu sidebar yang sedang aktif
//   $tombol_header : (opsional) HTML tombol di bar atas
$menu_admin = $menu_admin ?? '';

function kelas_menu($nama, $aktif)
{
    return $nama === $aktif ? ' class="aktif"' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul_halaman ?? 'Admin') ?> - Admin Dapur Rizalesh</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/admin/adminStyle.css">
</head>
<body>

  <!-- Menu hamburger tanpa JavaScript: checkbox tersembunyi + label -->
  <input type="checkbox" id="menu-admin" class="menu-toggle">

  <div class="topbar-admin">
    <label for="menu-admin" class="hamburger" aria-label="Buka atau tutup menu">
      <span></span>
      <span></span>
      <span></span>
    </label>
    <span class="brand-kecil">Dapur Rizalesh</span>
  </div>
  <label for="menu-admin" class="tirai" aria-hidden="true"></label>

  <aside class="sidebar">
    <h2>Dapur Rizalesh</h2>
    <p class="peran">Panel Admin</p>
    <ul>
      <li><a href="dashboard.php"<?= kelas_menu('dashboard', $menu_admin) ?>>Dashboard</a></li>
      <li><a href="pesanan.php"<?= kelas_menu('pesanan', $menu_admin) ?>>Pesanan</a></li>
      <li><a href="produk.php"<?= kelas_menu('produk', $menu_admin) ?>>Produk</a></li>
      <li><a href="kategori.php"<?= kelas_menu('kategori', $menu_admin) ?>>Kategori</a></li>
      <li><a href="stokmasuk.php"<?= kelas_menu('stokmasuk', $menu_admin) ?>>Stok Masuk</a></li>
      <li><a href="stokkeluar.php"<?= kelas_menu('stokkeluar', $menu_admin) ?>>Stok Keluar</a></li>
      <li><a href="logstok.php"<?= kelas_menu('logstok', $menu_admin) ?>>Log Stok</a></li>
      <li><a href="pengaturan.php"<?= kelas_menu('pengaturan', $menu_admin) ?>>Pengaturan</a></li>
      <li class="garis"></li>
      <li><a href="../../index.php">Lihat Website</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </aside>

  <div class="main-content">
    <header>
      <h1><?= e($judul_halaman ?? '') ?></h1>
      <div><?= $tombol_header ?? '' ?></div>
    </header>

    <?php tampil_pesan(); ?>
