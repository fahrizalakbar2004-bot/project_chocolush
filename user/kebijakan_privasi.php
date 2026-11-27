
<?php
session_start();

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

<title>Kebijakan Privasi - ChocoLush</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #fff7f8;
    color: #654242;
}

/* ================= NAVBAR ================= */

.navbar {
    width: 100%;
    min-height: 78px;
    background: white;
    padding: 12px 55px;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;

    box-shadow: 0 2px 10px rgba(0,0,0,0.08);

    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    font-size: 30px;
    font-weight: bold;
    color: #784343;
    white-space: nowrap;
    flex-shrink: 0;
}

.navbar nav {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 20px;
    flex: 1;
    white-space: nowrap;
}

.navbar nav a {
    text-decoration: none;
    color: #642d37;
    font-size: 16px;
    font-weight: bold;
    white-space: nowrap;
    transition: 0.3s;
}

.navbar nav a:hover {
    color: #d8758b;
}

/* ================= KONTEN ================= */

.privacy-container {
    max-width: 1450px;
    margin: 55px auto;
    padding: 0 35px;
}

.privacy-header {
    text-align: center;
    margin-bottom: 45px;
}

.privacy-header h1 {
    font-size: 38px;
    color: #784343;
    margin-bottom: 18px;
}

.privacy-header p {
    font-size: 17px;
    line-height: 1.8;
    color: #755454;
}

.privacy-content {
    background: white;
    padding: 45px 55px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(120,67,67,0.10);
}

.privacy-content section {
    margin-bottom: 30px;
    padding-bottom: 25px;
    border-bottom: 1px solid #f1dddd;
}

.privacy-content h2 {
    font-size: 23px;
    color: #784343;
    margin-bottom: 15px;
}

.privacy-content p {
    font-size: 16px;
    line-height: 1.9;
    text-align: justify;
}

.privacy-content ul {
    padding-left: 30px;
}

.privacy-content li {
    font-size: 16px;
    line-height: 1.9;
    margin-bottom: 5px;
}

.contact-info {
    margin-top: 12px;
}

.privacy-note {
    background: #fff0f3;
    border-left: 5px solid #d8758b;
    padding: 22px;
    border-radius: 8px;
    text-align: center;
}

.privacy-note p {
    text-align: center;
    font-weight: bold;
    color: #784343;
}

/* ================= FOOTER ================= */

.footer {
    background: #784343;
    color: white;
    padding: 55px 6% 25px;
}

.footer-content {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1.3fr 1.2fr;
    gap: 45px;
    padding-bottom: 50px;
}

.footer h2 {
    font-size: 30px;
    margin-bottom: 8px;
}

.footer h3 {
    font-size: 21px;
    margin-bottom: 25px;
}

.footer p {
    font-size: 16px;
    line-height: 1.9;
}

.footer a {
    display: block;
    color: white;
    text-decoration: none;
    margin-bottom: 15px;
    font-size: 16px;
}

.footer a:hover {
    color: #ffc2cf;
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.3);
    text-align: center;
    padding-top: 20px;
    font-size: 16px;
}

/* ================= RESPONSIVE ================= */

