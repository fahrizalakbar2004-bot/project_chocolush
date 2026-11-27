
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

$user_id = (int) $_SESSION['id'];

// ========================================
// TOKEN KEAMANAN
// ========================================

if (empty($_SESSION['csrf_pesanan'])) {
    $_SESSION['csrf_pesanan'] = bin2hex(random_bytes(32));
}

$pesan = "";

// ========================================
// PROSES PEMBATALAN PESANAN
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batalkan_pesanan'])) {

    $order_id = (int) ($_POST['order_id'] ?? 0);
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_pesanan'], $token)) {
        $pesan = "Permintaan tidak valid. Silakan coba lagi.";
    } elseif ($order_id <= 0) {
        $pesan = "Pesanan tidak ditemukan.";
    } else {

        // Hanya status pesanan yang masih menunggu
        // yang boleh dibatalkan.
        $sql_batal = "
            UPDATE orders
            SET status = 'Dibatalkan'
            WHERE id = ?
            AND user_id = ?
            AND LOWER(TRIM(status)) IN (
                'menunggu',
                'pending',
                'menunggu pembayaran',
                'menunggu konfirmasi',
                'menunggu verifikasi'
            )
        ";

        $stmt = mysqli_prepare($conn, $sql_batal);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $order_id,
                $user_id
            );

            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $pesan = "Pesanan berhasil dibatalkan.";
            } else {
                $pesan = "Pesanan tidak dapat dibatalkan. Pesanan mungkin sudah diproses atau statusnya tidak memenuhi syarat.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $pesan = "Terjadi kesalahan saat membatalkan pesanan.";
        }
    }
}

// ========================================
// AMBIL DATA PESANAN USER
// ========================================

$query_orders = mysqli_query(
    $conn,
    "SELECT *
     FROM orders
     WHERE user_id = '$user_id'
     ORDER BY tanggal_pesanan DESC"
);

