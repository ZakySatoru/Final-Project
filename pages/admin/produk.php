<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Data Produk';
$menu_admin = 'produk';
$tombol_header = '<a href="tambahproduk.php" class="tombol">+ Tambah Produk</a>';

// Pencarian lewat form (GET)
$kata = trim($_GET['cari'] ?? '');
$daftar_produk = ambil_semua($conn, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    LEFT JOIN kategori ON produk.id_kategori = kategori.id_kategori
    WHERE produk.nama_produk LIKE ? OR kategori.nama_kategori LIKE ?
    ORDER BY produk.id_produk DESC
", "ss", ["%" . $kata . "%", "%" . $kata . "%"]);

include '../../includes/admin/header.php';
?>

    <div class="panel form-admin">
      <form action="" method="GET" class="baris-cari">
        <input type="search" name="cari" class="cari" data-cari-tabel value="<?= e($kata) ?>" placeholder="Cari produk atau kategori..." aria-label="Cari produk">
        <button type="submit" class="tombol">Cari</button>
        <?php if ($kata !== '') { ?>
          <a href="produk.php" class="tombol tombol-abu">Reset</a>
        <?php } ?>
      </form>

      <table>
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        foreach ($daftar_produk as $p) {
            [$label, $kelas] = status_stok($p['stok']);
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td>
            <?php if ($p['foto']) { ?>
              <img src="../../uploads/<?= e($p['foto']) ?>" alt="Foto <?= e($p['nama_produk']) ?>" class="thumb">
            <?php } ?>
          </td>
          <td><?= e($p['nama_produk']) ?></td>
          <td><?= e($p['nama_kategori'] ?? '-') ?></td>
          <td class="nowrap"><?= rupiah($p['harga']) ?></td>
          <td><span class="badge <?= $kelas ?>"><?= e($label) ?></span></td>
          <td>
            <?php if ($p['status'] === 'tampil') { ?>
              <span class="badge badge-ada">Tampil</span>
            <?php } else { ?>
              <span class="badge badge-netral">Disembunyikan</span>
            <?php } ?>
          </td>
          <td class="nowrap">
            <a href="editproduk.php?id=<?= (int)$p['id_produk'] ?>" class="link-edit">edit</a> |
            <a href="hapusproduk.php?id=<?= (int)$p['id_produk'] ?>" class="link-hapus">hapus</a>
          </td>
        </tr>
        <?php } ?>
      </table>

      <?php if (count($daftar_produk) === 0) { ?>
        <p class="catatan"><?= $kata !== '' ? 'Produk tidak ditemukan.' : 'Belum ada produk.' ?></p>
      <?php } ?>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
