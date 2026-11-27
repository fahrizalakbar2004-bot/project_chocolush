
<?php
session_start();
include "../config/database.php";

// ========================================
// CEK LOGIN ADMIN
// ========================================

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// ========================================
// PENCARIAN DAN FILTER
// ========================================

$keyword = isset($_GET['keyword'])
    ? mysqli_real_escape_string($conn, $_GET['keyword'])
    : '';

$status = isset($_GET['status'])
    ? mysqli_real_escape_string($conn, $_GET['status'])
    : '';

$where = "WHERE 1=1";

if ($keyword != '') {
    $where .= " AND (
        CAST(o.id AS CHAR) LIKE '%$keyword%'
        OR u.nama LIKE '%$keyword%'
    )";
}

if ($status != '') {
    $where .= " AND o.status = '$status'";
}

// ========================================
// RINGKASAN TRANSAKSI
// ========================================

$query_total = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM orders
");

$total_transaksi = mysqli_fetch_assoc($query_total)['total'] ?? 0;


$query_selesai = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM orders
    WHERE status = 'Selesai'
");

$transaksi_selesai = mysqli_fetch_assoc($query_selesai)['total'] ?? 0;


$query_menunggu = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM orders
    WHERE status = 'Menunggu'
");

$transaksi_menunggu = mysqli_fetch_assoc($query_menunggu)['total'] ?? 0;