@media(max-width: 1200px) {
    .navbar {
        flex-direction: column;
        padding: 15px 25px;
        gap: 15px;
    }

    .navbar nav {
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .footer-content {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .privacy-container {
        padding: 0 15px;
        margin: 35px auto;
    }

    .privacy-header h1 {
        font-size: 28px;
    }

    .privacy-content {
        padding: 25px 20px;
    }

    .privacy-content h2 {
        font-size: 19px;
    }

    .privacy-content p,
    .privacy-content li {
        font-size: 14px;
    }

    .footer-content {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="logo">🍫 ChocoLush</div>

    <nav>
        <a href="blog.php">📰 Blog & Berita</a>
        <a href="tentang_kami.php">Tentang Kami</a>
        <a href="user.php">Home</a>
        <a href="produk.php">Produk</a>
        <a href="keranjang.php">🛒 Keranjang</a>
        <a href="pesanan.php">📦 Pesanan Saya</a>
        <a href="profile.php">Profile</a>
        <a href="../logout.php">Logout</a>
    </nav>

</header>

<!-- ================= KONTEN KEBIJAKAN PRIVASI ================= -->

<main class="privacy-container">

    <div class="privacy-header">

        <h1>Kebijakan Privasi</h1>

        <p>Privasi Pelanggan ChocoLush</p>

        <p>
            Kami menghargai privasi setiap pelanggan.
            Halaman ini menjelaskan bagaimana ChocoLush
            mengelola informasi pelanggan saat menggunakan
            website dan melakukan pemesanan.
        </p>

    </div>

    <div class="privacy-content">

        <section>
            <h2>1. Informasi yang Kami Kumpulkan</h2>

            <p>
                Dalam menggunakan layanan ChocoLush, terdapat
                beberapa informasi pelanggan yang dapat dikumpulkan
                untuk mendukung proses pendaftaran, pemesanan,
                dan pelayanan.
            </p>

            <ul>
                <li>Nama lengkap pelanggan.</li>
                <li>Username dan informasi akun.</li>
                <li>Alamat email dan nomor telepon.</li>
                <li>Alamat pengiriman atau informasi pengambilan pesanan jika diperlukan.</li>
                <li>Informasi produk dan riwayat transaksi.</li>
            </ul>
        </section>

        <section>
            <h2>2. Penggunaan Informasi Pelanggan</h2>

            <p>
                Informasi yang diberikan pelanggan digunakan
                untuk mendukung kegiatan operasional dan meningkatkan
                kualitas pelayanan ChocoLush, antara lain:
            </p>

            <ul>
                <li>Membantu proses pendaftaran dan pengelolaan akun pelanggan.</li>
                <li>Memproses pesanan produk yang dilakukan pelanggan.</li>
                <li>Menghubungi pelanggan terkait informasi pesanan.</li>
                <li>Membantu proses pembayaran dan verifikasi transaksi.</li>
                <li>Memberikan informasi promo dan penawaran produk.</li>
                <li>Meningkatkan kualitas layanan website ChocoLush.</li>
            </ul>
        </section>

        <section>
            <h2>3. Perlindungan Data Pelanggan</h2>

            <p>
                ChocoLush berupaya menjaga keamanan informasi
                pelanggan agar tidak disalahgunakan oleh pihak
                yang tidak bertanggung jawab. Kami berusaha
                melindungi informasi akun dan data transaksi
                yang tersimpan dalam sistem.
            </p>
        </section>

        <section>
            <h2>4. Kerahasiaan Informasi</h2>

            <p>
                Informasi pribadi pelanggan tidak boleh digunakan
                secara sembarangan. ChocoLush tidak bermaksud
                memperjualbelikan data pribadi pelanggan.
                Informasi hanya digunakan untuk kebutuhan pelayanan
                dan operasional website sesuai tujuan pengumpulannya.
            </p>
        </section>

        <section>
            <h2>5. Penggunaan Cookie</h2>

            <p>
                Website ChocoLush dapat menggunakan teknologi
                penyimpanan data seperti session untuk membantu
                menjaga status login dan mendukung fungsi website.
                Teknologi tersebut membantu pelanggan menggunakan
                layanan dengan lebih nyaman.
            </p>
        </section>

        <section>
            <h2>6. Penyimpanan Data</h2>

            <p>
                Informasi pelanggan disimpan selama masih diperlukan
                untuk kepentingan pengelolaan akun, pemrosesan pesanan,
                transaksi, dan kebutuhan operasional ChocoLush.
                Data akan dikelola sesuai kebutuhan dan ketentuan
                perlindungan data yang berlaku.
            </p>
        </section>

        <section>
            <h2>7. Hak Pelanggan</h2>

            <p>
                Setiap pelanggan memiliki hak untuk menjaga
                dan mengelola informasi pribadinya. Pelanggan
                dapat melakukan hal-hal berikut:
            </p>

            <ul>
                <li>Memeriksa informasi akun yang dimiliki.</li>
                <li>Memperbarui informasi pribadi apabila terdapat perubahan.</li>
                <li>Menjaga kerahasiaan username dan password.</li>
                <li>Menghubungi Customer Service apabila terdapat kesalahan data.</li>
                <li>Mengajukan pertanyaan terkait penggunaan informasi pribadi.</li>
            </ul>
        </section>

        <section>
            <h2>8. Perubahan Kebijakan Privasi</h2>

            <p>
                ChocoLush dapat memperbarui kebijakan privasi
                sewaktu-waktu apabila terdapat perubahan pada
                layanan atau kebutuhan operasional. Setiap perubahan
                akan diinformasikan melalui halaman kebijakan privasi
                pada website ini.
            </p>
        </section>

        <section>
            <h2>9. Hubungi Kami</h2>

            <p>
                Apabila pelanggan memiliki pertanyaan, keluhan,
                atau ingin mengetahui lebih lanjut mengenai
                kebijakan privasi, silakan menghubungi
                Customer Service ChocoLush melalui:
            </p>

            <div class="contact-info">
                <p>✉️ Email: chocolush@gmail.com</p>
                <p>☎️ Telepon: 087772209130</p>
                <p>💗 Customer Service ChocoLush</p>
            </div>

        </section>

        <div class="privacy-note">
            <p>
                ChocoLush menghargai privasi dan kepercayaan
                setiap pelanggan.
                Sweet Chocolate For Every Moment!
            </p>
        </div>

    </div>

</main>

<!-- ================= FOOTER ================= -->

<footer class="footer">

    <div class="footer-content">

        <div>
            <h2>🍫 ChocoLush</h2>
            <p>Sweet Chocolate For Every Moment.</p>
            <p>
                Nikmati kelezatan dessert cokelat untuk setiap
                momen spesialmu.
            </p>
        </div>

        <div>
            <h3>Informasi</h3>
            <a href="tentang_kami.php">Tentang Kami</a>
            <a href="blog.php">Blog & Berita</a>
            <a href="faq.php">FAQ</a>
        </div>

        <div>
            <h3>Bantuan & Kebijakan</h3>
            <a href="syarat_ketentuan.php">Syarat & Ketentuan</a>
            <a href="kebijakan_privasi.php">Kebijakan Privasi</a>
            <a href="kebijakan_pengiriman.php">Kebijakan Pengiriman</a>
            <a href="kebijakan_pembatalan.php">Kebijakan Pembatalan</a>
        </div>

        <div>
            <h3>Hubungi Kami</h3>
            <p>✉️ chocolush@gmail.com</p>
            <p>☎️ 087772209130</p>
            <p>💗 Customer Service ChocoLush</p>
        </div>

    </div>

    <div class="footer-bottom">
        © 2026 ChocoLush. All Rights Reserved.
    </div>

</footer>

</body>
</html>
