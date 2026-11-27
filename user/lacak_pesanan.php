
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
// AMBIL ID PESANAN
// ========================================

if (!isset($_SESSION['id']) || !isset($_GET['id'])) {
    header("Location: pesanan.php");
    exit;
}

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['id'];

if ($id <= 0) {
    header("Location: pesanan.php");
    exit;
}

// ========================================
// AMBIL DATA PESANAN TERBARU
// ========================================

$query = mysqli_query($conn, "
    SELECT *
    FROM orders
    WHERE id = '$id'
    AND user_id = '$user_id'
    LIMIT 1
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

$pesanan = mysqli_fetch_assoc($query);

if (!$pesanan) {
    die("Pesanan tidak ditemukan.");
}

// ========================================
// AMBIL STATUS DAN METODE PENGIRIMAN
// ========================================

$status = trim($pesanan['status'] ?? '');

$metode_pengiriman = trim(
    $pesanan['metode_pengiriman'] ?? ''
);

// Jika status kosong
if ($status == '') {

    mysqli_query($conn, "
        UPDATE orders
        SET status = 'Menunggu'
        WHERE id = '$id'
        AND user_id = '$user_id'
    ");

    $status = 'Menunggu';
}

// Samakan format penulisan status
$status_mapping = [
    'menunggu' => 'Menunggu',
    'diproses' => 'Diproses',
    'dikirim' => 'Dikirim',
    'siap diambil' => 'Siap Diambil',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan'
];

$status_key = strtolower(trim($status));

if (isset($status_mapping[$status_key])) {
    $status = $status_mapping[$status_key];
}

// ========================================
// TENTUKAN ALUR STATUS
// ========================================

if (strcasecmp($metode_pengiriman, 'Ambil di Toko') == 0) {

    $daftar_status = [
        'Menunggu',
        'Diproses',
        'Siap Diambil',
        'Selesai'
    ];

} else {

    $daftar_status = [
        'Menunggu',
        'Diproses',
        'Dikirim',
        'Selesai'
    ];

}

// ========================================
// CARI POSISI STATUS SEKARANG
// ========================================

$urutan = array_search($status, $daftar_status, true);

// ========================================
// ICON DAN KETERANGAN STATUS
// ========================================

$icon_status = [
    'Menunggu' => '📝',
    'Diproses' => '🍫',
    'Dikirim' => '🚚',
    'Siap Diambil' => '🏪',
    'Selesai' => '✅',
    'Dibatalkan' => '❌'
];

$keterangan_status = [
    'Menunggu' => 'Pesanan kamu sedang menunggu konfirmasi admin.',
    'Diproses' => 'Pesanan kamu sedang disiapkan oleh tim ChocoLush.',
    'Dikirim' => 'Pesanan kamu sedang dalam perjalanan.',
    'Siap Diambil' => 'Pesanan sudah siap. Silakan ambil di toko ChocoLush.',
    'Selesai' => 'Pesanan telah selesai. Terima kasih sudah berbelanja!',
    'Dibatalkan' => 'Pesanan kamu telah dibatalkan oleh admin.'
];

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Refresh otomatis setiap 15 detik -->
<meta http-equiv="refresh" content="15">

<title>Lacak Pesanan - ChocoLush</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 35px 15px;
    font-family: Arial, sans-serif;
    background: #fff7f8;
    color: #543333;
}

.tracking-container {
    max-width: 950px;
    margin: auto;
    padding: 35px;
    background: #fff;
    border-radius: 20px;
    border: 1px solid #f1d5dc;
    box-shadow: 0 8px 30px rgba(100,50,60,0.06);
}

.header {
    margin-bottom: 30px;
}

.header h2 {
    color: #754848;
    font-size: 30px;
    margin: 0 0 10px;
}

.header p {
    color: #987d7d;
    margin: 0;
}

/* INFORMASI PESANAN */

.tracking-info {
    background: #fff5f6;
    border: 1px solid #f2dce1;
    border-radius: 15px;
    padding: 22px;
    margin-bottom: 30px;
}

.tracking-info h3 {
    margin-top: 0;
    color: #754848;
}

.info-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 11px 0;
    border-bottom: 1px solid #f0e1e4;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #987d7d;
}

.info-value {
    font-weight: bold;
    text-align: right;
    color: #593838;
}

/* STATUS */

.status-heading {
    color: #754848;
    margin-bottom: 25px;
}

.status-description {
    background: #fff4e1;
    border: 1px solid #f4d69c;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 30px;
    line-height: 1.6;
    color: #815b35;
}

/* TIMELINE */

.tracking-timeline {
    margin: 25px 0 35px;
}

.tracking-step {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    min-height: 105px;
    position: relative;
}

.step-left {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 55px;
    flex-shrink: 0;
}

.step-number {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: #e5e5e5;
    color: #777;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    font-weight: bold;
    z-index: 2;
}

.step-line {
    width: 4px;
    height: 50px;
    background: #e2e2e2;
    border-radius: 5px;
    margin-top: 3px;
}

.tracking-step.active .step-number {
    background: #d9617d;
    color: white;
}

.tracking-step.active .step-line {
    background: #d9617d;
}

