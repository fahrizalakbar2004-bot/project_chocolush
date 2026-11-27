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
// BUAT TABEL PROMO JIKA BELUM ADA
// =====================================================

$create_table = mysqli_query(
    $conn,
    "CREATE TABLE IF NOT EXISTS promos (

        id INT AUTO_INCREMENT PRIMARY KEY,

        nama_promo VARCHAR(100) NOT NULL,

        jenis_diskon ENUM('persen','nominal') NOT NULL DEFAULT 'persen',

        nilai_diskon DECIMAL(12,2) NOT NULL DEFAULT 0,

        product_id INT NULL,

        tanggal_mulai DATE NOT NULL,

        tanggal_berakhir DATE NOT NULL,

        status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',

        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
);


// =====================================================
// PESAN
// =====================================================

$success = "";
$error = "";


// =====================================================
// TAMBAH PROMO
// =====================================================

if (isset($_POST['tambah_promo'])) {

    $nama_promo = mysqli_real_escape_string(
        $conn,
        $_POST['nama_promo']
    );

    $jenis_diskon = mysqli_real_escape_string(
        $conn,
        $_POST['jenis_diskon']
    );

    $nilai_diskon = (float) $_POST['nilai_diskon'];

    $product_id = !empty($_POST['product_id'])
        ? (int) $_POST['product_id']
        : null;

    $tanggal_mulai = mysqli_real_escape_string(
        $conn,
        $_POST['tanggal_mulai']
    );

    $tanggal_berakhir = mysqli_real_escape_string(
        $conn,
        $_POST['tanggal_berakhir']
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );


    if (
        empty($nama_promo) ||
        empty($tanggal_mulai) ||
        empty($tanggal_berakhir)
    ) {

        $error = "Data promo belum lengkap.";

    } elseif ($nilai_diskon <= 0) {

        $error = "Nilai diskon harus lebih dari 0.";

    } elseif (
        $jenis_diskon == "persen" &&
        $nilai_diskon > 100
    ) {

        $error = "Diskon persen tidak boleh lebih dari 100%.";

    } elseif ($tanggal_berakhir < $tanggal_mulai) {

        $error = "Tanggal berakhir tidak boleh sebelum tanggal mulai.";

    } else {


        if ($product_id === null) {

            $query = mysqli_query(
                $conn,
                "INSERT INTO promos
                (
                    nama_promo,
                    jenis_diskon,
                    nilai_diskon,
                    product_id,
                    tanggal_mulai,
                    tanggal_berakhir,
                    status
                )

                VALUES
                (
                    '$nama_promo',
                    '$jenis_diskon',
                    '$nilai_diskon',
                    NULL,
                    '$tanggal_mulai',
                    '$tanggal_berakhir',
                    '$status'
                )"
            );

        } else {

            $query = mysqli_query(
                $conn,
                "INSERT INTO promos
                (
                    nama_promo,
                    jenis_diskon,
                    nilai_diskon,
                    product_id,
                    tanggal_mulai,
                    tanggal_berakhir,
                    status
                )

                VALUES
                (
                    '$nama_promo',
                    '$jenis_diskon',
                    '$nilai_diskon',
                    '$product_id',
                    '$tanggal_mulai',
                    '$tanggal_berakhir',
                    '$status'
                )"
            );

        }


        if ($query) {

            $success = "Promo berhasil ditambahkan.";

        } else {

            $error = "Promo gagal ditambahkan: " . mysqli_error($conn);

        }

    }

}


// =====================================================
// HAPUS PROMO
// =====================================================

if (isset($_GET['hapus'])) {

    $id_hapus = (int) $_GET['hapus'];

    $query_hapus = mysqli_query(
        $conn,
        "DELETE FROM promos WHERE id = '$id_hapus'"
    );

    if ($query_hapus) {

        header("Location: promo.php?hapus=berhasil");
        exit;

    } else {

        $error = "Promo gagal dihapus.";

    }

}


if (isset($_GET['hapus']) && $_GET['hapus'] == "berhasil") {

    $success = "Promo berhasil dihapus.";

}


// =====================================================
// EDIT PROMO
// =====================================================

