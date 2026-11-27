<?php

session_start();

include "../config/database.php";

// ========================================
// AMBIL PROMO AKTIF
// ========================================

$query_promo = mysqli_query($conn, "
    SELECT *
    FROM promos
    WHERE status = 'Aktif'
    AND CURDATE() BETWEEN tanggal_mulai AND tanggal_berakhir
");

$daftarPromo = [];

if ($query_promo) {
    while ($promo = mysqli_fetch_assoc($query_promo)) {
        $daftarPromo[] = $promo;
    }
}


// ========================================
// HITUNG HARGA PROMO PRODUK
// ========================================

function hargaPromoProduk($harga, $productId, $daftarPromo) {

    $diskonTerbesar = 0;

    foreach ($daftarPromo as $promo) {

        // Promo khusus produk tertentu
        if (
            $promo['product_id'] !== null &&
            (int)$promo['product_id'] != (int)$productId
        ) {
            continue;
        }


        $nilai = (float)$promo['nilai_diskon'];

        if ($promo['jenis_diskon'] == 'persen') {
            $potongan = $harga * $nilai / 100;
        } else {
            $potongan = $nilai;
        }

        $potongan = min($harga, max(0, $potongan));

        if ($potongan > $diskonTerbesar) {
            $diskonTerbesar = $potongan;
        }
    }

    $diskonTerbesar = round($diskonTerbesar);

    return [
        'harga_asli' => $harga,
        'potongan' => $diskonTerbesar,
        'harga_promo' => $harga - $diskonTerbesar
    ];
}


// Cek login customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit;

}

// ========================================
// AMBIL PROMO YANG SEDANG AKTIF
// ========================================

