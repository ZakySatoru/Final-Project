<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Pengaturan';
$menu_admin = 'pengaturan';

$galat = "";
$p = ambil_pengaturan($conn);

if (isset($_POST['simpan'])) {
    $baru = [
        'alamat_dapur'   => trim($_POST['alamat_dapur'] ?? ''),
        'no_wa_dapur'    => preg_replace('/[^0-9+]/', '', $_POST['no_wa_dapur'] ?? ''),
        'nama_qris'      => trim($_POST['nama_qris'] ?? ''),
    ];

    if ($baru['nama_qris'] === '') {
        $galat = "Nama penerima QRIS wajib diisi";
    } else {
        // Ganti gambar QRIS 
        $qris = upload_foto('qris', '../../uploads/', 'qris_');
        if (is_string($qris) && strpos($qris, 'ERROR:') === 0) {
            $galat = trim(substr($qris, 6));
        } else {
            if ($qris !== null) {
                $baru['file_qris'] = 'uploads/' . $qris;
            }
            foreach ($baru as $kunci => $nilai) {
                simpan_pengaturan($conn, $kunci, $nilai);
            }
            set_pesan("Pengaturan disimpan");
            header("Location: pengaturan.php");
            exit();
        }
    }
    $p = array_merge($p, $baru);
}

$file_qris = $p['file_qris'] !== '' ? $p['file_qris'] : 'assets/img/qris.jpg';

include '../../includes/admin/header.php';
?>

    <?php if ($galat !== "") { ?>
      <div class="pesan pesan-gagal"><?= e($galat) ?></div>
    <?php } ?>

    <form action="" method="POST" enctype="multipart/form-data">
      <div class="dua-panel">
        <div class="panel form-admin">
          <h2>Pembayaran QRIS</h2>

          <label for="nama_qris">Nama penerima</label>
          <input type="text" id="nama_qris" name="nama_qris" value="<?= e($p['nama_qris']) ?>" required>

          <label for="qris">Ganti gambar QRIS (boleh kosong)</label>
          <input type="file" id="qris" name="qris" accept="image/png, image/jpeg, image/webp">
          <p class="catatan">Pakai gambar QRIS asli dari penyedia pembayaran. JPG / PNG / WEBP, maksimal 2 MB.</p>
          <img src="../../<?= e($file_qris) ?>" alt="QRIS saat ini" class="qris-admin">
        </div>

        <div class="panel form-admin">
          <h2>Info dapur</h2>

          <label for="alamat_dapur">Alamat dapur (untuk ambil sendiri)</label>
          <textarea id="alamat_dapur" name="alamat_dapur"><?= e($p['alamat_dapur']) ?></textarea>

          <label for="no_wa_dapur">WhatsApp dapur (boleh kosong)</label>
          <input type="text" id="no_wa_dapur" name="no_wa_dapur" value="<?= e($p['no_wa_dapur']) ?>" placeholder="08xxxxxxxxxx">
        </div>
      </div>

      <div class="aksi-form">
        <button type="submit" name="simpan" class="tombol">Simpan Pengaturan</button>
      </div>
    </form>

<?php include '../../includes/admin/footer.php'; ?>
