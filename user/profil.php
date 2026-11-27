
<?php
session_start();
include "../config/database.php";

// CEK LOGIN CUSTOMER
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

// ID CUSTOMER
$user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;

// AMBIL DATA CUSTOMER
$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$user_id' LIMIT 1"
);

$user = mysqli_fetch_assoc($query);

$nama = $user['nama'] ?? $_SESSION['nama'] ?? 'Customer';
$email = $user['email'] ?? $_SESSION['email'] ?? '-';
$username = $user['username'] ?? '-';
$no_hp = $user['no_hp'] ?? $user['nomor_hp'] ?? $user['phone'] ?? '-';
$alamat = $user['alamat'] ?? '-';
$foto_profil = $user['foto_profil'] ?? '';

// PESANAN AKTIF
$query_pesanan_aktif = mysqli_query(
    $conn,
    "SELECT *
     FROM orders
     WHERE user_id='$user_id'
     AND status NOT IN ('Selesai', 'Dibatalkan')
     ORDER BY tanggal_pesanan DESC"
);

$total_pesanan_aktif = 0;
$pesanan_aktif = [];

if ($query_pesanan_aktif) {
    $total_pesanan_aktif = mysqli_num_rows($query_pesanan_aktif);

    while ($row = mysqli_fetch_assoc($query_pesanan_aktif)) {
        $pesanan_aktif[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya - ChocoLush</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <div class="logo">
        🍫 ChocoLush
    </div>

    <div class="menu">
        <a href="user.php">Home</a>
        <a href="user.php#produk">Produk</a>
        <a href="keranjang.php">🛒 Keranjang</a>
        <a href="pesanan.php">📦 Pesanan Saya</a>
        <a href="profil.php" class="active">👤 Profil</a>
        <a href="../logout.php">Logout</a>
    </div>

</nav>


<main class="profile-container">

    <!-- HEADER -->
    <div class="profile-header">
        <h1>Profil Saya 👤</h1>
        <p>Kelola akun dan lihat informasi pesanan kamu.</p>
    </div>


    <!-- INFORMASI PROFIL -->
    <section class="profile-card">

        <div class="profile-photo">

            <?php if (!empty($foto_profil)) { ?>

        <img
            src="../assets/img/profil/<?php echo htmlspecialchars($foto_profil); ?>"
            alt="Foto Profil"
            class="avatar-foto"
        >

        <?php } else { ?>

            <div class="avatar">👤</div>

        <?php } ?>

            <h2><?php echo htmlspecialchars($nama); ?></h2>

            <p>Customer ChocoLush</p>

            <span class="profile-member">
                ✨ Member ChocoLush
            </span>

        </div>


        <div class="profile-info">

            <div class="info-item">
                <span>👤 Nama Lengkap</span>
                <strong><?php echo htmlspecialchars($nama); ?></strong>
            </div>

            <div class="info-item">
                <span>📧 Email</span>
                <strong><?php echo htmlspecialchars($email); ?></strong>
            </div>

            <div class="info-item">
                <span>🔑 Username</span>
                <strong><?php echo htmlspecialchars($username); ?></strong>
            </div>

            <div class="info-item">
                <span>📱 Nomor HP</span>
                <strong><?php echo htmlspecialchars($no_hp); ?></strong>
            </div>

            <div class="info-item address">
                <span>📍 Alamat</span>
                <strong><?php echo htmlspecialchars($alamat); ?></strong>
            </div>

        </div>

    </section>


    <!-- STATUS PESANAN -->
    <section class="profile-order-section">

        <div class="profile-section-heading">
            <div>
                <h2>📦 Pesanan Aktif</h2>
                <p>Pantau pesanan yang sedang kamu proses.</p>
            </div>

            <a href="pesanan.php">Lihat Semua →</a>
        </div>


        <?php if ($total_pesanan_aktif > 0) { ?>

            <div class="active-order-list">

                <?php foreach ($pesanan_aktif as $order) { ?>

                    <div class="active-order-card">

                        <div class="active-order-icon">
                            📦
                        </div>

                        <div class="active-order-info">

                            <h3>
                                Pesanan #<?php echo $order['id']; ?>
                            </h3>

                            <p>
                                <?php echo date(
                                    'd M Y, H:i',
                                    strtotime($order['tanggal_pesanan'])
                                ); ?>
                            </p>

                            <span class="order-status">
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>

                        </div>

                        <div class="active-order-total">

                            <small>Total</small>

                            <strong>
                                Rp <?php echo number_format(
                                    $order['total_harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </strong>

                        </div>

                    </div>

                <?php } ?>

            </div>

        <?php } else { ?>

            <div class="no-active-order">
                <span>🍫</span>
                <p>Belum ada pesanan yang sedang diproses.</p>
                <a href="user.php">Mulai Belanja</a>
            </div>

        <?php } ?>

    </section>


    <!-- MENU PROFIL -->
    <section class="profile-menu-section">

        <div class="profile-section-heading">
            <div>
                <h2>⚙️ Pengaturan & Layanan</h2>
                <p>Kelola akun dan nikmati layanan ChocoLush.</p>
            </div>
        </div>


        <div class="profile-menu">


            <!-- EDIT PROFIL -->
            <a href="edit_profil.php" class="profile-menu-card">

                <div class="menu-icon">✏️</div>

                <div>
                    <h3>Edit Profil</h3>
                    <p>Ubah foto profil, nama, username, email, nomor HP, dan alamat.</p>
                </div>

                <span class="arrow">→</span>

            </a>


            <!-- UBAH PASSWORD -->
            <a href="ubah_password.php" class="profile-menu-card">

                <div class="menu-icon">🔒</div>

                <div>
                    <h3>Ubah Password</h3>
                    <p>Perbarui keamanan akun kamu.</p>
                </div>

                <span class="arrow">→</span>

            </a>


            <!-- RIWAYAT PESANAN -->
            <a href="pesanan.php" class="profile-menu-card">

                <div class="menu-icon">📦</div>

                <div>
                    <h3>Riwayat Pesanan</h3>
                    <p>Lihat pesanan yang pernah kamu buat.</p>
                </div>

                <span class="arrow">→</span>

            </a>


            <!-- ALAMAT -->
            <a href="alamat.php" class="profile-menu-card">

                <div class="menu-icon">📍</div>

                <div>
                    <h3>Alamat Pengiriman</h3>
                    <p>Kelola alamat untuk pengiriman pesanan.</p>
                </div>

                <span class="arrow">→</span>

            </a>


            <!-- PROMO -->
            <a href="promo.php" class="profile-menu-card">

                <div class="menu-icon">🎁</div>

                <div>
                    <h3>Promo Saya</h3>
                    <p>Lihat promo dan penawaran menarik.</p>
                </div>

                <span class="arrow">→</span>

            </a>


            <!-- BANTUAN -->
            <a href="cs.php" class="profile-menu-card">

                <div class="menu-icon">💬</div>

                <div>
                    <h3>Bantuan / Customer Service</h3>
                    <p>Hubungi kami jika ada kendala.</p>
                </div>

                <span class="arrow">→</span>

            </a>

            <!-- WISHLIST -->
            <a href="wishlist.php" class="profile-menu-card">
                <div class="menu-icon">❤️</div>
                <div>
                    <h3>Wishlist</h3>
                    <p>Lihat produk favorit yang kamu simpan.</p>
                </div>
                <span class="arrow">→</span>
            </a>


            <!-- LOGOUT -->
            <a href="../logout.php" class="profile-menu-card logout-card">

                <div class="menu-icon">🚪</div>

                <div>
                    <h3>Logout</h3>
                    <p>Keluar dari akun ChocoLush.</p>
                </div>

                <span class="arrow">→</span>

            </a>

        </div>

    </section>


    <!-- PROMO SPESIAL -->
    <section class="profile-promo">

        <div class="profile-promo-content">

            <span class="promo-label">✨ SPECIAL OFFER</span>

            <h2>Maniskan Harimu dengan ChocoLush 🍫</h2>

            <p>
                Temukan dessert favoritmu dan nikmati
                momen manis bersama ChocoLush.
            </p>

            <a href="user.php#produk" class="profile-promo-button">
                Belanja Sekarang →
            </a>

        </div>

        <div class="profile-promo-emoji">
            🍫 🍓 🍇
        </div>

    </section>


</main>


<!-- FOOTER -->
<footer class="footer">

    <h3>🍫 ChocoLush</h3>

    <p>Dessert cokelat dengan buah segar dan kunafa crispy.</p>

    <p>© 2026 ChocoLush</p>

</footer>

</body>
</html>