if (isset($_POST['edit_promo'])) {

    $id = (int) $_POST['id'];

    $nama_promo = mysqli_real_escape_string(
        $conn,
        $_POST['nama_promo']
    );

    $jenis_diskon = mysqli_real_escape_string(
        $conn,
        $_POST['jenis_diskon']
    );

    $nilai_diskon = (float) $_POST['nilai_diskon'];

    $product_id = !empty($_POST['product_id'])
        ? (int) $_POST['product_id']
        : null;

    $tanggal_mulai = mysqli_real_escape_string(
        $conn,
        $_POST['tanggal_mulai']
    );

    $tanggal_berakhir = mysqli_real_escape_string(
        $conn,
        $_POST['tanggal_berakhir']
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );


    if ($product_id === null) {

        $query_edit = mysqli_query(
            $conn,
            "UPDATE promos SET

                nama_promo = '$nama_promo',

                jenis_diskon = '$jenis_diskon',

                nilai_diskon = '$nilai_diskon',

                product_id = NULL,

                tanggal_mulai = '$tanggal_mulai',

                tanggal_berakhir = '$tanggal_berakhir',

                status = '$status'

             WHERE id = '$id'"
        );

    } else {

        $query_edit = mysqli_query(
            $conn,
            "UPDATE promos SET

                nama_promo = '$nama_promo',

                jenis_diskon = '$jenis_diskon',

                nilai_diskon = '$nilai_diskon',

                product_id = '$product_id',

                tanggal_mulai = '$tanggal_mulai',

                tanggal_berakhir = '$tanggal_berakhir',

                status = '$status'

             WHERE id = '$id'"
        );

    }


    if ($query_edit) {

        header("Location: promo.php?edit=berhasil");
        exit;

    } else {

        $error = "Promo gagal diperbarui: " . mysqli_error($conn);

    }

}


if (isset($_GET['edit']) && $_GET['edit'] == "berhasil") {

    $success = "Promo berhasil diperbarui.";

}


// =====================================================
// AMBIL DATA PRODUK
// =====================================================

$products = mysqli_query(
    $conn,
    "SELECT id, nama_produk, harga
     FROM products
     ORDER BY nama_produk ASC"
);


// =====================================================
// AMBIL DATA PROMO
// =====================================================

$promos = mysqli_query(
    $conn,
    "SELECT

        promos.*,

        products.nama_produk

     FROM promos

     LEFT JOIN products
        ON promos.product_id = products.id

     ORDER BY promos.id DESC"
);


// =====================================================
// STATISTIK
// =====================================================

$total_promo = 0;
$promo_aktif = 0;
$promo_nonaktif = 0;

$stats_query = mysqli_query(
    $conn,
    "SELECT

        COUNT(*) AS total,

        SUM(status = 'Aktif') AS aktif,

        SUM(status = 'Nonaktif') AS nonaktif

     FROM promos"
);

