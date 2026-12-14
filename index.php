<?php
include 'config/koneksi.php';

$judul_halaman = 'Home';
$menu_aktif = 'home';

// 4 produk terbaru + statistik singkat
$produk_terbaru = ambil_semua($conn, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    LEFT JOIN kategori ON produk.id_kategori = kategori.id_kategori
    WHERE produk.status = 'tampil'
    ORDER BY produk.id_produk DESC
    LIMIT 4
");
$total_produk = ambil_satu($conn, "SELECT COUNT(*) AS total FROM produk WHERE status = 'tampil'")['total'];
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

    <main>
        <section>
            <div class="pengantar">
                <h2>Selamat Datang</h2>
                <p>
                    Dapur Rizalesh menyajikan aneka jajanan rumahan yang dibuat sendiri di dapur rumah.
                    Saat ini tersedia <strong><?= (int)$total_produk ?> jenis jajanan</strong>,
                    lengkap dengan informasi stok yang selalu diperbarui.
                </p>
            </div>

            <h2>Jajanan Terbaru</h2>

            <div class="grid-produk">
                <?php foreach ($produk_terbaru as $p) { include 'includes/kartu_produk.php'; } ?>
            </div>

            <div class="ajakan">
                <p>Ingin melihat semua jajanan dan stok yang tersedia?</p>
                <a href="produk.php" class="btn">Lihat Semua Produk</a>
            </div>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
