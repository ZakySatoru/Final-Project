<?php
include 'config/koneksi.php';

$judul_halaman = 'Cek Pesanan';
$menu_aktif = 'cek';
$banner_kecil = true;

// Kalau kode diisi, langsung ke halaman pesanan tersebut
if (isset($_POST['cek'])) {
    $kode = strtoupper(trim($_POST['kode'] ?? ''));
    header("Location: pembayaran.php?kode=" . urlencode($kode));
    exit();
}
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

    <main>
        <section>
            <h2>Cek Pesanan</h2>

            <?php tampil_pesan(); ?>

            <form action="" method="POST" class="form kotak form-sempit">
                <label for="kode">Kode pesanan</label>
                <input type="text" id="kode" name="kode" placeholder="Contoh: DR-261209-A3F9C2" required>
                <p class="catatan">Kode ada di halaman pembayaran setelah kamu membuat pesanan.</p>
                <button type="submit" name="cek" class="btn">Lihat Status</button>
            </form>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
