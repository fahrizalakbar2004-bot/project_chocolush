<?php
session_start();

include "../config/database.php";

/* ==============================
   CEK LOGIN ADMIN
================================= */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}


/* ==============================
   AMBIL DATA PESANAN
================================= */
$query = mysqli_query(
    $conn,
    "SELECT * FROM orders ORDER BY id DESC"
);


/* ==============================
   HITUNG STATISTIK
================================= */

$total_pesanan = 0;
$menunggu = 0;
$diproses = 0;
$dikirim = 0;
$selesai = 0;
$dibatalkan = 0;

$orders = [];

if ($query) {

    while ($row = mysqli_fetch_assoc($query)) {

        $orders[] = $row;

        $total_pesanan++;

        $status = strtolower(
            trim($row['status'] ?? '')
        );

        if ($status == 'menunggu') {
            $menunggu++;
        }

        elseif ($status == 'diproses') {
            $diproses++;
        }

        elseif ($status == 'dikirim') {
            $dikirim++;
        }

        elseif ($status == 'selesai') {
            $selesai++;
        }

        elseif ($status == 'dibatalkan') {
            $dibatalkan++;
        }
    }
}


/* ==============================
   FORMAT RUPIAH
================================= */

function rupiah($angka)
{
    return "Rp " . number_format(
        (float)$angka,
        0,
        ',',
        '.'
    );
}


/* ==============================
   FORMAT STATUS
================================= */