if ($stats_query) {

    $stats = mysqli_fetch_assoc($stats_query);

    $total_promo = (int) $stats['total'];

    $promo_aktif = (int) $stats['aktif'];

    $promo_nonaktif = (int) $stats['nonaktif'];

}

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
        Promo - Admin ChocoLush
    </title>


    <style>

        /* =================================================
           RESET
        ================================================= */

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #fff8f9;

            color: #633b3b;

        }


        /* =================================================
           LAYOUT
        ================================================= */

        .admin-layout {

            display: flex;

            min-height: 100vh;

        }


        /* =================================================
           SIDEBAR
        ================================================= */

        .admin-sidebar {

            width: 290px;

            min-height: 100vh;

            background: #704343;

            color: white;

            padding: 30px 20px;

            flex-shrink: 0;

        }


        .admin-logo {

            font-size: 30px;

            font-weight: bold;

            margin-bottom: 45px;

            padding-left: 20px;

        }


        .admin-menu {

            display: flex;

            flex-direction: column;

            gap: 10px;

        }


        .admin-menu a {

            display: block;

            padding: 16px 20px;

            border-radius: 14px;

            color: white;

            text-decoration: none;

            font-size: 17px;

            transition: 0.2s;

        }


        .admin-menu a:hover {

            background: #8b555c;

        }


        .admin-menu a.active {

            background: #dc7088;

        }


        /* =================================================
           CONTENT
        ================================================= */

        .admin-content {

            flex: 1;

            padding: 40px;

            min-width: 0;

            overflow-x: auto;

        }


        /* =================================================
           HEADER
        ================================================= */

        .page-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

        }


        .page-header h1 {

            margin: 0;

            font-size: 36px;

            color: #633b3b;

        }


        .page-header p {

            margin-top: 8px;

            color: #777;

            font-size: 16px;

        }


        /* =================================================
           BUTTON TAMBAH
        ================================================= */

        .btn-add {

            display: inline-block;

            padding: 14px 22px;

            background: #dc7088;

            color: white;

            border-radius: 12px;

            text-decoration: none;

            font-weight: bold;

            border: none;

            cursor: pointer;

        }


        .btn-add:hover {

            background: #c95e77;

        }


        /* =================================================
           ALERT
        ================================================= */

        .alert {

            padding: 15px 18px;

            border-radius: 12px;

            margin-bottom: 20px;

            font-weight: 600;

        }


        .alert-success {

            background: #e8f8ed;

            color: #247a42;

            border: 1px solid #bde5ca;

        }


        .alert-error {

            background: #fff0f0;

            color: #a33a3a;

            border: 1px solid #f0baba;

        }


        /* =================================================
           STATISTIK
        ================================================= */

        .promo-stats {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-bottom: 30px;

        }


        .stat-card {

            background: white;

            border-radius: 18px;

            padding: 25px;

            border: 1px solid #f0d9de;

            box-shadow:
                0 5px 15px
                rgba(99, 59, 59, 0.05);

        }


        .stat-icon {

            font-size: 30px;

            margin-bottom: 10px;

        }


        .stat-title {

            color: #888;

            font-size: 14px;

            margin-bottom: 8px;

        }


        .stat-number {

            font-size: 30px;

            font-weight: bold;

            color: #dc7088;

        }


        /* =================================================
           FORM CARD
        ================================================= */

        .promo-form-card {

            background: white;

            border-radius: 18px;

            padding: 30px;

            margin-bottom: 30px;

            border: 1px solid #f0d9de;

            box-shadow:
                0 5px 15px
                rgba(99, 59, 59, 0.05);

        }


        .promo-form-card h2 {

            margin-top: 0;

            margin-bottom: 25px;

            color: #633b3b;

        }


        .form-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 20px;

        }


        .form-group {

            display: flex;

            flex-direction: column;

        }


        .form-group.full {

            grid-column: 1 / -1;

        }


        .form-group label {

            margin-bottom: 8px;

            font-weight: bold;

            color: #633b3b;

        }


        .form-group input,

        .form-group select {

            width: 100%;

            padding: 13px 14px;

            border: 1px solid #e5cbd1;

            border-radius: 10px;

            outline: none;

            font-size: 15px;

            color: #633b3b;

            background: white;

        }


        .form-group input:focus,

        .form-group select:focus {

            border-color: #dc7088;

            box-shadow:
                0 0 0 3px
                rgba(220, 112, 136, 0.10);

        }


        .form-actions {

            margin-top: 25px;

            display: flex;

            justify-content: flex-end;

            gap: 10px;

        }


        /* =================================================
           TABLE CARD
        ================================================= */

        .promo-table-card {

            background: white;

            border-radius: 18px;

            padding: 30px;

            border: 1px solid #f0d9de;

            box-shadow:
                0 5px 15px
                rgba(99, 59, 59, 0.05);

        }


        .table-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

        }


        .table-header h2 {

            margin: 0;

        }


        .table-wrapper {

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 900px;

        }


        th {

            background: #fff0f3;

            padding: 15px;

            text-align: left;

            color: #633b3b;

            font-size: 14px;

        }


        td {

            padding: 16px 15px;

            border-bottom: 1px solid #f1e3e6;

            color: #555;

            font-size: 14px;

        }


        tr:hover td {

            background: #fffafb;

        }


        /* =================================================
           BADGE
        ================================================= */

        .badge {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        .badge-active {

            background: #e4f7eb;

            color: #25834a;

        }


        .badge-off {

            background: #f2f2f2;

            color: #777;

        }


        .badge-percent {

            background: #ffe5ec;

            color: #d15d76;

        }


        .badge-nominal {

            background: #eee7ff;

            color: #6950a5;

        }


        /* =================================================
           ACTION
        ================================================= */

        .action-group {

            display: flex;

            gap: 7px;

        }


        .btn-edit,

        .btn-delete {

            display: inline-block;

            padding: 8px 12px;

            border-radius: 8px;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

        }


        .btn-edit {

            background: #f5e1e6;

            color: #c9536d;

        }


        .btn-delete {

            background: #ffe2e2;

            color: #b83a3a;

        }


        /* =================================================
           EMPTY
        ================================================= */

        .empty-data {

            text-align: center;

            padding: 50px 20px;

            color: #888;

        }


        .empty-data .icon {

            font-size: 50px;

            margin-bottom: 10px;

        }


        /* =================================================
           MODAL EDIT
        ================================================= */

        .modal {

            position: fixed;

            inset: 0;

            background:
                rgba(50, 25, 25, 0.55);

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

            z-index: 999;

        }


        .modal-box {

            background: white;

            width: 100%;

            max-width: 700px;

            max-height: 90vh;

            overflow-y: auto;

            border-radius: 20px;

            padding: 30px;

        }


        .modal-box h2 {

            margin-top: 0;

        }


        .modal-close {

            float: right;

            text-decoration: none;

            font-size: 25px;

            color: #777;

        }


        /* =================================================
           RESPONSIVE
        ================================================= */

        @media (max-width: 1000px) {

            .admin-sidebar {

                width: 230px;

            }

            .promo-stats {

                grid-template-columns:
                    1fr 1fr;

            }

        }


        @media (max-width: 750px) {

            .admin-layout {

                display: block;

            }


            .admin-sidebar {

                width: 100%;

                min-height: auto;

                padding: 20px;

            }


            .admin-logo {

                margin-bottom: 20px;

                padding-left: 0;

                font-size: 25px;

            }


            .admin-menu {

                display: grid;

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .admin-menu a {

                text-align: center;

                padding: 12px;

                font-size: 14px;

            }


            .admin-content {

                padding: 20px;

            }


            .page-header {

                display: block;

            }


            .page-header h1 {

                font-size: 30px;

            }


            .page-header .btn-add {

                margin-top: 15px;

            }


            .promo-stats {

                grid-template-columns: 1fr;

            }


            .form-grid {

                grid-template-columns: 1fr;

            }


            .form-group.full {

                grid-column: auto;

            }

        }

    </style>

</head>


<body>


<div class="admin-layout">


    <!-- =================================================
         SIDEBAR
    ================================================= -->

    <aside class="admin-sidebar">

        <div class="admin-logo">

            🍫 ChocoLush

        </div>


        <nav class="admin-menu">

            <a href="dashboard.php">

                📊 Dashboard

            </a>


            <a href="produk.php">

                🍫 Produk

            </a>


            <a href="pesanan.php">

                🛒 Pesanan

            </a>


            <!-- CUSTOMER DIGANTI PROMO -->

            <a
                href="promo.php"
                class="active"
            >

                🎁 Promo

            </a>


            <a href="blog.php">📰 Blog & Berita</a>
           
            <a href="transaksi.php"> 💰 Transaksi</a>
               
            <a href="cs.php"> 🎧 Customer Service</a>

            <a href="laporan.php">

                📈 Laporan

            </a>


            <a href="../logout.php">

                🚪 Logout

            </a>

        </nav>

    </aside>



    <!-- =================================================
         CONTENT
    ================================================= -->

    <main class="admin-content">


        <!-- HEADER -->

        <div class="page-header">

            <div>

                <h1>

                    🎁 Promo ChocoLush

                </h1>

                <p>

                    Kelola promo, diskon, dan penawaran produk ChocoLush.

                </p>

            </div>


            <a
                href="#form-promo"
                class="btn-add"
            >

                + Tambah Promo

            </a>

        </div>



        <!-- ALERT -->

        <?php if (!empty($success)) { ?>

            <div class="alert alert-success">

                ✓
                <?php echo htmlspecialchars($success); ?>

            </div>

        <?php } ?>


        <?php if (!empty($error)) { ?>

            <div class="alert alert-error">

                ⚠️
                <?php echo htmlspecialchars($error); ?>

            </div>

        <?php } ?>



        <!-- =================================================
             STATISTIK
        ================================================= -->

        <div class="promo-stats">


            <div class="stat-card">

                <div class="stat-icon">

                    🎁

                </div>

                <div class="stat-title">

                    Total Promo

                </div>

                <div class="stat-number">

                    <?php echo $total_promo; ?>

                </div>

            </div>



            <div class="stat-card">

                <div class="stat-icon">

                    ✅

                </div>

                <div class="stat-title">

                    Promo Aktif

                </div>

                <div class="stat-number">

                    <?php echo $promo_aktif; ?>

                </div>

            </div>



            <div class="stat-card">

                <div class="stat-icon">

                    ⏸️

                </div>

                <div class="stat-title">

                    Promo Nonaktif

                </div>

                <div class="stat-number">

                    <?php echo $promo_nonaktif; ?>

                </div>

            </div>


        </div>



        <!-- =================================================
             FORM TAMBAH PROMO
        ================================================= -->

        <div
            class="promo-form-card"
            id="form-promo"
        >

            <h2>

                ➕ Tambah Promo Baru

            </h2>


            <form
                method="POST"
                action=""
            >


                <div class="form-grid">


                    <!-- NAMA -->

                    <div class="form-group">

                        <label>

                            Nama Promo

                        </label>

                        <input
                            type="text"
                            name="nama_promo"
                            placeholder="Contoh: Sweet Deal Hari Ini"
                            required
                        >

                    </div>



                    <!-- JENIS DISKON -->

                    <div class="form-group">

                        <label>

                            Jenis Diskon

                        </label>

                        <select
                            name="jenis_diskon"
                            required
                        >

                            <option value="persen">

                                Persentase (%)

                            </option>

                            <option value="nominal">

                                Potongan Harga (Rp)

                            </option>

                        </select>

                    </div>



                    <!-- NILAI DISKON -->

                    <div class="form-group">

                        <label>

                            Nilai Diskon

                        </label>

                        <input
                            type="number"
                            name="nilai_diskon"
                            min="1"
                            placeholder="Contoh: 20"
                            required
                        >

                    </div>



                    <!-- PRODUK -->

                    <div class="form-group">

                        <label>

                            Produk

                        </label>

                        <select name="product_id">

                            <option value="">

                                Semua Produk

                            </option>


                            <?php

                            if ($products) {

                                while (
                                    $product =
                                    mysqli_fetch_assoc($products)
                                ) {

                            ?>

                                <option
                                    value="<?php echo $product['id']; ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $product['nama_produk']
                                    );
                                    ?>

                                </option>

                            <?php

                                }

                            }

                            ?>

                        </select>

                    </div>



                    <!-- TANGGAL MULAI -->

                    <div class="form-group">

                        <label>

                            Tanggal Mulai

                        </label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            required
                        >

                    </div>



                    <!-- TANGGAL BERAKHIR -->

                    <div class="form-group">

                        <label>

                            Tanggal Berakhir

                        </label>

                        <input
                            type="date"
                            name="tanggal_berakhir"
                            required
                        >

                    </div>



                    <!-- STATUS -->

                    <div class="form-group full">

                        <label>

                            Status Promo

                        </label>

                        <select name="status">

                            <option value="Aktif">

                                Aktif

                            </option>

                            <option value="Nonaktif">

                                Nonaktif

                            </option>

                        </select>

                    </div>


                </div>



                <div class="form-actions">

                    <button
                        type="submit"
                        name="tambah_promo"
                        class="btn-add"
                    >

                        💾 Simpan Promo

                    </button>

                </div>


            </form>

        </div>



        <!-- =================================================
             DAFTAR PROMO
        ================================================= -->

        <div class="promo-table-card">


            <div class="table-header">

                <div>

                    <h2>

                        📋 Daftar Promo

                    </h2>

                </div>

            </div>



            <div class="table-wrapper">


                <?php if (
                    $promos &&
                    mysqli_num_rows($promos) > 0
                ) { ?>


                    <table>


                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Nama Promo
                                </th>

                                <th>
                                    Diskon
                                </th>

                                <th>
                                    Produk
                                </th>

                                <th>
                                    Periode
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php

                        while (
                            $promo =
                            mysqli_fetch_assoc($promos)
                        ) {

                        ?>


                            <tr>


                                <td>

                                    <strong>

                                        #<?php
                                        echo $promo['id'];
                                        ?>

                                    </strong>

                                </td>



                                <td>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $promo['nama_promo']
                                        );
                                        ?>

                                    </strong>

                                </td>



                                <td>


                                    <?php
                                    if (
                                        $promo['jenis_diskon']
                                        == 'persen'
                                    ) {
                                    ?>

                                        <span
                                            class="badge badge-percent"
                                        >

                                            <?php
                                            echo
                                                number_format(
                                                    $promo[
                                                        'nilai_diskon'
                                                    ],
                                                    0,
                                                    ',',
                                                    '.'
                                                );
                                            ?>%

                                        </span>

                                    <?php
                                    } else {
                                    ?>

                                        <span
                                            class="badge badge-nominal"
                                        >

                                            Rp
                                            <?php
                                            echo
                                                number_format(
                                                    $promo[
                                                        'nilai_diskon'
                                                    ],
                                                    0,
                                                    ',',
                                                    '.'
                                                );
                                            ?>

                                        </span>

                                    <?php
                                    }
                                    ?>


                                </td>



                                <td>

                                    <?php

                                    if (
                                        !empty(
                                            $promo['nama_produk']
                                        )
                                    ) {

                                        echo htmlspecialchars(
                                            $promo['nama_produk']
                                        );

                                    } else {

                                        echo "Semua Produk";

                                    }

                                    ?>

                                </td>



                                <td>

                                    <?php

                                    echo date(
                                        'd M Y',
                                        strtotime(
                                            $promo[
                                                'tanggal_mulai'
                                            ]
                                        )
                                    );

                                    ?>

                                    -

                                    <?php

                                    echo date(
                                        'd M Y',
                                        strtotime(
                                            $promo[
                                                'tanggal_berakhir'
                                            ]
                                        )
                                    );

                                    ?>

                                </td>



                                <td>


                                    <?php

                                    if (
                                        $promo['status']
                                        == 'Aktif'
                                    ) {

                                    ?>

                                        <span
                                            class="badge badge-active"
                                        >

                                            Aktif

                                        </span>

                                    <?php

                                    } else {

                                    ?>

                                        <span
                                            class="badge badge-off"
                                        >

                                            Nonaktif

                                        </span>

                                    <?php

                                    }


                                    ?>

                                </td>



                                <td>


                                    <div
                                        class="action-group"
                                    >

                                        <a
                                            href="?edit_id=<?php echo $promo['id']; ?>"
                                            class="btn-edit"
                                        >

                                            ✏️ Edit

                                        </a>


                                        <a
                                            href="?hapus=<?php echo $promo['id']; ?>"
                                            class="btn-delete"
                                            onclick="return confirm('Yakin ingin menghapus promo ini?');"
                                        >

                                            🗑️ Hapus

                                        </a>

                                    </div>


                                </td>


                            </tr>


                        <?php

                        }

                        ?>


                        </tbody>


                    </table>


                <?php } else { ?>


                    <div class="empty-data">

                        <div class="icon">

                            🎁

                        </div>

                        <h3>

                            Belum Ada Promo

                        </h3>

                        <p>

                            Silakan tambahkan promo pertama ChocoLush.

                        </p>

                    </div>


                <?php } ?>


            </div>


        </div>


    </main>


