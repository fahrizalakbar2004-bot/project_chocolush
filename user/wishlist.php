<?php
session_start();
include "../config/database.php";

// CEK LOGIN CUSTOMER
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = (int) $_SESSION['id'];

// HAPUS PRODUK DARI WISHLIST
if (isset($_POST['hapus'])) {
    $wishlist_id = (int) $_POST['wishlist_id'];

    $hapus = $conn->prepare(
        "DELETE FROM wishlist WHERE id = ? AND user_id = ?"
    );
    $hapus->bind_param("ii", $wishlist_id, $user_id);
    $hapus->execute();

    header("Location: wishlist.php");
    exit;
}

// AMBIL DATA WISHLIST CUSTOMER
$query = $conn->prepare("
    SELECT
        wishlist.id AS wishlist_id,
        products.*
    FROM wishlist
    JOIN products ON wishlist.product_id = products.id
    WHERE wishlist.user_id = ?
    ORDER BY wishlist.tanggal_disimpan DESC
");

$query->bind_param("i", $user_id);
$query->execute();

$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Wishlist - ChocoLush</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff8fa;
    color: #542d35;
}

.navbar {
    background: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
}

.navbar h2 {
    color: #a65c70;
    margin: 0;
}

.navbar a {
    text-decoration: none;
    color: #754343;
    margin-left: 20px;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
}

.judul {
    text-align: center;
    margin-bottom: 30px;
}

.judul h1 {
    color: #a65c70;
    margin-bottom: 10px;
}

.judul p {
    color: #8b666c;
}

/* GRID WISHLIST */
.wishlist-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 280px));
    justify-content: center;
    align-items: start;
    gap: 25px;
}

/* CARD PRODUK */
.card {
    width: 100%;
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.07);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* GAMBAR PRODUK */
.card img {
    width: 100%;
    height: 240px;
    display: block;
    object-fit: cover;
    object-position: center;
}

/* INFORMASI PRODUK */
.card-body {
    padding: 18px;
}

.card h3 {
    font-size: 17px;
    margin: 0 0 10px;
    color: #754343;
}

.harga {
    font-weight: bold;
    color: #c05d7a;
    font-size: 17px;
    margin-bottom: 15px;
}

/* TOMBOL */
.aksi {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    padding: 9px 14px;
    border-radius: 20px;
    border: none;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    text-align: center;
}

.card-body {
    padding: 18px;
}

.card h3 {
    margin: 0 0 10px;
    color: #754343;
}

.harga {
    font-weight: bold;
    color: #c05d7a;
    font-size: 18px;
    margin-bottom: 15px;
}

.btn {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 20px;
    border: none;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    text-align: center;
}

.btn-detail {
    background: #a65c70;
    color: white;
}

.btn-hapus {
    background: #fce4ec;
    color: #a65c70;
}

.aksi {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.aksi form {
    margin: 0;
}

.kosong {
    background: white;
    padding: 50px 20px;
    text-align: center;
    border-radius: 20px;
}

.kosong h2 {
    color: #a65c70;
}

.kosong p {
    color: #8b666c;
}

.btn-kembali {
    display: inline-block;
    margin-top: 15px;
    background: #a65c70;
    color: white;
    padding: 12px 22px;
    border-radius: 25px;
    text-decoration: none;
}

@media(max-width:600px) {
    .navbar {
        flex-direction: column;
        gap: 12px;
    }

    .navbar a {
        margin: 0 7px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <h2>ChocoLush 🍫</h2>

    <div>
        <a href="user.php">Home</a>
        <a href="profil.php">Profil</a>
        <a href="keranjang.php">Keranjang</a>
    </div>
</nav>

<div class="container">

    <div class="judul">
        <h1>❤️ Wishlist Saya</h1>
        <p>Produk favorit yang kamu simpan.</p>
    </div>

    <?php if ($result->num_rows > 0) { ?>

        <div class="wishlist-grid">

            <?php while ($produk = $result->fetch_assoc()) { ?>

                <div class="card">

                    <?php
                    $gambar = $produk['gambar'] ?? '';

                    if (!empty($gambar)) {
                        if (strpos($gambar, 'http') === 0) {
                            $src_gambar = $gambar;
                        } elseif (strpos($gambar, '../') === 0) {
                            $src_gambar = $gambar;
                        } elseif (strpos($gambar, 'assets/') === 0 ||
                                  strpos($gambar, 'uploads/') === 0) {
                            $src_gambar = "../" . $gambar;
                        } else {
                            $src_gambar = "../assets/img/" . $gambar;
                        }
                    } else {
                        $src_gambar = "../assets/img/default.png";
                    }
                    ?>

                    <?php
                    $gambar = $produk['gambar'] ?? '';

                    if (!empty($gambar)) {

                        if (strpos($gambar, 'http') === 0) {
                            $src_gambar = $gambar;

                        } elseif (strpos($gambar, '../') === 0) {
                            $src_gambar = $gambar;

                        } elseif (strpos($gambar, 'assets/') === 0) {
                            $src_gambar = "../" . $gambar;

                        } elseif (strpos($gambar, 'produk/') === 0) {
                            $src_gambar = "../assets/img/" . $gambar;

                        } else {
                            $src_gambar = "../assets/img/produk/" . $gambar;
                        }

                    } else {
                        $src_gambar = "";
                    }
                    ?>

                    <?php if (!empty($src_gambar)) { ?>

                        <img
                            src="<?php echo htmlspecialchars($src_gambar); ?>"
                            alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                        >

                    <?php } else { ?>

                        <div style="height:220px; display:flex; align-items:center; justify-content:center; background:#fce4ec; font-size:60px;">
                            🍫
                        </div>

                    <?php } ?>

                    <div class="card-body">

                        <h3>
                            <?php echo htmlspecialchars($produk['nama_produk']); ?>
                        </h3>

                        <div class="harga">
                            Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                        </div>

                        <div class="aksi">

                            <a
                                href="detail_produk.php?id=<?php echo $produk['id']; ?>"
                                class="btn btn-detail"
                            >
                                Lihat Detail
                            </a>

                            <form method="POST">
                                <input
                                    type="hidden"
                                    name="wishlist_id"
                                    value="<?php echo $produk['wishlist_id']; ?>"
                                >

                                <button
                                    type="submit"
                                    name="hapus"
                                    class="btn btn-hapus"
                                    onclick="return confirm('Hapus produk dari Wishlist?')"
                                >
                                    ♥ Hapus
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="kosong">
            <h2>❤️ Wishlist kamu masih kosong</h2>
            <p>Yuk, cari produk yang kamu sukai dan simpan di sini!</p>

            <a href="user.php#produk" class="btn-kembali">
                Jelajahi Produk
            </a>
        </div>

    <?php } ?>

</div>

</body>
</html>