$query_pendapatan = mysqli_query($conn, "
    SELECT SUM(total_harga) AS total
    FROM orders
    WHERE status = 'Selesai'
");

$total_pendapatan = mysqli_fetch_assoc($query_pendapatan)['total'] ?? 0;


// ========================================
// AMBIL DATA TRANSAKSI
// ========================================

$query_transaksi = mysqli_query($conn, "
    SELECT
        o.id,
        o.user_id,
        o.total_harga,
        o.metode_pembayaran,
        o.status,
        o.tanggal_pesanan,
        u.nama AS nama_pelanggan
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    $where
    ORDER BY o.id DESC
");


// ========================================
// DETAIL TRANSAKSI
// ========================================

$detail = null;
$query_detail_produk = null;

if (isset($_GET['detail'])) {

    $id_detail = intval($_GET['detail']);

    $query_detail = mysqli_query($conn, "
        SELECT
            o.*,
            u.nama AS nama_pelanggan
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.id = '$id_detail'
    ");

    $detail = mysqli_fetch_assoc($query_detail);

    if ($detail) {

        $query_detail_produk = mysqli_query($conn, "
            SELECT
                p.nama_produk,
                od.jumlah,
                od.harga,
                od.subtotal
            FROM order_details od
            LEFT JOIN products p ON od.product_id = p.id
            WHERE od.order_id = '$id_detail'
        ");

    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi - Admin ChocoLush</title>

    <link rel="stylesheet" href="/coco_dengan_promo/coco/assets/css/transaksi.css">

</head>

<body>

<div class="admin-container">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <h2>🍫 ChocoLush</h2>

        <nav>

            <a href="dashboard.php">📊 Dashboard</a>

            <a href="produk.php">🍫 Produk</a>

            <a href="pesanan.php">🛒 Pesanan</a>

            <a href="promo.php">🎁 Promo</a>

            <a href="blog.php">📰 Blog & Berita</a>
           
            <a href="transaksi.php" class="active"> 💰 Transaksi</a>
               
            <a href="cs.php"> 🎧 Customer Service</a>
                       
            <a href="laporan.php">📈 Laporan</a>

            <a href="../logout.php">🚪 Logout</a>

        </nav>

    </aside>


    <!-- KONTEN UTAMA -->

    <main class="main-content">

        <!-- HEADER -->

        <div class="page-header">

            <div>

                <h1>💰 Transaksi ChocoLush</h1>

                <p>
                    Kelola dan pantau seluruh transaksi pembayaran pelanggan ChocoLush.
                </p>

            </div>

        </div>


        <!-- RINGKASAN TRANSAKSI -->

        <div class="summary-container">

            <div class="summary-card">

                <h3>📦</h3>

                <p>Total Transaksi</p>

                <h2>
                    <?php echo $total_transaksi; ?>
                </h2>

            </div>


            <div class="summary-card">

                <h3>✅</h3>

                <p>Transaksi Selesai</p>

                <h2>
                    <?php echo $transaksi_selesai; ?>
                </h2>

            </div>


            <div class="summary-card">

                <h3>⏳</h3>

                <p>Menunggu Pembayaran</p>

                <h2>
                    <?php echo $transaksi_menunggu; ?>
                </h2>

            </div>


            <div class="summary-card">

                <h3>💵</h3>

                <p>Total Pendapatan</p>

                <h2>
                    Rp <?php echo number_format(
                        (float)$total_pendapatan,
                        0,
                        ',',
                        '.'
                    ); ?>
                </h2>

            </div>

        </div>


        <!-- DETAIL TRANSAKSI -->

        <?php if (isset($_GET['detail'])) { ?>

            <div class="content-card">

                <h2>📄 Detail Transaksi</h2>

                <?php if ($detail) { ?>

                    <div class="detail-info">

                        <p>
                            <b>ID Transaksi:</b>
                            TRX-<?php echo $detail['id']; ?>
                        </p>

                        <p>
                            <b>Nama Pelanggan:</b>
                            <?php echo htmlspecialchars(
                                $detail['nama_pelanggan'] ?? 'Pelanggan'
                            ); ?>
                        </p>

                        <p>
                            <b>Tanggal Transaksi:</b>
                            <?php echo htmlspecialchars(
                                $detail['tanggal_pesanan']
                            ); ?>
                        </p>

                        <p>
                            <b>Metode Pembayaran:</b>
                            <?php echo htmlspecialchars(
                                $detail['metode_pembayaran']
                            ); ?>
                        </p>

                        <p>
                            <b>Status:</b>
                            <?php echo htmlspecialchars(
                                $detail['status']
                            ); ?>
                        </p>

                    </div>


                    <h3>🛍️ Produk yang Dibeli</h3>


                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>

                            </thead>


                            <tbody>

                                <?php if (
                                    $query_detail_produk &&
                                    mysqli_num_rows($query_detail_produk) > 0
                                ) { ?>

                                    <?php while (
                                        $item = mysqli_fetch_assoc($query_detail_produk)
                                    ) { ?>

                                        <tr>

                                            <td>
                                                <?php echo htmlspecialchars(
                                                    $item['nama_produk'] ?? 'Produk'
                                                ); ?>
                                            </td>

                                            <td>
                                                <?php echo $item['jumlah']; ?>
                                            </td>

                                            <td>
                                                Rp <?php echo number_format(
                                                    $item['harga'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>
                                            </td>

                                            <td>
                                                Rp <?php echo number_format(
                                                    $item['subtotal'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>
                                            </td>

                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="4" class="empty-data">
                                            Tidak ada detail produk.
                                        </td>
                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>


                    <h3 class="total-detail">

                        Total Pembayaran:

                        Rp <?php echo number_format(
                            $detail['total_harga'],
                            0,
                            ',',
                            '.'
                        ); ?>

                    </h3>

                <?php } else { ?>

                    <p>Transaksi tidak ditemukan.</p>

                <?php } ?>


                <a href="transaksi.php" class="btn-kembali">
                    ← Kembali ke Transaksi
                </a>

            </div>

        <?php } ?>


        <!-- DATA TRANSAKSI -->

        <div class="content-card">

            <h2>📋 Data Transaksi</h2>


            <!-- PENCARIAN DAN FILTER -->

            <form method="GET" class="filter-form">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari ID transaksi atau nama pelanggan..."
                    value="<?php echo htmlspecialchars($keyword); ?>"
                >


                <select name="status">

                    <option value="">Semua Status</option>

                    <option value="Menunggu"
                        <?php if ($status == 'Menunggu') echo 'selected'; ?>>
                        Menunggu
                    </option>

                    <option value="Diproses"
                        <?php if ($status == 'Diproses') echo 'selected'; ?>>
                        Diproses
                    </option>

                    <option value="Selesai"
                        <?php if ($status == 'Selesai') echo 'selected'; ?>>
                        Selesai
                    </option>

                    <option value="Dibatalkan"
                        <?php if ($status == 'Dibatalkan') echo 'selected'; ?>>
                        Dibatalkan
                    </option>

                </select>


                <button type="submit">
                    Cari
                </button>


                <a href="transaksi.php" class="btn-reset">
                    Reset
                </a>

            </form>


            <!-- TABEL TRANSAKSI -->

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>ID Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Pembayaran</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>


                    <tbody>

                        <?php if (
                            $query_transaksi &&
                            mysqli_num_rows($query_transaksi) > 0
                        ) { ?>

                            <?php while (
                                $row = mysqli_fetch_assoc($query_transaksi)
                            ) { ?>

                                <tr>

                                    <td>
                                        TRX-<?php echo $row['id']; ?>
                                    </td>


                                    <td>
                                        <?php echo htmlspecialchars(
                                            $row['nama_pelanggan'] ?? 'Pelanggan'
                                        ); ?>
                                    </td>


                                    <td>
                                        <?php echo htmlspecialchars(
                                            $row['tanggal_pesanan']
                                        ); ?>
                                    </td>


                                    <td>
                                        Rp <?php echo number_format(
                                            $row['total_harga'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </td>


                                    <td>
                                        <?php echo htmlspecialchars(
                                            $row['metode_pembayaran']
                                        ); ?>
                                    </td>


                                    <td>

                                        <span class="status">
                                            <?php echo htmlspecialchars(
                                                $row['status']
                                            ); ?>
                                        </span>

                                    </td>


                                    <td>

                                        <a
                                            href="transaksi.php?detail=<?php echo $row['id']; ?>"
                                            class="btn-detail"
                                        >
                                            Lihat Detail
                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="7" class="empty-data">

                                    Belum ada data transaksi.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>

</html>
