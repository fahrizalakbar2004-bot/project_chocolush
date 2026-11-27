<?php

session_start();
include "../config/database.php";

// =====================================================
// CEK LOGIN ADMIN
// =====================================================

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// =====================================================
// AMBIL ID PESANAN
// =====================================================

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: pesanan.php");
    exit;
}

// =====================================================
// AMBIL DATA PESANAN
// =====================================================

$query_order = mysqli_query(
    $conn,
    "SELECT
        o.id,
        o.user_id,
        o.alamat,
        o.metode_pembayaran,
        o.metode_pengiriman,
        o.nama_penerima,
        o.nomor_hp_penerima,
        o.ongkir,
        o.total_harga,
        o.status
     FROM orders o
     WHERE o.id = '$id'
     LIMIT 1"
);

if (!$query_order || mysqli_num_rows($query_order) == 0) {
    die("
        <div style='font-family:Arial;padding:40px;text-align:center'>
            <h2>Pesanan tidak ditemukan</h2>
            <p>ID pesanan #$id tidak tersedia.</p>
            <a href='pesanan.php'>Kembali ke Pesanan</a>
        </div>
    ");
}

$order = mysqli_fetch_assoc($query_order);

// =====================================================
// TENTUKAN ALUR STATUS BERDASARKAN PENGIRIMAN
// =====================================================

$metode_pengiriman = trim($order['metode_pengiriman'] ?? '');

if (strcasecmp($metode_pengiriman, 'Ambil di Toko') == 0) {

    $status_valid = [
        'Menunggu',
        'Diproses',
        'Siap Diambil',
        'Selesai',
        'Dibatalkan'
    ];

    $jenis_pengiriman = 'Ambil di Toko';

} else {

    $status_valid = [
        'Menunggu',
        'Diproses',
        'Dikirim',
        'Selesai',
        'Dibatalkan'
    ];

    $jenis_pengiriman = 'Ojek Online';

}


/* =====================================================
   PROSES UBAH STATUS PESANAN + NOTIFIKASI CUSTOMER
===================================================== */

if (isset($_POST['ubah_status'])) {

    $status_baru = trim($_POST['status'] ?? '');
    $status_lama = $order['status'];

    if (in_array($status_baru, $status_valid, true)) {

        $status_escaped = mysqli_real_escape_string(
            $conn,
            $status_baru
        );

        $update = mysqli_query(
            $conn,
            "UPDATE orders
             SET status = '$status_escaped'
             WHERE id = '$id'"
        );

        if ($update) {

            // NOTIFIKASI HANYA JIKA STATUS BERUBAH
            if ($status_lama != $status_baru) {

                $user_id = intval($order['user_id']);

                $judul = "Status Pesanan Diperbarui";

                $pesan = "Pesanan #$id kamu sekarang berstatus $status_baru.";

                $link = "pesanan.php";

                $judul_escaped = mysqli_real_escape_string(
                    $conn,
                    $judul
                );

                $pesan_escaped = mysqli_real_escape_string(
                    $conn,
                    $pesan
                );

                $link_escaped = mysqli_real_escape_string(
                    $conn,
                    $link
                );

                mysqli_query(
                    $conn,
                    "INSERT INTO notifications
                    (user_id, order_id, judul, pesan, link)
                    VALUES
                    ('$user_id', '$id', '$judul_escaped',
                    '$pesan_escaped', '$link_escaped')"
                );
            }

            header(
                "Location: detail_pesanan.php?id=$id&success=1"
            );
            exit;

        } else {

            $error = "Status pesanan gagal diperbarui.";

        }

    } else {

        $error = "Status tidak sesuai dengan metode pengiriman.";

    }

}

// =====================================================
// AMBIL DETAIL PRODUK PESANAN
// =====================================================

$query_detail = mysqli_query(
    $conn,
    "SELECT
        od.id,
        od.order_id,
        od.product_id,
        od.jumlah,
        od.harga,
        od.subtotal,
        p.nama_produk,
        p.gambar
     FROM order_details od
     LEFT JOIN products p ON od.product_id = p.id
     WHERE od.order_id = '$id'
     ORDER BY od.id ASC"
);

// =====================================================
// DATA CUSTOMER
// =====================================================

$customer_id = intval($order['user_id']);
$customer_nama = "Customer #" . $customer_id;

$query_customer = mysqli_query(
    $conn,
    "SELECT *
     FROM users
     WHERE id = '$customer_id'
     LIMIT 1"
);

if ($query_customer && mysqli_num_rows($query_customer) > 0) {

    $customer = mysqli_fetch_assoc($query_customer);

    if (!empty($customer['nama'])) {
        $customer_nama = $customer['nama'];
    } elseif (!empty($customer['name'])) {
        $customer_nama = $customer['name'];
    } elseif (!empty($customer['username'])) {
        $customer_nama = $customer['username'];
    }

}

// =====================================================
// PESAN BERHASIL
// =====================================================

$success = isset($_GET['success']);

// =====================================================
// CLASS STATUS
// =====================================================

$status_class = 'status-menunggu';

if ($order['status'] == 'Diproses') {
    $status_class = 'status-diproses';
} elseif ($order['status'] == 'Dikirim') {
    $status_class = 'status-dikirim';
} elseif ($order['status'] == 'Siap Diambil') {
    $status_class = 'status-siap';
} elseif ($order['status'] == 'Selesai') {
    $status_class = 'status-selesai';
} elseif ($order['status'] == 'Dibatalkan') {
    $status_class = 'status-dibatalkan';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Pesanan #<?= $id; ?> - ChocoLush</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #fff7f8;
    color: #543333;
}

/* SIDEBAR */

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 250px;
    height: 100vh;
    background: #754848;
    color: white;
    padding: 30px 20px;
}

