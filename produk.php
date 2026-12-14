<?php
include 'config/koneksi.php';

$judul_halaman = 'Produk';
$menu_aktif = 'produk';
$banner_kecil = true;

$daftar_kategori = ambil_semua($conn, "SELECT * FROM kategori ORDER BY nama_kategori");

// Filter kategori dan pencarian
$id_kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$kata = trim($_GET['cari'] ?? '');

$sql = "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    LEFT JOIN kategori ON produk.id_kategori = kategori.id_kategori
    WHERE produk.status = 'tampil'";
$tipe = "";
$param = [];

if ($id_kategori > 0) {
    $sql .= " AND produk.id_kategori = ?";
    $tipe .= "i";
    $param[] = $id_kategori;
}
if ($kata !== '') {
    $sql .= " AND produk.nama_produk LIKE ?";
    $tipe .= "s";
    $param[] = "%" . $kata . "%";
}
$sql .= " ORDER BY produk.nama_produk";

$daftar_produk = ambil_semua($conn, $sql, $tipe, $param);
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

    <main>
        <section>
            <h2>Produk Kami</h2>

            <div class="filter">
                <a href="produk.php"<?= $id_kategori === 0 ? ' class="aktif"' : '' ?>>Semua</a>
                <?php foreach ($daftar_kategori as $k) { ?>
                    <a href="produk.php?kategori=<?= (int)$k['id_kategori'] ?>"<?= $id_kategori === (int)$k['id_kategori'] ? ' class="aktif"' : '' ?>>
                        <?= e($k['nama_kategori']) ?>
                    </a>
                <?php } ?>
            </div>

            <form action="produk.php" method="GET" class="form-cari">
                <?php if ($id_kategori > 0) { ?>
                    <input type="hidden" name="kategori" value="<?= $id_kategori ?>">
                <?php } ?>
                <input type="search" name="cari" class="kolom-cari" data-cari-kartu value="<?= e($kata) ?>" placeholder="Cari nama produk..." aria-label="Cari produk">
                <button type="submit" class="btn">Cari</button>
            </form>

            <div class="grid-produk">
                <?php foreach ($daftar_produk as $p) { include 'includes/kartu_produk.php'; } ?>
            </div>

            <p class="kosong" id="pesan-kosong"<?= count($daftar_produk) > 0 ? ' hidden' : '' ?>>Produk tidak ditemukan.</p>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
