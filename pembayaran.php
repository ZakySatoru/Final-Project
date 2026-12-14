<?php
include 'config/koneksi.php';

$judul_halaman = 'Pembayaran';
$menu_aktif = 'cek';
$banner_kecil = true;

$kode = trim($_GET['kode'] ?? '');
$pesanan = ambil_satu($conn, "SELECT * FROM pesanan WHERE kode_pesanan = ?", "s", [$kode]);

if (!$pesanan) {
    set_pesan("Kode pesanan tidak ditemukan", "gagal");
    header("Location: cekpesanan.php");
    exit();
}

$pengaturan = ambil_pengaturan($conn);
$galat = "";

// ---------- Upload bukti pembayaran ----------
if (isset($_POST['kirim_bukti']) && in_array($pesanan['status'], ['menunggu_bayar', 'menunggu_konfirmasi'])) {
    $bukti = upload_foto('bukti', 'uploads/bukti/', 'bukti_');

    if ($bukti === null) {
        $galat = "Pilih foto bukti pembayaran dulu";
    } elseif (strpos($bukti, 'ERROR:') === 0) {
        $galat = trim(substr($bukti, 6));
    } else {
        eksekusi($conn,
            "UPDATE pesanan SET bukti_bayar = ?, status = 'menunggu_konfirmasi' WHERE id_pesanan = ?",
            "si", [$bukti, $pesanan['id_pesanan']]);
        set_pesan("Bukti pembayaran terkirim. Admin akan memeriksanya.");
        header("Location: pembayaran.php?kode=" . urlencode($kode));
        exit();
    }
}

$detail = ambil_semua($conn, "SELECT * FROM detail_pesanan WHERE id_pesanan = ?", "i", [$pesanan['id_pesanan']]);
[$label_status, $kelas_status] = label_status_pesanan($pesanan['status']);
?>
<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

    <main>
        <section>
            <h2>Pesanan <?= e($pesanan['kode_pesanan']) ?></h2>

            <?php tampil_pesan(); ?>
            <?php if ($galat !== "") { ?>
                <div class="pesan pesan-gagal"><?= e($galat) ?></div>
            <?php } ?>

            <p>Status: <span class="badge <?= $kelas_status ?>"><?= e($label_status) ?></span></p>
            <p class="catatan">Simpan kode pesanan ini. Kamu bisa memakainya di menu Cek Pesanan untuk melihat status kapan saja.</p>

            <?php if ($pesanan['status'] !== 'dibatalkan') { ?>
                <div class="kotak kirim-wa">
                    <h3>Kirim pesanan ke WhatsApp</h3>
                    <p>Tekan tombol ini supaya jumlah, jenis makanan, dan alamat pesananmu terkirim langsung ke penjual.</p>
                    <a class="tombol-wa" href="<?= e(link_wa_pesanan($pesanan, $detail, $pengaturan)) ?>" target="_blank" rel="noopener">Kirim ke WhatsApp</a>
                </div>
            <?php } ?>

            <div class="dua-kolom">
                <div>
                    <?php if ($pesanan['status'] === 'menunggu_bayar' || $pesanan['status'] === 'menunggu_konfirmasi') { ?>
                        <div class="kotak">
                            <h3>Bayar dengan QRIS</h3>
                            <ol class="langkah">
                                <li>Buka aplikasi bank atau e-wallet yang mendukung QRIS, lalu scan kode di bawah.</li>
                                <li>
                                    Masukkan nominal
                                    <strong class="nominal" id="nominal"><?= rupiah($pesanan['total']) ?></strong>
                                    (harus sama persis).
                                </li>
                                <li>Setelah bayar, foto atau screenshot bukti, lalu upload di bawah.</li>
                            </ol>

                            <div class="qris">
                                <img src="<?= e($pengaturan['file_qris'] !== '' ? $pengaturan['file_qris'] : 'assets/img/qris.jpg') ?>" alt="Kode QRIS pembayaran Dapur Rizalesh atas nama <?= e($pengaturan['nama_qris']) ?>">
                            </div>
                            <p class="catatan center">Penerima: <?= e($pengaturan['nama_qris']) ?></p>
                            <p class="center"><button type="button" class="btn btn-garis btn-kecil" id="salin-nominal" data-nilai="<?= (int)$pesanan['total'] ?>" hidden>Salin nominal</button></p>
                        </div>

                        <form action="" method="POST" enctype="multipart/form-data" class="form kotak">
                            <h3>Upload bukti pembayaran</h3>
                            <?php if ($pesanan['bukti_bayar']) { ?>
                                <p class="catatan">Bukti sebelumnya sudah diterima. Upload lagi hanya jika ingin menggantinya.</p>
                            <?php } ?>
                            <label for="bukti">Foto bukti (JPG, PNG, atau WEBP, maksimal 2 MB)</label>
                            <input type="file" id="bukti" name="bukti" accept="image/png, image/jpeg, image/webp" required>
                            <button type="submit" name="kirim_bukti" class="btn">Kirim Bukti</button>
                        </form>
                    <?php } elseif ($pesanan['status'] === 'dibatalkan') { ?>
                        <div class="kotak">
                            <h3>Pesanan dibatalkan</h3>
                            <p>Pesanan ini sudah dibatalkan. Kamu bisa membuat pesanan baru dari halaman produk.</p>
                            <a href="produk.php" class="btn">Lihat Produk</a>
                        </div>
                    <?php } else { ?>
                        <div class="kotak">
                            <h3>Pembayaran diterima</h3>
                            <?php if ($pesanan['status'] === 'lunas') { ?>
                                <p>Terima kasih! Pesananmu sedang disiapkan.</p>
                            <?php } else { ?>
                                <p>Pesananmu sudah selesai. Terima kasih sudah memesan di Dapur Rizalesh.</p>
                            <?php } ?>
                            <?php if ($pesanan['metode'] === 'ambil' && $pengaturan['alamat_dapur'] !== '') { ?>
                                <p><strong>Ambil di:</strong> <?= e($pengaturan['alamat_dapur']) ?></p>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <p class="catatan">Ada pertanyaan? Hubungi kami di WhatsApp <?= e($pengaturan['no_wa_dapur'] !== '' ? $pengaturan['no_wa_dapur'] : WA_DAPUR_BAWAAN) ?>.</p>
                </div>

                <aside class="kotak ringkasan-pesanan">
                    <h3>Rincian pesanan</h3>
                    <ul class="daftar-ringkas">
                        <?php foreach ($detail as $d) { ?>
                            <li>
                                <span><?= (int)$d['jumlah'] ?> x <?= e($d['nama_produk']) ?></span>
                                <span><?= rupiah($d['subtotal']) ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                    <p class="baris-rp"><span>Subtotal</span> <span><?= rupiah($pesanan['subtotal']) ?></span></p>
                    <?php if ($pesanan['ongkir'] > 0) { ?>
                        <p class="baris-rp"><span>Ongkir</span> <span><?= rupiah($pesanan['ongkir']) ?></span></p>
                    <?php } ?>
                    <p class="baris-rp total"><span>Total</span> <span><?= rupiah($pesanan['total']) ?></span></p>

                    <div class="info-tarif">
                        <strong><?= $pesanan['metode'] === 'antar' ? 'Diantar ke' : 'Ambil sendiri' ?></strong>
                        <p>
                            <?= e($pesanan['nama_pembeli']) ?><br>
                            <?= $pesanan['metode'] === 'antar' ? nl2br(e($pesanan['alamat'])) : e($pengaturan['alamat_dapur']) ?>
                        </p>
                    </div>
                </aside>
            </div>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>
