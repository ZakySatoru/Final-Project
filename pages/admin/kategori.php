<?php
include '../../includes/admin/auth.php';

$judul_halaman = 'Data Kategori';
$menu_admin = 'kategori';
$tombol_header = '<a href="tambahkategori.php" class="tombol">+ Tambah Kategori</a>';

// Sekaligus menghitung jumlah produk di tiap kategori
$daftar_kategori = ambil_semua($conn, "
    SELECT kategori.*, COUNT(produk.id_produk) AS jumlah_produk
    FROM kategori
    LEFT JOIN produk ON produk.id_kategori = kategori.id_kategori
    GROUP BY kategori.id_kategori, kategori.nama_kategori
    ORDER BY kategori.nama_kategori
");

include '../../includes/admin/header.php';
?>

    <div class="panel">
      <table>
        <tr>
          <th>No</th>
          <th>Kategori</th>
          <th>Jumlah Produk</th>
          <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        foreach ($daftar_kategori as $k) {
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= e($k['nama_kategori']) ?></td>
          <td><?= (int)$k['jumlah_produk'] ?></td>
          <td>
            <a href="editkategori.php?id=<?= (int)$k['id_kategori'] ?>" class="link-edit">edit</a> |
            <a href="hapuskategori.php?id=<?= (int)$k['id_kategori'] ?>" class="link-hapus">hapus</a>
          </td>
        </tr>
        <?php } ?>
      </table>

      <?php if (count($daftar_kategori) === 0) { ?>
        <p class="catatan">Belum ada kategori.</p>
      <?php } ?>
    </div>

<?php include '../../includes/admin/footer.php'; ?>
