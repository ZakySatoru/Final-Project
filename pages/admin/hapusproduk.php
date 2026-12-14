<?php
include '../../includes/admin/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = ambil_satu($conn, "SELECT * FROM produk WHERE id_produk = ?", "i", [$id]);

if (!$data) {
    set_pesan("Produk tidak ditemukan", "gagal");
    header("Location: produk.php");
    exit();
}

if (isset($_POST['hapus'])) {
    eksekusi($conn, "DELETE FROM produk WHERE id_produk = ?", "i", [$id]);
    hapus_foto($data['foto'], '../../uploads/');
    set_pesan("Produk \"" . $data['nama_produk'] . "\" berhasil dihapus");
    header("Location: produk.php");
    exit();
}

$judul_halaman = 'Hapus Produk';
$menu_admin = 'produk';
include '../../includes/admin/header.php';
?>

    <div class="panel form-admin">
      <h2>Yakin ingin menghapus produk ini?</h2>
      <p><strong><?= e($data['nama_produk']) ?></strong> (stok: <?= (int)$data['stok'] ?>)</p>
      <p class="catatan">Riwayat stok masuk dan stok keluar produk ini ikut terhapus. Tindakan ini tidak bisa dibatalkan.</p>

      <form action="" method="POST">
        <div class="aksi-form">
          <button type="submit" name="hapus" class="tombol tombol-bahaya">Ya, hapus</button>
          <a href="produk.php" class="tombol tombol-abu">Batal</a>
        </div>
      </form>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
