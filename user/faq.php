
<?php
session_start();

// Cek login customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FAQ - ChocoLush</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff7f8;
            font-family: Arial, sans-serif;
            color: #633f3f;
        }

        /* NAVBAR */
        .faq-navbar {
            background: white;
            padding: 20px 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            flex-wrap: wrap;
            gap: 15px;
        }

        .faq-logo {
            font-size: 30px;
            font-weight: bold;
            color: #754343;
        }

        .faq-menu {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .faq-menu a {
            text-decoration: none;
            color: #633f3f;
            font-weight: bold;
        }

        .faq-menu a:hover {
            color: #d56882;
        }

        /* HERO FAQ */
        .faq-hero {
            max-width: 1250px;
            margin: 40px auto;
            padding: 55px 6%;
            background: linear-gradient(120deg, #754343, #d56882);
            border-radius: 30px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .faq-hero-content {
            max-width: 650px;
        }

        .faq-label {
            background: white;
            color: #d56882;
            padding: 9px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }

        .faq-hero h1 {
            font-size: 42px;
            margin: 22px 0 12px;
        }

        .faq-hero p {
            font-size: 17px;
            line-height: 1.8;
        }

        .faq-illustration {
            font-size: 110px;
            background: rgba(255,255,255,.18);
            width: 190px;
            height: 190px;
            border-radius: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(5deg);
            flex-shrink: 0;
        }

        /* SEARCH */
        .faq-search {
            max-width: 650px;
            margin: 40px auto;
            padding: 0 20px;
            text-align: center;
        }

        .faq-search h2 {
            font-size: 28px;
        }

        .faq-search input {
            width: 100%;
            padding: 17px 20px;
            border: 1px solid #edc4cc;
            border-radius: 30px;
            font-size: 15px;
            outline: none;
            margin-top: 15px;
        }

        .faq-search input:focus {
            border-color: #d56882;
        }

        /* FAQ CONTENT */
        .faq-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .faq-category {
            margin-bottom: 35px;
        }

        .faq-category h2 {
            font-size: 22px;
            margin-bottom: 18px;
            color: #754343;
        }

        .faq-item {
            background: white;
            border: 1px solid #f2d5da;
            border-radius: 14px;
            margin-bottom: 13px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,.03);
        }

        .faq-item summary {
            padding: 19px 22px;
            cursor: pointer;
            font-weight: bold;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary::after {
            content: "+";
            font-size: 24px;
            color: #d56882;
        }

        .faq-item[open] summary::after {
            content: "−";
        }

        .faq-answer {
            padding: 0 22px 20px;
            color: #806767;
            line-height: 1.8;
            font-size: 14px;
        }

        .faq-item summary:hover {
            color: #d56882;
        }

        .faq-empty {
            display: none;
            text-align: center;
            padding: 20px;
            color: #997777;
        }

        /* CONTACT */
        .faq-contact {
            max-width: 1000px;
            margin: 60px auto;
            padding: 40px 25px;
            text-align: center;
            background: #fce8ec;
            border-radius: 25px;
        }

        .faq-contact h2 {
            color: #754343;
        }

        .faq-contact p {
            line-height: 1.8;
        }

        .faq-contact a {
            display: inline-block;
            margin-top: 12px;
            padding: 13px 25px;
            background: #754343;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
        }

        .faq-contact a:hover {
            background: #d56882;
        }

        /* FOOTER */
        .faq-footer {
            background: #754343;
            color: white;
            text-align: center;
            padding: 25px;
            line-height: 1.8;
        }

        .faq-footer a {
            color: white;
        }

        @media(max-width: 768px) {
            .faq-navbar {
                justify-content: center;
            }

            .faq-menu {
                justify-content: center;
                gap: 15px;
            }

            .faq-hero {
                margin: 20px;
                padding: 35px 25px;
                flex-direction: column;
                text-align: center;
            }

            .faq-hero h1 {
                font-size: 30px;
            }

            .faq-illustration {
                width: 130px;
                height: 130px;
                font-size: 75px;
            }

            .faq-search h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="faq-navbar">

    <div class="faq-logo">
        🍫 ChocoLush
    </div>

    <div class="faq-menu">
        <a href="user.php">Home</a>
        <a href="blog.php">Blog & Berita</a>
        <a href="tentang_kami.php">Tentang Kami</a>
        <a href="user.php#produk">Produk</a>
        <a href="keranjang.php">🛒 Keranjang</a>
        <a href="pesanan.php">Pesanan Saya</a>
    </div>

</nav>

<!-- HERO FAQ -->
<section class="faq-hero">

    <div class="faq-hero-content">

        <span class="faq-label">
            💗 BANTUAN CHOCOLUSH
        </span>

        <h1>
            Frequently Asked Questions
        </h1>

        <p>
            Punya pertanyaan tentang ChocoLush?
            Temukan jawaban seputar produk, pemesanan,
            pembayaran, pengiriman, dan promo favoritmu
            di sini!
        </p>

    </div>

    <div class="faq-illustration">
        🍓
    </div>

</section>

<!-- SEARCH FAQ -->
<section class="faq-search">

    <h2>Ada yang ingin kamu tanyakan? 💬</h2>

    <p>
        Cari jawaban dengan mengetik pertanyaanmu.
    </p>

    <input
        type="text"
        id="searchFAQ"
        placeholder="🔍 Cari pertanyaan di sini..."
    >

</section>

<!-- DAFTAR FAQ -->
<main class="faq-container">

    <!-- KATEGORI PRODUK -->
    <section class="faq-category">

        <h2>🍫 Informasi Produk</h2>

        <details class="faq-item">
            <summary>Apa saja produk yang tersedia di ChocoLush?</summary>
            <div class="faq-answer">
                ChocoLush menyediakan berbagai pilihan dessert
                cokelat seperti chocolate strawberry, brownies,
                dan aneka dessert lainnya. Silakan kunjungi
                halaman Produk untuk melihat menu yang tersedia.
            </div>
        </details>

        <details class="faq-item">
            <summary>Apakah produk ChocoLush selalu tersedia?</summary>
            <div class="faq-answer">
                Ketersediaan produk mengikuti stok yang tersedia.
                Kamu dapat melihat informasi stok pada halaman
                detail produk sebelum melakukan pemesanan.
            </div>
        </details>

        <details class="faq-item">
            <summary>Bagaimana cara mengetahui harga produk?</summary>
            <div class="faq-answer">
                Harga setiap produk dapat dilihat langsung
                pada halaman Produk ChocoLush.
            </div>
        </details>

    </section>

    <!-- KATEGORI PEMESANAN -->
    <section class="faq-category">

        <h2>🛒 Pemesanan</h2>

        <details class="faq-item">
            <summary>Bagaimana cara memesan produk ChocoLush?</summary>
            <div class="faq-answer">
                Pilih produk yang kamu inginkan, kemudian klik
                tombol Tambah untuk memasukkannya ke keranjang.
                Setelah itu buka halaman Keranjang dan lanjutkan
                proses checkout.
            </div>
        </details>

        <details class="faq-item">
            <summary>Bagaimana cara melihat pesanan saya?</summary>
            <div class="faq-answer">
                Kamu dapat membuka menu Pesanan Saya untuk
                melihat informasi dan status pesanan yang
                sudah dilakukan.
            </div>
        </details>

        <details class="faq-item">
            <summary>Apakah saya bisa membatalkan pesanan?</summary>
            <div class="faq-answer">
                Pembatalan pesanan mengikuti ketentuan dan
                status pesanan yang berlaku. Silakan hubungi
                admin ChocoLush untuk mendapatkan bantuan.
            </div>
        </details>

    </section>

    <!-- KATEGORI PEMBAYARAN -->
    <section class="faq-category">

        <h2>💳 Pembayaran</h2>

        <details class="faq-item">
            <summary>Metode pembayaran apa yang tersedia?</summary>
            <div class="faq-answer">
                Pilihan metode pembayaran dapat dilihat pada
                halaman checkout sesuai metode yang tersedia
                di sistem ChocoLush.
            </div>
        </details>

        <details class="faq-item">
            <summary>Bagaimana jika pembayaran mengalami kendala?</summary>
            <div class="faq-answer">
                Periksa kembali informasi pembayaran dan
                status transaksi. Jika masalah masih terjadi,
                hubungi admin ChocoLush.
            </div>
        </details>

    </section>

    <!-- KATEGORI PENGIRIMAN -->
    <section class="faq-category">

        <h2>📦 Pengiriman</h2>

        <details class="faq-item">
            <summary>Bagaimana cara mengetahui status pengiriman?</summary>
            <div class="faq-answer">
                Kamu dapat memeriksa perkembangan pesanan
                melalui menu Pesanan Saya atau fitur pelacakan
                pesanan yang tersedia.
            </div>
        </details>

        <details class="faq-item">
            <summary>Bagaimana jika pesanan belum diterima?</summary>
            <div class="faq-answer">
                Periksa status pesanan terlebih dahulu.
                Jika pesanan belum diterima sesuai informasi
                yang diberikan, silakan hubungi admin ChocoLush.
            </div>
        </details>

    </section>

    <!-- KATEGORI PROMO -->
    <section class="faq-category">

        <h2>🎁 Promo & Diskon</h2>

        <details class="faq-item">
            <summary>Apakah ChocoLush menyediakan promo?</summary>
            <div class="faq-answer">
                Ya! ChocoLush menyediakan informasi promo
                dan penawaran khusus. Kamu dapat melihatnya
                melalui halaman Home dan bagian Promo ChocoLush.
            </div>
        </details>

        <details class="faq-item">
            <summary>Bagaimana cara menggunakan promo?</summary>
            <div class="faq-answer">
                Periksa ketentuan promo yang berlaku dan
                ikuti informasi penggunaan promo pada
                halaman produk atau checkout.
            </div>
        </details>

    </section>

    <div class="faq-empty" id="faqEmpty">
        <h3>😢 Pertanyaan tidak ditemukan</h3>
        <p>Coba gunakan kata kunci lainnya.</p>
    </div>

</main>

<!-- KONTAK CUSTOMER SERVICE -->
<section class="faq-contact">

    <h2>Masih Punya Pertanyaan? 💗</h2>

    <p>
        Jangan khawatir! Tim ChocoLush siap membantu
        menjawab pertanyaan dan memberikan informasi
        yang kamu butuhkan.
    </p>

    <p>
        ✉ chocolush@gmail.com
    </p>

    <p>
        ☎ 087772209130
    </p>

    <a href="mailto:chocolush@gmail.com">
        Hubungi ChocoLush
    </a>

</section>

<!-- FOOTER -->
<footer class="faq-footer">

    <h3>🍫 ChocoLush</h3>

    <p>
        Sweet Chocolate For Every Moment
    </p>

    <p>
        © 2026 ChocoLush. All Rights Reserved.
    </p>

</footer>

<!-- SEARCH FUNCTION -->
<script>

const searchFAQ = document.getElementById("searchFAQ");
const faqItems = document.querySelectorAll(".faq-item");
const faqCategories = document.querySelectorAll(".faq-category");
const faqEmpty = document.getElementById("faqEmpty");

searchFAQ.addEventListener("input", function() {

    const keyword = this.value.toLowerCase();
    let found = 0;

    faqCategories.forEach(category => {

        let categoryFound = 0;

        category.querySelectorAll(".faq-item").forEach(item => {

            const question = item.querySelector("summary").textContent.toLowerCase();
            const answer = item.querySelector(".faq-answer").textContent.toLowerCase();

            const match = question.includes(keyword) || answer.includes(keyword);

            item.style.display = match ? "block" : "none";

            if (match) {
                found++;
                categoryFound++;
            }

        });

        category.style.display = categoryFound > 0 ? "block" : "none";

    });

    faqEmpty.style.display = found === 0 ? "block" : "none";

});

// Tutup pertanyaan lain saat satu pertanyaan dibuka
faqItems.forEach(item => {

    item.addEventListener("toggle", function() {

        if (this.open) {

            faqItems.forEach(otherItem => {

                if (otherItem !== this) {
                    otherItem.open = false;
                }

            });

        }

    });

});

</script>

</body>
</html>
