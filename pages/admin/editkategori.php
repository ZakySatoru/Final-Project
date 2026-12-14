<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Edit Kategori';
$menu_admin = 'kategori';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = ambil_satu($conn, "SELECT * FROM kategori WHERE id_kategori = ?", "i", [$id]);

if (!$data) {
    set_pesan("Kategori tidak ditemukan", "gagal");
    header("Location: kategori.php");
    exit();
}

$galat = "";

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_kategori']);

    if ($nama === "") {
        $galat = "Nama kategori wajib diisi";
    } else {
        try {
            eksekusi($conn, "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?", "si", [$nama, $id]);
            set_pesan("Kategori berhasil diperbarui");
            header("Location: kategori.php");
            exit();
        } catch (mysqli_sql_exception $ex) {
            $galat = $ex->getCode() == 1062 ? "Kategori tersebut sudah ada" : "Gagal menyimpan kategori";
        }
    }
    $data['nama_kategori'] = $nama;
}

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <?php if ($galat !== "") { ?>
        <div class="pesan pesan-gagal"><?= e($galat) ?></div>
      <?php } ?>

      <form action="" method="POST" class="form-admin">
        <label for="nama_kategori">Nama Kategori</label>
        <input type="text" id="nama_kategori" name="nama_kategori" value="<?= e($data['nama_kategori']) ?>" required>

        <div class="aksi-form">
          <button type="submit" name="update" class="tombol">Simpan Perubahan</button>
          <a href="kategori.php" class="tombol tombol-abu">Batal</a>
        </div>
      </form>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