.sidebar-logo {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 40px;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.sidebar-menu a {
    text-decoration: none;
    color: white;
    padding: 16px 18px;
    border-radius: 14px;
    font-size: 17px;
    transition: 0.2s;
}

.sidebar-menu a:hover {
    background: rgba(255,255,255,0.15);
}

.sidebar-menu a.active {
    background: #dc6583;
    font-weight: bold;
}

/* MAIN */

.main {
    margin-left: 250px;
    padding: 40px;
    min-height: 100vh;
}

/* HEADER */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 15px;
}

.page-header h1 {
    margin: 0 0 8px;
    font-size: 34px;
    color: #5a3636;
}

.page-header p {
    margin: 0;
    color: #8d7070;
}

.back-button {
    text-decoration: none;
    background: white;
    color: #c94f70;
    border: 1px solid #f0c5cf;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: bold;
}

.back-button:hover {
    background: #fff0f3;
}

/* ALERT */

.alert {
    padding: 15px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: bold;
}

.alert-success {
    background: #e8f8ed;
    color: #26733c;
    border: 1px solid #bce8c8;
}

.alert-error {
    background: #ffe8e8;
    color: #a52d2d;
    border: 1px solid #f2bcbc;
}

/* CARD */

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 25px;
}

.card,
.product-card {
    background: white;
    border-radius: 18px;
    padding: 25px;
    border: 1px solid #f1d5dc;
    box-shadow: 0 8px 25px rgba(100,50,60,0.06);
}

.card h2,
.product-card h2 {
    margin-top: 0;
    margin-bottom: 22px;
    color: #633b3b;
    font-size: 21px;
}

/* INFORMATION */

.info-row {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    padding: 13px 0;
    border-bottom: 1px solid #f3e5e8;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #917878;
}

.info-value {
    font-weight: bold;
    text-align: right;
    color: #563535;
}

.address {
    line-height: 1.6;
    text-align: right;
    max-width: 60%;
}

/* DELIVERY TYPE */

.delivery-box {
    margin-bottom: 25px;
    padding: 22px;
    border-radius: 16px;
    background: #fff0f3;
    border: 1px solid #f1d1da;
}

.delivery-box h3 {
    margin: 0 0 8px;
    color: #633b3b;
}

.delivery-box p {
    margin: 5px 0;
    color: #876767;
    line-height: 1.6;
}

