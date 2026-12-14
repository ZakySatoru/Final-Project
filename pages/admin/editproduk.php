<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Edit Produk';
$menu_admin = 'produk';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = ambil_satu($conn, "SELECT * FROM produk WHERE id_produk = ?", "i", [$id]);

if (!$data) {
    set_pesan("Produk tidak ditemukan", "gagal");
    header("Location: produk.php");
    exit();
}

$daftar_kategori = ambil_semua($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
$galat = "";

if (isset($_POST['update'])) {
    $nama      = trim($_POST['nama_produk']);
    $kategori  = (int)$_POST['id_kategori'];
    $harga     = (int)$_POST['harga'];
    $deskripsi = trim($_POST['deskripsi']);
    $status    = ($_POST['status'] ?? '') === 'sembunyi' ? 'sembunyi' : 'tampil';

    if ($nama === "") {
        $galat = "Nama produk wajib diisi";
    } elseif ($harga < 0) {
        $galat = "Harga tidak boleh negatif";
    } else {
        $foto_baru = upload_foto('foto', '../../uploads/');

        if (is_string($foto_baru) && strpos($foto_baru, 'ERROR:') === 0) {
            $galat = trim(substr($foto_baru, 6));
        } else {
            // Kalau tidak memilih foto baru, pakai foto lama
            if ($foto_baru === null) {
                $foto_baru = $data['foto'];
            } else {
                hapus_foto($data['foto'], '../../uploads/');
            }

            $id_kategori = $kategori > 0 ? $kategori : null;

            // Stok tidak ikut diubah di sini: hanya lewat Stok Masuk / Stok Keluar
            eksekusi($conn,
                "UPDATE produk SET id_kategori = ?, nama_produk = ?, deskripsi = ?, harga = ?, foto = ?, status = ? WHERE id_produk = ?",
                "ississi",
                [$id_kategori, $nama, $deskripsi, $harga, $foto_baru, $status, $id]
            );

            set_pesan("Produk \"" . $nama . "\" berhasil diperbarui");
            header("Location: produk.php");
            exit();
        }
    }

    // Kalau gagal, tampilkan kembali isian terakhir
    $data['nama_produk'] = $nama;
    $data['id_kategori'] = $kategori;
    $data['harga']       = $harga;
    $data['deskripsi']   = $deskripsi;
    $data['status']      = $status;
}

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <?php if ($galat !== "") { ?>
        <div class="pesan pesan-gagal"><?= e($galat) ?></div>
      <?php } ?>

      <form action="" method="POST" enctype="multipart/form-data" class="form-admin">
        <label for="nama_produk">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" value="<?= e($data['nama_produk']) ?>" required>

        <label for="id_kategori">Kategori</label>
        <select id="id_kategori" name="id_kategori">
          <option value="0">- Tanpa kategori -</option>
          <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?= (int)$k['id_kategori'] ?>"<?= $data['id_kategori'] == $k['id_kategori'] ? ' selected' : '' ?>>
              <?= e($k['nama_kategori']) ?>
            </option>
          <?php } ?>
        </select>

        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0" value="<?= (int)$data['harga'] ?>" required>

        <label>Stok Saat Ini</label>
        <p><strong><?= (int)$data['stok'] ?></strong></p>
        <p class="catatan">Stok diubah lewat menu <a href="stokmasuk.php?id=<?= $id ?>">Stok Masuk</a> atau <a href="stokkeluar.php?id=<?= $id ?>">Stok Keluar</a>.</p>

        <label for="status">Status Publikasi</label>
        <select id="status" name="status">
          <option value="tampil"<?= $data['status'] === 'tampil' ? ' selected' : '' ?>>Tampil di website</option>
          <option value="sembunyi"<?= $data['status'] === 'sembunyi' ? ' selected' : '' ?>>Sembunyikan (hanya terlihat admin)</option>
        </select>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi"><?= e($data['deskripsi']) ?></textarea>

        <label for="foto">Foto Produk</label>
        <?php if ($data['foto']) { ?>
          <img src="../../uploads/<?= e($data['foto']) ?>" alt="Foto saat ini" class="thumb">
          <p class="catatan">Foto saat ini. Pilih file baru hanya jika ingin menggantinya.</p>
        <?php } ?>
        <input type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/webp">
        <img id="pratinjau" class="thumb thumb-besar" alt="Pratinjau foto baru" hidden>

        <div class="aksi-form">
          <button type="submit" name="update" class="tombol">Simpan Perubahan</button>
          <a href="produk.php" class="tombol tombol-abu">Batal</a>
        </div>
      </form>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
