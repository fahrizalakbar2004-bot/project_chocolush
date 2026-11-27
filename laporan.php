
<?php
session_start();
include "../config/database.php";

// Cek akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Menampilkan pesan jika query database error
function queryLaporan($conn, $sql) {
    $hasil = mysqli_query($conn, $sql);

    if (!$hasil) {
        die("Query laporan gagal: " . mysqli_error($conn));
    }

    return $hasil;
}

// Format Rupiah
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

// Format tanggal
function tanggalIndo($tanggal) {
    return date('d M Y', strtotime($tanggal));
}

// Filter tanggal
$tanggal_awal = $_GET['mulai'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['sampai'] ?? date('Y-m-d');

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_awal)) {
    $tanggal_awal = date('Y-m-01');
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_akhir)) {
    $tanggal_akhir = date('Y-m-d');
}

if ($tanggal_awal > $tanggal_akhir) {
    $temp = $tanggal_awal;
    $tanggal_awal = $tanggal_akhir;
    $tanggal_akhir = $temp;
}

$mulai = mysqli_real_escape_string($conn, $tanggal_awal);
$sampai = mysqli_real_escape_string($conn, $tanggal_akhir);

$periode = "DATE(o.tanggal_pesanan) BETWEEN '$mulai' AND '$sampai'";

// =====================================
// 1. RINGKASAN LAPORAN
// =====================================