.step-content {
    padding-top: 7px;
}

.step-content h4 {
    margin: 0 0 8px;
    font-size: 19px;
    color: #8a7777;
}

.tracking-step.active .step-content h4 {
    color: #754848;
}

.step-content p {
    margin: 0;
    color: #9a8585;
    font-size: 14px;
    line-height: 1.5;
}

.tracking-step.active .step-content p {
    color: #b45a70;
}

/* STATUS BATAL */

.status-batal {
    background: #ffe8e8;
    border: 1px solid #f2bcbc;
    padding: 18px;
    border-radius: 12px;
    color: #a93636;
    font-weight: bold;
    margin: 25px 0;
}

/* BUTTON */

.tracking-button,
.refresh-button {
    display: inline-block;
    text-decoration: none;
    padding: 13px 23px;
    border-radius: 10px;
    font-weight: bold;
    transition: 0.2s;
    margin-top: 10px;
}

.tracking-button {
    background: #d9617d;
    color: white;
}

.tracking-button:hover {
    background: #c9506c;
}

.refresh-button {
    background: #754848;
    color: white;
    margin-left: 8px;
}

.refresh-button:hover {
    background: #5d3838;
}

.refresh-info {
    margin-top: 20px;
    font-size: 12px;
    color: #987d7d;
}

@media(max-width:600px) {

    .tracking-container {
        padding: 22px 17px;
    }

    .header h2 {
        font-size: 24px;
    }

    .info-row {
        flex-direction: column;
        gap: 5px;
    }

    .info-value {
        text-align: left;
    }

    .refresh-button {
        margin-left: 0;
    }

}

</style>

</head>

<body>

<div class="tracking-container">

    <div class="header">

        <h2>📦 Lacak Pesanan</h2>

        <p>
            Pantau perkembangan pesanan ChocoLush kamu di sini.
        </p>

    </div>

    <!-- INFORMASI PESANAN -->

    <div class="tracking-info">

        <h3>📋 Informasi Pesanan</h3>

        <div class="info-row">
            <span class="info-label">Nomor Pesanan</span>
            <span class="info-value">
                #<?= htmlspecialchars($pesanan['id']); ?>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Nama Penerima</span>
            <span class="info-value">
                <?= htmlspecialchars($pesanan['nama_penerima'] ?? '-'); ?>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Metode Pengiriman</span>
            <span class="info-value">
                <?= htmlspecialchars($metode_pengiriman ?: '-'); ?>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Nomor HP</span>
            <span class="info-value">
                <?= htmlspecialchars($pesanan['nomor_hp_penerima'] ?? '-'); ?>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Alamat</span>
            <span class="info-value">
                <?= htmlspecialchars($pesanan['alamat'] ?? '-'); ?>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Total Pembayaran</span>
            <span class="info-value">
                Rp<?= number_format($pesanan['total_harga'] ?? 0, 0, ',', '.'); ?>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Status Saat Ini</span>
            <span class="info-value">
                <?= htmlspecialchars($status); ?>
            </span>
        </div>

    </div>

    <!-- STATUS PESANAN -->

    <h3 class="status-heading">
        📍 Tahapan Pesanan
    </h3>

    <?php if ($status == 'Dibatalkan') { ?>

        <div class="status-batal">
            ⚠️ Pesanan kamu telah dibatalkan oleh admin.
        </div>

    <?php } elseif ($urutan === false) { ?>

        <div class="status-batal">
            Status pesanan belum dikenali.
            Silakan hubungi admin ChocoLush.
            <br><br>
            Status database:
            <?= htmlspecialchars($status ?: '(kosong)'); ?>
        </div>

    <?php } else { ?>

        <div class="status-description">

            <strong>
                <?= $icon_status[$status] ?? '📦'; ?>
                <?= htmlspecialchars($status); ?>
            </strong>

            <br>

            <?= htmlspecialchars($keterangan_status[$status] ?? ''); ?>

        </div>

        <div class="tracking-timeline">

            <?php foreach ($daftar_status as $index => $nama_status) { ?>

                <div class="tracking-step <?= ($index <= $urutan) ? 'active' : ''; ?>">

                    <div class="step-left">

                        <span class="step-number">
                            <?= $index + 1; ?>
                        </span>

                        <?php if ($index < count($daftar_status) - 1) { ?>

                            <div class="step-line"></div>

                        <?php } ?>

                    </div>

                    <div class="step-content">

                        <h4>
                            <?= $icon_status[$nama_status] ?? '📦'; ?>
                            <?= htmlspecialchars($nama_status); ?>
                        </h4>

                        <p>
                            <?= htmlspecialchars($keterangan_status[$nama_status] ?? ''); ?>
                        </p>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } ?>

    <!-- TOMBOL -->

    <a href="pesanan.php" class="tracking-button">
        ← Kembali ke Pesanan
    </a>

    <a href="lacak_pesanan.php?id=<?= $id; ?>" class="refresh-button">
        ↻ Refresh Status
    </a>

    <p class="refresh-info">
        Halaman diperbarui otomatis setiap 15 detik.
    </p>

</div>

</body>
</html>
