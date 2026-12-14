<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Tambah Kategori';
$menu_admin = 'kategori';
$galat = "";
$nama = "";

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama_kategori']);

    if ($nama === "") {
        $galat = "Nama kategori wajib diisi";
    } else {
        try {
            eksekusi($conn, "INSERT INTO kategori (nama_kategori) VALUES (?)", "s", [$nama]);
            set_pesan("Kategori \"" . $nama . "\" berhasil ditambahkan");
            header("Location: kategori.php");
            exit();
        } catch (mysqli_sql_exception $ex) {
            // 1062 = data kembar (nama kategori harus unik)
            $galat = $ex->getCode() == 1062 ? "Kategori tersebut sudah ada" : "Gagal menyimpan kategori";
        }
    }
}

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <?php if ($galat !== "") { ?>
        <div class="pesan pesan-gagal"><?= e($galat) ?></div>
      <?php } ?>

      <form action="" method="POST" class="form-admin">
        <label for="nama_kategori">Nama Kategori</label>
        <input type="text" id="nama_kategori" name="nama_kategori" value="<?= e($nama) ?>" required>

        <div class="aksi-form">
          <button type="submit" name="submit" class="tombol">Simpan</button>
          <a href="kategori.php" class="tombol tombol-abu">Batal</a>
        </div>
      </form>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
