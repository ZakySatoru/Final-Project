<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Pesanan';
$menu_admin = 'pesanan';

$daftar_status = ['menunggu_bayar', 'menunggu_konfirmasi', 'lunas', 'selesai', 'dibatalkan'];
$filter = in_array($_GET['status'] ?? '', $daftar_status) ? $_GET['status'] : '';

if ($filter !== '') {
    $daftar = ambil_semua($conn, "SELECT * FROM pesanan WHERE status = ? ORDER BY id_pesanan DESC", "s", [$filter]);
} else {
    $daftar = ambil_semua($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
}

// Jumlah pesanan per status 
$hitung = [];
foreach (ambil_semua($conn, "SELECT status, COUNT(*) AS n FROM pesanan GROUP BY status") as $b) {
    $hitung[$b['status']] = $b['n'];
}

include '../../includes/admin/header.php';
?>

    <div class="filter-status">
      <a href="pesanan.php"<?= $filter === '' ? ' class="aktif"' : '' ?>>Semua</a>
      <?php foreach ($daftar_status as $s) { [$lbl] = label_status_pesanan($s); ?>
        <a href="pesanan.php?status=<?= $s ?>"<?= $filter === $s ? ' class="aktif"' : '' ?>>
          <?= e($lbl) ?> (<?= (int)($hitung[$s] ?? 0) ?>)
        </a>
      <?php } ?>
    </div>

    <div class="panel">
      <?php if (count($daftar) === 0) { ?>
        <p class="catatan">Belum ada pesanan<?= $filter !== '' ? ' dengan status ini' : '' ?>.</p>
      <?php } else { ?>
        <table>
          <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Pembeli</th>
            <th>Cara</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
          <?php foreach ($daftar as $ps) { [$lbl, $kls] = label_status_pesanan($ps['status']); ?>
            <tr>
              <td class="nowrap"><?= e($ps['kode_pesanan']) ?></td>
              <td class="nowrap"><?= e(tanggal_indo($ps['created_at'])) ?></td>
              <td><?= e($ps['nama_pembeli']) ?></td>
              <td><?= $ps['metode'] === 'antar' ? 'Antar' : 'Ambil sendiri' ?></td>
              <td class="nowrap"><?= rupiah($ps['total']) ?></td>
              <td><span class="badge <?= $kls ?>"><?= e($lbl) ?></span></td>
              <td><a href="detailpesanan.php?id=<?= (int)$ps['id_pesanan'] ?>" class="link-edit">lihat</a></td>
            </tr>
          <?php } ?>
        </table>
      <?php } ?>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
