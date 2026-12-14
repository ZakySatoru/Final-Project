<?php

// Stok dianggap "menipis" kalau jumlahnya segini atau kurang
define('BATAS_STOK_MENIPIS', 5);

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS)
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// 35000 -> "Rp 35.000"
function rupiah($angka)
{
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}

// 2026-12-03 -> "03 Des 2026"
function tanggal_indo($tanggal)
{
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Label status stok: [teks, nama class CSS]
function status_stok($stok)
{
    if ($stok <= 0) {
        return ['Habis', 'badge-habis'];
    }
    if ($stok <= BATAS_STOK_MENIPIS) {
        return ['Stok terbatas (' . $stok . ')', 'badge-menipis'];
    }
    return ['Tersedia (' . $stok . ')', 'badge-ada'];
}

// Mengambil banyak baris -> array
function ambil_semua($conn, $sql, $tipe = "", $param = [])
{
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe !== "") {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// Mengambil satu baris -> array (atau null kalau tidak ada)
function ambil_satu($conn, $sql, $tipe = "", $param = [])
{
    $baris = ambil_semua($conn, $sql, $tipe, $param);
    return $baris[0] ?? null;
}

// INSERT / UPDATE / DELETE
function eksekusi($conn, $sql, $tipe = "", $param = [])
{
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe !== "") {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt);
}

// ---------- Pesan sukses / gagal ----------

function set_pesan($teks, $jenis = 'sukses')
{
    $_SESSION['pesan'] = ['teks' => $teks, 'jenis' => $jenis];
}

function tampil_pesan()
{
    if (isset($_SESSION['pesan'])) {
        $p = $_SESSION['pesan'];
        echo '<div class="pesan pesan-' . e($p['jenis']) . '">' . e($p['teks']) . '</div>';
        unset($_SESSION['pesan']);
    }
}


function upload_foto($input, $folder, $awalan = 'produk_')
{
    if (!isset($_FILES[$input]) || $_FILES[$input]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$input]['error'] !== UPLOAD_ERR_OK) {
        return "ERROR: Foto gagal diupload";
    }

    $ekstensi = strtolower(pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION));
    if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) {
        return "ERROR: Foto harus berformat JPG, PNG, atau WEBP";
    }
    if ($_FILES[$input]['size'] > 2 * 1024 * 1024) {
        return "ERROR: Ukuran foto maksimal 2 MB";
    }
    if (getimagesize($_FILES[$input]['tmp_name']) === false) {
        return "ERROR: File yang dipilih bukan gambar";
    }

    $nama_baru = uniqid($awalan) . '.' . $ekstensi;
    move_uploaded_file($_FILES[$input]['tmp_name'], $folder . $nama_baru);
    return $nama_baru;
}

function hapus_foto($nama_file, $folder)
{
    if ($nama_file && strpos($nama_file, 'produk_') === 0 && file_exists($folder . $nama_file)) {
        unlink($folder . $nama_file);
    }
}


// Semua pengaturan toko sebagai array: ['tarif_dasar' => '8000', ...]
function ambil_pengaturan($conn)
{
    $hasil = [
        'alamat_dapur' => '', 'no_wa_dapur' => '', 'nama_qris' => '', 'file_qris' => '',
    ];
    foreach (ambil_semua($conn, "SELECT kunci, nilai FROM pengaturan") as $baris) {
        $hasil[$baris['kunci']] = $baris['nilai'];
    }
    return $hasil;
}

function simpan_pengaturan($conn, $kunci, $nilai)
{
    $ada = ambil_satu($conn, "SELECT kunci FROM pengaturan WHERE kunci = ?", "s", [$kunci]);
    if ($ada) {
        eksekusi($conn, "UPDATE pengaturan SET nilai = ? WHERE kunci = ?", "ss", [$nilai, $kunci]);
    } else {
        eksekusi($conn, "INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?)", "ss", [$kunci, $nilai]);
    }
}

// Jumlah barang di keranjang (untuk angka di menu)
function jumlah_keranjang()
{
    return isset($_SESSION['keranjang']) ? array_sum($_SESSION['keranjang']) : 0;
}

