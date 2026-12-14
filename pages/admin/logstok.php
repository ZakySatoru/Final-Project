<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Log Perubahan Stok';
$menu_admin = 'logstok';

// Tabel log_stok diisi otomatis oleh trigger trg_produk_au
$daftar_log = ambil_semua($conn, "SELECT * FROM log_stok ORDER BY id_log DESC LIMIT 100");

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <p class="catatan">Setiap kali stok produk berubah, trigger mencatatnya di sini secara otomatis (100 catatan terakhir).</p>

      <table>
        <tr>
          <th>Waktu</th>
          <th>Produk</th>
          <th>Stok Lama</th>
          <th>Stok Baru</th>
          <th>Selisih</th>
        </tr>
        <?php
        foreach ($daftar_log as $l) {
            $selisih = $l['stok_baru'] - $l['stok_lama'];
        ?>
          <tr>
            <td><?= e(date('d/m/Y H:i:s', strtotime($l['waktu']))) ?></td>
            <td><?= e($l['nama_produk']) ?></td>
            <td><?= (int)$l['stok_lama'] ?></td>
            <td><?= (int)$l['stok_baru'] ?></td>
            <td class="<?= $selisih > 0 ? 'naik' : 'turun' ?>"><?= $selisih > 0 ? '+' : '' ?><?= (int)$selisih ?></td>
          </tr>
        <?php } ?>
      </table>

      <?php if (count($daftar_log) === 0) { ?>
        <p class="catatan">Belum ada perubahan stok.</p>
      <?php } ?>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
