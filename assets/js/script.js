document.addEventListener("DOMContentLoaded", function () {

    // ---------- 1. Pencarian langsung di katalog ----------
    var kolomKatalog = document.querySelector("[data-cari-kartu]");
    if (kolomKatalog) {
        var kartu = document.querySelectorAll(".grid-produk .card");
        var pesanKosong = document.getElementById("pesan-kosong");

        kolomKatalog.addEventListener("input", function () {
            var kata = kolomKatalog.value.toLowerCase().trim();
            var terlihat = 0;

            kartu.forEach(function (k) {
                var nama = k.querySelector("h3").textContent.toLowerCase();
                var cocok = nama.indexOf(kata) !== -1;
                k.hidden = !cocok;
                if (cocok) { terlihat++; }
            });

            if (pesanKosong) { pesanKosong.hidden = terlihat > 0; }
        });
    }

    // ---------- 2. Pencarian langsung di tabel admin ----------
    var kolomTabel = document.querySelector("[data-cari-tabel]");
    if (kolomTabel) {
        var baris = document.querySelectorAll("table tr");

        kolomTabel.addEventListener("input", function () {
            var kata = kolomTabel.value.toLowerCase().trim();

            baris.forEach(function (b, i) {
                if (i === 0) { return; } 
                b.hidden = b.textContent.toLowerCase().indexOf(kata) === -1;
            });
        });
    }

    // ---------- 3. Pratinjau foto ----------
    var inputFoto = document.getElementById("foto");
    var pratinjau = document.getElementById("pratinjau");
    if (inputFoto && pratinjau) {
        inputFoto.addEventListener("change", function () {
            var berkas = inputFoto.files[0];
            if (berkas && berkas.type.indexOf("image/") === 0) {
                pratinjau.src = URL.createObjectURL(berkas);
                pratinjau.hidden = false;
            } else {
                pratinjau.hidden = true;
            }
        });
    }

    // ---------- 4. Info stok saat memilih produk ----------
    var pilihProduk = document.getElementById("pilih-produk");
    var infoStok = document.getElementById("info-stok");
    var jumlah = document.getElementById("jumlah");
    if (pilihProduk && infoStok) {
        var tampilkanStok = function () {
            var opsi = pilihProduk.options[pilihProduk.selectedIndex];
            var stok = opsi ? opsi.getAttribute("data-stok") : null;

            if (stok === null) {
                infoStok.textContent = "";
                if (jumlah && jumlah.hasAttribute("data-batasi-stok")) { jumlah.removeAttribute("max"); }
                return;
            }

            infoStok.textContent = "Stok saat ini: " + stok;

            // Di halaman stok keluar, jumlah tidak boleh melebihi stok
            if (jumlah && jumlah.hasAttribute("data-batasi-stok")) {
                jumlah.max = stok;
            }
        };

        pilihProduk.addEventListener("change", tampilkanStok);
        tampilkanStok();
    }

    // ---------- 5. Tampilkan / sembunyikan password ----------
    var cekPassword = document.getElementById("tampil-password");
    var kolomPassword = document.getElementById("password");
    var wadahCek = document.getElementById("wadah-tampil");
    if (cekPassword && kolomPassword) {
        if (wadahCek) { wadahCek.hidden = false; } // baru muncul kalau JavaScript aktif

        cekPassword.addEventListener("change", function () {
            kolomPassword.type = cekPassword.checked ? "text" : "password";
        });
    }

    // ---------- 6. Pesan sukses hilang otomatis ----------
    var pesanSukses = document.querySelector(".pesan-sukses");
    if (pesanSukses) {
        setTimeout(function () { pesanSukses.hidden = true; }, 4000);
    }
});

document.addEventListener("DOMContentLoaded", function () {

    // ---------- 7. Checkout: sembunyikan alamat kalau ambil sendiri ----------
    var formCheckout = document.getElementById("form-checkout");
    if (formCheckout) {
        var blokAntar = document.getElementById("blok-antar");
        var pilihanMetode = formCheckout.querySelectorAll("input[name=metode]");

        var aturAlamat = function () {
            var ambil = formCheckout.querySelector("input[name=metode]:checked").value === "ambil";
            blokAntar.hidden = ambil;
        };

        pilihanMetode.forEach(function (p) { p.addEventListener("change", aturAlamat); });
        aturAlamat();
    }

    // ---------- 9. Salin nominal ----------
    var tombolSalin = document.getElementById("salin-nominal");
    if (tombolSalin && navigator.clipboard) {
        tombolSalin.hidden = false; 
        tombolSalin.addEventListener("click", function () {
            navigator.clipboard.writeText(tombolSalin.dataset.nilai).then(function () {
                tombolSalin.textContent = "Nominal tersalin";
            });
        });
    }
});
