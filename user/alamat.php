
<?php
session_start();
include "../config/database.php";

// CEK LOGIN
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;

// AMBIL ALAMAT CUSTOMER
$stmt = mysqli_prepare(
    $conn,
    "SELECT alamat FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

$alamat = $data['alamat'] ?? '';

// SIMPAN ALAMAT
if (isset($_POST['simpan_alamat'])) {

    $alamat_baru = trim($_POST['alamat']);

    if ($alamat_baru == '') {

        $error = "Alamat tidak boleh kosong.";

    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE users SET alamat = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "si",
            $alamat_baru,
            $user_id
        );

        if (mysqli_stmt_execute($update)) {

            $alamat = $alamat_baru;
            $success = "Alamat berhasil disimpan!";

        } else {

            $error = "Alamat gagal disimpan.";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alamat Pengiriman - ChocoLush</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    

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
        <a href="pesanan.php">📦 Pesanan Saya</a>
        <a href="profil.php">👤 Profil</a>
        <a href="../logout.php">Logout</a>
    </div>

</nav>


<!-- CONTENT -->
<main class="alamat-container">

    <div class="alamat-header">

        <a href="profil.php" class="alamat-back">
            ← Kembali ke Profil
        </a>

        <h1>📍 Alamat Pengiriman</h1>

        <p>
            Pastikan alamat kamu benar agar pesanan
            sampai dengan aman.
        </p>

    </div>


    <div class="alamat-card">

        <div class="alamat-card-header">

            <div class="alamat-icon">
                🏠
            </div>

            <div>
                <h2>Alamat Utama</h2>
                <p>Alamat pengiriman pesanan kamu</p>
            </div>

        </div>


        <?php if (isset($success)) { ?>

            <div class="alamat-success">
                ✓ <?php echo htmlspecialchars($success); ?>
            </div>

        <?php } ?>


        <?php if (isset($error)) { ?>

            <div class="alamat-error">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>


        <form method="POST">

            <label for="alamat">
                Alamat Lengkap
            </label>

            <textarea
                name="alamat"
                id="alamat"
                rows="6"
                placeholder="Masukkan alamat lengkap: nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos..."
                required
            ><?php echo htmlspecialchars($alamat); ?></textarea>


            <div class="alamat-info">
                💡 Tambahkan detail alamat agar kurir
                lebih mudah menemukan lokasi kamu.
            </div>


            <button
                type="submit"
                name="simpan_alamat"
                class="alamat-save-button"
            >
                💾 Simpan Alamat
            </button>

        </form>

    </div>


    <div class="alamat-tips">

        <h3>📌 Tips mengisi alamat</h3>

        <ul>
            <li>Masukkan nama jalan dengan jelas.</li>
            <li>Tambahkan nomor rumah atau gedung.</li>
            <li>Masukkan RT/RW jika tersedia.</li>
            <li>Tambahkan kelurahan, kecamatan, dan kota.</li>
            <li>Tambahkan patokan lokasi agar mudah ditemukan.</li>
        </ul>

    </div>

</main>


<footer class="footer">

    <h3>🍫 ChocoLush</h3>

    <p>Dessert cokelat dengan buah segar dan kunafa crispy.</p>

    <p>© 2026 ChocoLush</p>

</footer>

</body>
</html>
