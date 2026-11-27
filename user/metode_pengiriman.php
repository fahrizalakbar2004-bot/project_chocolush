
<?php
session_start();
include "../config/database.php";

// Cek login customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

// Cek ID pesanan dan user
if (!isset($_SESSION['id']) || !isset($_GET['id'])) {
    header("Location: pesanan.php");
    exit;
}

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['id'];

// Ambil data pesanan
$query = mysqli_query($conn, "
    SELECT * FROM orders
    WHERE id = '$id' AND user_id = '$user_id'
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

$pesanan = mysqli_fetch_assoc($query);

if (!$pesanan) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

$error = "";

// Proses simpan pengiriman
if (isset($_POST['simpan_pengiriman'])) {

    $metode = $_POST['metode_pengiriman'] ?? '';
    $nama = trim($_POST['nama_penerima'] ?? '');
    $hp = trim($_POST['nomor_hp_penerima'] ?? '');

    if (!in_array($metode, ['Ojek Online', 'Ambil di Toko'], true)) {
        $error = "Silakan pilih metode pengiriman.";

    } elseif ($nama == "" || $hp == "") {
        $error = "Nama penerima dan nomor HP wajib diisi.";

    } else {

        $nama = mysqli_real_escape_string($conn, $nama);
        $hp = mysqli_real_escape_string($conn, $hp);

        $ongkir = ($metode == "Ojek Online") ? 10000 : 0;

        $update = mysqli_query($conn, "
            UPDATE orders SET
                metode_pengiriman = '$metode',
                nama_penerima = '$nama',
                nomor_hp_penerima = '$hp',
                ongkir = '$ongkir'
            WHERE id = '$id' AND user_id = '$user_id'
        ");

        if ($update) {
            header("Location: lacak_pesanan.php?id=$id");
            exit;
        } else {
            $error = "Gagal menyimpan data pengiriman: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Metode Pengiriman - ChocoLush</title>

    <!-- Pemanggilan CSS diperbaiki -->
    <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/style.css?v=3">
</head>

<body>

<div class="delivery-container">

    <h2>Metode Pengiriman</h2>

    <p>Pilih cara menerima pesanan ChocoLush kamu.</p>

    <?php if ($error != ""): ?>
        <p class="delivery-error">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <div class="delivery-option">

            <input
                type="radio"
                name="metode_pengiriman"
                value="Ojek Online"
                required
                <?= ($pesanan['metode_pengiriman'] ?? '') == 'Ojek Online' ? 'checked' : ''; ?>
            >

            <label>
                <h3>Ojek Online</h3>
                <p>Pesanan akan diantar menggunakan ojek online.</p>
                <strong>Ongkir Rp10.000</strong>
            </label>

        </div>

        <div class="delivery-option">

            <input
                type="radio"
                name="metode_pengiriman"
                value="Ambil di Toko"
                <?= ($pesanan['metode_pengiriman'] ?? '') == 'Ambil di Toko' ? 'checked' : ''; ?>
            >

            <label>
                <h3>Ambil di Toko</h3>
                <p>Pesanan diambil langsung di toko ChocoLush.</p>
                <strong>Gratis ongkir</strong>
            </label>

        </div>

        <div class="delivery-form">

            <h3>Data Penerima</h3>

            <label>Nama Penerima</label>

            <input
                type="text"
                name="nama_penerima"
                placeholder="Masukkan nama penerima"
                value="<?= htmlspecialchars($pesanan['nama_penerima'] ?? ''); ?>"
                required
            >

            <label>Nomor HP</label>

            <input
                type="text"
                name="nomor_hp_penerima"
                placeholder="Masukkan nomor HP"
                value="<?= htmlspecialchars($pesanan['nomor_hp_penerima'] ?? ''); ?>"
                required
            >

            <label>Alamat Pengiriman</label>

            <textarea readonly><?= htmlspecialchars($pesanan['alamat']); ?></textarea>

        </div>

        <button type="submit" name="simpan_pengiriman">
            Simpan Pengiriman
        </button>

    </form>

</div>

</body>
</html>