.delivery-label {
    display: inline-block;
    margin-top: 8px;
    padding: 8px 14px;
    border-radius: 20px;
    background: white;
    color: #c94f70;
    font-weight: bold;
}

/* STATUS FORM */

.status-form {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.status-form select {
    flex: 1;
    min-width: 220px;
    padding: 13px 15px;
    border: 1px solid #e6cbd2;
    border-radius: 10px;
    background: white;
    font-size: 15px;
    color: #543333;
    outline: none;
}

.status-form select:focus {
    border-color: #d85e7b;
}

.btn-update {
    border: none;
    background: #d9617d;
    color: white;
    padding: 13px 22px;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    font-size: 15px;
}

.btn-update:hover {
    background: #c9506c;
}

/* STATUS BADGE */

.status-badge {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 14px;
}

.status-menunggu {
    background: #fff1c9;
    color: #9a7200;
}

.status-diproses {
    background: #e5efff;
    color: #3764a3;
}

.status-dikirim {
    background: #e6f7ff;
    color: #16708e;
}

.status-siap {
    background: #f0e6ff;
    color: #7043a5;
}

.status-selesai {
    background: #e3f7e9;
    color: #287341;
}

.status-dibatalkan {
    background: #ffe5e5;
    color: #a93636;
}

/* STATUS FLOW */

.flow-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}

.flow-item {
    background: white;
    border: 1px solid #efd5dc;
    border-radius: 10px;
    padding: 10px 13px;
    color: #754848;
    font-size: 13px;
    font-weight: bold;
}

.flow-item.current {
    background: #754848;
    color: white;
    border-color: #754848;
}

/* TABLE */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    min-width: 600px;
}

th {
    background: #fff0f3;
    color: #704848;
    text-align: left;
    padding: 15px;
    font-size: 14px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #f2e6e8;
    vertical-align: middle;
}

tr:hover td {
    background: #fffafb;
}

/* PRODUCT IMAGE */

.product-image {
    width: 65px;
    height: 65px;
    border-radius: 12px;
    overflow: hidden;
    background: #fff1f3;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    flex-shrink: 0;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-name {
    font-weight: bold;
    color: #5d3838;
}

.price {
    font-weight: bold;
    color: #d45776;
}

/* TOTAL */

.total-box {
    margin-top: 20px;
    display: flex;
    justify-content: flex-end;
}

