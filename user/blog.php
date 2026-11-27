
<?php

session_start();

include "../config/database.php";


// ========================================
// CEK LOGIN CUSTOMER
// ========================================

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit;

}


// ========================================
// AMBIL DATA BLOG & BERITA
// ========================================

$query_blog = mysqli_query(
    $conn,
    "SELECT *
     FROM blog_berita
     WHERE status = 'Terbit'
     ORDER BY tanggal_publikasi DESC
     LIMIT 20"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blog & Berita - ChocoLush</title>

    <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/style.css?v=1">

    <style>

        /* =================================
           BLOG & BERITA
        ================================= */

        .blog-header {
            background: linear-gradient(120deg, #754343, #d56882);
            padding: 65px 25px;
            text-align: center;
            color: white;
        }

        .blog-header h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .blog-header p {
            font-size: 16px;
            line-height: 1.7;
        }

        .blog-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 25px;
        }

        .blog-title {
            margin-bottom: 30px;
        }

        .blog-title span {
            color: #d95772;
            font-weight: bold;
            letter-spacing: 2px;
            font-size: 13px;
        }

        .blog-title h2 {
            color: #754343;
            font-size: 30px;
            margin-top: 8px;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .blog-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #f1d8dc;
            box-shadow: 0 5px 18px rgba(100, 50, 50, 0.08);
            transition: 0.3s;
        }

        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(100, 50, 50, 0.15);
        }

        .blog-image {
            height: 210px;
            background: #f8e9eb;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 55px;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .blog-content {
            padding: 22px;
        }

        .blog-category {
            display: inline-block;
            background: #ffe6ec;
            color: #d95772;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .blog-content h3 {
            color: #754343;
            font-size: 20px;
            margin: 15px 0 10px;
            line-height: 1.4;
        }

        .blog-content p {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .blog-date {
            color: #999;
            font-size: 12px;
            display: block;
            margin-bottom: 18px;
        }

        .blog-button {
            display: inline-block;
            background: #754343;
            color: white;
            padding: 11px 18px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .blog-button:hover {
            background: #d95772;
        }

        .blog-empty {
            text-align: center;
            padding: 50px 20px;
            background: #fff;
            border: 1px dashed #e7bfc7;
            border-radius: 15px;
            color: #754343;
            grid-column: 1 / -1;
        }

        @media (max-width: 900px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }

            .blog-header h1 {
                font-size: 28px;
            }

            .blog-container {
                padding: 0 15px;
            }
        }

    </style>

</head>

<body>


<!-- =================================
     NAVBAR
================================= -->

<nav class="navbar">

    <div class="logo">
        🍫 ChocoLush
    </div>

    <div class="menu">

        <a href="blog.php">
            📰 Blog & Berita
        </a>

        <a href="tentang_kami.php">
            Tentang Kami
        </a>

        <a href="user.php">
            Home
        </a>

        <a href="user.php#produk">
            Produk
        </a>

        <a href="keranjang.php">
            🛒 Keranjang
        </a>

        <a href="pesanan.php">
            📦 Pesanan Saya
        </a>

        <a href="profil.php">
            Profile
        </a>

        <a href="../logout.php">
            Logout
        </a>

    </div>

</nav>


<!-- =================================
     HEADER BLOG
================================= -->

<section class="blog-header">

    <h1>
        📰 Blog & Berita ChocoLush
    </h1>

    <p>
        Temukan berbagai informasi, tips,
        inspirasi dessert, dan berita terbaru
        dari ChocoLush.
    </p>

</section>


<!-- =================================
     DAFTAR BLOG
================================= -->

<section class="blog-container">

    <div class="blog-title">

        <span>✨ CERITA CHOCOLUSH</span>

        <h2>
            Artikel & Berita Terbaru
        </h2>

        <p>
            Baca informasi menarik seputar dunia cokelat
            dan dessert favorit kamu.
        </p>

    </div>


    <div class="blog-grid">


        <?php if ($query_blog && mysqli_num_rows($query_blog) > 0) { ?>


            <?php while ($artikel = mysqli_fetch_assoc($query_blog)) { ?>


                <div class="blog-card">


                    <!-- GAMBAR -->

                    <div class="blog-image">

                        <?php if (!empty($artikel['gambar'])) { ?>

                            <img
                                src="../assets/img/blog/<?php echo htmlspecialchars($artikel['gambar']); ?>"
                                alt="<?php echo htmlspecialchars($artikel['judul']); ?>"
                            >

                        <?php } else { ?>

                            🍫

                        <?php } ?>

                    </div>


                    <!-- ISI ARTIKEL -->

                    <div class="blog-content">

                        <span class="blog-category">

                            <?php echo htmlspecialchars($artikel['kategori']); ?>

                        </span>


                        <h3>

                            <?php echo htmlspecialchars($artikel['judul']); ?>

                        </h3>


                        <p>

                            <?php

                            $ringkasan = $artikel['ringkasan'] ?? '';

                            if (strlen($ringkasan) > 120) {

                                echo htmlspecialchars(
                                    substr($ringkasan, 0, 120)
                                ) . '...';

                            } else {

                                echo htmlspecialchars($ringkasan);

                            }

                            ?>

                        </p>


                        <span class="blog-date">

                            📅

                            <?php

                            echo !empty($artikel['tanggal_publikasi'])
                                ? date(
                                    'd M Y',
                                    strtotime($artikel['tanggal_publikasi'])
                                )
                                : '-';

                            ?>

                        </span>


                        <a
                            href="detail_blog.php?id=<?php echo (int)$artikel['id']; ?>"
                            class="blog-button"
                        >

                            Baca Selengkapnya →

                        </a>

                    </div>

                </div>


            <?php } ?>


        <?php } else { ?>


            <div class="blog-empty">

                <h2>
                    📰 Belum Ada Artikel
                </h2>

                <p>
                    Artikel dan berita terbaru ChocoLush
                    akan segera hadir.
                </p>

            </div>


        <?php } ?>


    </div>

</section>


<!-- =================================
     FOOTER
================================= -->

<footer class="footer">

    <h3>
        Kontak Kami
    </h3>

    <p class="contact-info">

        ✉ chocolush@gmail.com |

        ☎ 087772209130 |

        📍 Tapos, Depok

    </p>

    <p>
        © 2026 ChocoLush
    </p>

</footer>


</body>

</html>
