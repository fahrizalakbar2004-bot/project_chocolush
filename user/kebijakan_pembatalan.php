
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

<title>Kebijakan Pembatalan - ChocoLush</title>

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

.cancel-container {
    max-width: 1450px;
    margin: 55px auto;
    padding: 0 35px;
}

.cancel-header {
    text-align: center;
    margin-bottom: 45px;
}

.cancel-header h1 {
    font-size: 38px;
    color: #784343;
    margin-bottom: 18px;
}

.cancel-header p {
    font-size: 17px;
    line-height: 1.8;
    color: #755454;
}

.cancel-content {
    background: white;
    padding: 45px 55px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(120,67,67,0.10);
}

.cancel-content section {
    margin-bottom: 30px;
    padding-bottom: 25px;
    border-bottom: 1px solid #f1dddd;
}

.cancel-content h2 {
    font-size: 23px;
    color: #784343;
    margin-bottom: 15px;
}

.cancel-content p {
    font-size: 16px;
    line-height: 1.9;
    text-align: justify;
}

.cancel-content ul {
    padding-left: 30px;
}

.cancel-content li {
    font-size: 16px;
    line-height: 1.9;
    margin-bottom: 5px;
}

.contact-info {
    margin-top: 12px;
}

.cancel-note {
    background: #fff0f3;
    border-left: 5px solid #d8758b;
    padding: 22px;
    border-radius: 8px;
    text-align: center;
}

.cancel-note p {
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
    .cancel-container {
        padding: 0 15px;
        margin: 35px auto;
    }

    .cancel-header h1 {
        font-size: 28px;
    }

    .cancel-content {
        padding: 25px 20px;
    }

    .cancel-content h2 {
        font-size: 19px;
    }

    .cancel-content p,
    .cancel-content li {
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

<!-- ================= KONTEN KEBIJAKAN PEMBATALAN ================= -->

<main class="cancel-container">

    <div class="cancel-header">

        <h1>Kebijakan Pembatalan</h1>

        <p>Ketentuan Pembatalan Pesanan ChocoLush</p>

        <p>
            ChocoLush memberikan informasi mengenai ketentuan
            pembatalan pesanan agar pelanggan memahami proses
            dan aturan yang berlaku sebelum melakukan pemesanan.
        </p>

    </div>

    <div class="cancel-content">

        <section>
            <h2>1. Ketentuan Umum Pembatalan</h2>

            <p>
                Pembatalan pesanan merupakan proses pengajuan
                untuk membatalkan transaksi yang telah dilakukan
                pelanggan melalui website ChocoLush. Setiap
                pengajuan pembatalan akan disesuaikan dengan
                status pesanan yang sedang berjalan.
            </p>
        </section>

        <section>
            <h2>2. Syarat Pembatalan Pesanan</h2>

            <p>
                Pelanggan dapat mengajukan pembatalan dengan
                memperhatikan beberapa ketentuan berikut:
            </p>

            <ul>
                <li>Pelanggan harus memiliki informasi pesanan yang benar.</li>
                <li>Pengajuan pembatalan dilakukan melalui sistem atau dengan menghubungi admin.</li>
                <li>Pelanggan wajib memberikan alasan pembatalan.</li>
                <li>Pengajuan pembatalan akan diperiksa oleh admin.</li>
                <li>Persetujuan pembatalan menyesuaikan kondisi dan status pesanan.</li>
            </ul>
        </section>

        <section>
            <h2>3. Pembatalan Berdasarkan Status Pesanan</h2>

            <p>
                Ketentuan pembatalan disesuaikan dengan proses
                pengerjaan pesanan, yaitu:
            </p>

            <ul>
                <li><b>Menunggu Pembayaran:</b> Pesanan dapat dibatalkan sesuai ketentuan sistem.</li>
                <li><b>Menunggu Konfirmasi:</b> Pelanggan dapat mengajukan pembatalan untuk diperiksa admin.</li>
                <li><b>Diproses:</b> Pembatalan perlu mendapatkan persetujuan admin karena pesanan mungkin sudah disiapkan.</li>
                <li><b>Selesai:</b> Pesanan yang sudah selesai tidak dapat dibatalkan melalui proses pembatalan biasa.</li>
            </ul>
        </section>

        <section>
            <h2>4. Prosedur Pengajuan Pembatalan</h2>

            <p>
                Untuk mengajukan pembatalan pesanan, pelanggan
                dapat mengikuti langkah-langkah berikut:
            </p>

            <ul>
                <li>Login ke akun pelanggan ChocoLush.</li>
                <li>Buka halaman Pesanan Saya.</li>
                <li>Pilih pesanan yang ingin dibatalkan.</li>
                <li>Hubungi admin atau gunakan fitur pembatalan jika tersedia.</li>
                <li>Sampaikan alasan pembatalan pesanan.</li>
                <li>Tunggu pemeriksaan dan konfirmasi dari admin.</li>
            </ul>
        </section>

        <section>
            <h2>5. Ketentuan Pengembalian Dana</h2>

            <p>
                Apabila pelanggan telah melakukan pembayaran
                dan pembatalan disetujui oleh admin, pengembalian
                dana akan ditangani sesuai metode pembayaran
                dan hasil pemeriksaan transaksi.
            </p>

            <ul>
                <li>Pelanggan perlu memberikan bukti pembayaran apabila diminta.</li>
                <li>Admin akan melakukan pemeriksaan terhadap transaksi.</li>
                <li>Metode dan proses pengembalian dana akan diinformasikan kepada pelanggan.</li>
                <li>Pengembalian dana hanya dilakukan apabila memenuhi ketentuan yang berlaku.</li>
            </ul>
        </section>

        <section>
            <h2>6. Pembatalan oleh Pihak ChocoLush</h2>

            <p>
                ChocoLush dapat membatalkan pesanan apabila
                terdapat kondisi tertentu, seperti stok produk
                tidak tersedia, kesalahan informasi pesanan,
                atau kendala operasional yang menyebabkan pesanan
                tidak dapat diproses.
            </p>
            
            <p>
                Apabila pembatalan dilakukan oleh pihak ChocoLush,
                pelanggan akan mendapatkan informasi mengenai
                alasan pembatalan dan penyelesaian transaksi.
            </p>
        </section>

        <section>
            <h2>7. Pesanan yang Tidak Dapat Dibatalkan</h2>

            <p>
                Pesanan yang sudah selesai diproses, telah
                diserahkan kepada pelanggan, atau telah diterima
                oleh pelanggan tidak dapat dibatalkan melalui
                prosedur pembatalan biasa. Apabila terdapat
                masalah pada produk, pelanggan dapat menghubungi
                Customer Service untuk mendapatkan bantuan.
            </p>
        </section>

        <section>
            <h2>8. Hubungi Kami</h2>

            <p>
                Apabila pelanggan memiliki pertanyaan atau
                mengalami kendala terkait pembatalan pesanan,
                silakan menghubungi Customer Service ChocoLush:
            </p>

            <div class="contact-info">
                <p>✉️ Email: chocolush@gmail.com</p>
                <p>☎️ Telepon: 087772209130</p>
                <p>💗 Customer Service ChocoLush</p>
            </div>
        </section>

        <div class="cancel-note">
            <p>
                Terima kasih telah memahami kebijakan pembatalan
                pesanan ChocoLush.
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
