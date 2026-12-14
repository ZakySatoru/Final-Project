<?php
include 'config/koneksi.php';

$judul_halaman = 'Keranjang';
$menu_aktif = 'keranjang';
$banner_kecil = true;

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        // Tombol "Tambah ke Keranjang" di halaman produk
        $id = (int)($_POST['id_produk'] ?? 0);
        $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));
        $p = ambil_satu($conn, "SELECT * FROM produk WHERE id_produk = ? AND status = 'tampil'", "i", [$id]);

        if (!$p) {
            set_pesan("Produk tidak ditemukan", "gagal");
        } elseif ($p['stok'] <= 0) {
            set_pesan($p['nama_produk'] . " sedang habis", "gagal");
        } else {
            $baru = ($_SESSION['keranjang'][$id] ?? 0) + $jumlah;
            if ($baru > $p['stok']) {
                $_SESSION['keranjang'][$id] = (int)$p['stok'];
                set_pesan("Stok " . $p['nama_produk'] . " tinggal " . $p['stok'] . ", jumlah di keranjang disesuaikan", "gagal");
            } else {
                $_SESSION['keranjang'][$id] = $baru;
                set_pesan($p['nama_produk'] . " ditambahkan ke keranjang");
            }
        }
    } elseif ($aksi === 'ubah') {
        // Tombol "Perbarui Keranjang" dan "Hapus" di halaman ini
        if (isset($_POST['hapus'])) {
            unset($_SESSION['keranjang'][(int)$_POST['hapus']]);
            set_pesan("Produk dihapus dari keranjang");
        } else {
            foreach (($_POST['jumlah'] ?? []) as $id => $jumlah) {
                if ((int)$jumlah <= 0) {
                    unset($_SESSION['keranjang'][(int)$id]);
                } elseif (isset($_SESSION['keranjang'][(int)$id])) {
                    $_SESSION['keranjang'][(int)$id] = (int)$jumlah;
                }
            }
            set_pesan("Keranjang diperbarui");
        }
    }

    header("Location: keranjang.php");
    exit();
}

[$item, $subtotal] = ambil_isi_keranjang($conn);
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

    <main>
        <section>
            <h2>Keranjang Belanja</h2>

            <?php tampil_pesan(); ?>

            <?php if (count($item) === 0) { ?>
                <div class="kotak kosong-kotak">
                    <p>Keranjangmu masih kosong.</p>
                    <a href="produk.php" class="btn">Lihat Produk</a>
                </div>
            <?php } else { ?>
                <form action="keranjang.php" method="POST">
                    <input type="hidden" name="aksi" value="ubah">

                    <div class="tabel-bungkus">
                        <table class="tabel">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                            <?php foreach ($item as $p) { ?>
                            <tr>
                                <td>
                                    <div class="item-produk">
                                        <?php if ($p['foto']) { ?>
                                            <img src="uploads/<?= e($p['foto']) ?>" alt="Foto <?= e($p['nama_produk']) ?>">
                                        <?php } ?>
                                        <strong><?= e($p['nama_produk']) ?></strong>
                                    </div>
                                </td>
                                <td class="nowrap"><?= rupiah($p['harga']) ?></td>
                                <td>
                                    <input type="number" name="jumlah[<?= (int)$p['id_produk'] ?>]" value="<?= (int)$p['jumlah'] ?>"
                                           min="0" max="<?= (int)$p['stok'] ?>" class="kolom-jumlah" aria-label="Jumlah <?= e($p['nama_produk']) ?>">
                                    <small class="kategori">Stok: <?= (int)$p['stok'] ?></small>
                                </td>
                                <td class="nowrap"><?= rupiah($p['subtotal']) ?></td>
                                <td><button type="submit" name="hapus" value="<?= (int)$p['id_produk'] ?>" class="tautan-hapus">Hapus</button></td>
                            </tr>
                            <?php } ?>
                        </table>
                    </div>

                    <div class="baris-total">
                        <button type="submit" class="btn btn-garis">Perbarui Keranjang</button>
                        <p>Subtotal: <strong><?= rupiah($subtotal) ?></strong></p>
                    </div>
                </form>

                <div class="ajakan">
                    <p>Pesanan bisa diantar atau diambil sendiri.</p>
                    <a href="checkout.php" class="btn">Lanjut ke Checkout</a>
                </div>
            <?php } ?>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
