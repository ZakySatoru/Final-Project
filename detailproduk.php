<?php
include 'config/koneksi.php';

$judul_halaman = 'Detail Produk';
$menu_aktif = 'produk';
$banner_kecil = true;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$p = ambil_satu($conn, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    LEFT JOIN kategori ON produk.id_kategori = kategori.id_kategori
    WHERE produk.id_produk = ? AND produk.status = 'tampil'
", "i", [$id]);

// Kalau produk tidak ada, kembali ke daftar produk
if (!$p) {
    header("Location: produk.php");
    exit();
}

$judul_halaman = $p['nama_produk'];
[$label_stok, $kelas_stok] = status_stok($p['stok']);
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

    <main>
        <section>
            <div class="detail">
                <figure>
                    <?php if ($p['foto']) { ?>
                        <img src="uploads/<?= e($p['foto']) ?>" alt="Foto <?= e($p['nama_produk']) ?>">
                    <?php } else { ?>
                        <div class="tanpa-foto">Tidak ada foto</div>
                    <?php } ?>
                </figure>

                <div class="teks">
                    <small class="kategori"><?= e($p['nama_kategori'] ?? 'Tanpa kategori') ?></small>
                    <h2><?= e($p['nama_produk']) ?></h2>
                    <p class="detail-harga"><?= rupiah($p['harga']) ?></p>
                    <p><span class="badge <?= $kelas_stok ?>"><?= e($label_stok) ?></span></p>
                    <p class="deskripsi"><?= nl2br(e($p['deskripsi'])) ?></p>

                    <?php if ($p['stok'] > 0) { ?>
                        <form action="keranjang.php" method="POST" class="form-detail">
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" id="jumlah" name="jumlah" value="1" min="1" max="<?= (int)$p['stok'] ?>" class="kolom-jumlah">
                            <button type="submit" class="btn">Tambah ke Keranjang</button>
                        </form>
                    <?php } else { ?>
                        <p class="catatan">Stok sedang habis, belum bisa dipesan.</p>
                    <?php } ?>

                    <a href="produk.php" class="btn btn-garis">Kembali ke Produk</a>
                </div>
            </div>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
