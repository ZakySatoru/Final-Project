<body>
    <header class="topbar">
        <div class="topbar-isi">
            <a href="index.php" class="brand">Dapur Rizalesh</a>

            <input type="checkbox" id="menu-toggle" class="menu-toggle">
            <label for="menu-toggle" class="hamburger" aria-label="Buka atau tutup menu">
                <span></span>
                <span></span>
                <span></span>
            </label>

            <nav aria-label="Menu utama">
                <ul>
                    <li><a href="index.php"<?= ($menu_aktif ?? '') === 'home' ? ' class="active" aria-current="page"' : '' ?>>Home</a></li>
                    <li><a href="produk.php"<?= ($menu_aktif ?? '') === 'produk' ? ' class="active" aria-current="page"' : '' ?>>Produk</a></li>
                    <li><a href="cekpesanan.php"<?= ($menu_aktif ?? '') === 'cek' ? ' class="active" aria-current="page"' : '' ?>>Cek Pesanan</a></li>
                    <li>
                        <a href="keranjang.php"<?= ($menu_aktif ?? '') === 'keranjang' ? ' class="active" aria-current="page"' : '' ?>>
                            Keranjang<?php if (jumlah_keranjang() > 0) { ?> <span class="jml-keranjang"><?= (int)jumlah_keranjang() ?></span><?php } ?>
                        </a>
                    </li>
                    <li><a href="pages/admin/login.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="banner<?= !empty($banner_kecil) ? ' banner-kecil' : '' ?>">
        <div class="banner-isi">
            <h1>Dapur Rizalesh</h1>
            <p class="tagline">Jajanan Rumahan</p>
            <?php if (empty($banner_kecil)) { ?>
                <a href="produk.php" class="btn">Lihat Produk</a>
            <?php } ?>
        </div>
    </div>