if (!$query_orders) {
    die("Gagal mengambil pesanan: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Pesanan Saya - ChocoLush</title>

    <link rel="stylesheet"
        href="../assets/css/style.css">

    <style>
        .pesan-notifikasi {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #fff0f1;
            color: #8b465b;
            border: 1px solid #f0cbd2;
        }

        .pesanan-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .btn-batal-pesanan {
            display: inline-block;
            padding: 11px 17px;
            background: #df6375;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-batal-pesanan:hover {
            background: #bd455b;
        }

        .btn-batal-pesanan:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .status-dibatalkan {
            background: #ffe5e8;
            color: #b4233d;
        }

        .status-selesai {
            background: #e4f6e9;
            color: #258044;
        }

        .status-diproses {
            background: #fff0d5;
            color: #946200;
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

        <a href="user.php#produk">Produk</a>

        <a href="keranjang.php">🛒 Keranjang</a>

        <a href="pesanan.php" class="active">
            📦 Pesanan Saya
        </a>

        <a href="../logout.php">Logout</a>

    </div>

</nav>


<!-- RIWAYAT PESANAN -->

<section class="pesanan-section">

    <div class="pesanan-container">

        <div class="pesanan-title">

            <h1>📦 Pesanan Saya</h1>

            <p>
                Lihat riwayat dan status pesanan kamu
            </p>

        </div>

        <?php if (!empty($pesan)) { ?>

            <div class="pesan-notifikasi">
                <?= htmlspecialchars($pesan) ?>
            </div>

        <?php } ?>


        <?php if (mysqli_num_rows($query_orders) > 0) { ?>

            <div class="pesanan-list">

                <?php while ($order = mysqli_fetch_assoc($query_orders)) { ?>

                    <?php

                    $order_id = (int) $order['id'];

                    $status = strtolower(trim($order['status']));

                    $status_class = str_replace(' ', '-', $status);

                    // Status yang boleh dibatalkan
                    $status_bisa_batal = [
                        'menunggu',
                        'pending',
                        'menunggu pembayaran',
                        'menunggu konfirmasi',
                        'menunggu verifikasi'
                    ];

                    $bisa_dibatalkan = in_array(
                        $status,
                        $status_bisa_batal,
                        true
                    );

                    $pesanan_selesai = ($status === 'selesai');

                    // Detail produk
                    $query_details = mysqli_query(
                        $conn,
                        "SELECT
                            od.product_id,
                            od.jumlah,
                            od.harga,
                            od.subtotal,
                            p.nama_produk,
                            p.gambar
                         FROM order_details od
                         LEFT JOIN products p
                            ON od.product_id = p.id
                         WHERE od.order_id = '$order_id'"
                    );

                    ?>

                    <div class="pesanan-card">

                        <!-- HEADER PESANAN -->

                        <div class="pesanan-header">

                            <div>

                                <h2>
                                    Pesanan #<?= $order_id ?>
                                </h2>

                                <p>
                                    <?= date(
                                        'd F Y, H:i',
                                        strtotime($order['tanggal_pesanan'])
                                    ) ?>
                                </p>

                            </div>

                            <span class="status-pesanan status-<?= htmlspecialchars($status_class) ?>">
                                <?= htmlspecialchars($order['status']) ?>
                            </span>

                        </div>


                        <!-- PRODUK -->

                        <div class="pesanan-produk">

                            <?php while ($detail = mysqli_fetch_assoc($query_details)) { ?>

                                <div class="pesanan-item">

                                    <div class="pesanan-gambar">

                                        <?php if (!empty($detail['gambar'])) { ?>

                                            <img
                                                src="../assets/img/produk/<?= htmlspecialchars($detail['gambar']) ?>"
                                                alt="<?= htmlspecialchars($detail['nama_produk'] ?? 'Produk') ?>"
                                            >

                                        <?php } else { ?>

                                            🍫

                                        <?php } ?>

                                    </div>

                                    <div class="pesanan-info">

                                        <h3>
                                            <?= htmlspecialchars(
                                                $detail['nama_produk'] ?? 'Produk'
                                            ) ?>
                                        </h3>

                                        <p>
                                            <?= $detail['jumlah'] ?>
                                            × Rp
                                            <?= number_format(
                                                $detail['harga'],
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </p>

                                        <?php if ($pesanan_selesai) { ?>

                                            <a
                                                href="review_produk.php?id=<?= (int)$detail['product_id'] ?>"
                                                class="btn-review-pesanan">
                                                ⭐ Beri Review
                                            </a>

                                        <?php } ?>

                                    </div>

                                    <strong>
                                        Rp
                                        <?= number_format(
                                            $detail['subtotal'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </strong>

                                </div>

                            <?php } ?>

                        </div>


                        <!-- ALAMAT DAN PEMBAYARAN -->

                        <div class="pesanan-detail">

                            <div>

                                <span>📍 Alamat Pengiriman</span>

                                <p>
                                    <?= nl2br(
                                        htmlspecialchars($order['alamat'])
                                    ) ?>
                                </p>

                            </div>

                            <div>

                                <span>💳 Pembayaran</span>

                                <p>
                                    <?= htmlspecialchars(
                                        $order['metode_pembayaran']
                                    ) ?>
                                </p>

                            </div>

                        </div>


                        <!-- TOTAL -->

                        <div class="pesanan-footer">

                            <span>Total Pesanan</span>

                            <strong>
                                Rp
                                <?= number_format(
                                    $order['total_harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </strong>

                        </div>


                        <!-- TOMBOL AKSI -->

                        <div class="pesanan-actions">

                            <?php if ($bisa_dibatalkan) { ?>

                                <form method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan ini?');">

                                    <input
                                        type="hidden"
                                        name="order_id"
                                        value="<?= $order_id ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($_SESSION['csrf_pesanan']) ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="batalkan_pesanan"
                                        class="btn-batal-pesanan">

                                        ✖ Batalkan Pesanan

                                    </button>

                                </form>

                            <?php } ?>


                            <?php if ($status !== 'dibatalkan') { ?>

                                <a
                                    href="lacak_pesanan.php?id=<?= $order_id ?>"
                                    class="tracking-button">

                                    📦 Lacak Pesanan

                                </a>

                            <?php } ?>

                        </div>

                    </div>

                <?php } ?>

            </div>

        <?php } else { ?>

            <div class="pesanan-kosong">

                <div class="pesanan-kosong-icon">
                    🛍️
                </div>

                <h2>Belum Ada Pesanan</h2>

                <p>
                    Kamu belum memiliki riwayat pesanan.
                </p>

                <a href="user.php">
                    🍫 Mulai Belanja
                </a>

            </div>

        <?php } ?>

    </div>

</section>

</body>
</html>