// Isi keranjang dari session -> [daftar item, subtotal].
// Produk yang sudah disembunyikan / dihapus otomatis dibuang dari keranjang,
// dan jumlah dibatasi sesuai stok terbaru.
function ambil_isi_keranjang($conn)
{
    $keranjang = $_SESSION['keranjang'] ?? [];
    $item = [];
    $subtotal = 0;

    if (count($keranjang) > 0) {
        $id_semua = array_keys($keranjang);
        $tanda = implode(',', array_fill(0, count($id_semua), '?'));
        $produk = ambil_semua($conn,
            "SELECT * FROM produk WHERE status = 'tampil' AND id_produk IN ($tanda)",
            str_repeat('i', count($id_semua)), $id_semua);

        $baru = [];
        foreach ($produk as $p) {
            $jumlah = min((int)$keranjang[$p['id_produk']], (int)$p['stok']);
            if ($jumlah <= 0) {
                continue;
            }
            $p['jumlah'] = $jumlah;
            $p['subtotal'] = $jumlah * (int)$p['harga'];
            $subtotal += $p['subtotal'];
            $item[] = $p;
            $baru[$p['id_produk']] = $jumlah;
        }
        $_SESSION['keranjang'] = $baru;
    }
    return [$item, $subtotal];
}

// Nomor WA dapur (pesanan dikirim ke sini). Dipakai jika pengaturan masih kosong.
const WA_DAPUR_BAWAAN = '081253370076';

// Ubah 0812... / +62812... menjadi 62812... (format wa.me)
function nomor_wa_internasional($no)
{
    $no = preg_replace('/[^0-9]/', '', $no);
    if (strpos($no, '0') === 0) {
        $no = '62' . substr($no, 1);
    }
    return $no;
}

// Link WhatsApp berisi rincian pesanan, siap dikirim ke penjual
function link_wa_pesanan($pesanan, $detail, $pengaturan)
{
    $tujuan = $pengaturan['no_wa_dapur'] !== '' ? $pengaturan['no_wa_dapur'] : WA_DAPUR_BAWAAN;

    $teks  = "Halo Dapur Rizalesh, saya mau pesan:\n\n";
    foreach ($detail as $d) {
        $teks .= "- " . $d['nama_produk'] . " x " . (int)$d['jumlah'] . " = " . rupiah($d['subtotal']) . "\n";
    }
    $teks .= "\nSubtotal: " . rupiah($pesanan['subtotal']);
    if ($pesanan['ongkir'] > 0) {
        $teks .= "\nOngkir: " . rupiah($pesanan['ongkir']);
    }
    $teks .= "\nTotal: " . rupiah($pesanan['total']);
    $teks .= "\n\nNama: " . $pesanan['nama_pembeli'];
    $teks .= "\nWhatsApp: " . $pesanan['no_wa'];
    if ($pesanan['metode'] === 'antar') {
        $teks .= "\nDiantar ke: " . $pesanan['alamat'];
    } else {
        $teks .= "\nAmbil sendiri";
    }
    if (!empty($pesanan['catatan'])) {
        $teks .= "\nCatatan: " . $pesanan['catatan'];
    }
    $teks .= "\n\nKode pesanan: " . $pesanan['kode_pesanan'];
    $teks .= "\nPembayaran via QRIS, bukti menyusul.";

    return 'https://wa.me/' . nomor_wa_internasional($tujuan) . '?text=' . rawurlencode($teks);
}

// Kode pesanan acak, contoh: DR-261209-A3F9C2 (sulit ditebak orang lain)
function buat_kode_pesanan()
{
    return 'DR-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

// Status pesanan: [teks, class CSS]
function label_status_pesanan($status)
{
    $daftar = [
        'menunggu_bayar'      => ['Menunggu pembayaran', 'badge-netral'],
        'menunggu_konfirmasi' => ['Menunggu konfirmasi', 'badge-menipis'],
        'lunas'               => ['Lunas, sedang diproses', 'badge-ada'],
        'selesai'             => ['Selesai', 'badge-ada'],
        'dibatalkan'          => ['Dibatalkan', 'badge-habis'],
    ];
    return $daftar[$status] ?? [$status, 'badge-netral'];
}

?>