.total-inner {
    width: 330px;
    background: #fff4f6;
    border-radius: 14px;
    padding: 20px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.total-label {
    font-size: 18px;
    font-weight: bold;
}

.total-value {
    font-size: 24px;
    font-weight: bold;
    color: #d45675;
}

/* RESPONSIVE */

@media (max-width: 900px) {

    .sidebar {
        position: static;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .detail-grid {
        grid-template-columns: 1fr;
    }

    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 600px) {

    .sidebar-menu {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .info-row {
        flex-direction: column;
        gap: 5px;
    }

    .info-value,
    .address {
        text-align: left;
        max-width: 100%;
    }

    .status-form {
        flex-direction: column;
        align-items: stretch;
    }

    .status-form select {
        width: 100%;
    }

    .btn-update {
        width: 100%;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="sidebar-logo">
        🍫 ChocoLush
    </div>

    <div class="sidebar-menu">

        <a href="dashboard.php">📊 Dashboard</a>

        <a href="produk.php">📦 Produk</a>

        <a href="pesanan.php" class="active">🛒 Pesanan</a>

        <a href="promo.php">🎁 Promo</a>

        <a href="transaksi.php">💰 Transaksi</a>

        <a href="laporan.php">📈 Laporan</a>

        <a href="../logout.php">🚪 Logout</a>

    </div>

</aside>

<!-- MAIN -->

<main class="main">

    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h1>Detail Pesanan #<?= $id; ?></h1>

            <p>
                Lihat informasi lengkap dan kelola status pesanan.
            </p>

        </div>

        <a href="pesanan.php" class="back-button">
            ← Kembali ke Pesanan
        </a>

    </div>

    <!-- ALERT -->

    <?php if ($success) { ?>

        <div class="alert alert-success">
            ✓ Status pesanan berhasil diperbarui.
        </div>

    <?php } ?>

    <?php if (!empty($error)) { ?>

        <div class="alert alert-error">
            ⚠️ <?= htmlspecialchars($error); ?>
        </div>

    <?php } ?>

    <!-- INFORMASI METODE PENGIRIMAN -->

    <div class="delivery-box">

        <h3>
            <?= $jenis_pengiriman == 'Ambil di Toko'
                ? '🏪 Informasi Pengambilan Pesanan'
                : '🚚 Informasi Pengiriman Pesanan'; ?>
        </h3>

        <?php if ($jenis_pengiriman == 'Ambil di Toko') { ?>

            <p>
                Pelanggan memilih untuk mengambil pesanan langsung di toko ChocoLush.
            </p>

            <span class="delivery-label">
                🏪 Pengambilan di Toko
            </span>

            <p style="margin-top:12px;">
                Admin perlu menyiapkan pesanan dan mengubah status menjadi
                <strong>Siap Diambil</strong> setelah pesanan siap.
            </p>

        <?php } else { ?>

            <p>
                Pesanan akan dikirim menggunakan layanan ojek online.
            </p>

            <span class="delivery-label">
                🚚 Pengiriman Ojek Online
            </span>

            <p style="margin-top:12px;">
                Admin perlu menyiapkan pesanan, kemudian mengubah status menjadi
                <strong>Dikirim</strong> ketika pesanan diserahkan kepada driver.
            </p>

        <?php } ?>

    </div>

    <!-- INFORMASI PESANAN -->

    <div class="detail-grid">

        <!-- CUSTOMER -->

        <div class="card">

            <h2>👤 Informasi Customer</h2>

            <div class="info-row">
                <span class="info-label">Customer</span>
                <span class="info-value">
                    <?= htmlspecialchars($customer_nama); ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">ID Customer</span>
                <span class="info-value">
                    #<?= $customer_id; ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">ID Pesanan</span>
                <span class="info-value">
                    #<?= $id; ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Nama Penerima</span>
                <span class="info-value">
                    <?= htmlspecialchars($order['nama_penerima'] ?? '-'); ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Nomor HP</span>
                <span class="info-value">
                    <?= htmlspecialchars($order['nomor_hp_penerima'] ?? '-'); ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <?= $jenis_pengiriman == 'Ambil di Toko'
                        ? 'Alamat Pengambilan'
                        : 'Alamat Pengiriman'; ?>
                </span>

                <span class="info-value address">
                    <?= nl2br(htmlspecialchars($order['alamat'] ?? '-')); ?>
                </span>
            </div>

        </div>

        <!-- PEMBAYARAN -->

        <div class="card">

            <h2>💳 Informasi Pembayaran</h2>

            <div class="info-row">
                <span class="info-label">Metode Pembayaran</span>
                <span class="info-value">
                    <?= htmlspecialchars($order['metode_pembayaran'] ?? '-'); ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Metode Pengiriman</span>
                <span class="info-value">
                    <?= htmlspecialchars($metode_pengiriman ?: '-'); ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Ongkir</span>
                <span class="info-value price">
                    Rp<?= number_format($order['ongkir'] ?? 0, 0, ',', '.'); ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Total Pembayaran</span>
                <span class="info-value price">
                    Rp<?= number_format($order['total_harga'], 0, ',', '.'); ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Status Saat Ini</span>

                <span class="info-value">
                    <span class="status-badge <?= $status_class; ?>">
                        <?= htmlspecialchars($order['status']); ?>
                    </span>
                </span>
            </div>

        </div>

    </div>

    <!-- ALUR STATUS PESANAN -->

    <div class="card" style="margin-bottom:25px;">

        <h2>📋 Alur Status Pesanan</h2>

        <p style="color:#8d7070;">
            Alur status menyesuaikan metode pengiriman yang dipilih pelanggan.
        </p>

        <div class="flow-container">

            <?php foreach ($status_valid as $nama_status) { ?>

                <?php if ($nama_status != 'Dibatalkan') { ?>

                    <div class="flow-item <?= ($order['status'] == $nama_status) ? 'current' : ''; ?>">

                        <?= htmlspecialchars($nama_status); ?>

                    </div>

                <?php } ?>

            <?php } ?>

        </div>

        <?php if ($order['status'] == 'Dibatalkan') { ?>

            <p style="color:#a93636;font-weight:bold;margin-top:15px;">
                ⚠️ Pesanan ini telah dibatalkan.
            </p>

        <?php } ?>

    </div>

    <!-- UBAH STATUS -->

    <div class="card" style="margin-bottom:25px;">

        <h2>⚙️ Ubah Status Pesanan</h2>

        <p style="color:#8d7070;">
            Pilih status sesuai perkembangan pesanan pelanggan.
        </p>

        <form method="POST" class="status-form">

            <select name="status" required>

                <option value="">
                    -- Pilih Status Baru --
                </option>

                <?php foreach ($status_valid as $nama_status) { ?>

                    <option
                        value="<?= htmlspecialchars($nama_status); ?>"
                        <?= ($order['status'] == $nama_status) ? 'selected' : ''; ?>
                    >
                        <?= htmlspecialchars($nama_status); ?>
                    </option>

                <?php } ?>

            </select>

            <button
                type="submit"
                name="ubah_status"
                class="btn-update"
            >
                ✓ Simpan Status
            </button>

        </form>

        <?php if ($jenis_pengiriman == 'Ambil di Toko') { ?>

            <p style="margin-top:15px;color:#8d7070;font-size:14px;">
                💡 Tips: Pilih <strong>Siap Diambil</strong> setelah pesanan selesai disiapkan.
            </p>

        <?php } else { ?>

            <p style="margin-top:15px;color:#8d7070;font-size:14px;">
                💡 Tips: Pilih <strong>Dikirim</strong> setelah pesanan diserahkan kepada driver.
            </p>

        <?php } ?>

    </div>

    <!-- DETAIL PRODUK -->

    <div class="product-card">

        <h2>🛍️ Produk yang Dipesan</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php

                    $jumlah_item = 0;

                    if (
                        $query_detail &&
                        mysqli_num_rows($query_detail) > 0
                    ) {

                        while ($detail = mysqli_fetch_assoc($query_detail)) {

                            $jumlah_item += intval($detail['jumlah']);

                    ?>

                        <tr>

                            <td>

                                <div style="display:flex;align-items:center;gap:15px;">

                                    <div class="product-image">

                                        <?php if (!empty($detail['gambar'])) { ?>

                                            <img
                                                src="../assets/img/produk/<?= htmlspecialchars($detail['gambar']); ?>"
                                                alt="<?= htmlspecialchars($detail['nama_produk'] ?? 'Produk'); ?>"
                                            >

                                        <?php } else { ?>

                                            🍫

                                        <?php } ?>

                                    </div>

                                    <div class="product-name">
                                        <?= htmlspecialchars($detail['nama_produk'] ?? 'Produk'); ?>
                                    </div>

                                </div>

                            </td>

                            <td>
                                Rp<?= number_format($detail['harga'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                <?= intval($detail['jumlah']); ?> pcs
                            </td>

                            <td>
                                <strong class="price">
                                    Rp<?= number_format($detail['subtotal'], 0, ',', '.'); ?>
                                </strong>
                            </td>

                        </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>
                            <td colspan="4" style="text-align:center;padding:40px;">
                                Produk pesanan tidak ditemukan.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- TOTAL -->

        <div class="total-box">

            <div class="total-inner">

                <div class="total-row">

                    <span class="total-label">
                        Total Pembayaran
                    </span>

                    <span class="total-value">
                        Rp<?= number_format($order['total_harga'], 0, ',', '.'); ?>
                    </span>

                </div>

                <div style="margin-top:10px;color:#8d7070;text-align:right;">
                    <?= $jumlah_item; ?> item produk
                </div>

            </div>

        </div>

    </div>

</main>

</body>
</html>