</div>



<!-- =====================================================
     MODAL EDIT
===================================================== -->

<?php

if (isset($_GET['edit_id'])) {

    $edit_id = (int) $_GET['edit_id'];

    $edit_query = mysqli_query(
        $conn,
        "SELECT * FROM promos
         WHERE id = '$edit_id'
         LIMIT 1"
    );


    if (
        $edit_query &&
        mysqli_num_rows($edit_query) > 0
    ) {

        $edit = mysqli_fetch_assoc(
            $edit_query
        );

?>


<div class="modal">


    <div class="modal-box">


        <a
            href="promo.php"
            class="modal-close"
        >

            ×

        </a>


        <h2>

            ✏️ Edit Promo

        </h2>


        <form
            method="POST"
            action="promo.php"
        >


            <input
                type="hidden"
                name="id"
                value="<?php echo $edit['id']; ?>"
            >


            <div class="form-grid">


                <div class="form-group">

                    <label>
                        Nama Promo
                    </label>

                    <input
                        type="text"
                        name="nama_promo"
                        value="<?php
                        echo htmlspecialchars(
                            $edit['nama_promo']
                        );
                        ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Jenis Diskon
                    </label>

                    <select
                        name="jenis_diskon"
                    >

                        <option
                            value="persen"
                            <?php
                            echo
                                $edit[
                                    'jenis_diskon'
                                ] ==
                                'persen'
                                ? 'selected'
                                : '';
                            ?>
                        >

                            Persentase (%)

                        </option>


                        <option
                            value="nominal"
                            <?php
                            echo
                                $edit[
                                    'jenis_diskon'
                                ] ==
                                'nominal'
                                ? 'selected'
                                : '';
                            ?>
                        >

                            Potongan Harga (Rp)

                        </option>

                    </select>

                </div>



                <div class="form-group">

                    <label>
                        Nilai Diskon
                    </label>

                    <input
                        type="number"
                        name="nilai_diskon"
                        value="<?php
                        echo $edit[
                            'nilai_diskon'
                        ];
                        ?>"
                        min="1"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Produk
                    </label>

                    <select
                        name="product_id"
                    >

                        <option value="">

                            Semua Produk

                        </option>


                        <?php

                        $edit_products =
                            mysqli_query(
                                $conn,
                                "SELECT id,
                                        nama_produk
                                 FROM products
                                 ORDER BY
                                    nama_produk ASC"
                            );


                        while (
                            $p =
                            mysqli_fetch_assoc(
                                $edit_products
                            )
                        ) {

                        ?>

                            <option
                                value="<?php
                                echo $p['id'];
                                ?>"
                                <?php
                                echo
                                    $edit[
                                        'product_id'
                                    ] ==
                                    $p['id']
                                    ? 'selected'
                                    : '';
                                ?>
                            >

                                <?php
                                echo htmlspecialchars(
                                    $p[
                                        'nama_produk'
                                    ]
                                );
                                ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>



                <div class="form-group">

                    <label>
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="<?php
                        echo $edit[
                            'tanggal_mulai'
                        ];
                        ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label>
                        Tanggal Berakhir
                    </label>

                    <input
                        type="date"
                        name="tanggal_berakhir"
                        value="<?php
                        echo $edit[
                            'tanggal_berakhir'
                        ];
                        ?>"
                        required
                    >

                </div>



                <div class="form-group full">

                    <label>
                        Status
                    </label>

                    <select name="status">

                        <option
                            value="Aktif"
                            <?php
                            echo
                                $edit['status']
                                == 'Aktif'
                                ? 'selected'
                                : '';
                            ?>
                        >

                            Aktif

                        </option>


                        <option
                            value="Nonaktif"
                            <?php
                            echo
                                $edit['status']
                                == 'Nonaktif'
                                ? 'selected'
                                : '';
                            ?>
                        >

                            Nonaktif

                        </option>

                    </select>

                </div>


            </div>



            <div class="form-actions">

                <a
                    href="promo.php"
                    class="btn-edit"
                >

                    Batal

                </a>


                <button
                    type="submit"
                    name="edit_promo"
                    class="btn-add"
                >

                    💾 Simpan Perubahan

                </button>

            </div>


        </form>


    </div>

</div>


<?php

    }

}

?>


</body>

</html>