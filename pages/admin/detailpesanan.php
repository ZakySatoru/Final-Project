<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Detail Pesanan';
$menu_admin = 'pesanan';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pesanan = ambil_satu($conn, "SELECT * FROM pesanan WHERE id_pesanan = ?", "i", [$id]);

if (!$pesanan) {
    set_pesan("Pesanan tidak ditemukan", "gagal");
    header("Location: pesanan.php");
    exit();
}

// Status yang boleh dipilih dari status sekarang
// (aturan yang sama dijaga juga oleh trigger trg_pesanan_bu di database)
$pilihan_status = [
    'menunggu_bayar'      => ['menunggu_bayar', 'lunas', 'dibatalkan'],
    'menunggu_konfirmasi' => ['menunggu_konfirmasi', 'lunas', 'dibatalkan'],
    'lunas'               => ['lunas', 'selesai'],
    'selesai'             => ['selesai'],
    'dibatalkan'          => ['dibatalkan'],
];

$galat = "";

if (isset($_POST['simpan_status'])) {
    $status_baru = $_POST['status'] ?? '';

    if (!in_array($status_baru, $pilihan_status[$pesanan['status']])) {
        $galat = "Perubahan status tidak diizinkan";
    } elseif ($status_baru !== $pesanan['status']) {
        try {
            // Kalau menjadi "lunas", trigger trg_pesanan_au mengisi stok_keluar
            // sehingga stok produk berkurang otomatis.
            eksekusi($conn, "UPDATE pesanan SET status = ? WHERE id_pesanan = ?", "si", [$status_baru, $id]);

            if ($status_baru === 'lunas') {
                set_pesan("Pembayaran dikonfirmasi. Stok produk otomatis berkurang.");
            } else {
                set_pesan("Status pesanan diperbarui");
            }
            header("Location: detailpesanan.php?id=" . $id);
            exit();
        } catch (mysqli_sql_exception $ex) {
            // 1644 = pesan dari trigger (mis. "Stok tidak cukup")
            $galat = $ex->getCode() == 1644 ? $ex->getMessage() : "Status gagal diperbarui";
        }
    }
}

$detail = ambil_semua($conn, "SELECT * FROM detail_pesanan WHERE id_pesanan = ?", "i", [$id]);
[$label_status, $kelas_status] = label_status_pesanan($pesanan['status']);
$tombol_header = '<a href="pesanan.php" class="tombol tombol-abu">Kembali</a>';

include '../../includes/admin/header.php';
?>

    <?php if ($galat !== "") { ?>
      <div class="pesan pesan-gagal"><?= e($galat) ?></div>
    <?php } ?>

    <div class="dua-panel">
      <div class="panel">
        <h2><?= e($pesanan['kode_pesanan']) ?></h2>
        <p><span class="badge <?= $kelas_status ?>"><?= e($label_status) ?></span></p>

        <table class="tabel-info">
          <tr><th>Tanggal</th><td><?= e(tanggal_indo($pesanan['created_at'])) ?>, <?= e(date('H:i', strtotime($pesanan['created_at']))) ?></td></tr>
          <tr><th>Pembeli</th><td><?= e($pesanan['nama_pembeli']) ?></td></tr>
          <tr><th>WhatsApp</th><td><?= e($pesanan['no_wa']) ?></td></tr>
          <tr><th>Cara</th><td><?= $pesanan['metode'] === 'antar' ? 'Diantar' : 'Ambil sendiri' ?></td></tr>
          <?php if ($pesanan['metode'] === 'antar') { ?>
            <tr><th>Alamat</th><td><?= nl2br(e($pesanan['alamat'])) ?></td></tr>
          <?php } ?>
          <?php if ($pesanan['catatan']) { ?>
            <tr><th>Catatan</th><td><?= e($pesanan['catatan']) ?></td></tr>
          <?php } ?>
        </table>
      </div>

      <div class="panel form-admin">
        <h2>Pembayaran</h2>

        <?php if ($pesanan['bukti_bayar']) { ?>
          <a href="../../uploads/bukti/<?= e($pesanan['bukti_bayar']) ?>" target="_blank" rel="noopener">
            <img src="../../uploads/bukti/<?= e($pesanan['bukti_bayar']) ?>" alt="Bukti pembayaran" class="bukti">
          </a>
          <p class="catatan">Klik gambar untuk memperbesar. Cocokkan nominal dengan total di bawah.</p>
        <?php } else { ?>
          <p class="catatan">Belum ada bukti pembayaran yang diupload.</p>
        <?php } ?>

        <form action="" method="POST">
          <label for="status">Status pesanan</label>
          <select id="status" name="status">
            <?php foreach ($pilihan_status[$pesanan['status']] as $s) { [$lbl] = label_status_pesanan($s); ?>
              <option value="<?= $s ?>"<?= $s === $pesanan['status'] ? ' selected' : '' ?>><?= e($lbl) ?></option>
            <?php } ?>
          </select>
          <p class="catatan">Memilih "Lunas" otomatis mengurangi stok produk lewat trigger. Pesanan yang sudah lunas tidak bisa dibatalkan.</p>

          <?php if (count($pilihan_status[$pesanan['status']]) > 1) { ?>
            <div class="aksi-form">
              <button type="submit" name="simpan_status" class="tombol">Simpan Status</button>
            </div>
          <?php } ?>
        </form>
      </div>
    </div>

    <div class="panel">
      <h2>Isi Pesanan</h2>
      <table>
        <tr>
          <th>Produk</th>
          <th>Harga</th>
          <th>Jumlah</th>
          <th>Subtotal</th>
        </tr>
        <?php foreach ($detail as $d) { ?>
          <tr>
            <td><?= e($d['nama_produk']) ?></td>
            <td class="nowrap"><?= rupiah($d['harga']) ?></td>
            <td><?= (int)$d['jumlah'] ?></td>
            <td class="nowrap"><?= rupiah($d['subtotal']) ?></td>
          </tr>
        <?php } ?>
        <tr>
          <td colspan="3" class="kanan">Subtotal</td>
          <td class="nowrap"><?= rupiah($pesanan['subtotal']) ?></td>
        </tr>
        <?php if ($pesanan['ongkir'] > 0) { ?>
        <tr>
          <td colspan="3" class="kanan">Ongkir</td>
          <td class="nowrap"><?= rupiah($pesanan['ongkir']) ?></td>
        </tr>
        <?php } ?>
        <tr class="baris-total-admin">
          <td colspan="3" class="kanan">Total</td>
          <td class="nowrap"><?= rupiah($pesanan['total']) ?></td>
        </tr>
      </table>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
