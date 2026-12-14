<?php
include 'config/koneksi.php';

$judul_halaman = 'Checkout';
$menu_aktif = 'keranjang';
$banner_kecil = true;

[$item, $subtotal] = ambil_isi_keranjang($conn);

// Keranjang kosong -> kembali ke keranjang
if (count($item) === 0) {
    set_pesan("Keranjang masih kosong, pilih produk dulu", "gagal");
    header("Location: keranjang.php");
    exit();
}

$pengaturan = ambil_pengaturan($conn);

$galat = "";
$isi = ['nama' => '', 'no_wa' => '', 'metode' => 'antar', 'alamat' => '', 'catatan' => ''];

if (isset($_POST['pesan'])) {
    $isi['nama']    = trim($_POST['nama'] ?? '');
    $isi['no_wa']   = preg_replace('/[^0-9+]/', '', $_POST['no_wa'] ?? '');
    $isi['metode']  = ($_POST['metode'] ?? '') === 'ambil' ? 'ambil' : 'antar';
    $isi['alamat']  = trim($_POST['alamat'] ?? '');
    $isi['catatan'] = trim($_POST['catatan'] ?? '');

    if ($isi['nama'] === "") {
        $galat = "Nama wajib diisi";
    } elseif (!preg_match('/^\+?[0-9]{9,15}$/', $isi['no_wa'])) {
        $galat = "Nomor WhatsApp tidak valid (9 sampai 15 angka)";
    } elseif ($isi['metode'] === 'antar' && $isi['alamat'] === "") {
        $galat = "Alamat antar wajib diisi";
    } else {
        // Harga dan total SELALU dihitung ulang di server (tanpa ongkir)
        $jarak = 0;
        $ongkir = 0;
        $total = $subtotal;
        $alamat = $isi['metode'] === 'antar' ? $isi['alamat'] : null;

        try {
            mysqli_begin_transaction($conn);

            // Kode dibuat acak; kalau kebetulan kembar, coba lagi
            for ($coba = 0; ; $coba++) {
                $kode = buat_kode_pesanan();
                try {
                    eksekusi($conn,
                        "INSERT INTO pesanan (kode_pesanan, nama_pembeli, no_wa, metode, alamat, jarak_km, subtotal, ongkir, total, catatan)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                        "sssssdiiis",
                        [$kode, $isi['nama'], $isi['no_wa'], $isi['metode'], $alamat, $jarak, $subtotal, $ongkir, $total, $isi['catatan']]
                    );
                    break;
                } catch (mysqli_sql_exception $ex) {
                    if ($ex->getCode() != 1062 || $coba >= 4) {
                        throw $ex;
                    }
                }
            }
            $id_pesanan = mysqli_insert_id($conn);

            foreach ($item as $p) {
                eksekusi($conn,
                    "INSERT INTO detail_pesanan (id_pesanan, id_produk, nama_produk, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?, ?)",
                    "iisiii",
                    [$id_pesanan, $p['id_produk'], $p['nama_produk'], $p['harga'], $p['jumlah'], $p['subtotal']]
                );
            }

            mysqli_commit($conn);
            $_SESSION['keranjang'] = [];
            header("Location: pembayaran.php?kode=" . urlencode($kode));
            exit();
        } catch (mysqli_sql_exception $ex) {
            mysqli_rollback($conn);
            $galat = "Pesanan gagal disimpan, silakan coba lagi";
        }
    }
}
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

    <main>
        <section>
            <h2>Checkout</h2>

            <?php if ($galat !== "") { ?>
                <div class="pesan pesan-gagal"><?= e($galat) ?></div>
            <?php } ?>

            <div class="dua-kolom">
                <form action="" method="POST" class="form" id="form-checkout"
                      data-subtotal="<?= (int)$subtotal ?>">

                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="<?= e($isi['nama']) ?>" required>

                    <label for="no_wa">Nomor WhatsApp</label>
                    <input type="tel" id="no_wa" name="no_wa" value="<?= e($isi['no_wa']) ?>" placeholder="08xxxxxxxxxx" required>

                    <fieldset>
                        <legend>Cara menerima pesanan</legend>
                        <label class="pilihan">
                            <input type="radio" name="metode" value="antar"<?= $isi['metode'] === 'antar' ? ' checked' : '' ?>>
                            Diantar ke alamat
                        </label>
                        <label class="pilihan">
                            <input type="radio" name="metode" value="ambil"<?= $isi['metode'] === 'ambil' ? ' checked' : '' ?>>
                            Ambil sendiri di dapur
                        </label>
                    </fieldset>

                    <div id="blok-antar">
                        <label for="alamat">Alamat antar</label>
                        <textarea id="alamat" name="alamat" placeholder="Nama jalan, nomor rumah, patokan"><?= e($isi['alamat']) ?></textarea>
                    </div>

                    <label for="catatan">Catatan (boleh kosong)</label>
                    <input type="text" id="catatan" name="catatan" maxlength="200" value="<?= e($isi['catatan']) ?>" placeholder="Contoh: brownies tanpa keju">

                    <button type="submit" name="pesan" class="btn">Buat Pesanan</button>
                </form>

                <aside class="kotak ringkasan-pesanan">
                    <h3>Ringkasan</h3>
                    <ul class="daftar-ringkas">
                        <?php foreach ($item as $p) { ?>
                            <li>
                                <span><?= (int)$p['jumlah'] ?> x <?= e($p['nama_produk']) ?></span>
                                <span><?= rupiah($p['subtotal']) ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                    <p class="baris-rp"><span>Subtotal</span> <span><?= rupiah($subtotal) ?></span></p>
                    <p class="baris-rp total"><span>Total</span> <span id="teks-total"><?= rupiah($subtotal) ?></span></p>

                </aside>
            </div>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
