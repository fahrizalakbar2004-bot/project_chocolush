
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
    <title>Tentang Kami - ChocoLush</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff8f3;
            color: #4b2e24;
        }

        .about-container {
            max-width: 1100px;
            width: 90%;
            margin: 40px auto;
        }

        .about-header {
            text-align: center;
            background: #6b3528;
            color: white;
            padding: 50px 20px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .about-header h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .about-header p {
            font-size: 18px;
            color: #f8dfd0;
        }

        .about-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(80, 40, 20, 0.08);
        }

        .about-content h2 {
            color: #7b3f2c;
            margin-bottom: 15px;
        }

        .about-content p {
            line-height: 1.8;
            font-size: 16px;
            text-align: justify;
        }

        .vision-mission {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .vision-box,
        .mission-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(80, 40, 20, 0.08);
        }

        .vision-box h2,
        .mission-box h2 {
            color: #7b3f2c;
            margin-bottom: 15px;
        }

        .vision-box p {
            line-height: 1.8;
            text-align: justify;
        }

        .mission-box ul {
            padding-left: 22px;
        }

        .mission-box li {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .about-back {
            display: inline-block;
            background: #7b3f2c;
            color: white;
            padding: 13px 25px;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .about-back:hover {
            background: #51291d;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .vision-mission {
                grid-template-columns: 1fr;
            }

            .about-header h1 {
                font-size: 28px;
            }

            .about-container {
                width: 95%;
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

<div class="about-container">

    <div class="about-header">
        <h1>Tentang ChocoLush</h1>
        <p>Manisnya Cokelat, Cerita di Setiap Gigitan.</p>
    </div>

    <section class="about-content">
        <h2>Siapa Kami?</h2>
        <p>
            ChocoLush merupakan toko online yang menyediakan berbagai
            olahan cokelat dan buah segar dengan cita rasa yang lezat.
            Kami menghadirkan perpaduan cokelat berkualitas dan buah
            pilihan untuk memberikan pengalaman menikmati camilan
            yang menyenangkan bagi setiap pelanggan.
        </p>
    </section>

    <section class="vision-mission">

        <div class="vision-box">
            <h2>Visi</h2>
            <p>
                Menjadi toko camilan cokelat dan buah yang dikenal
                karena kualitas produk, cita rasa, serta pelayanan
                terbaik bagi pelanggan.
            </p>
        </div>

        <div class="mission-box">
            <h2>Misi</h2>
            <ul>
                <li>Menyediakan produk cokelat dan buah dengan bahan berkualitas.</li>
                <li>Menghadirkan variasi menu yang menarik dan inovatif.</li>
                <li>Memberikan pelayanan yang ramah, cepat, dan mudah.</li>
                <li>Menjaga kualitas serta kebersihan setiap produk.</li>
                <li>Memberikan pengalaman berbelanja yang nyaman bagi pelanggan.</li>
            </ul>
        </div>

    </section>

    <a href="user.php" class="about-back">← Kembali ke Beranda</a>

</div>

</body>
</html>
