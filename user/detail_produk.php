
<?php

session_start();

include "../config/database.php";

// Cek apakah customer sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

// Cek ID produk
if (!isset($_GET['id'])) {
    header("Location: user.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data produk
$query = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE id='$id'"
);

$product = mysqli_fetch_assoc($query);

// Jika produk tidak ditemukan
if (!$product) {
    echo "Produk tidak ditemukan.";
    exit;
}

// ========================================
// AMBIL RATING DAN JUMLAH REVIEW PRODUK
// ========================================

$query_rating = mysqli_query($conn, "
    SELECT AVG(rating) AS rata_rating,
           COUNT(*) AS jumlah_review
    FROM reviews
    WHERE product_id = '$id'
");

$data_rating = mysqli_fetch_assoc($query_rating);

$rata_rating = $data_rating['rata_rating'] ?? 0;
$jumlah_review = $data_rating['jumlah_review'] ?? 0;

// ========================================
// TAMBAH KE KERANJANG
// ========================================

if (isset($_POST['tambah_keranjang'])) {

    $jumlah = intval($_POST['jumlah']);

    // Minimal jumlah 1
    if ($jumlah < 1) {
        $jumlah = 1;
    }

    // Tidak boleh melebihi stok
    if ($jumlah > $product['stok']) {
        $jumlah = $product['stok'];
    }

    // Buat session keranjang jika belum ada
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    // Jika produk sudah ada di keranjang
    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id] += $jumlah;
    } else {
        $_SESSION['keranjang'][$id] = $jumlah;
    }

    // Kembali ke halaman produk
    header("Location: user.php?berhasil=1");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($product['nama_produk']); ?>
        - ChocoLush
    </title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .rating-produk {
            margin: 15px 0;
            color: #784343;
            font-size: 16px;
        }

        .rating-produk .bintang {
            color: #f5a623;
            font-size: 20px;
        }

        .btn-lihat-review {
            display: inline-block;
            margin-top: 15px;
            padding: 11px 18px;
            background: #fff0f3;
            color: #df607b !important;
            border: 1px solid #df607b;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none !important;
            transition: 0.3s;
        }

        .btn-lihat-review:hover {
            background: #df607b;
            color: white !important;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        🍫 ChocoLush
    </div>

    <div class="menu">

        <a href="user.php">Home</a>

        <a href="user.php">Produk</a>

        <a href="keranjang.php">Keranjang 🛒</a>

        <a href="#">Profile</a>

        <a href="../logout.php">Logout</a>

    </div>

</nav>

<!-- DETAIL PRODUK -->

<section class="detail-section">

    <div class="detail-container">

        <!-- GAMBAR -->

        <div class="detail-image">

            <?php if (!empty($product['gambar'])) { ?>

                <img
                    src="../assets/img/produk/<?php echo htmlspecialchars($product['gambar']); ?>"
                    alt="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                >

            <?php } else { ?>

                <div class="no-image">
                    🍫
                </div>

            <?php } ?>

        </div>

        <!-- INFORMASI PRODUK -->

        <div class="detail-info">

            <p class="detail-label">
                CHOCOLUSH PRODUCT
            </p>

            <h1>
                <?php echo htmlspecialchars($product['nama_produk']); ?>
            </h1>

            <h2 class="detail-price">
                Rp <?php echo number_format(
                    $product['harga'],
                    0,
                    ',',
                    '.'
                ); ?>
            </h2>

            <!-- RATING PRODUK -->

            <div class="rating-produk">

                <span class="bintang">★</span>

                <b>
                    <?php
                    echo $jumlah_review > 0
                        ? number_format((float)$rata_rating, 1)
                        : 'Belum ada rating';
                    ?>
                </b>

                <?php if ($jumlah_review > 0) { ?>
                    (<?php echo $jumlah_review; ?> review)
                <?php } else { ?>
                    (Belum ada review)
                <?php } ?>

            </div>

            <p class="detail-description">
                <?php echo nl2br(
                    htmlspecialchars($product['deskripsi'])
                ); ?>
            </p>

            <p class="detail-stock">

                Stok tersedia:
                <b>
                    <?php echo $product['stok']; ?>
                </b>

            </p>

            <!-- FORM KERANJANG -->

            <?php if ($product['stok'] > 0) { ?>

                <form method="POST" class="cart-form">

                    <label>Jumlah</label>

                    <input
                        type="number"
                        name="jumlah"
                        value="1"
                        min="1"
                        max="<?php echo $product['stok']; ?>"
                        required
                    >

                    <button
                        type="submit"
                        name="tambah_keranjang"
                        class="btn-cart"
                    >
                        🛒 Tambah ke Keranjang
                    </button>

                </form>

            <?php } else { ?>

                <button class="btn-habis" disabled>
                    Stok Habis
                </button>

            <?php } ?>

            <!-- TOMBOL LIHAT REVIEW -->

            <a
                href="review_produk.php?id=<?php echo (int)$product['id']; ?>"
                class="btn-lihat-review"
            >
                ⭐ Lihat Review Produk
            </a>

            <br><br>

            <a
                href="user.php"
                class="btn-kembali-user"
            >
                ← Kembali ke Produk
            </a>

        </div>

    </div>

</section>

</body>
</html>
