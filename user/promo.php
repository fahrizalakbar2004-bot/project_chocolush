
<?php
session_start();
include "../config/database.php";

// CEK LOGIN CUSTOMER
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

// AMBIL PROMO YANG AKTIF DAN MASIH BERLAKU
$query = mysqli_query($conn, "
    SELECT promos.*, products.nama_produk
    FROM promos
    LEFT JOIN products ON promos.product_id = products.id
    WHERE promos.status = 'Aktif'
    AND CURDATE() BETWEEN promos.tanggal_mulai AND promos.tanggal_berakhir
    ORDER BY promos.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Promo Saya - ChocoLush</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff8f9;
    color: #633b3b;
}

.navbar {
    background: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.navbar h2 {
    margin: 0;
    color: #d8798d;
}

.navbar a {
    text-decoration: none;
    color: #633b3b;
    margin-left: 18px;
    font-size: 14px;
}

.navbar a:hover {
    color: #d8798d;
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    color: #633b3b;
    margin-bottom: 10px;
}

.header p {
    color: #888;
}

.promo-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 22px;
}

.promo-card {
    background: white;
    border: 1px solid #f0d9de;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(99,59,59,0.05);
}

.promo-banner {
    background: linear-gradient(135deg, #dc7088, #f4a6b8);
    color: white;
    padding: 25px;
    text-align: center;
}

.promo-banner .icon {
    font-size: 35px;
    margin-bottom: 10px;
}

.promo-banner h2 {
    margin: 0;
    font-size: 23px;
}

.promo-discount {
    font-size: 32px;
    font-weight: bold;
    margin-top: 12px;
}

.promo-body {
    padding: 22px;
}

.promo-body p {
    margin: 10px 0;
    font-size: 14px;
    color: #77565c;
}

.promo-product {
    display: inline-block;
    padding: 7px 12px;
    background: #fff0f3;
    color: #c9637b;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    margin-top: 5px;
}

.promo-date {
    border-top: 1px dashed #edc3cd;
    padding-top: 15px;
    margin-top: 15px;
    font-size: 13px;
    color: #888;
}

.empty-promo {
    background: white;
    text-align: center;
    padding: 60px 20px;
    border: 1px solid #f0d9de;
    border-radius: 18px;
}

.empty-promo .icon {
    font-size: 55px;
}

.empty-promo h2 {
    color: #633b3b;
}

.empty-promo p {
    color: #888;
}

.btn-kembali {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 22px;
    background: #dc7088;
    color: white;
    text-decoration: none;
    border-radius: 10px;
}

.btn-kembali:hover {
    background: #c95e77;
}

@media (max-width: 700px) {
    .promo-grid {
        grid-template-columns: 1fr;
    }

    .navbar {
        gap: 15px;
    }

    .navbar a {
        margin-left: 8px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <h2>🍫 ChocoLush</h2>

    <div>
        <a href="user.php">Home</a>
        <a href="keranjang.php">Keranjang</a>
        <a href="pesanan.php">Pesanan</a>
        <a href="profil.php">Profil</a>
    </div>
</nav>

<div class="container">

    <div class="header">
        <h1>🎁 Promo Saya</h1>
        <p>Lihat promo dan penawaran menarik yang tersedia di ChocoLush.</p>
    </div>

    <?php if ($query && mysqli_num_rows($query) > 0) { ?>

        <div class="promo-grid">

            <?php while ($promo = mysqli_fetch_assoc($query)) { ?>

                <div class="promo-card">

                    <div class="promo-banner">

                        <div class="icon">🎁</div>

                        <h2>
                            <?php echo htmlspecialchars($promo['nama_promo']); ?>
                        </h2>

                        <div class="promo-discount">

                            <?php if ($promo['jenis_diskon'] == 'persen') { ?>

                                <?php echo number_format($promo['nilai_diskon'], 0); ?>%

                            <?php } else { ?>

                                Rp<?php echo number_format($promo['nilai_diskon'], 0, ',', '.'); ?>

                            <?php } ?>

                        </div>

                        <p>Diskon Spesial ChocoLush!</p>

                    </div>

                    <div class="promo-body">

                        <p><strong>Promo berlaku untuk:</strong></p>

                        <?php if (!empty($promo['nama_produk'])) { ?>

                            <span class="promo-product">
                                🍫 <?php echo htmlspecialchars($promo['nama_produk']); ?>
                            </span>

                        <?php } else { ?>

                            <span class="promo-product">
                                🛍️ Semua Produk
                            </span>

                        <?php } ?>

                        <div class="promo-date">

                            📅 Berlaku:

                            <?php
                            echo date(
                                'd M Y',
                                strtotime($promo['tanggal_mulai'])
                            );
                            ?>

                            sampai

                            <?php
                            echo date(
                                'd M Y',
                                strtotime($promo['tanggal_berakhir'])
                            );
                            ?>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty-promo">

            <div class="icon">🎁</div>

            <h2>Belum Ada Promo</h2>

            <p>
                Saat ini belum ada promo yang tersedia.
                Nantikan promo menarik dari ChocoLush!
            </p>

            <a href="user.php" class="btn-kembali">
                Belanja Sekarang
            </a>

        </div>

    <?php } ?>

</div>

</body>
</html>
