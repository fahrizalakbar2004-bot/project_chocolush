
<?php
session_start();
include "../config/database.php";

// Cek login customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

// Ambil ID customer
$user_id = $_SESSION['user_id'] ?? $_SESSION['id'] ?? 0;

// Cek ID produk
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$product_id = (int) $_GET['id'];

// Ambil data produk
$query_produk = mysqli_query($conn, "
    SELECT * FROM products WHERE id = $product_id
");

if (!$query_produk || mysqli_num_rows($query_produk) == 0) {
    die("Produk tidak ditemukan.");
}

$produk = mysqli_fetch_assoc($query_produk);

// Nama customer dari session
$nama_customer = $_SESSION['nama'] 
    ?? $_SESSION['username'] 
    ?? 'Pelanggan';

$pesan = "";
$jenis_pesan = "";

// Cek apakah customer pernah membeli produk
// dan pesanannya sudah selesai
$cek_pembelian = mysqli_query($conn, "
    SELECT od.id
    FROM order_details od
    JOIN orders o ON o.id = od.order_id
    WHERE o.user_id = $user_id
    AND od.product_id = $product_id
    AND o.status = 'Selesai'
    LIMIT 1
");

$bisa_review = $cek_pembelian &&
               mysqli_num_rows($cek_pembelian) > 0;

// Cek apakah sudah pernah review
$cek_review = mysqli_query($conn, "
    SELECT id FROM reviews
    WHERE user_id = $user_id
    AND product_id = $product_id
");

$sudah_review = $cek_review &&
                mysqli_num_rows($cek_review) > 0;

// Simpan review
if (isset($_POST['kirim_review'])) {

    $rating = (int) $_POST['rating'];
    $komentar = trim($_POST['komentar']);

    if (!$bisa_review) {
        $pesan = "Kamu hanya bisa memberikan review setelah pesanan selesai.";
        $jenis_pesan = "error";

    } elseif ($sudah_review) {
        $pesan = "Kamu sudah memberikan review untuk produk ini.";
        $jenis_pesan = "error";

    } elseif ($rating < 1 || $rating > 5 || $komentar == "") {
        $pesan = "Pilih rating dan isi komentar terlebih dahulu.";
        $jenis_pesan = "error";

    } else {

        $stmt = mysqli_prepare($conn, "
            INSERT INTO reviews
            (user_id, product_id, nama_customer, rating, komentar)
            VALUES (?, ?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iisis",
            $user_id,
            $product_id,
            $nama_customer,
            $rating,
            $komentar
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: review_produk.php?id=$product_id&berhasil=1");
            exit;
        } else {
            $pesan = "Review gagal dikirim. Silakan coba lagi.";
            $jenis_pesan = "error";
        }
    }
}

// Pesan berhasil
if (isset($_GET['berhasil'])) {
    $pesan = "Terima kasih! Review berhasil dikirim.";
    $jenis_pesan = "success";
}

// Ambil semua review produk
$query_review = mysqli_query($conn, "
    SELECT * FROM reviews
    WHERE product_id = $product_id
    ORDER BY created_at DESC
");

// Hitung rata-rata rating
$query_rating = mysqli_query($conn, "
    SELECT AVG(rating) AS rata_rating,
           COUNT(*) AS jumlah_review
    FROM reviews
    WHERE product_id = $product_id
");

$data_rating = mysqli_fetch_assoc($query_rating);

$rata_rating = $data_rating['rata_rating'] ?? 0;
$jumlah_review = $data_rating['jumlah_review'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Review Produk - ChocoLush</title>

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

.navbar {
    background: white;
    padding: 18px 45px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #784343;
}

.navbar a {
    text-decoration: none;
    color: #654242;
    margin-left: 20px;
}

.container {
    max-width: 1100px;
    margin: 45px auto;
    padding: 0 25px;
}

h1 {
    text-align: center;
    color: #784343;
    margin-bottom: 30px;
}

.product-box,
.review-form,
.review-list {
    background: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.product-box {
    display: flex;
    gap: 25px;
    align-items: center;
}

.product-box img {
    width: 130px;
    height: 130px;
    object-fit: cover;
    border-radius: 12px;
}

.product-box h2 {
    color: #784343;
    margin-bottom: 10px;
}

.rating-summary {
    margin-top: 12px;
    color: #d99a27;
    font-size: 20px;
}

h3 {
    color: #784343;
    margin-bottom: 18px;
}

.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
    margin-bottom: 18px;
}

.star-rating input {
    display: none;
}

.star-rating label {
    font-size: 35px;
    color: #ccc;
    cursor: pointer;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label {
    color: #e5a32b;
}

textarea {
    width: 100%;
    min-height: 120px;
    padding: 14px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 15px;
    resize: vertical;
    outline: none;
}

textarea:focus {
    border-color: #b87979;
}

.btn {
    background: #784343;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    margin-top: 15px;
    cursor: pointer;
    font-size: 15px;
}

.btn:hover {
    background: #5e3232;
}

.review-item {
    border-bottom: 1px solid #eee;
    padding: 18px 0;
}

.review-item:last-child {
    border-bottom: none;
}

.review-item strong {
    color: #784343;
}

.stars {
    color: #e5a32b;
    margin: 7px 0;
    font-size: 19px;
}

.tanggal {
    font-size: 12px;
    color: #999;
}

.alert {
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.success {
    background: #e5f6e9;
    color: #287b40;
}

.error {
    background: #ffe6e6;
    color: #b52b2b;
}

.info {
    background: #fff0f3;
    padding: 18px;
    border-radius: 10px;
    line-height: 1.7;
}

@media(max-width: 650px) {
    .navbar {
        flex-direction: column;
        gap: 15px;
        padding: 18px;
    }

    .navbar a {
        margin: 5px;
        display: inline-block;
    }

    .product-box {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">🍫 ChocoLush</div>

    <div>
        <a href="user.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="pesanan.php">Pesanan</a>
    </div>
</div>

<div class="container">

    <h1>Review Produk</h1>

    <div class="product-box">

        <img
            src="../assets/img/produk/<?php echo htmlspecialchars($produk['gambar']); ?>"
            alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
            style="width:130px; height:130px; object-fit:cover; border-radius:12px;"
        >

        <div>
            <h2>
                <?php echo htmlspecialchars($produk['nama_produk']); ?>
            </h2>

            <p>
                Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
            </p>

            <div class="rating-summary">
                ★★★★★
                <span style="color:#654242;font-size:15px;">
                    <?php echo number_format((float)$rata_rating, 1); ?>/5
                    (<?php echo $jumlah_review; ?> review)
                </span>
            </div>
        </div>

    </div>

    <?php if ($pesan != ""): ?>
        <div class="alert <?php echo $jenis_pesan; ?>">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <div class="review-form">

        <h3>Berikan Penilaian Kamu</h3>

        <?php if ($bisa_review && !$sudah_review): ?>

            <form method="POST">

                <p style="margin-bottom:10px;">
                    Pilih rating produk:
                </p>

                <div class="star-rating">
                    <input type="radio" name="rating" id="star5" value="5" required>
                    <label for="star5">★</label>

                    <input type="radio" name="rating" id="star4" value="4">
                    <label for="star4">★</label>

                    <input type="radio" name="rating" id="star3" value="3">
                    <label for="star3">★</label>

                    <input type="radio" name="rating" id="star2" value="2">
                    <label for="star2">★</label>

                    <input type="radio" name="rating" id="star1" value="1">
                    <label for="star1">★</label>
                </div>

                <textarea
                    name="komentar"
                    placeholder="Ceritakan pengalaman kamu setelah membeli produk ini..."
                    required></textarea>

                <button type="submit" name="kirim_review" class="btn">
                    Kirim Review
                </button>

            </form>

        <?php elseif ($sudah_review): ?>

            <div class="info">
                Kamu sudah memberikan review untuk produk ini.
                Terima kasih sudah berbelanja di ChocoLush!
            </div>

        <?php else: ?>

            <div class="info">
                Kamu dapat memberikan review setelah membeli produk
                dan pesanan berubah menjadi status Selesai.
            </div>

        <?php endif; ?>

    </div>

    <div class="review-list">

        <h3>Ulasan Pelanggan</h3>

        <?php if ($jumlah_review > 0): ?>

            <?php while ($review = mysqli_fetch_assoc($query_review)): ?>

                <div class="review-item">

                    <strong>
                        <?php echo htmlspecialchars($review['nama_customer']); ?>
                    </strong>

                    <div class="stars">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            echo $i <= $review['rating'] ? "★" : "☆";
                        }
                        ?>
                    </div>

                    <p>
                        <?php echo nl2br(htmlspecialchars($review['komentar'])); ?>
                    </p>

                    <div class="tanggal">
                        <?php echo date('d-m-Y H:i', strtotime($review['created_at'])); ?>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Belum ada review untuk produk ini.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