function statusClass($status)
{
    $status = strtolower(trim($status));

    switch ($status) {

        case 'menunggu':
            return 'status-menunggu';

        case 'diproses':
            return 'status-diproses';

        case 'dikirim':
            return 'status-dikirim';

        case 'selesai':
            return 'status-selesai';

        case 'dibatalkan':
            return 'status-dibatalkan';

        default:
            return 'status-menunggu';
    }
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
        Pesanan - Admin ChocoLush
    </title>


    <!-- CSS ADMIN -->
    <link
        rel="stylesheet"
        <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/style.css?v=1">
    >

</head>


<body>


<div class="admin-wrapper">


    <!-- ==================================
         SIDEBAR
    =================================== -->

    <aside class="sidebar">

        <div class="sidebar-logo">
            🍫 ChocoLush
        </div>


        <nav class="sidebar-menu">

            <a href="dashboard.php">
                📊
                <span>Dashboard</span>
            </a>


            <a href="produk.php">
                🍫
                <span>Produk</span>
            </a>


            <a
                href="pesanan.php"
                class="active"
            >
                🛒
                <span>Pesanan</span>
            </a>


            <a href="promo.php">
                🎁
                <span> Promo</span>
            </a>

            <a href="blog.php">📰 Blog & Berita</a>
           
            <a href="transaksi.php"> 💰 Transaksi</a>
               
            <a href="cs.php"> 🎧 Customer Service</a>


            <a href="laporan.php">
                📈
                <span>Laporan</span>
            </a>


            <a href="../logout.php">
                🚪
                <span>Logout</span>
            </a>

        </nav>

    </aside>



    <!-- ==================================
         MAIN CONTENT
    =================================== -->

    <main class="main-content">


        <!-- HEADER -->

        <div class="page-header">

            <div>

                <h1>
                    Pesanan
                </h1>

                <p>
                    Kelola dan pantau semua pesanan
                    customer ChocoLush.
                </p>

            </div>


            <div class="date-box">

                📅

                <?php
                echo date("d F Y");
                ?>

            </div>

        </div>



        <!-- ==================================
             STATISTIK PESANAN
        =================================== -->

        <div class="stats-container">


            <!-- TOTAL -->

            <div class="stat-card">

                <div class="stat-icon">
                    📦
                </div>

                <div class="stat-title">
                    Total Pesanan
                </div>

                <div class="stat-number">
                    <?php echo $total_pesanan; ?>
                </div>

                <div class="stat-description">
                    Semua pesanan
                </div>

            </div>



            <!-- MENUNGGU -->

            <div class="stat-card">

                <div class="stat-icon">
                    ⏳
                </div>

                <div class="stat-title">
                    Menunggu
                </div>

                <div class="stat-number">
                    <?php echo $menunggu; ?>
                </div>

                <div class="stat-description">
                    Pesanan baru
                </div>

            </div>



            <!-- DIPROSES -->

            <div class="stat-card">

                <div class="stat-icon">
                    ⚙️
                </div>

                <div class="stat-title">
                    Diproses
                </div>

                <div class="stat-number">
                    <?php echo $diproses; ?>
                </div>

                <div class="stat-description">
                    Sedang diproses
                </div>

            </div>



            <!-- DIKIRIM -->

            <div class="stat-card">

                <div class="stat-icon">
                    🚚
                </div>

                <div class="stat-title">
                    Dikirim
                </div>

                <div class="stat-number">
                    <?php echo $dikirim; ?>
                </div>

                <div class="stat-description">
                    Dalam pengiriman
                </div>

            </div>

        </div>



        <!-- ==================================
             DAFTAR PESANAN
        =================================== -->

        <div class="orders-box">


            <div class="orders-header">

                <div>

                    <h2>
                        Daftar Pesanan
                    </h2>

                    <p>
                        Data pesanan customer
                        ChocoLush
                    </p>

                </div>


                <div class="total-badge">

                    <?php echo $total_pesanan; ?>

                    Pesanan

                </div>

            </div>



            <!-- FILTER -->

            <div class="order-filter">

                <button
                    class="filter-btn active"
                    onclick="filterOrders('semua')"
                >
                    Semua
                </button>


                <button
                    class="filter-btn"
                    onclick="filterOrders('menunggu')"
                >
                    Menunggu
                </button>


                <button
                    class="filter-btn"
                    onclick="filterOrders('diproses')"
                >
                    Diproses
                </button>


                <button
                    class="filter-btn"
                    onclick="filterOrders('dikirim')"
                >
                    Dikirim
                </button>


                <button
                    class="filter-btn"
                    onclick="filterOrders('selesai')"
                >
                    Selesai
                </button>


                <button
                    class="filter-btn"
                    onclick="filterOrders('dibatalkan')"
                >
                    Dibatalkan
                </button>

            </div>



            <!-- ==================================
                 TABEL
            =================================== -->

            <div class="table-container">

                <table class="orders-table">


                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Pembayaran
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>



                    <tbody>


                    <?php if (count($orders) > 0): ?>


                        <?php foreach ($orders as $order): ?>


                            <?php

                            $id =
                                $order['id']
                                ?? '-';


                            /*
                             * Beberapa kemungkinan nama
                             * kolom customer.
                             */

                            $customer =
                                $order['nama_customer']
                                ?? $order['customer_name']
                                ?? $order['nama']
                                ?? (
                                    isset($order['user_id'])
                                    ? 'Customer #' . $order['user_id']
                                    : 'Customer'
                                );


                            /*
                             * Beberapa kemungkinan
                             * nama kolom total.
                             */

                            $total =
                                $order['total_harga']
                                ?? $order['total']
                                ?? $order['grand_total']
                                ?? 0;


                            /*
                             * Metode pembayaran
                             */

                            $payment =
                                $order['metode_pembayaran']
                                ?? $order['payment_method']
                                ?? $order['metode_bayar']
                                ?? '-';


                            /*
                             * Status
                             */

                            $status =
                                $order['status']
                                ?? 'Menunggu';


                            /*
                             * Tanggal
                             */

                            $tanggal =
                                $order['created_at']
                                ?? $order['tanggal']
                                ?? $order['tanggal_pesanan']
                                ?? '';

                            ?>


                            <tr
                                class="order-row"
                                data-status="<?php
                                    echo strtolower(
                                        trim($status)
                                    );
                                ?>"
                            >


                                <td>

                                    <strong>
                                        #<?php echo $id; ?>
                                    </strong>

                                </td>


                                <td>

                                    <div class="customer-name">

                                        👤

                                        <?php
                                        echo htmlspecialchars(
                                            $customer
                                        );
                                        ?>

                                    </div>

                                </td>


                                <td>

                                    <strong class="price">

                                        <?php
                                        echo rupiah($total);
                                        ?>

                                    </strong>

                                </td>


                                <td>

                                    <span class="payment-badge">

                                        <?php
                                        echo htmlspecialchars(
                                            $payment
                                        );
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <span
                                        class="status <?php
                                            echo statusClass(
                                                $status
                                            );
                                        ?>"
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $status
                                        );
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <?php

                                    if (!empty($tanggal)) {

                                        echo date(
                                            'd M Y',
                                            strtotime($tanggal)
                                        );

                                    } else {

                                        echo '-';

                                    }

                                    ?>

                                </td>


                                <td>

                                    <a
                                        href="detail_pesanan.php?id=<?php echo $order['id']; ?>"
                                        class="btn-detail"
                                    >
                                        Lihat Detail
                                    </a>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="7"
                                class="empty-order"
                            >

                                <div class="empty-order-icon">
                                    📦
                                </div>

                                <h3>
                                    Belum Ada Pesanan
                                </h3>

                                <p>
                                    Belum ada customer
                                    yang membuat pesanan.
                                </p>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>

        </div>


    </main>

</div>



<!-- ==================================
     JAVASCRIPT FILTER
=================================== -->

<script>

function filterOrders(status) {

    const rows =
        document.querySelectorAll(".order-row");

    const buttons =
        document.querySelectorAll(".filter-btn");


    /* ubah tombol aktif */

    buttons.forEach(function(button) {

        button.classList.remove("active");

    });


    event.target.classList.add("active");


    /* filter */

    rows.forEach(function(row) {

        const rowStatus =
            row.getAttribute("data-status");


        if (
            status === "semua" ||
            rowStatus === status
        ) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

}

</script>


</body>
</html>