<?php
session_start();
include "../config/database.php";

// CEK LOGIN ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// AMBIL ID PRODUK
$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: produk.php");
    exit;
}

// AMBIL DATA PRODUK
$query_produk = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($query_produk);

if (!$product) {
    header("Location: produk.php");
    exit;
}

// ========================================
// PROSES UPDATE PRODUK
// ========================================

if (isset($_POST['update'])) {

    $nama_produk = mysqli_real_escape_string(
        $conn,
        $_POST['nama_produk']
    );

    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $deskripsi = mysqli_real_escape_string(
        $conn,
        $_POST['deskripsi']
    );

    // GAMBAR LAMA
    $gambar = $product['gambar'];

    // JIKA ADMIN UPLOAD GAMBAR BARU
    if (!empty($_FILES['gambar']['name'])) {

        $nama_asli = basename($_FILES['gambar']['name']);
        $tmp_gambar = $_FILES['gambar']['tmp_name'];

        $ekstensi = strtolower(
            pathinfo($nama_asli, PATHINFO_EXTENSION)
        );

        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ekstensi, $ekstensi_valid)) {

            $gambar_baru = uniqid() . "_" . $nama_asli;

            $folder = "../assets/img/produk/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            if (move_uploaded_file(
                $tmp_gambar,
                $folder . $gambar_baru
            )) {
                $gambar = $gambar_baru;
            }
        }
    }

    // UPDATE DATA PRODUK
    $query_update = mysqli_query($conn, "
        UPDATE products SET
            nama_produk = '$nama_produk',
            harga = '$harga',
            stok = '$stok',
            deskripsi = '$deskripsi',
            gambar = '$gambar'
        WHERE id = '$id'
    ");

    if ($query_update) {

        header("Location: produk.php?berhasil_update=1");
        exit;

    } else {

        echo "Gagal memperbarui produk: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Produk - ChocoLush</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .preview-gambar {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #f3c6d2;
            margin: 10px 0;
        }

        .form-box input,
        .form-box textarea {
            width: 100%;
        }
    </style>

</head>

<body>

<div class="admin-container">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <h2>🍫 ChocoLush</h2>

        <a href="dashboard.php">📊 Dashboard</a>

        <a href="produk.php">🍫 Produk</a>

        <a href="pesanan.php">🛒 Pesanan</a>

        <a href="promo.php">🎁 Promo</a>

        <a href="blog.php">📰 Blog & Berita</a>

        <a href="transaksi.php">💰 Transaksi</a>

        <a href="cs.php">🎧 Customer Service</a>

        <a href="laporan.php">📈 Laporan</a>

        <a href="../logout.php">🚪 Logout</a>

    </aside>


    <!-- CONTENT -->

    <main class="admin-content">

        <div class="form-box">

            <h1>Edit Produk</h1>

            <p>Perbarui informasi produk ChocoLush.</p>


            <form method="POST" enctype="multipart/form-data">

                <!-- NAMA -->
                <label>Nama Produk</label>

                <input
                    type="text"
                    name="nama_produk"
                    value="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                    required
                >


                <!-- HARGA -->
                <label>Harga</label>

                <input
                    type="number"
                    name="harga"
                    value="<?php echo htmlspecialchars($product['harga']); ?>"
                    required
                >


                <!-- STOK -->
                <label>Stok</label>

                <input
                    type="number"
                    name="stok"
                    value="<?php echo htmlspecialchars($product['stok']); ?>"
                    required
                >


                <!-- GAMBAR LAMA -->
                <label>Gambar Produk Saat Ini</label>

                <?php if (!empty($product['gambar'])) { ?>

                    <img
                        src="../assets/img/produk/<?php echo htmlspecialchars($product['gambar']); ?>"
                        class="preview-gambar"
                        alt="Gambar Produk"
                    >

                <?php } else { ?>

                    <p>Belum ada gambar produk.</p>

                <?php } ?>


                <!-- GAMBAR BARU -->
                <label>Ganti Gambar (Opsional)</label>

                <input
                    type="file"
                    name="gambar"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small>
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>


                <!-- DESKRIPSI -->
                <label>Deskripsi</label>

                <textarea
                    name="deskripsi"
                    required
                ><?php echo htmlspecialchars($product['deskripsi']); ?></textarea>


                <!-- BUTTON -->
                <div class="form-button">

                    <a href="produk.php" class="btn-kembali">
                        Kembali
                    </a>

                    <button
                        type="submit"
                        name="update"
                        class="btn-simpan"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>