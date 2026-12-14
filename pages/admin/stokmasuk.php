<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Stok Masuk';
$menu_admin = 'stokmasuk';

$daftar_produk = ambil_semua($conn, "SELECT id_produk, nama_produk, stok FROM produk ORDER BY nama_produk");
$galat = "";

// Produk yang dipilih awal (dari link "tambah stok"), tanggal awal = hari ini
$id_pilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$tanggal  = date('Y-m-d');
$jumlah   = "";
$ket      = "";

if (isset($_POST['submit'])) {
    $id_pilih = (int)$_POST['id_produk'];
    $jumlah   = (int)$_POST['jumlah'];
    $tanggal  = $_POST['tanggal'];
    $ket      = trim($_POST['keterangan']);

    if ($id_pilih <= 0) {
        $galat = "Pilih produk terlebih dahulu";
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $galat = "Tanggal tidak valid";
    } else {
        try {
            // Cukup INSERT ke stok_masuk. Penambahan stok dikerjakan trigger trg_masuk_ai
            eksekusi($conn,
                "INSERT INTO stok_masuk (id_produk, jumlah, tanggal, keterangan) VALUES (?, ?, ?, ?)",
                "iiss",
                [$id_pilih, $jumlah, $tanggal, $ket]
            );
            set_pesan("Stok masuk berhasil dicatat, stok produk bertambah " . $jumlah);
            header("Location: stokmasuk.php");
            exit();
        } catch (mysqli_sql_exception $ex) {
            // 1644 = pesan yang dikirim trigger lewat SIGNAL
            $galat = $ex->getCode() == 1644 ? $ex->getMessage() : "Gagal menyimpan stok masuk";
        }
    }
}

$riwayat = ambil_semua($conn, "
    SELECT stok_masuk.*, produk.nama_produk
    FROM stok_masuk
    JOIN produk ON stok_masuk.id_produk = produk.id_produk
    ORDER BY stok_masuk.id_masuk DESC
    LIMIT 20
");

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <h2>Catat Stok Masuk</h2>

      <?php if ($galat !== "") { ?>
        <div class="pesan pesan-gagal"><?= e($galat) ?></div>
      <?php } ?>

      <form action="" method="POST" class="form-admin">
        <label for="pilih-produk">Produk</label>
        <select id="pilih-produk" name="id_produk" required>
          <option value="">- Pilih produk -</option>
          <?php foreach ($daftar_produk as $p) { ?>
            <option value="<?= (int)$p['id_produk'] ?>" data-stok="<?= (int)$p['stok'] ?>"<?= $id_pilih === (int)$p['id_produk'] ? ' selected' : '' ?>>
              <?= e($p['nama_produk']) ?> (stok: <?= (int)$p['stok'] ?>)
            </option>
          <?php } ?>
        </select>
        <p class="catatan" id="info-stok"></p>

        <label for="jumlah">Jumlah Masuk</label>
        <input type="number" id="jumlah" name="jumlah" min="1" value="<?= e($jumlah) ?>" required>

        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" required>

        <label for="keterangan">Keterangan</label>
        <input type="text" id="keterangan" name="keterangan" maxlength="150" value="<?= e($ket) ?>" placeholder="Contoh: hasil produksi pagi">

        <div class="aksi-form">
          <button type="submit" name="submit" class="tombol">Simpan</button>
        </div>
      </form>
    </div>

    <div class="panel">
      <h2>Riwayat Stok Masuk (20 terakhir)</h2>
      <table>
        <tr>
          <th>Tanggal</th>
          <th>Produk</th>
          <th>Jumlah</th>
          <th>Keterangan</th>
        </tr>
        <?php foreach ($riwayat as $r) { ?>
          <tr>
            <td><?= e(tanggal_indo($r['tanggal'])) ?></td>
            <td><?= e($r['nama_produk']) ?></td>
            <td class="naik">+<?= (int)$r['jumlah'] ?></td>
            <td><?= e($r['keterangan']) ?></td>
          </tr>
        <?php } ?>
      </table>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
