
<?php
session_start();
include "../config/database.php";

// CEK LOGIN CUSTOMER
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['id'];
$error = "";

// PROSES KIRIM PESAN
if (isset($_POST['kirim_pesan'])) {

    $kategori = trim($_POST['kategori'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (empty($kategori) || empty($subjek) || empty($pesan)) {
        $error = "Semua kolom wajib diisi.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO pesan_cs (user_id, kategori, subjek, pesan)
             VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $user_id,
            $kategori,
            $subjek,
            $pesan
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: cs.php?terkirim=1");
            exit;
        } else {
            $error = "Pesan gagal dikirim. Silakan coba kembali.";
        }
    }
}

// AMBIL RIWAYAT PESAN CUSTOMER
$stmt_pesan = mysqli_prepare(
    $conn,
    "SELECT * FROM pesan_cs
     WHERE user_id = ?
     ORDER BY tanggal_pesan DESC"
);

mysqli_stmt_bind_param($stmt_pesan, "i", $user_id);
mysqli_stmt_execute($stmt_pesan);

$result_pesan = mysqli_stmt_get_result($stmt_pesan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Service - ChocoLush</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
* {
    box-sizing: border-box;
}

body {
    background: #fff8fa;
    margin: 0;
    font-family: Arial, sans-serif;
    color: #603535;
}

.cs-banner {
    background: linear-gradient(135deg, #ffe0e9, #ffc7d8);
    padding: 45px 7%;
    position: relative;
    overflow: hidden;
}

.cs-banner h1 {
    font-size: 38px;
    margin-bottom: 12px;
    color: #683838;
}

.cs-banner p {
    font-size: 17px;
    margin: 0;
}

.cs-container {
    max-width: 1450px;
    margin: 35px auto;
    padding: 0 25px;
}

.cs-grid {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 25px;
    align-items: start;
}

.cs-card {
    background: white;
    border: 1px solid #f2d2dc;
    border-radius: 18px;
    box-shadow: 0 4px 15px rgba(120, 60, 70, 0.08);
    overflow: hidden;
    margin-bottom: 22px;
}

.cs-card-title {
    background: #ffe1e9;
    padding: 20px;
    font-size: 22px;
    font-weight: bold;
    color: #713c43;
}

.cs-card-content {
    padding: 22px;
}

.cs-form label {
    display: block;
    margin: 15px 0 8px;
    font-weight: bold;
}

.cs-form input,
.cs-form select,
.cs-form textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #e5cbd2;
    border-radius: 12px;
    font-size: 15px;
    outline: none;
    font-family: Arial, sans-serif;
}

.cs-form input:focus,
.cs-form select:focus,
.cs-form textarea:focus {
    border-color: #d66b87;
    box-shadow: 0 0 5px rgba(214, 107, 135, 0.2);
}

.cs-form textarea {
    resize: vertical;
    min-height: 150px;
}

.cs-button {
    width: 100%;
    margin-top: 20px;
    padding: 14px;
    background: #a64e62;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.cs-button:hover {
    background: #853d50;
}

.cs-success {
    padding: 15px;
    background: #e8f8ec;
    color: #26783a;
    border-radius: 10px;
    margin-bottom: 20px;
}

.cs-error {
    padding: 15px;
    background: #ffe5e5;
    color: #a83232;
    border-radius: 10px;
    margin-bottom: 20px;
}

.cs-faq {
    padding: 0 20px 20px;
}

.cs-faq details {
    border: 1px solid #f0c6d3;
    border-radius: 10px;
    margin-bottom: 10px;
    background: #fff8fa;
}

.cs-faq summary {
    padding: 15px;
    font-weight: bold;
    cursor: pointer;
}

.cs-faq details p {
    padding: 0 15px 15px;
    line-height: 1.7;
    color: #795d5d;
}

.cs-table-wrapper {
    overflow-x: auto;
}

.cs-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

.cs-table th {
    background: #fff0f4;
    padding: 13px;
    text-align: left;
}

.cs-table td {
    padding: 13px;
    border-bottom: 1px solid #f2e2e6;
    vertical-align: top;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-menunggu {
    background: #fff0c7;
    color: #936000;
}

.status-diproses {
    background: #dceeff;
    color: #23649c;
}

.status-dijawab {
    background: #e0f7e7;
    color: #278144;
}

.status-selesai {
    background: #eeeeee;
    color: #555;
}

.cs-detail {
    margin-top: 8px;
}

.cs-detail summary {
    color: #c04f72;
    cursor: pointer;
    font-weight: bold;
}

.cs-detail-content {
    background: #fff7fa;
    padding: 12px;
    margin-top: 8px;
    border-radius: 10px;
    line-height: 1.7;
    white-space: pre-wrap;
}

.cs-empty {
    text-align: center;
    padding: 35px;
    color: #999;
}

.cs-note {
    padding: 14px;
    background: #ffe8ef;
    border-radius: 10px;
    margin-top: 15px;
    font-size: 14px;
}

@media(max-width: 900px) {
    .cs-grid {
        grid-template-columns: 1fr;
    }

    .cs-banner h1 {
        font-size: 28px;
    }
}

@media(max-width: 600px) {
    .cs-container {
        padding: 0 12px;
    }

    .cs-card-title {
        font-size: 18px;
    }

    .cs-banner {
        padding: 30px 20px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">🍫 ChocoLush</div>

    <div class="menu">
        <a href="user.php">Home</a>
        <a href="blog.php">Blog & Berita</a>
        <a href="keranjang.php">🛒 Keranjang</a>
        <a href="promo.php">Promo Saya</a>
        <a href="cs.php">Bantuan</a>
        <a href="profil.php">Profil</a>
        <a href="../logout.php">Logout</a>
    </div>
</nav>

<!-- BANNER -->
<section class="cs-banner">
    <h1>🎧 Customer Service</h1>
    <p>Ada pertanyaan atau kendala? Kami siap membantu kamu! 💗</p>
</section>

<div class="cs-container">

    <?php if (isset($_GET['terkirim'])) { ?>
        <div class="cs-success">
            ✅ Pesan berhasil dikirim! Tunggu balasan dari Customer Service.
        </div>
    <?php } ?>

    <?php if (!empty($error)) { ?>
        <div class="cs-error">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <div class="cs-grid">

        <!-- FORM KIRIM PESAN -->
        <div class="cs-card">

            <div class="cs-card-title">
                📩 Kirim Pesan ke CS
            </div>

            <div class="cs-card-content">

                <form method="POST" class="cs-form">

                    <label>Kategori Pertanyaan *</label>

                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Pesanan">Pesanan</option>
                        <option value="Produk">Produk</option>
                        <option value="Pembayaran">Pembayaran</option>
                        <option value="Pengiriman">Pengiriman</option>
                        <option value="Promo">Promo</option>
                        <option value="Keluhan">Keluhan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>

                    <label>Subjek *</label>

                    <input
                        type="text"
                        name="subjek"
                        placeholder="Contoh: Pesanan belum sampai"
                        maxlength="150"
                        required
                    >

                    <label>Pesan *</label>

                    <textarea
                        name="pesan"
                        placeholder="Tuliskan pertanyaan atau kendala kamu..."
                        required
                    ></textarea>

                    <button
                        type="submit"
                        name="kirim_pesan"
                        class="cs-button"
                    >
                        📩 Kirim Pesan
                    </button>

                </form>

            </div>
        </div>

        <!-- BAGIAN KANAN -->
        <div>

            <!-- FAQ -->
            <div class="cs-card">

                <div class="cs-card-title">
                    💡 FAQ (Pertanyaan yang Sering Ditanyakan)
                </div>

                <div class="cs-faq">

                    <details>
                        <summary>Berapa lama pengiriman pesanan?</summary>
                        <p>
                            Lama pengiriman tergantung lokasi tujuan dan kurir.
                            Kamu dapat memantau status pesanan melalui menu Pesanan.
                        </p>
                    </details>

                    <details>
                        <summary>Bagaimana cara menggunakan promo?</summary>
                        <p>
                            Promo yang sedang aktif dapat dilihat melalui menu Promo Saya.
                            Diskon akan diterapkan otomatis saat checkout jika produk memenuhi ketentuan promo.
                        </p>
                    </details>

                    <details>
                        <summary>Apa saja metode pembayaran yang tersedia?</summary>
                        <p>
                            ChocoLush menyediakan COD, Transfer Bank,
                            dan E-Wallet sesuai pilihan yang tersedia saat checkout.
                        </p>
                    </details>

                    <details>
                        <summary>Bagaimana jika pesanan saya bermasalah?</summary>
                        <p>
                            Silakan kirim pesan melalui form Customer Service.
                            Sertakan nomor pesanan agar kami dapat membantu lebih cepat.
                        </p>
                    </details>

                </div>
            </div>

            <!-- RIWAYAT PESAN -->
            <div class="cs-card">

                <div class="cs-card-title">
                    💬 Pesan Saya
                </div>

                <div class="cs-card-content cs-table-wrapper">

                    <?php if (mysqli_num_rows($result_pesan) > 0) { ?>

                        <table class="cs-table">

                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Subjek & Pesan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php while ($row = mysqli_fetch_assoc($result_pesan)) { ?>

                                <?php
                                $statusClass = strtolower($row['status']);
                                $statusClass = str_replace(' ', '-', $statusClass);
                                ?>

                                <tr>

                                    <td>
                                        <?php echo date(
                                            'd M Y H:i',
                                            strtotime($row['tanggal_pesan'])
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['kategori']); ?>
                                    </td>

                                    <td>

                                        <strong>
                                            <?php echo htmlspecialchars($row['subjek']); ?>
                                        </strong>

                                        <details class="cs-detail">
                                            <summary>Lihat Pesan</summary>

                                            <div class="cs-detail-content">
                                                <?php echo htmlspecialchars($row['pesan']); ?>
                                            </div>
                                        </details>

                                        <?php if (!empty($row['balasan'])) { ?>

                                            <details class="cs-detail">
                                                <summary>💬 Lihat Balasan CS</summary>

                                                <div class="cs-detail-content">
                                                    <strong>Balasan Customer Service:</strong>

                                                    <?php echo htmlspecialchars($row['balasan']); ?>

                                                    <?php if (!empty($row['tanggal_balasan'])) { ?>
                                                        <br><br>
                                                        <small>
                                                            <?php echo date(
                                                                'd M Y H:i',
                                                                strtotime($row['tanggal_balasan'])
                                                            ); ?>
                                                        </small>
                                                    <?php } ?>
                                                </div>
                                            </details>

                                        <?php } ?>

                                    </td>

                                    <td>
                                        <span class="status status-<?php echo htmlspecialchars($statusClass); ?>">
                                            <?php echo htmlspecialchars($row['status']); ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>

                    <?php } else { ?>

                        <div class="cs-empty">
                            💌 Kamu belum pernah mengirim pesan ke Customer Service.
                        </div>

                    <?php } ?>

                    <div class="cs-note">
                        ℹ️ Pesan kamu akan segera ditanggapi oleh Customer Service ChocoLush.
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

<footer class="footer">
    <h3>Kontak Kami</h3>
    <p>chocolush@gmail.com | 087772209130 | Tapos, Depok</p>
    <p>© 2026 ChocoLush</p>
</footer>

</body>
</html>
