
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

<title>Syarat & Ketentuan - ChocoLush</title>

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

.terms-container {
    max-width: 1450px;
    margin: 55px auto;
    padding: 0 35px;
}

.terms-header {
    text-align: center;
    margin-bottom: 45px;
}

.terms-header h1 {
    font-size: 38px;
    color: #784343;
    margin-bottom: 18px;
}

.terms-header p {
    font-size: 17px;
    line-height: 1.8;
    color: #755454;
}

.terms-content {
    background: white;
    padding: 45px 55px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(120,67,67,0.10);
}

.terms-content section {
    margin-bottom: 30px;
    padding-bottom: 25px;
    border-bottom: 1px solid #f1dddd;
}

.terms-content h2 {
    font-size: 23px;
    color: #784343;
    margin-bottom: 15px;
}

.terms-content p {
    font-size: 16px;
    line-height: 1.9;
    text-align: justify;
}

.terms-content ul {
    padding-left: 30px;
}

.terms-content li {
    font-size: 16px;
    line-height: 1.9;
    margin-bottom: 5px;
}

.contact-info {
    margin-top: 12px;
}

.terms-note {
    background: #fff0f3;
    border-left: 5px solid #d8758b;
    padding: 22px;
    border-radius: 8px;
    text-align: center;
}

.terms-note p {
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

    .terms-container {
        padding: 0 15px;
        margin: 35px auto;
    }

    .terms-header h1 {
        font-size: 28px;
    }

    .terms-content {
        padding: 25px 20px;
    }

    .terms-content h2 {
        font-size: 19px;
    }

    .terms-content p,
    .terms-content li {
        font-size: 14px;
    }

    .footer-content {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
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

<!-- KONTEN SYARAT & KETENTUAN -->
<main class="terms-container">

    <div class="terms-header">
        <h1>Syarat & Ketentuan</h1>

        <p>Selamat datang di ChocoLush!</p>

        <p>
            Silakan membaca syarat dan ketentuan berikut sebelum
            melakukan pemesanan produk di website ChocoLush.
        </p>
    </div>

    <div class="terms-content">

        <section>
            <h2>1. Ketentuan Umum</h2>
            <p>
                ChocoLush merupakan website penjualan dessert cokelat
                yang menyediakan berbagai pilihan produk olahan cokelat
                dan buah. Dengan menggunakan website ini, pelanggan
                dianggap telah membaca dan menyetujui seluruh syarat
                dan ketentuan yang berlaku.
            </p>
        </section>

        <section>
            <h2>2. Ketentuan Pemesanan</h2>
            <ul>
                <li>Pelanggan harus memiliki akun untuk melakukan pemesanan.</li>
                <li>Pelanggan wajib mengisi informasi pemesanan dengan benar.</li>
                <li>Pelanggan dapat memilih produk dan jumlah yang diinginkan.</li>
                <li>Pesanan akan diproses setelah pelanggan menyelesaikan pembayaran.</li>
                <li>Pelanggan bertanggung jawab memeriksa kembali pesanan sebelum konfirmasi.</li>
            </ul>
        </section>

        <section>
            <h2>3. Ketentuan Pembayaran</h2>
            <ul>
                <li>Pembayaran dilakukan melalui metode yang tersedia pada website.</li>
                <li>Pelanggan wajib memastikan nominal pembayaran sesuai total pesanan.</li>
                <li>Bukti pembayaran harus diunggah apabila diminta oleh sistem.</li>
                <li>Pesanan diproses setelah pembayaran berhasil diverifikasi admin.</li>
            </ul>
        </section>

        <section>
            <h2>4. Ketentuan Pengambilan dan Pengiriman</h2>
            <ul>
                <li>Pelanggan dapat mengambil pesanan secara langsung sesuai informasi dari admin.</li>
                <li>Jika menggunakan jasa ojek online, pelanggan bertanggung jawab atas pemesanan dan biaya pengiriman, kecuali terdapat ketentuan lain.</li>
                <li>Pelanggan wajib memastikan alamat dan informasi pengambilan sudah benar.</li>
                <li>Keterlambatan dari pihak jasa pengiriman berada di luar kendali ChocoLush.</li>
            </ul>
        </section>

        <section>
            <h2>5. Ketentuan Pembatalan Pesanan</h2>
            <ul>
                <li>Pembatalan pesanan hanya dapat dilakukan sesuai status pesanan.</li>
                <li>Pesanan yang sudah diproses atau disiapkan mungkin tidak dapat dibatalkan.</li>
                <li>Pelanggan dapat menghubungi admin apabila terdapat kendala.</li>
            </ul>
        </section>

        <section>
            <h2>6. Promo dan Diskon</h2>
            <ul>
                <li>Promo berlaku sesuai periode yang telah ditentukan.</li>
                <li>Setiap promo memiliki syarat dan ketentuan yang berbeda.</li>
                <li>Promo tidak dapat digunakan setelah melewati masa berlaku.</li>
                <li>ChocoLush berhak mengubah atau mengakhiri promo sesuai kebijakan yang berlaku.</li>
            </ul>
        </section>

        <section>
            <h2>7. Keamanan Data Pelanggan</h2>
            <p>
                ChocoLush berupaya menjaga keamanan informasi pelanggan
                untuk keperluan akun dan pemesanan. Pelanggan diharapkan
                menjaga kerahasiaan username dan password masing-masing.
            </p>
        </section>

        <section>
            <h2>8. Perubahan Syarat dan Ketentuan</h2>
            <p>
                ChocoLush berhak memperbarui syarat dan ketentuan
                sewaktu-waktu sesuai kebutuhan. Setiap perubahan akan
                ditampilkan melalui halaman website ini.
            </p>
        </section>

        <section>
            <h2>9. Hubungi Kami</h2>
            <p>
                Apabila pelanggan memiliki pertanyaan atau mengalami
                kendala terkait syarat dan ketentuan, silakan menghubungi
                Customer Service ChocoLush melalui:
            </p>

            <div class="contact-info">
                <p>✉️ Email: chocolush@gmail.com</p>
                <p>☎️ Telepon: 087772209130</p>
                <p>💗 Customer Service ChocoLush</p>
            </div>
        </section>

        <div class="terms-note">
            <p>
                Terima kasih telah memilih ChocoLush.
                Sweet Chocolate For Every Moment!
            </p>
        </div>

    </div>
</main>

<!-- FOOTER -->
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
