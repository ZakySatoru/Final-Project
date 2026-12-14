<?php
// Satu kartu produk. Dipakai di index.php dan produk.php (variabel $p = satu baris produk)
[$label_stok, $kelas_stok] = status_stok($p['stok']);
?>
<article class="card">
    <a href="detailproduk.php?id=<?= (int)$p['id_produk'] ?>" class="foto">
        <?php if ($p['foto']) { ?>
            <img src="uploads/<?= e($p['foto']) ?>" alt="Foto <?= e($p['nama_produk']) ?>" loading="lazy">
        <?php } else { ?>
            <div class="tanpa-foto">Tidak ada foto</div>
        <?php } ?>
        <span class="stiker-harga"><?= rupiah($p['harga']) ?></span>
    </a>
    <div class="card-isi">
        <h3><?= e($p['nama_produk']) ?></h3>
        <small class="kategori"><?= e($p['nama_kategori'] ?? 'Tanpa kategori') ?></small>
        <span class="badge <?= $kelas_stok ?>"><?= e($label_stok) ?></span>

        <?php if ($p['stok'] > 0) { ?>
            <form action="keranjang.php" method="POST" class="form-tambah">
                <input type="hidden" name="aksi" value="tambah">
                <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
                <input type="hidden" name="jumlah" value="1">
                <button type="submit" class="btn btn-kecil">+ Keranjang</button>
            </form>
        <?php } ?>
    </div>
</article>
