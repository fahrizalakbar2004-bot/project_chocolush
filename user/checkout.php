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
// CEK KERANJANG
// ========================================

if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {

    header("Location: keranjang.php");
    exit;

}


// ========================================
// AMBIL ID USER
// ========================================

$user_id = $_SESSION['id'];

// ========================================
// AMBIL ALAMAT DARI PROFIL CUSTOMER
// ========================================

$alamat_profil = "";

$query_alamat = mysqli_query($conn, "
    SELECT alamat
    FROM users
    WHERE id = '$user_id'
    LIMIT 1
");

if ($query_alamat && mysqli_num_rows($query_alamat) > 0) {
    $data_alamat = mysqli_fetch_assoc($query_alamat);
    $alamat_profil = $data_alamat['alamat'] ?? '';
}

$alamat_checkout = $alamat_profil;


// ========================================
// AMBIL DATA KERANJANG
// ========================================


$cartProducts = [];

$total = 0;
$total_normal = 0;
$total_diskon = 0;

// Ambil promo yang sedang aktif
$query_promo = mysqli_query($conn, "
    SELECT *
    FROM promos
    WHERE status = 'Aktif'
    AND CURDATE() BETWEEN tanggal_mulai AND tanggal_berakhir
");

$daftarPromo = [];

if ($query_promo) {
    while ($promo = mysqli_fetch_assoc($query_promo)) {
        $daftarPromo[] = $promo;
    }
}

// Hitung harga setelah promo
function hitungHargaPromo($hargaAsli, $productId, $daftarPromo) {

    $potonganTerbaik = 0;
    $namaPromo = '';

    foreach ($daftarPromo as $promo) {

        // Promo khusus produk
        if (
            $promo['product_id'] !== null &&
            (int)$promo['product_id'] !== (int)$productId
        ) {
            continue;
        }

        $nilai = (float)$promo['nilai_diskon'];

        if ($promo['jenis_diskon'] == 'persen') {
            $potongan = $hargaAsli * $nilai / 100;
        } else {
            $potongan = $nilai;
        }

        $potongan = min($hargaAsli, max(0, $potongan));

        // Gunakan potongan terbesar
        if ($potongan > $potonganTerbaik) {
            $potonganTerbaik = $potongan;
            $namaPromo = $promo['nama_promo'];
        }
    }

    $potonganTerbaik = round($potonganTerbaik);

    return [
        'harga_asli' => $hargaAsli,
        'potongan' => $potonganTerbaik,
        'harga_diskon' => max(0, $hargaAsli - $potonganTerbaik),
        'nama_promo' => $namaPromo
    ];
}


$ids = array_keys($_SESSION['keranjang']);

$ids = array_map('intval', $ids);

$idList = implode(',', $ids);


$query = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     WHERE id IN ($idList)"
);


while ($product = mysqli_fetch_assoc($query)) {

    $id = $product['id'];

    $jumlah = intval($_SESSION['keranjang'][$id]);

    $stok = intval($product['stok']);


    // Cek stok

    if ($jumlah > $stok) {

        $jumlah = $stok;

    }


    if ($jumlah <= 0) {

        continue;

    }


        
    $hargaAsli = (float)$product['harga'];

    $hasilPromo = hitungHargaPromo(
        $hargaAsli,
        $product['id'],
        $daftarPromo
    );

    $hargaDiskon = $hasilPromo['harga_diskon'];
    $potongan = $hasilPromo['potongan'];

    $subtotal = $hargaDiskon * $jumlah;

    $total_normal += $hargaAsli * $jumlah;
    $total_diskon += $potongan * $jumlah;
    $total += $subtotal;

    $product['harga_asli'] = $hargaAsli;
    $product['harga_diskon'] = $hargaDiskon;
    $product['potongan'] = $potongan;
    $product['nama_promo'] = $hasilPromo['nama_promo'];

    $product['jumlah'] = $jumlah;
    $product['subtotal'] = $subtotal;

    $cartProducts[] = $product;


}


// Jika tidak ada produk

if (empty($cartProducts)) {

    header("Location: keranjang.php");
    exit;

}


// ========================================
// PROSES CHECKOUT
// ========================================

$error = "";


if (isset($_POST['checkout'])) {

    $alamat = trim($_POST['alamat'] ?? '');
    $alamat_checkout = $alamat;

    $metode_pembayaran = $_POST['metode_pembayaran'] ?? '';

    $bank = $_POST['bank'] ?? '';

    $ewallet = $_POST['ewallet'] ?? '';


    // ========================================
    // VALIDASI ALAMAT
    // ========================================

    if (empty($alamat)) {

        $error = "Alamat pengiriman wajib diisi.";

    }


    // ========================================
    // VALIDASI METODE PEMBAYARAN
    // ========================================

    elseif (empty($metode_pembayaran)) {

        $error = "Silakan pilih metode pembayaran.";

    }


    // ========================================
    // VALIDASI BANK
    // ========================================

    elseif ($metode_pembayaran == "Transfer Bank" && empty($bank)) {

        $error = "Silakan pilih bank terlebih dahulu.";

    }


    // ========================================
    // VALIDASI E-WALLET
    // ========================================

    elseif ($metode_pembayaran == "E-Wallet" && empty($ewallet)) {

        $error = "Silakan pilih E-Wallet terlebih dahulu.";

    }


    else {


        // ========================================
        // GABUNGKAN METODE PEMBAYARAN
        // ========================================

        if ($metode_pembayaran == "Transfer Bank") {

            $metode_pembayaran =
                "Transfer Bank - " . $bank;

        }


        elseif ($metode_pembayaran == "E-Wallet") {

            $metode_pembayaran =
                "E-Wallet - " . $ewallet;

        }


        // ========================================
        // TRANSAKSI DATABASE
        // ========================================

        mysqli_begin_transaction($conn);


        try {


            // Escape data

            $alamat = mysqli_real_escape_string(
                $conn,
                $alamat
            );


            $metode_pembayaran = mysqli_real_escape_string(
                $conn,
                $metode_pembayaran
            );


            // ========================================
            // SIMPAN PESANAN
            // ========================================

            $query_order = mysqli_query(

                $conn,

                "INSERT INTO orders
                (
                    user_id,
                    alamat,
                    metode_pembayaran,
                    total_harga,
                    status
                )

                VALUES
                (
                    '$user_id',
                    '$alamat',
                    '$metode_pembayaran',
                    '$total',
                    'Menunggu'
                )"

            );


            if (!$query_order) {

                throw new Exception(
                    "Gagal menyimpan pesanan."
                );

            }


            // Ambil ID pesanan

            $order_id = mysqli_insert_id($conn);


            // ========================================
            // SIMPAN DETAIL PESANAN
            // ========================================

            foreach ($cartProducts as $product) {

                $product_id = $product['id'];

                $jumlah = $product['jumlah'];

                $harga = $product['harga_diskon'];

                $subtotal = $product['subtotal'];


                $query_detail = mysqli_query(

                    $conn,

                    "INSERT INTO order_details
                    (
                        order_id,
                        product_id,
                        jumlah,
                        harga,
                        subtotal
                    )

                    VALUES
                    (
                        '$order_id',
                        '$product_id',
                        '$jumlah',
                        '$harga',
                        '$subtotal'
                    )"

                );


                if (!$query_detail) {

                    throw new Exception(
                        "Gagal menyimpan detail pesanan."
                    );

                }


                // ========================================
                // KURANGI STOK
                // ========================================

                $query_stok = mysqli_query(

                    $conn,

                    "UPDATE products

                     SET stok = stok - $jumlah

                     WHERE id = '$product_id'

                     AND stok >= $jumlah"

                );


                if (!$query_stok) {

                    throw new Exception(
                        "Gagal memperbarui stok."
                    );

                }


                if (mysqli_affected_rows($conn) == 0) {

                    throw new Exception(
                        "Stok produk tidak mencukupi."
                    );

                }

            }


            // ========================================
            // SIMPAN PERUBAHAN
            // ========================================

            mysqli_commit($conn);


            // Kosongkan keranjang

            $_SESSION['keranjang'] = [];


           // Simpan nomor pesanan
            $_SESSION['pesanan_berhasil'] = $order_id;

            // Redirect ke halaman metode pengiriman
            header(
                "Location: metode_pengiriman.php?id=$order_id"
            );

            exit;


        } catch (Exception $e) {


            mysqli_rollback($conn);


            $error = $e->getMessage();

        }

    }

}


// ========================================
// CEK CHECKOUT BERHASIL
// ========================================

$success = isset($_GET['success']);

$order_id_success = $_GET['order'] ?? '';

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Checkout - ChocoLush
    </title>


    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >

</head>


<body>


<!-- ========================================
     NAVBAR
======================================== -->

<nav class="navbar">

    <div class="logo">
        🍫 ChocoLush
    </div>


    <div class="menu">

        <a href="user.php">
            Home
        </a>

        <a href="user.php#produk">
            Produk
        </a>

        <a href="keranjang.php">
            🛒 Keranjang
        </a>

        <a href="../logout.php">
            Logout
        </a>

    </div>

</nav>


<!-- ========================================
     CHECKOUT
======================================== -->

<section class="checkout-section">

    <div class="checkout-container">


        <?php if ($success) { ?>


            <!-- =================================
                 PESANAN BERHASIL
            ================================= -->

            <div class="checkout-success">

                <div class="success-icon">
                    ✓
                </div>


                <h1>
                    Pesanan Berhasil! 🎉
                </h1>


                <p>
                    Terima kasih telah berbelanja
                    di ChocoLush.
                </p>


                <div class="order-number">

                    Nomor Pesanan

                    <strong>
                        #<?php echo htmlspecialchars($order_id_success); ?>
                    </strong>

                </div>


                <p>
                    Pesanan kamu sedang menunggu
                    diproses oleh admin.
                </p>


                <div class="success-buttons">

                    <a
                        href="user.php"
                        class="btn-checkout"
                    >
                        🍫 Kembali Belanja
                    </a>


                    <a
                        href="keranjang.php"
                        class="btn-shopping"
                    >
                        🏠 Kembali ke Keranjang
                    </a>

                </div>

            </div>


        <?php } else { ?>


            <!-- =================================
                 JUDUL
            ================================= -->

            <div class="checkout-title">

                <h1>
                    Checkout 🛒
                </h1>

                <p>
                    Lengkapi data pengiriman
                    sebelum membuat pesanan.
                </p>

            </div>


            <?php if (!empty($error)) { ?>

                <div class="checkout-error">

                    ⚠️

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <form
                method="POST"
                action="checkout.php"
            >


                <div class="checkout-grid">


                    <!-- =================================
                         ALAMAT + PEMBAYARAN
                    ================================= -->

                    <div class="checkout-card">


                        <h2>
                            📍 Alamat Pengiriman
                        </h2>


                        <label>
                            Alamat Lengkap
                        </label>


                        <textarea
                            name="alamat"
                            rows="6"
                            placeholder="Masukkan alamat lengkap pengiriman..."
                            required
                        ><?php echo htmlspecialchars($alamat_checkout, ENT_QUOTES, 'UTF-8'); ?></textarea>



                        <!-- =================================
                             METODE PEMBAYARAN
                        ================================= -->

                        <h2 class="payment-title">
                            💳 Metode Pembayaran
                        </h2>


                        <!-- ===============================
                             COD
                        =============================== -->

                        <label
                            class="payment-option"
                            onclick="pilihMetode('COD')"
                        >

                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="COD"
                                required
                            >

                            <span>

                                <strong>
                                    💵 COD
                                </strong>

                                <small>
                                    Bayar di tempat
                                </small>

                            </span>

                        </label>


                        <!-- ===============================
                             TRANSFER BANK
                        =============================== -->

                        <label
                            class="payment-option"
                            onclick="pilihMetode('Transfer Bank')"
                        >

                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="Transfer Bank"
                            >

                            <span>

                                <strong>
                                    🏦 Transfer Bank
                                </strong>

                                <small>
                                    Transfer melalui rekening bank
                                </small>

                            </span>

                        </label>


                        <!-- ===============================
                             PILIH BANK
                        =============================== -->

                        <div
                            id="bank-container"
                            class="payment-detail"
                            style="display:none;"
                        >

                            <label class="detail-label">
                                Pilih Bank
                            </label>


                            <select
                                name="bank"
                                id="pilihan-bank"
                                onchange="pilihBank(this.value)"
                            >

                                <option value="">
                                    -- Pilih Bank --
                                </option>

                                <option value="BCA">
                                    Bank BCA
                                </option>

                                <option value="BRI">
                                    Bank BRI
                                </option>

                                <option value="BNI">
                                    Bank BNI
                                </option>

                                <option value="Mandiri">
                                    Bank Mandiri
                                </option>

                                <option value="CIMB Niaga">
                                    CIMB Niaga
                                </option>

                            </select>


                            <!-- ===============================
                                 INFORMASI REKENING
                            =============================== -->

                            <div
                                id="rekening-container"
                                class="rekening-container"
                                style="display:none;"
                            >

                                <div class="rekening-icon">
                                    🏦
                                </div>


                                <div class="rekening-data">

                                    <strong id="nama-bank">
                                        -
                                    </strong>

                                    <span>
                                        Nomor Rekening
                                    </span>

                                    <h3 id="nomor-rekening">
                                        -
                                    </h3>

                                    <span>
                                        Atas Nama
                                    </span>

                                    <strong>
                                        ChocoLush
                                    </strong>

                                </div>

                            </div>

                        </div>



                        <!-- ===============================
                             E-WALLET
                        =============================== -->

                        <label
                            class="payment-option"
                            onclick="pilihMetode('E-Wallet')"
                        >

                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="E-Wallet"
                            >

                            <span>

                                <strong>
                                    📱 E-Wallet
                                </strong>

                                <small>
                                    GoPay / OVO / DANA
                                </small>

                            </span>

                        </label>


                        <!-- ===============================
                             PILIH E-WALLET
                        =============================== -->

                        <div
                            id="ewallet-container"
                            class="payment-detail"
                            style="display:none;"
                        >

                            <label class="detail-label">
                                Pilih E-Wallet
                            </label>


                            <select
                                name="ewallet"
                                id="pilihan-ewallet"
                                onchange="pilihEwallet(this.value)"
                            >

                                <option value="">
                                    -- Pilih E-Wallet --
                                </option>

                                <option value="GoPay">
                                    GoPay
                                </option>

                                <option value="OVO">
                                    OVO
                                </option>

                                <option value="DANA">
                                    DANA
                                </option>

                            </select>


                            <!-- ===============================
                                 QRIS
                            =============================== -->

                            <div
                                id="qris-container"
                                class="qris-container"
                                style="display:none;"
                            >

                                <h3>
                                    📲 Scan QRIS
                                </h3>

                                <p>
                                    Scan QRIS menggunakan
                                    E-Wallet yang kamu pilih.
                                </p>


                                <div class="qris-image">

                                    <img
                                        src="../assets/img/qr.png"
                                        alt="QRIS ChocoLush"
                                    >

                                </div>


                                <strong>
                                    ChocoLush
                                </strong>


                                <p class="qris-note">

                                    Pastikan nominal pembayaran
                                    sesuai dengan total pesanan.

                                </p>

                            </div>

                        </div>


                    </div>



                    <!-- =================================
                         RINGKASAN PESANAN
                    ================================= -->

                    <div class="checkout-card order-summary">


                        <h2>
                            🧾 Ringkasan Pesanan
                        </h2>


                        <?php foreach ($cartProducts as $product) { ?>


                            <div class="checkout-product">


                                <div class="checkout-product-image">


                                    <?php if (!empty($product['gambar'])) { ?>

                                        <img
                                            src="../assets/img/produk/<?php echo htmlspecialchars($product['gambar']); ?>"
                                            alt="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                                        >

                                    <?php } else { ?>

                                        🍫

                                    <?php } ?>


                                </div>


                                <div class="checkout-product-info">

                                    <h3>

                                        <?php echo htmlspecialchars(
                                            $product['nama_produk']
                                        ); ?>

                                    </h3>


                                                                        
                                    <p>
                                        <?php echo $product['jumlah']; ?> ×

                                        <?php if ($product['potongan'] > 0) { ?>

                                            <del style="color:#999;">
                                                Rp <?php echo number_format(
                                                    $product['harga_asli'], 0, ',', '.'
                                                ); ?>
                                            </del>

                                            <strong style="color:#df6375;">
                                                Rp <?php echo number_format(
                                                    $product['harga_diskon'], 0, ',', '.'
                                                ); ?>
                                            </strong>

                                        <?php } else { ?>

                                            Rp <?php echo number_format(
                                                $product['harga_asli'], 0, ',', '.'
                                            ); ?>

                                        <?php } ?>
                                    </p>


                                </div>


                                <strong>

                                    Rp

                                    <?php echo number_format(
                                        $product['subtotal'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </strong>


                            </div>


                        <?php } ?>


                        <hr>
                        <?php if ($total_diskon > 0) { ?>

                        <div class="checkout-total">
                            <span>Total Harga Asli</span>

                            <strong>
                                Rp <?php echo number_format(
                                    $total_normal, 0, ',', '.'
                                ); ?>
                            </strong>
                        </div>

                        <div class="checkout-total">
                            <span>Potongan Promo</span>

                            <strong style="color:#258044;">
                                - Rp <?php echo number_format(
                                    $total_diskon, 0, ',', '.'
                                ); ?>
                            </strong>
                        </div>

                    <?php } ?>


                        <div class="checkout-total">

                            <span>
                                Total Pembayaran
                            </span>


                            <strong>

                                Rp

                                <?php echo number_format(
                                    $total,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </strong>

                        </div>


                        <button
                            type="submit"
                            name="checkout"
                            class="btn-order"
                        >
                            🛍️ Buat Pesanan
                        </button>


                        <a
                            href="keranjang.php"
                            class="back-cart"
                        >
                            ← Kembali ke Keranjang
                        </a>


                    </div>


                </div>


            </form>


        <?php } ?>


    </div>

</section>



<!-- ========================================
     JAVASCRIPT PEMBAYARAN
======================================== -->

<script>


// ========================================
// PILIH METODE
// ========================================

function pilihMetode(metode) {


    const bankContainer =
        document.getElementById("bank-container");


    const ewalletContainer =
        document.getElementById("ewallet-container");


    const rekeningContainer =
        document.getElementById("rekening-container");


    const qrisContainer =
        document.getElementById("qris-container");


    // Sembunyikan semua

    bankContainer.style.display = "none";

    ewalletContainer.style.display = "none";

    rekeningContainer.style.display = "none";

    qrisContainer.style.display = "none";


    // Transfer Bank

    if (metode === "Transfer Bank") {

        bankContainer.style.display = "block";

    }


    // E-Wallet

    if (metode === "E-Wallet") {

        ewalletContainer.style.display = "block";

    }

}



// ========================================
// PILIH BANK
// ========================================

function pilihBank(bank) {


    const rekeningContainer =
        document.getElementById("rekening-container");


    const namaBank =
        document.getElementById("nama-bank");


    const nomorRekening =
        document.getElementById("nomor-rekening");


    if (bank === "") {

        rekeningContainer.style.display = "none";

        return;

    }


    let nomor = "";


    // ========================================
    // NOMOR REKENING
    // ========================================

    if (bank === "BCA") {

        nomor = "1234567890";

    }

    else if (bank === "BRI") {

        nomor = "9876543210";

    }

    else if (bank === "BNI") {

        nomor = "1122334455";

    }

    else if (bank === "Mandiri") {

        nomor = "5566778899";

    }

    else if (bank === "CIMB Niaga") {

        nomor = "7788990011";

    }


    namaBank.innerHTML = bank;

    nomorRekening.innerHTML = nomor;


    rekeningContainer.style.display = "flex";

}



// ========================================
// PILIH E-WALLET
// ========================================

function pilihEwallet(ewallet) {


    const qrisContainer =
        document.getElementById("qris-container");


    if (ewallet === "") {

        qrisContainer.style.display = "none";

        return;

    }


    qrisContainer.style.display = "block";

}


</script>


</body>

</html>