$sql_ringkasan = queryLaporan($conn, "
    SELECT
        COUNT(*) AS total_transaksi,

        COALESCE(SUM(
            CASE
                WHEN COALESCE(o.status, '') <> 'Dibatalkan'
                THEN o.total_harga
                ELSE 0
            END
        ), 0) AS total_penjualan,

        COALESCE(SUM(
            CASE
                WHEN o.status = 'Dibatalkan'
                THEN 1
                ELSE 0
            END
        ), 0) AS pesanan_dibatalkan

    FROM orders o
    WHERE $periode
");

$ringkasan = mysqli_fetch_assoc($sql_ringkasan);

$total_transaksi = (int)$ringkasan['total_transaksi'];
$total_penjualan = (float)$ringkasan['total_penjualan'];
$pesanan_dibatalkan = (int)$ringkasan['pesanan_dibatalkan'];

// =====================================
// 2. PRODUK TERJUAL
// =====================================

$sql_produk = queryLaporan($conn, "
    SELECT COALESCE(SUM(od.jumlah), 0) AS total

    FROM order_details od

    INNER JOIN orders o
        ON o.id = od.order_id

    WHERE $periode
    AND COALESCE(o.status, '') <> 'Dibatalkan'
");

$data_produk = mysqli_fetch_assoc($sql_produk);
$produk_terjual = (int)$data_produk['total'];

// =====================================
// 3. GRAFIK PENJUALAN
// =====================================

$sql_grafik = queryLaporan($conn, "
    SELECT
        DATE(o.tanggal_pesanan) AS tanggal,
        SUM(
            CASE
                WHEN COALESCE(o.status, '') <> 'Dibatalkan'
                THEN o.total_harga
                ELSE 0
            END
        ) AS total

    FROM orders o

    WHERE $periode

    GROUP BY DATE(o.tanggal_pesanan)
    ORDER BY tanggal ASC
");

$grafik = [];

while ($row = mysqli_fetch_assoc($sql_grafik)) {
    $grafik[$row['tanggal']] = (float)$row['total'];
}

$jumlah_hari = (int)(
    (strtotime($tanggal_akhir) - strtotime($tanggal_awal)) / 86400
) + 1;

$grafik_awal = $jumlah_hari > 14
    ? date('Y-m-d', strtotime($tanggal_akhir . ' -13 days'))
    : $tanggal_awal;

$grafik_labels = [];
$nilai_maks = 0;

for (
    $waktu = strtotime($grafik_awal);
    $waktu <= strtotime($tanggal_akhir);
    $waktu = strtotime('+1 day', $waktu)
) {
    $tanggal = date('Y-m-d', $waktu);
    $total = $grafik[$tanggal] ?? 0;

    $grafik_labels[] = [
        'tanggal' => $tanggal,
        'total' => $total
    ];

    $nilai_maks = max($nilai_maks, $total);
}

// =====================================
// 4. PRODUK TERLARIS
// =====================================

$sql_terlaris = queryLaporan($conn, "
    SELECT
        p.nama_produk,
        p.gambar,
        SUM(od.jumlah) AS jumlah_terjual

    FROM order_details od

    INNER JOIN products p
        ON p.id = od.product_id

    INNER JOIN orders o
        ON o.id = od.order_id

    WHERE $periode
    AND COALESCE(o.status, '') <> 'Dibatalkan'

    GROUP BY p.id, p.nama_produk, p.gambar

    ORDER BY jumlah_terjual DESC
    LIMIT 5
");

// =====================================
// 5. METODE PEMBAYARAN
// =====================================

$sql_pembayaran = queryLaporan($conn, "
    SELECT
        o.metode_pembayaran,
        COUNT(*) AS jumlah

    FROM orders o

    WHERE $periode
    AND COALESCE(o.status, '') <> 'Dibatalkan'

    GROUP BY o.metode_pembayaran
");

$pembayaran = [];
$total_pembayaran = 0;

while ($row = mysqli_fetch_assoc($sql_pembayaran)) {
    $nama = $row['metode_pembayaran'] ?: 'Lainnya';

    $pembayaran[$nama] = (int)$row['jumlah'];
    $total_pembayaran += (int)$row['jumlah'];
}

$warna = [
    '#df6375',
    '#8b465b',
    '#f3a9b5',
    '#d99b68',
    '#9c83c6'
];

$pie = [];
$akumulasi = 0;
$index = 0;

foreach ($pembayaran as $nama => $jumlah) {
    $persen = $total_pembayaran > 0
        ? ($jumlah / $total_pembayaran) * 100
        : 0;

    $akhir = $akumulasi + $persen;

    $pie[] = $warna[$index % count($warna)]
        . ' ' . $akumulasi . '% '
        . $akhir . '%';

    $akumulasi = $akhir;
    $index++;
}

$pie_background = count($pie) > 0
    ? 'conic-gradient(' . implode(', ', $pie) . ')'
    : '#f5e8e8';

// =====================================
// 6. REKAP PENJUALAN
// =====================================

$sql_rekap = queryLaporan($conn, "
    SELECT
        DATE(o.tanggal_pesanan) AS tanggal,
        COUNT(o.id) AS jumlah_transaksi,

        COALESCE(SUM(
            CASE
                WHEN COALESCE(o.status, '') <> 'Dibatalkan'
                THEN COALESCE(d.total_jumlah, 0)
                ELSE 0
            END
        ), 0) AS produk_terjual,

        COALESCE(SUM(
            CASE
                WHEN COALESCE(o.status, '') <> 'Dibatalkan'
                THEN o.total_harga
                ELSE 0
            END
        ), 0) AS total_penjualan

    FROM orders o

    LEFT JOIN (
        SELECT
            order_id,
            SUM(jumlah) AS total_jumlah
        FROM order_details
        GROUP BY order_id
    ) d ON d.order_id = o.id

    WHERE $periode

    GROUP BY DATE(o.tanggal_pesanan)
    ORDER BY tanggal DESC
");



 // =====================================
 // 7. EXPORT EXCEL
 // =====================================

if (isset($_GET['export']) && $_GET['export'] == 'excel') {

    $nama_file = "Laporan_ChocoLush_" . date('Ymd_His') . ".xls";

    header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
    header("Content-Disposition: attachment; filename=\"$nama_file\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    // BOM agar karakter UTF-8 terbaca Excel
    echo "\xEF\xBB\xBF";
    ?>

    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body {
                font-family: Arial, sans-serif;
            }

            table {
                border-collapse: collapse;
                width: 100%;
            }

            th, td {
                border: 1px solid #dddddd;
                padding: 10px;
                text-align: center;
            }

            .judul {
                background-color: #704848;
                color: white;
                font-size: 18px;
                font-weight: bold;
                text-align: center;
            }

            .periode {
                background-color: #fff0f1;
                font-weight: bold;
                text-align: left;
            }

            th {
                background-color: #df6375;
                color: white;
                font-weight: bold;
            }

            .total {
                background-color: #fce4e8;
                font-weight: bold;
            }

            .uang {
                text-align: right;
            }
        </style>
    </head>

    <body>

    <table>
        <tr>
            <td colspan="5" class="judul">
                LAPORAN PENJUALAN CHOCOLUSH
            </td>
        </tr>

        <tr>
            <td colspan="5" class="periode">
                Periode:
                <?= htmlspecialchars(tanggalIndo($tanggal_awal)) ?>
                -
                <?= htmlspecialchars(tanggalIndo($tanggal_akhir)) ?>
            </td>
        </tr>

        <tr>
            <td colspan="5"></td>
        </tr>

        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jumlah Transaksi</th>
            <th>Produk Terjual</th>
            <th>Total Penjualan</th>
        </tr>

        <?php
        $no = 1;
        $total_transaksi_excel = 0;
        $total_produk_excel = 0;
        $total_penjualan_excel = 0;

        while ($row = mysqli_fetch_assoc($sql_rekap)) {

            $transaksi = (int)$row['jumlah_transaksi'];
            $produk = (int)$row['produk_terjual'];
            $penjualan = (float)$row['total_penjualan'];

            $total_transaksi_excel += $transaksi;
            $total_produk_excel += $produk;
            $total_penjualan_excel += $penjualan;
        ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= htmlspecialchars(tanggalIndo($row['tanggal'])) ?>
                </td>

                <td><?= $transaksi ?></td>

                <td><?= $produk ?></td>

                <td class="uang">
                    <?= rupiah($penjualan) ?>
                </td>
            </tr>

        <?php } ?>

        <tr class="total">
            <td colspan="2">TOTAL KESELURUHAN</td>

            <td><?= $total_transaksi_excel ?></td>

            <td><?= $total_produk_excel ?></td>

            <td class="uang">
                <?= rupiah($total_penjualan_excel) ?>
            </td>
        </tr>

    </table>

    </body>
    </html>

    <?php
    exit;
}


?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Penjualan - ChocoLush</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/laporan.css">
</head>

<body>

<div class="admin-container laporan-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h2>🍫 ChocoLush</h2>

        <a href="dashboard.php">📊 Dashboard</a>
        <a href="produk.php">🍫 Produk</a>
        <a href="pesanan.php">🛒 Pesanan</a>
        <a href="promo.php">🎁 Promo</a>
        <a href="blog.php">📰 Blog & Berita</a>
        <a href="transaksi.php">💰 Transaksi</a>
        <a href="laporan.php" class="active-menu">📈 Laporan</a>
        <a href="../logout.php">🚪 Logout</a>

    </aside>

    <!-- KONTEN -->
    <main class="laporan-main">

        <header class="laporan-header">

            <div class="laporan-heading">
                <h1>📈 Laporan Penjualan ChocoLush</h1>
                <p>Ringkasan dan analisis penjualan ChocoLush</p>
            </div>

            <div class="admin-profile">
                🔔 <span>👤 Admin</span>
            </div>

        </header>

        <!-- FILTER TANGGAL -->
        <form method="GET" class="filter-periode no-print">

            <label>
                Mulai tanggal
                <input
                    type="date"
                    name="mulai"
                    value="<?= htmlspecialchars($tanggal_awal) ?>"
                >
            </label>

            <label>
                Sampai tanggal
                <input
                    type="date"
                    name="sampai"
                    value="<?= htmlspecialchars($tanggal_akhir) ?>"
                >
            </label>

            <button type="submit">Tampilkan</button>

            <a href="laporan.php">Reset</a>

        </form>

        <!-- STATISTIK -->
        <section class="laporan-stats">

            <article class="laporan-stat">
                <div class="stat-icon">💰</div>
                <div>
                    <p>Total Penjualan</p>
                    <h2><?= rupiah($total_penjualan) ?></h2>
                </div>
            </article>

            <article class="laporan-stat">
                <div class="stat-icon">🛒</div>
                <div>
                    <p>Total Transaksi</p>
                    <h2><?= number_format($total_transaksi) ?></h2>
                </div>
            </article>

            <article class="laporan-stat">
                <div class="stat-icon">📦</div>
                <div>
                    <p>Produk Terjual</p>
                    <h2><?= number_format($produk_terjual) ?></h2>
                </div>
            </article>

            <article class="laporan-stat">
                <div class="stat-icon">❌</div>
                <div>
                    <p>Pesanan Dibatalkan</p>
                    <h2><?= number_format($pesanan_dibatalkan) ?></h2>
                </div>
            </article>

        </section>

        <!-- GRAFIK DAN PRODUK -->
        <section class="laporan-grid grafik-produk">

            <article class="laporan-card grafik-card">

                <div class="card-heading">
                    <h2>📊 Grafik Penjualan</h2>
                    <small>
                        <?= tanggalIndo($grafik_awal) ?>
                        -
                        <?= tanggalIndo($tanggal_akhir) ?>
                    </small>
                </div>

                <div class="chart-area">

                    <div class="chart-y">
                        <span><?= rupiah($nilai_maks) ?></span>
                        <span></span>
                        <span></span>
                        <span>Rp 0</span>
                    </div>

                    <div class="chart-bars">

                        <?php foreach ($grafik_labels as $g):

                            $tinggi = $nilai_maks > 0
                                ? max(3, ($g['total'] / $nilai_maks) * 100)
                                : 3;

                        ?>

                            <div
                                class="bar-column"
                                title="<?= tanggalIndo($g['tanggal']) ?>: <?= rupiah($g['total']) ?>"
                            >

                                <b>
                                    <?= $g['total'] > 0
                                        ? number_format($g['total'] / 1000, 0) . 'k'
                                        : ''
                                    ?>
                                </b>

                                <div
                                    class="bar"
                                    style="height:<?= $tinggi ?>%"
                                ></div>

                                <small>
                                    <?= date('d M', strtotime($g['tanggal'])) ?>
                                </small>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </article>

            <!-- PRODUK TERLARIS -->
            <article class="laporan-card terlaris-card">

                <div class="card-heading">
                    <h2>⭐ Produk Terlaris</h2>
                </div>

                <div class="produk-terlaris-list">

                    <?php
                    $no = 1;

                    if (mysqli_num_rows($sql_terlaris) > 0):

                        while ($p = mysqli_fetch_assoc($sql_terlaris)):
                    ?>

                        <div class="produk-terlaris-item">

                            <b class="ranking"><?= $no++ ?>.</b>

                            <div class="produk-thumb">

                                <?php if (!empty($p['gambar'])): ?>

                                    <img
                                        src="../assets/img/produk/<?= htmlspecialchars($p['gambar']) ?>"
                                        alt="<?= htmlspecialchars($p['nama_produk']) ?>"
                                    >

                                <?php else: ?>

                                    🍫

                                <?php endif; ?>

                            </div>

                            <strong>
                                <?= htmlspecialchars($p['nama_produk']) ?>
                            </strong>

                            <span>
                                <?= number_format($p['jumlah_terjual']) ?> terjual
                            </span>

                        </div>

                    <?php
                        endwhile;

                    else:
                    ?>

                        <p class="data-kosong">
                            Belum ada penjualan pada periode ini.
                        </p>

                    <?php endif; ?>

                </div>

            </article>

        </section>

        <!-- PEMBAYARAN DAN REKAP -->
        <section class="laporan-grid pembayaran-rekap">

            <article class="laporan-card pembayaran-card">

                <div class="card-heading">
                    <h2>🥧 Metode Pembayaran</h2>
                </div>

                <div class="pembayaran-content">

                    <div
                        class="donut"
                        style="background:<?= $pie_background ?>"
                    >

                        <div>
                            <b><?= $total_pembayaran ?></b>
                            <small>Transaksi</small>
                        </div>

                    </div>

                    <div class="legenda-pembayaran">

                        <?php
                        $i = 0;

                        if (!empty($pembayaran)):

                            foreach ($pembayaran as $nama => $jumlah):
                        ?>

                            <div>

                                <i style="background:<?= $warna[$i % count($warna)] ?>"></i>

                                <span><?= htmlspecialchars($nama) ?></span>

                                <b>
                                    <?= round(($jumlah / $total_pembayaran) * 100) ?>%
                                </b>

                            </div>

                        <?php
                            $i++;
                            endforeach;

                        else:
                        ?>

                            <p class="data-kosong">
                                Belum ada transaksi.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

            </article>

            <!-- TABEL REKAP -->
            <article class="laporan-card rekap-card">

                <div class="card-heading rekap-heading">

                    <h2>🧾 Rekap Penjualan</h2>

                    <div class="aksi-laporan no-print">

                        <a href="?mulai=<?= urlencode($tanggal_awal) ?>&sampai=<?= urlencode($tanggal_akhir) ?>&export=excel">
                            ⬇ Export Excel
                        </a>

                        <button type="button" onclick="window.print()">
                            🖨 Cetak PDF
                        </button>

                    </div>

                </div>

                <div class="table-wrap">

                    <table class="tabel-laporan">

                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jumlah Transaksi</th>
                                <th>Produk Terjual</th>
                                <th>Total Penjualan</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($sql_rekap) > 0): ?>

                                <?php while ($r = mysqli_fetch_assoc($sql_rekap)): ?>

                                    <tr>
                                        <td><?= tanggalIndo($r['tanggal']) ?></td>
                                        <td><?= number_format($r['jumlah_transaksi']) ?></td>
                                        <td><?= number_format($r['produk_terjual']) ?></td>
                                        <td><?= rupiah($r['total_penjualan']) ?></td>
                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4" class="data-kosong">
                                        Belum ada data penjualan.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </article>

        </section>

        <p class="catatan-laporan">
            * Penjualan dan produk terjual tidak menghitung pesanan
            yang berstatus Dibatalkan.
        </p>

    </main>

</div>

</body>
</html>
