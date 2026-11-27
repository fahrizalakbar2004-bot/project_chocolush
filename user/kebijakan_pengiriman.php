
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

<title>Kebijakan Pengiriman - ChocoLush</title>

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

.shipping-container {
    max-width: 1450px;
    margin: 55px auto;
    padding: 0 35px;
}

.shipping-header {
    text-align: center;
    margin-bottom: 45px;
}

.shipping-header h1 {
    font-size: 38px;
    color: #784343;
    margin-bottom: 18px;
}

.shipping-header p {
    font-size: 17px;
    line-height: 1.8;
    color: #755454;
}

.shipping-content {
    background: white;
    padding: 45px 55px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(120,67,67,0.10);
}

.shipping-content section {
    margin-bottom: 30px;
    padding-bottom: 25px;
    border-bottom: 1px solid #f1dddd;
}

.shipping-content h2 {
    font-size: 23px;
    color: #784343;
    margin-bottom: 15px;
}

.shipping-content p {
    font-size: 16px;
    line-height: 1.9;
    text-align: justify;
}

.shipping-content ul {
    padding-left: 30px;
}

.shipping-content li {
    font-size: 16px;
    line-height: 1.9;
    margin-bottom: 5px;
}

.contact-info {
    margin-top: 12px;
}

.shipping-note {
    background: #fff0f3;
    border-left: 5px solid #d8758b;
    padding: 22px;
    border-radius: 8px;
    text-align: center;
}

.shipping-note p {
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
    .shipping-container {
        padding: 0 15px;
        margin: 35px auto;
    }

    .shipping-header h1 {
        font-size: 28px;
    }

    .shipping-content {
        padding: 25px 20px;
    }

    .shipping-content h2 {
        font-size: 19px;
    }

    .shipping-content p,
    .shipping-content li {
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

<!-- ================= KONTEN KEBIJAKAN PENGIRIMAN ================= -->

<main class="shipping-container">

    <div class="shipping-header">

        <h1>Kebijakan Pengiriman</h1>

        <p>Informasi Pengambilan dan Pengiriman Pesanan ChocoLush</p>

        <p>
            ChocoLush memberikan kemudahan kepada pelanggan
            dalam menerima pesanan, baik melalui pengambilan
            secara langsung maupun menggunakan jasa ojek online.
        </p>

    </div>

    <div class="shipping-content">

        <section>
            <h2>1. Pilihan Pengiriman</h2>

            <p>
                ChocoLush menyediakan pilihan pengambilan pesanan
                untuk memudahkan pelanggan mendapatkan produk
                yang telah dipesan. Pelanggan dapat memilih:
            </p>

            <ul>
                <li><b>Ambil Sendiri:</b> Pelanggan datang langsung ke lokasi ChocoLush untuk mengambil pesanan sesuai waktu yang telah disepakati.</li>

                <li><b>Ojek Online:</b> Pelanggan dapat menggunakan jasa ojek online untuk mengambil dan mengantarkan pesanan ke alamat tujuan.</li>
            </ul>
        </section>

        <section>
            <h2>2. Proses Pengambilan Pesanan</h2>

            <p>
                Setiap pesanan akan dipersiapkan oleh admin
                setelah pesanan dikonfirmasi dan pembayaran
                berhasil diverifikasi.
            </p>

            <ul>
                <li>Pelanggan melakukan pemesanan melalui website ChocoLush.</li>
                <li>Admin memeriksa dan memproses pesanan.</li>
                <li>Pelanggan menunggu informasi bahwa pesanan sudah siap.</li>
                <li>Pelanggan dapat mengambil pesanan langsung atau mengirimkan ojek online sesuai pilihan yang tersedia.</li>
            </ul>
        </section>

        <section>
            <h2>3. Pengiriman Menggunakan Ojek Online</h2>

            <p>
                Pelanggan yang memilih menggunakan jasa ojek online
                dapat memesan pengemudi melalui aplikasi penyedia
                layanan transportasi online.
            </p>

            <ul>
                <li>Pelanggan bertanggung jawab melakukan pemesanan ojek online.</li>
                <li>Pelanggan harus memberikan alamat tujuan yang benar kepada pengemudi.</li>
                <li>Pelanggan perlu memastikan pesanan sudah siap sebelum pengemudi datang mengambilnya.</li>
                <li>Biaya pengiriman menjadi tanggung jawab pelanggan.</li>
                <li>Pengiriman mengikuti ketentuan dari penyedia jasa ojek online yang digunakan.</li>
            </ul>
        </section>

        <section>
            <h2>4. Alamat dan Informasi Pengambilan</h2>

            <p>
                Pelanggan wajib memastikan informasi alamat
                pengiriman atau lokasi pengambilan sudah benar
                dan lengkap. Kesalahan dalam memberikan informasi
                dapat menyebabkan keterlambatan atau kendala
                dalam proses pengiriman.
            </p>
        </section>

        <section>
            <h2>5. Waktu Pengiriman dan Pengambilan</h2>

            <p>
                Waktu pengambilan disesuaikan dengan kesiapan
                produk dan informasi yang diberikan oleh admin.
                Pelanggan disarankan menunggu konfirmasi dari admin
                sebelum datang mengambil pesanan atau mengirimkan
                pengemudi ojek online.
            </p>
        </section>

        <section>
            <h2>6. Kondisi Produk Saat Diterima</h2>

            <p>
                ChocoLush berusaha menyiapkan dan mengemas produk
                dengan baik sebelum diserahkan kepada pelanggan
                atau pengemudi ojek online. Pelanggan disarankan
                memeriksa kondisi produk setelah diterima.
            </p>
        </section>

        <section>
            <h2>7. Keterlambatan Pengiriman</h2>

            <p>
                Keterlambatan dapat terjadi karena kondisi lalu
                lintas, cuaca, antrean, atau kendala dari pihak
                penyedia jasa pengiriman. Pelanggan dapat
                menghubungi Customer Service ChocoLush apabila
                mengalami kendala terkait kesiapan pesanan.
            </p>
        </section>

        <section>
            <h2>8. Kendala Pengiriman</h2>

            <p>
                Apabila terjadi kesalahan pengambilan, pesanan
                tidak diterima, atau terdapat kendala lainnya,
                pelanggan dapat segera menghubungi Customer Service
                ChocoLush dengan menyertakan informasi pesanan
                agar dapat dilakukan pemeriksaan lebih lanjut.
            </p>
        </section>

        <section>
            <h2>9. Hubungi Kami</h2>

            <p>
                Jika pelanggan memiliki pertanyaan atau mengalami
                kendala mengenai pengambilan dan pengiriman pesanan,
                silakan menghubungi Customer Service ChocoLush:
            </p>

            <div class="contact-info">
                <p>✉️ Email: chocolush@gmail.com</p>
                <p>☎️ Telepon: 087772209130</p>
                <p>💗 Customer Service ChocoLush</p>
            </div>

        </section>

        <div class="shipping-note">
            <p>
                Terima kasih telah mempercayakan pesananmu
                kepada ChocoLush.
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
