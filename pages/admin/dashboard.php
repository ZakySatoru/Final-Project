<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Dashboard';
$menu_admin = 'dashboard';

// Angka ringkasan
$total_produk   = ambil_satu($conn, "SELECT COUNT(*) AS n FROM produk")['n'];
$total_kategori = ambil_satu($conn, "SELECT COUNT(*) AS n FROM kategori")['n'];
$total_stok     = ambil_satu($conn, "SELECT COALESCE(SUM(stok), 0) AS n FROM produk")['n'];
$perlu_restok   = ambil_semua($conn, "SELECT * FROM produk WHERE stok <= ? ORDER BY stok ASC, nama_produk", "i", [BATAS_STOK_MENIPIS]);

// Ringkasan pesanan
$pesanan_cek  = ambil_satu($conn, "SELECT COUNT(*) AS n FROM pesanan WHERE status = 'menunggu_konfirmasi'")['n'];
$pendapatan   = ambil_satu($conn, "SELECT COALESCE(SUM(total), 0) AS n FROM pesanan WHERE status IN ('lunas', 'selesai')")['n'];
$pesanan_baru = ambil_semua($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC LIMIT 5");

// 5 perubahan stok terakhir (dicatat otomatis oleh trigger)
$log_terakhir = ambil_semua($conn, "SELECT * FROM log_stok ORDER BY id_log DESC LIMIT 5");

include '../../includes/admin/header.php';
?>

    <p>Selamat datang, <strong><?= e($_SESSION['nama_lengkap']) ?></strong>!</p>

    <section class="cards">
      <div class="card">
        <h3>Total Produk</h3>
        <p><?= (int)$total_produk ?></p>
      </div>
      <div class="card">
        <h3>Total Kategori</h3>
        <p><?= (int)$total_kategori ?></p>
      </div>
      <div class="card">
        <h3>Total Stok</h3>
        <p><?= (int)$total_stok ?></p>
      </div>
      <div class="card<?= count($perlu_restok) > 0 ? ' perlu' : '' ?>">
        <h3>Perlu Restok</h3>
        <p><?= count($perlu_restok) ?></p>
      </div>
      <div class="card<?= $pesanan_cek > 0 ? ' perlu' : '' ?>">
        <h3>Pesanan Perlu Dicek</h3>
        <p><?= (int)$pesanan_cek ?></p>
      </div>
      <div class="card">
        <h3>Pendapatan (lunas)</h3>
        <p class="angka-kecil"><?= rupiah($pendapatan) ?></p>
      </div>
    </section>

    <div class="panel">
      <h2>Pesanan Terbaru</h2>
      <?php if (count($pesanan_baru) === 0) { ?>
        <p class="catatan">Belum ada pesanan.</p>
      <?php } else { ?>
        <table>
          <tr>
            <th>Kode</th>
            <th>Pembeli</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
          <?php foreach ($pesanan_baru as $ps) { [$lbl, $kls] = label_status_pesanan($ps['status']); ?>
            <tr>
              <td class="nowrap"><?= e($ps['kode_pesanan']) ?></td>
              <td><?= e($ps['nama_pembeli']) ?></td>
              <td class="nowrap"><?= rupiah($ps['total']) ?></td>
              <td><span class="badge <?= $kls ?>"><?= e($lbl) ?></span></td>
              <td><a href="detailpesanan.php?id=<?= (int)$ps['id_pesanan'] ?>" class="link-edit">lihat</a></td>
            </tr>
          <?php } ?>
        </table>
      <?php } ?>
    </div>

    <div class="panel jarak-atas">
      <h2>Produk Perlu Restok (stok &le; <?= BATAS_STOK_MENIPIS ?>)</h2>
      <?php if (count($perlu_restok) === 0) { ?>
        <p class="catatan">Semua produk stoknya aman.</p>
      <?php } else { ?>
        <table>
          <tr>
            <th>Produk</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
          <?php foreach ($perlu_restok as $p) { [$label, $kelas] = status_stok($p['stok']); ?>
            <tr>
              <td><?= e($p['nama_produk']) ?></td>
              <td><span class="badge <?= $kelas ?>"><?= e($label) ?></span></td>
              <td><a href="stokmasuk.php?id=<?= (int)$p['id_produk'] ?>" class="link-edit">tambah stok</a></td>
            </tr>
          <?php } ?>
        </table>
      <?php } ?>
    </div>

    <div class="panel">
      <h2>5 Perubahan Stok Terakhir (otomatis dari trigger)</h2>
      <?php if (count($log_terakhir) === 0) { ?>
        <p class="catatan">Belum ada perubahan stok.</p>
      <?php } else { ?>
        <table>
          <tr>
            <th>Waktu</th>
            <th>Produk</th>
            <th>Stok</th>
          </tr>
          <?php foreach ($log_terakhir as $l) { ?>
            <tr>
              <td><?= e(date('d/m/Y H:i', strtotime($l['waktu']))) ?></td>
              <td><?= e($l['nama_produk']) ?></td>
              <td><?= (int)$l['stok_lama'] ?> &rarr; <?= (int)$l['stok_baru'] ?></td>
            </tr>
          <?php } ?>
        </table>
      <?php } ?>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
