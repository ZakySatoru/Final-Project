<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Tambah Produk';
$menu_admin = 'produk';

$daftar_kategori = ambil_semua($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
$galat = "";

// Nilai awal form 
$isi = ['nama_produk' => '', 'id_kategori' => 0, 'harga' => '', 'stok_awal' => 0, 'deskripsi' => '', 'status' => 'tampil'];

if (isset($_POST['submit'])) {
    $isi['nama_produk'] = trim($_POST['nama_produk']);
    $isi['id_kategori'] = (int)$_POST['id_kategori'];
    $isi['harga']       = (int)$_POST['harga'];
    $isi['stok_awal']   = (int)$_POST['stok_awal'];
    $isi['deskripsi']   = trim($_POST['deskripsi']);
    $isi['status']      = ($_POST['status'] ?? '') === 'sembunyi' ? 'sembunyi' : 'tampil';

    if ($isi['nama_produk'] === "") {
        $galat = "Nama produk wajib diisi";
    } elseif ($isi['harga'] < 0 || $isi['stok_awal'] < 0) {
        $galat = "Harga dan stok awal tidak boleh negatif";
    } else {
        $foto = upload_foto('foto', '../../uploads/');

        if (is_string($foto) && strpos($foto, 'ERROR:') === 0) {
            $galat = trim(substr($foto, 6));
        } else {
            $kategori = $isi['id_kategori'] > 0 ? $isi['id_kategori'] : null;

            // Kolom stok tidak diisi di sini (otomatis 0)
            eksekusi($conn,
                "INSERT INTO produk (id_kategori, nama_produk, deskripsi, harga, foto, status) VALUES (?, ?, ?, ?, ?, ?)",
                "ississ",
                [$kategori, $isi['nama_produk'], $isi['deskripsi'], $isi['harga'], $foto, $isi['status']]
            );
            $id_baru = mysqli_insert_id($conn);

            // Stok awal dimasukkan lewat tabel stok_masuk -> trigger yang menambah stok
            if ($isi['stok_awal'] > 0) {
                eksekusi($conn,
                    "INSERT INTO stok_masuk (id_produk, jumlah, tanggal, keterangan) VALUES (?, ?, CURDATE(), 'Stok awal')",
                    "ii",
                    [$id_baru, $isi['stok_awal']]
                );
            }

            set_pesan("Produk \"" . $isi['nama_produk'] . "\" berhasil ditambahkan");
            header("Location: produk.php");
            exit();
        }
    }
}

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <?php if ($galat !== "") { ?>
        <div class="pesan pesan-gagal"><?= e($galat) ?></div>
      <?php } ?>

      <form action="" method="POST" enctype="multipart/form-data" class="form-admin">
        <label for="nama_produk">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" value="<?= e($isi['nama_produk']) ?>" required>

        <label for="id_kategori">Kategori</label>
        <select id="id_kategori" name="id_kategori">
          <option value="0">- Tanpa kategori -</option>
          <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?= (int)$k['id_kategori'] ?>"<?= $isi['id_kategori'] == $k['id_kategori'] ? ' selected' : '' ?>>
              <?= e($k['nama_kategori']) ?>
            </option>
          <?php } ?>
        </select>

        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0" value="<?= e($isi['harga']) ?>" required>

        <label for="stok_awal">Stok Awal</label>
        <input type="number" id="stok_awal" name="stok_awal" min="0" value="<?= (int)$isi['stok_awal'] ?>">
        <p class="catatan">Dicatat sebagai stok masuk, lalu trigger menambahkannya ke stok produk.</p>

        <label for="status">Status Publikasi</label>
        <select id="status" name="status">
          <option value="tampil"<?= $isi['status'] === 'tampil' ? ' selected' : '' ?>>Tampil di website</option>
          <option value="sembunyi"<?= $isi['status'] === 'sembunyi' ? ' selected' : '' ?>>Sembunyikan (hanya terlihat admin)</option>
        </select>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi"><?= e($isi['deskripsi']) ?></textarea>

        <label for="foto">Foto Produk</label>
        <input type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/webp">
        <p class="catatan">JPG / PNG / WEBP, maksimal 2 MB.</p>
        <img id="pratinjau" class="thumb thumb-besar" alt="Pratinjau foto baru" hidden>

        <div class="aksi-form">
          <button type="submit" name="submit" class="tombol">Simpan</button>
          <a href="produk.php" class="tombol tombol-abu">Batal</a>
        </div>
      </form>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
