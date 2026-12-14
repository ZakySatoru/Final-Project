<?php
include '../../includes/admin/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = ambil_satu($conn, "SELECT * FROM kategori WHERE id_kategori = ?", "i", [$id]);

if (!$data) {
    set_pesan("Kategori tidak ditemukan", "gagal");
    header("Location: kategori.php");
    exit();
}

if (isset($_POST['hapus'])) {
    eksekusi($conn, "DELETE FROM kategori WHERE id_kategori = ?", "i", [$id]);
    set_pesan("Kategori \"" . $data['nama_kategori'] . "\" berhasil dihapus");
    header("Location: kategori.php");
    exit();
}

$judul_halaman = 'Hapus Kategori';
$menu_admin = 'kategori';
include '../../includes/admin/header.php';
?>

    <div class="panel form-admin">
      <h2>Yakin ingin menghapus kategori ini?</h2>
      <p><strong><?= e($data['nama_kategori']) ?></strong></p>
      <p class="catatan">Produk di kategori ini tidak ikut terhapus, hanya kategorinya yang menjadi kosong.</p>

      <form action="" method="POST">
        <div class="aksi-form">
          <button type="submit" name="hapus" class="tombol tombol-bahaya">Ya, hapus</button>
          <a href="kategori.php" class="tombol tombol-abu">Batal</a>
        </div>
      </form>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
