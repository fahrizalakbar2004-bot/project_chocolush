
<?php

session_start();

include "../config/database.php";


// CEK LOGIN

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit;

}


// AMBIL ID ARTIKEL

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


// AMBIL DATA ARTIKEL

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM blog_berita
     WHERE id = ? AND status = 'Terbit'
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$artikel = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Artikel - ChocoLush</title>

    <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/style.css?v=1">

    <style>

        .detail-blog {
            max-width: 850px;
            margin: 50px auto;
            padding: 25px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(100, 50, 50, 0.08);
        }

        .detail-blog h1 {
            color: #754343;
            font-size: 32px;
            margin: 18px 0;
        }

        .detail-blog-image {
            width: 100%;
            max-height: 430px;
            object-fit: cover;
            border-radius: 15px;
        }

        .detail-blog-category {
            background: #ffe6ec;
            color: #d95772;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
        }

        .detail-blog-date {
            color: #999;
            margin: 15px 0 25px;
            font-size: 13px;
        }

        .detail-blog-content {
            color: #666;
            line-height: 1.9;
            font-size: 16px;
            white-space: pre-wrap;
        }

        .back-blog {
            display: inline-block;
            margin-top: 30px;
            background: #754343;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
        }

    </style>

</head>

<body>

<nav class="navbar">

    <div class="logo">
        🍫 ChocoLush
    </div>

    <div class="menu">

        <a href="user.php">Home</a>

        <a href="blog.php">📰 Blog & Berita</a>

        <a href="keranjang.php">🛒 Keranjang</a>

        <a href="profil.php">Profile</a>

        <a href="../logout.php">Logout</a>

    </div>

</nav>


<?php if ($artikel) { ?>

    <section class="detail-blog">

        <span class="detail-blog-category">

            <?php echo htmlspecialchars($artikel['kategori']); ?>

        </span>


        <h1>

            <?php echo htmlspecialchars($artikel['judul']); ?>

        </h1>


        <p class="detail-blog-date">

            📅

            <?php echo date(
                'd M Y',
                strtotime($artikel['tanggal_publikasi'])
            ); ?>

        </p>


        <?php if (!empty($artikel['gambar'])) { ?>

            <img
                class="detail-blog-image"
                src="../assets/img/blog/<?php echo htmlspecialchars($artikel['gambar']); ?>"
                alt="<?php echo htmlspecialchars($artikel['judul']); ?>"
            >

        <?php } ?>


        <div class="detail-blog-content">

            <?php echo htmlspecialchars($artikel['isi'] ?? ''); ?>

        </div>


        <a href="blog.php" class="back-blog">

            ← Kembali ke Blog

        </a>

    </section>

<?php } else { ?>

    <section class="detail-blog">

        <h2>Artikel Tidak Ditemukan</h2>

        <p>
            Artikel mungkin sudah dihapus atau belum diterbitkan.
        </p>

        <a href="blog.php" class="back-blog">
            Kembali ke Blog
        </a>

    </section>

<?php } ?>


<footer class="footer">

    <h3>Kontak Kami</h3>

    <p>chocolush@gmail.com | 087772209130 | Tapos, Depok</p>

    <p>© 2026 ChocoLush</p>

</footer>

</body>
</html>
