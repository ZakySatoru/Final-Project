<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Stok Keluar';
$menu_admin = 'stokkeluar';

$daftar_produk = ambil_semua($conn, "SELECT id_produk, nama_produk, stok FROM produk ORDER BY nama_produk");
$galat = "";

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
            // Cukup INSERT ke stok_keluar.
            // trg_keluar_bi menolak kalau stok kurang, trg_keluar_ai mengurangi stok.
            eksekusi($conn,
                "INSERT INTO stok_keluar (id_produk, jumlah, tanggal, keterangan) VALUES (?, ?, ?, ?)",
                "iiss",
                [$id_pilih, $jumlah, $tanggal, $ket]
            );
            set_pesan("Stok keluar berhasil dicatat, stok produk berkurang " . $jumlah);
            header("Location: stokkeluar.php");
            exit();
        } catch (mysqli_sql_exception $ex) {
            // 1644 = pesan yang dikirim trigger lewat SIGNAL (mis. "Stok tidak cukup")
            $galat = $ex->getCode() == 1644 ? $ex->getMessage() : "Gagal menyimpan stok keluar";
        }
    }
}

$riwayat = ambil_semua($conn, "
    SELECT stok_keluar.*, produk.nama_produk
    FROM stok_keluar
    JOIN produk ON stok_keluar.id_produk = produk.id_produk
    ORDER BY stok_keluar.id_keluar DESC
    LIMIT 20
");

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <h2>Catat Stok Keluar</h2>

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

        <label for="jumlah">Jumlah Keluar</label>
        <input type="number" id="jumlah" name="jumlah" min="1" data-batasi-stok value="<?= e($jumlah) ?>" required>

        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" required>

        <label for="keterangan">Keterangan</label>
        <input type="text" id="keterangan" name="keterangan" maxlength="150" value="<?= e($ket) ?>" placeholder="Contoh: terjual, dibagikan, rusak">

        <div class="aksi-form">
          <button type="submit" name="submit" class="tombol">Simpan</button>
        </div>
      </form>
    </div>

    <div class="panel">
      <h2>Riwayat Stok Keluar (20 terakhir)</h2>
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
            <td class="turun">-<?= (int)$r['jumlah'] ?></td>
            <td><?= e($r['keterangan']) ?></td>
          </tr>
        <?php } ?>
      </table>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