$query_promo = mysqli_query($conn, "
    SELECT
        promos.*,
        products.nama_produk,
        products.gambar
    FROM promos
    LEFT JOIN products
        ON promos.product_id = products.id
    WHERE promos.status = 'Aktif'
    AND CURDATE() BETWEEN promos.tanggal_mulai
    AND promos.tanggal_berakhir
    ORDER BY promos.id DESC
");

$promos_aktif = [];

if ($query_promo) {
    while ($promo = mysqli_fetch_assoc($query_promo)) {
        $promos_aktif[] = $promo;
    }
}

// Ambil promo pertama untuk banner
$promo_banner = !empty($promos_aktif)
    ? $promos_aktif[0]
    : null;


// ========================================
// AMBIL FOTO PRODUK UNTUK BANNER
// ========================================

$gambar_banner = '';

if ($promo_banner && !empty($promo_banner['gambar'])) {

    // Jika promo khusus produk,
    // gunakan foto produk tersebut
    $gambar_banner = $promo_banner['gambar'];

} else {

    // Jika promo untuk semua produk,
    // gunakan foto produk terbaru
    $query_gambar = mysqli_query($conn, "
        SELECT gambar
        FROM products
        WHERE gambar IS NOT NULL
        AND gambar != ''
        ORDER BY id DESC
        LIMIT 1
    ");

    if ($query_gambar && mysqli_num_rows($query_gambar) > 0) {
        $data_gambar = mysqli_fetch_assoc($query_gambar);
        $gambar_banner = $data_gambar['gambar'];
    }
}


// ========================================
// AMBIL PRODUK DAN WISHLIST CUSTOMER
// ========================================

$user_id = (int) $_SESSION['id'];

$products = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id DESC"
);

// Ambil produk yang sudah disimpan customer
$wishlist_ids = [];

$query_wishlist = mysqli_query($conn, "
    SELECT product_id
    FROM wishlist
    WHERE user_id = $user_id
");

if ($query_wishlist) {
    while ($data_wishlist = mysqli_fetch_assoc($query_wishlist)) {
        $wishlist_ids[] = (int) $data_wishlist['product_id'];
    }
}

// ========================================
// MENU FAVORIT
// ========================================

$query_menu_favorit = mysqli_query(
    $conn,
    "SELECT 
        p.id,
        p.nama_produk,
        p.harga,
        p.gambar,
        SUM(od.jumlah) AS total_terjual
     FROM order_details od
     INNER JOIN products p
        ON od.product_id = p.id
     INNER JOIN orders o
        ON od.order_id = o.id
     WHERE o.status != 'Dibatalkan'
     GROUP BY p.id
     ORDER BY total_terjual DESC
     LIMIT 4"
);


?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ChocoLush - Home</title>

    <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/style.css?v=1">

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar">


    <div class="logo">
        🍫 ChocoLush
    </div>


    <div class="menu">
        <a href="blog.php">
        📰 Blog & Berita
        </a>

        <a href="tentang_kami.php">
        Tentang Kami
        </a>

        <a href="user.php">
            Home
        </a>

        <a href="#produk">
            Produk
        </a>

        <a href="keranjang.php">
            🛒 Keranjang
        </a>

        <a href="pesanan.php">
            📦 Pesanan Saya
        </a>

        <a href="profil.php">
            Profile
        </a>
        
        <a href="../logout.php">
            Logout
        </a>

        <!-- NOTIFIKASI -->
        <a href="notifikasi.php" 
        style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">

            <span style="
                width: 40px;
                height: 40px;
                background-color: #fce3e7;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                cursor: pointer;
            ">
                🔔
            </span>

        </a>


    </div>


</nav>



<!-- =========================
     PESAN BERHASIL
========================= -->

<?php if (isset($_GET['berhasil'])) { ?>

    <div class="success-message">

        ✓ Produk berhasil ditambahkan ke keranjang!

    </div>

<?php } ?>



<!-- =========================
     PROMO & IKLAN
========================= -->

<section class="promo-banner">

    <div class="promo-content">

        <span class="promo-badge">
            🔥 PROMO TERBATAS
        </span>

        <?php if ($promo_banner) { ?>

            <h2>
                <?php echo htmlspecialchars($promo_banner['nama_promo']); ?>
            </h2>

            <p>
                Nikmati promo spesial ChocoLush.
                Jangan lewatkan kesempatan mendapatkan dessert favorit
                dengan harga lebih hemat!
            </p>

            <div class="promo-highlight">

                <strong>

                    <?php if ($promo_banner['jenis_diskon'] == 'persen') { ?>

                        DISKON
                        <?php echo number_format($promo_banner['nilai_diskon'], 0, ',', '.'); ?>%

                    <?php } else { ?>

                        POTONGAN Rp
                        <?php echo number_format($promo_banner['nilai_diskon'], 0, ',', '.'); ?>

                    <?php } ?>

                </strong>

                <span>

                    <?php if (!empty($promo_banner['nama_produk'])) { ?>

                        Untuk produk
                        <?php echo htmlspecialchars($promo_banner['nama_produk']); ?>

                    <?php } else { ?>

                        Untuk semua produk

                    <?php } ?>

                </span>

            </div>

        <?php } else { ?>

            <h2>
                Sweet Deal Hari Ini!
            </h2>

            <p>
                Saat ini belum ada promo aktif.
                Nantikan penawaran menarik berikutnya dari ChocoLush!
            </p>

            <div class="promo-highlight">
                <strong>COMING SOON</strong>
                <span>Tunggu promo menarik berikutnya</span>
            </div>

        <?php } ?>

        <a href="#produk" class="promo-button">
            Lihat Promo & Produk →
        </a>

    </div>


    <div class="promo-visual">

        <div class="promo-circle promo-circle-one"></div>
        <div class="promo-circle promo-circle-two"></div>

        <div class="promo-card-main">

            <!-- IKON STROBERI TETAP DIPERTAHANKAN -->
            <span class="promo-strawberry">
                🍓
            </span>

            <!-- FOTO PRODUK DARI DATABASE -->
            <?php if (!empty($gambar_banner)) { ?>

                <img
                    src="../assets/img/produk/<?php echo htmlspecialchars($gambar_banner); ?>"
                    alt="Produk ChocoLush"
                    class="promo-product-image"
                >

            <?php } ?>

            <b>
                CHOCOLATE<br>FRUIT
            </b>

            <small>
                Fresh • Creamy • Crunchy
            </small>

        </div>

    </div>

</section>


<!-- =========================
     DAFTAR PROMO
========================= -->

<section class="promo-section">

    <div class="promo-section-heading">

        <div>
            <span class="promo-mini-title">
                ✨ KHUSUS HARI INI
            </span>

            <h2>
                Promo ChocoLush
            </h2>
        </div>

        <p>
            Jangan sampai kelewatan promo favorit kamu!
        </p>

    </div>


    <div class="promo-grid">

        <?php if (!empty($promos_aktif)) { ?>

            <?php foreach ($promos_aktif as $promo) { ?>

                <div class="promo-card promo-card-pink">

                    <div class="promo-icon">
                        🎁
                    </div>

                    <div>

                        <span class="promo-label">

                            <?php if ($promo['jenis_diskon'] == 'persen') { ?>

                                HEMAT
                                <?php echo number_format($promo['nilai_diskon'], 0, ',', '.'); ?>%

                            <?php } else { ?>

                                POTONGAN Rp
                                <?php echo number_format($promo['nilai_diskon'], 0, ',', '.'); ?>

                            <?php } ?>

                        </span>


                        <h3>
                            <?php echo htmlspecialchars($promo['nama_promo']); ?>
                        </h3>


                        <p>

                            <?php if (!empty($promo['nama_produk'])) { ?>

                                Promo berlaku untuk produk
                                <?php echo htmlspecialchars($promo['nama_produk']); ?>.

                            <?php } else { ?>

                                Promo berlaku untuk semua produk ChocoLush.

                            <?php } ?>

                        </p>


                        <small>
                            Berlaku sampai
                            <?php echo date('d-m-Y', strtotime($promo['tanggal_berakhir'])); ?>
                        </small>


                        <a href="#produk">
                            Belanja Sekarang →
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="promo-card promo-card-cream">

                <div class="promo-icon">
                    🍓
                </div>

                <div>

                    <span class="promo-label">
                        BELUM ADA PROMO
                    </span>

                    <h3>
                        Nantikan Promo Berikutnya
                    </h3>

                    <p>
                        Admin belum membuat promo yang aktif saat ini.
                    </p>

                    <a href="#produk">
                        Lihat Produk →
                    </a>

                </div>

            </div>

        <?php } ?>

    </div>

</section>

<!-- =========================
     HERO
========================= -->

<section class="hero">

    <div>

        <h1>
            Sweet Chocolate
            For Every Moment 🍫
        </h1>


        <p>
            Nikmati berbagai macam produk
            cokelat lezat dari ChocoLush.
        </p>


        <a
            href="#produk"
            class="hero-button"
        >
            Belanja Sekarang
        </a>

    </div>

</section>



<!-- =========================
     PRODUK
========================= -->

<section
    class="products"
    id="produk"
>


    <h2>
        Produk ChocoLush
    </h2>


    <p class="product-subtitle">
        Pilihan cokelat lezat untuk menemani
        setiap momen kamu.
    </p>



    <div class="product-container">


        <?php

        if (mysqli_num_rows($products) > 0) {

            while ($product = mysqli_fetch_assoc($products)) {

        ?>


            <!-- PRODUCT CARD -->

            <div class="product-card">


                <!-- GAMBAR -->

                <div class="product-image">


                    <?php if (!empty($product['gambar'])) { ?>

                        <img
                            src="../assets/img/produk/<?php echo htmlspecialchars($product['gambar']); ?>"
                            alt="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                        >

                    <?php } else { ?>

                        <span>
                            🍫
                        </span>

                    <?php } ?>


                </div>



                <!-- NAMA -->

                <h3>

                    <?php echo htmlspecialchars(
                        $product['nama_produk']
                    ); ?>

                </h3>



                <!-- DESKRIPSI -->

                <p>

                    <?php

                    $deskripsi =
                        $product['deskripsi'];

                    if (strlen($deskripsi) > 80) {

                        echo htmlspecialchars(
                            substr($deskripsi, 0, 80)
                        ) . "...";

                    } else {

                        echo htmlspecialchars(
                            $deskripsi
                        );

                    }

                    ?>

                </p>



                <!-- HARGA -->

                <h4>

                <?php
                $promoProduk = hargaPromoProduk(
                    $product['harga'],
                    $product['id'],
                    $daftarPromo
                );
                ?>

                <div class="harga-produk">

                    <?php if ($promoProduk['potongan'] > 0) { ?>

                        <del class="harga-normal">
                            Rp <?php echo number_format(
                                $promoProduk['harga_asli'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </del>

                        <p class="harga-promo">
                            Rp <?php echo number_format(
                                $promoProduk['harga_promo'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </p>

                        <span class="label-promo">
                            Hemat Rp <?php echo number_format(
                                $promoProduk['potongan'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </span>

                    <?php } else { ?>

                        <p class="harga-promo">
                            Rp <?php echo number_format(
                                $product['harga'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </p>

                    <?php } ?>

                </div>

                </h4>



                <!-- STOK -->

                <p class="stock">

                    Stok:
                    <?php echo $product['stok']; ?>

                </p>



                <!-- BUTTON -->

                <div class="product-buttons">


                    <a
                        href="detail_produk.php?id=<?php echo $product['id']; ?>"
                        class="btn-detail"
                    >
                        Lihat Detail
                    </a>

                    <!-- BUTTON WISHLIST -->
                    <?php if (in_array((int)$product['id'], $wishlist_ids)) { ?>

                        <button type="button" class="btn-wishlist-saved" disabled>
                            ♥ Tersimpan
                        </button>

                    <?php } else { ?>

                        <form action="tambah_wishlist.php" method="POST" class="wishlist-form">

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?php echo $product['id']; ?>"
                            >

                            <button type="submit" class="btn-wishlist">
                                ♡ Wishlist
                            </button>

                        </form>

                    <?php } ?>


                    <?php if ($product['stok'] > 0) { ?>

                        <a
                            href="detail_produk.php?id=<?php echo $product['id']; ?>"
                            class="btn-buy"
                        >
                            🛒 Tambah
                        </a>

                    <?php } else { ?>

                        <button
                            class="btn-disabled"
                            disabled
                        >
                            Stok Habis
                        </button>

                    <?php } ?>


                </div>


            </div>


        <?php

            }

        } else {

        ?>


            <div class="empty-product">

                <h3>
                    Belum ada produk
                </h3>

                <p>
                    Produk ChocoLush belum tersedia.
                </p>

            </div>


        <?php

        }

        ?>


    </div>

</section>


<!-- ========================================
     MENU FAVORIT
======================================== -->

<section class="menu-favorit">

    <div class="menu-favorit-container">

        <div class="menu-favorit-title">

            <h2>⭐ Menu Favorit</h2>

            <p>
                Produk yang paling banyak disukai customer
            </p>

        </div>


        <div class="favorit-container">

            <?php if (mysqli_num_rows($query_menu_favorit) > 0) { ?>

                <?php while ($favorit = mysqli_fetch_assoc($query_menu_favorit)) { ?>

                    <div class="favorit-card">

                        <div class="favorit-image">

                            <?php if (!empty($favorit['gambar'])) { ?>

                                <img
                                    src="../assets/img/produk/<?php echo htmlspecialchars($favorit['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($favorit['nama_produk']); ?>"
                                >

                            <?php } else { ?>

                                🍫

                            <?php } ?>

                        </div>


                        <div class="favorit-info">

                            <h3>
                                <?php echo htmlspecialchars($favorit['nama_produk']); ?>
                            </h3>

                            <p class="favorit-terjual">
                                ⭐ <?php echo $favorit['total_terjual']; ?>
                                terjual
                            </p>

                            <h4>
                                Rp <?php echo number_format(
                                    $favorit['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </h4>

                            <a
                                href="detail_produk.php?id=<?php echo $favorit['id']; ?>"
                                class="btn-favorit"
                            >
                                Lihat Produk
                            </a>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="favorit-empty">

                    <p>
                        Belum ada produk favorit.
                    </p>

                </div>

            <?php } ?>

        </div>

    </div>

</section>



<!-- =========================
     FOOTER
========================= -->



<!-- FLOATING FAQ -->
<a href="faq.php" class="floating-faq">
    <span>❓</span>
    <span>FAQ</span>
</a>


<!-- FOOTER CHOCOLUSH -->
<footer class="footer-chocolush">

    <div class="footer-container">

        <div class="footer-brand">
            <h2>🍫 ChocoLush</h2>
            <p>Sweet Chocolate For Every Moment.</p>
            <p>Nikmati kelezatan dessert cokelat
            untuk setiap momen spesialmu.</p>
        </div>

        <div class="footer-menu">
            <h3>Informasi</h3>
            <a href="tentang_kami.php">Tentang Kami</a>
            <a href="blog.php">Blog & Berita</a>
            <a href="faq.php">FAQ</a>
        </div>

        <div class="footer-menu">
            <h3>Bantuan & Kebijakan</h3>
            <a href="syarat_ketentuan.php">
                Syarat & Ketentuan
            </a>
            <a href="kebijakan_privasi.php">
                Kebijakan Privasi
            </a>
            <a href="kebijakan_pengiriman.php">
                Kebijakan Pengiriman
            </a>
            <a href="kebijakan_pembatalan.php">
                Kebijakan Pembatalan
            </a>
        </div>

        <div class="footer-menu">
            <h3>Hubungi Kami</h3>
            <p>✉ chocolush@gmail.com</p>
            <p>☎ 087772209130</p>
            <p>💗 Customer Service ChocoLush</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 ChocoLush. All Rights Reserved.</p>
    </div>

</footer>

<style>
.footer-chocolush {
    background: #754343;
    color: white;
    padding: 45px 6% 20px;
    margin-top: 60px;
}

.footer-container {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1.5fr 1.2fr;
    gap: 35px;
    max-width: 1400px;
    margin: auto;
}

.footer-brand h2 {
    font-size: 27px;
    margin-top: 0;
}

.footer-brand p,
.footer-menu p {
    color: #f5dfe2;
    line-height: 1.7;
    font-size: 14px;
}

.footer-menu h3 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 17px;
}

.footer-menu a {
    display: block;
    color: #f5dfe2;
    text-decoration: none;
    margin-bottom: 13px;
    font-size: 14px;
}

.footer-menu a:hover {
    color: #ffb6c8;
    text-decoration: underline;
}

.footer-bottom {
    border-top: 1px solid #a77a7a;
    margin-top: 35px;
    padding-top: 15px;
    text-align: center;
    color: #f5dfe2;
    font-size: 13px;
}

@media(max-width: 768px) {
    .footer-container {
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
}

@media(max-width: 480px) {
    .footer-container {
        grid-template-columns: 1fr;
    }
}
<style>
/* TOMBOL WISHLIST */
.wishlist-form {
    margin: 0;
}

.btn-wishlist {
    background: #fff0f4;
    color: #a65c70;
    border: 1px solid #e8b5c3;
    border-radius: 20px;
    padding: 10px 14px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.btn-wishlist:hover {
    background: #a65c70;
    color: white;
}

/* PRODUK SUDAH DISIMPAN */
.btn-wishlist-saved {
    background: #f8dce5;
    color: #a65c70;
    border: 1px solid #e8b5c3;
    border-radius: 20px;
    padding: 10px 14px;
    font-weight: bold;
    cursor: default;
}
/* TOMBOL PRODUK AGAR SERAGAM */
.product-card .btn-detail,
.product-card .btn-wishlist,
.product-card .btn-tambah,
.product-card .btn-cart,
.product-card button,
.product-card a {
    border-radius: 50px !important;
    min-height: 35px;
    padding: 9px 15px !important;
    font-size: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
}
</style>

</body>
</html>

</body>

</html>