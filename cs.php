
<?php
session_start();
include "../config/database.php";

// CEK LOGIN ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// ========================================
// PROSES BALAS PESAN
// ========================================
if (isset($_POST['balas_pesan'])) {

    $id = (int)$_POST['id'];
    $balasan = trim($_POST['balasan']);

    if ($balasan != "") {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE pesan_cs
             SET balasan = ?,
                 status = 'Dijawab',
                 tanggal_balasan = NOW()
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $balasan, $id);
        mysqli_stmt_execute($stmt);
    }

    header("Location: cs.php?notif=balas");
    exit;
}

// ========================================
// PROSES UBAH STATUS
// ========================================
if (isset($_POST['ubah_status'])) {

    $id = (int)$_POST['id'];
    $status = $_POST['status'];

    $status_valid = ['Menunggu', 'Diproses', 'Dijawab', 'Selesai'];

    if (in_array($status, $status_valid, true)) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE pesan_cs SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
    }

    header("Location: cs.php?notif=status");
    exit;
}

// ========================================
// STATISTIK
// ========================================
$total_pesan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesan_cs")
)['total'];

$total_menunggu = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesan_cs WHERE status='Menunggu'")
)['total'];

$total_diproses = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesan_cs WHERE status='Diproses'")
)['total'];

$total_dijawab = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesan_cs WHERE status='Dijawab'")
)['total'];

// ========================================
// AMBIL PESAN
// ========================================
$query_pesan = mysqli_query(
    $conn,
    "SELECT pesan_cs.*, users.nama
     FROM pesan_cs
     LEFT JOIN users ON pesan_cs.user_id = users.id
     ORDER BY pesan_cs.tanggal_pesan DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Service | ChocoLush Admin</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #fdf6f7;
    color: #593b3b;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    background: #754343;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 15px;
    overflow-y: auto;
}

.sidebar-logo {
    text-align: center;
    color: white;
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 35px;
}

.sidebar-menu {
    list-style: none;
}

.sidebar-menu li {
    margin-bottom: 8px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 15px;
    color: #f8eaea;
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    transition: 0.2s;
}

.sidebar-menu a:hover {
    background: #966565;
    color: white;
}

.sidebar-menu a.active {
    background: #e6a1b3;
    color: #603535;
    font-weight: bold;
}

.sidebar-menu .logout {
    margin-top: 25px;
    background: #633535;
}

/* KONTEN */
.main-content {
    margin-left: 250px;
    padding: 30px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.header h1 {
    font-size: 27px;
    color: #754343;
}

.header p {
    color: #999;
    font-size: 14px;
    margin-top: 7px;
}

.admin-info {
    background: white;
    padding: 12px 18px;
    border-radius: 12px;
    border: 1px solid #f0dce1;
    font-size: 14px;
}

/* STATISTIK */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 15px;
    border: 1px solid #f0dce1;
    box-shadow: 0 3px 10px rgba(100,50,50,0.04);
}

.stat-card .stat-label {
    color: #999;
    font-size: 14px;
    margin-bottom: 12px;
}

.stat-card h2 {
    font-size: 30px;
    color: #a65c70;
}

.stat-icon {
    font-size: 23px;
    margin-bottom: 12px;
}

/* NOTIFIKASI */
.notif {
    padding: 15px;
    background: #e7f7e9;
    color: #287a3e;
    border-radius: 10px;
    margin-bottom: 20px;
}

/* DAFTAR PESAN */
.section-title {
    margin-bottom: 20px;
    color: #754343;
    font-size: 21px;
}

.message-card {
    background: white;
    border: 1px solid #efd9df;
    border-radius: 15px;
    padding: 22px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(100,50,50,0.04);
}

.message-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.message-header h3 {
    font-size: 18px;
    color: #754343;
    margin-bottom: 8px;
}

.message-date {
    color: #999;
    font-size: 13px;
}

/* STATUS */
.status {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-menunggu {
    background: #fff0c7;
    color: #936000;
}

.status-diproses {
    background: #e1efff;
    color: #23649c;
}

.status-dijawab {
    background: #e0f7e7;
    color: #278144;
}

.status-selesai {
    background: #eeeeee;
    color: #555;
}

/* INFORMASI CUSTOMER */
.customer-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 18px;
}

.info-box {
    padding: 14px;
    border-radius: 10px;
    background: #fff7fa;
}

.info-box small {
    color: #999;
    display: block;
    margin-bottom: 6px;
}

.info-box strong {
    font-size: 14px;
}

/* ISI PESAN */
.message-content {
    background: #fff8fa;
    border: 1px solid #f4e1e6;
    padding: 17px;
    border-radius: 12px;
    margin-bottom: 18px;
}

.message-content h4 {
    margin-bottom: 10px;
    color: #754343;
}

.message-content p {
    white-space: pre-wrap;
    line-height: 1.7;
    color: #705555;
}

/* BALASAN */
.reply-content {
    background: #f1fff4;
    border: 1px solid #d3ebd8;
    padding: 17px;
    border-radius: 12px;
    margin-bottom: 18px;
}

.reply-content h4 {
    color: #328049;
    margin-bottom: 10px;
}

.reply-content p {
    white-space: pre-wrap;
    line-height: 1.7;
}

/* FORM */
.form-cs label {
    display: block;
    font-weight: bold;
    margin: 12px 0 8px;
    font-size: 14px;
}

.form-cs textarea,
.form-cs select {
    width: 100%;
    padding: 12px;
    border: 1px solid #e5cbd2;
    border-radius: 10px;
    outline: none;
    font-family: Arial, sans-serif;
    font-size: 14px;
    background: white;
}

.form-cs textarea {
    min-height: 100px;
    resize: vertical;
}

.form-cs textarea:focus,
.form-cs select:focus {
    border-color: #cf8297;
}

.btn {
    padding: 11px 18px;
    border: none;
    border-radius: 9px;
    background: #a65c70;
    color: white;
    font-weight: bold;
    cursor: pointer;
    margin-top: 12px;
}

.btn:hover {
    background: #854456;
}

.status-form {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    border-top: 1px solid #f1e1e5;
    margin-top: 20px;
    padding-top: 18px;
}

.status-form label {
    margin: 0;
}

.status-form select {
    width: auto;
    min-width: 150px;
}

.status-form .btn {
    margin-top: 0;
}

.empty-message {
    background: white;
    padding: 60px 20px;
    text-align: center;
    border: 1px solid #efd9df;
    border-radius: 15px;
    color: #999;
}

.empty-message h2 {
    margin-bottom: 12px;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .stat-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 700px) {
    .sidebar {
        width: 190px;
    }

    .main-content {
        margin-left: 190px;
        padding: 18px;
    }

    .stat-grid {
        grid-template-columns: 1fr;
    }

    .customer-info {
        grid-template-columns: 1fr;
    }

    .header h1 {
        font-size: 22px;
    }
}

@media(max-width: 480px) {
    .sidebar {
        width: 160px;
        padding: 15px 8px;
    }

    .sidebar-logo {
        font-size: 17px;
    }

    .sidebar-menu a {
        font-size: 12px;
        padding: 11px 8px;
    }

    .main-content {
        margin-left: 160px;
        padding: 12px;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-logo">
        🍫 ChocoLush
    </div>

    <ul class="sidebar-menu">

        <a href="dashboard.php">📊 Dashboard</a>

            <a href="produk.php">🍫 Produk</a>

            <a href="pesanan.php">🛒 Pesanan</a>

            <a href="promo.php">🎁 Promo</a>

            <a href="blog.php">📰 Blog & Berita</a>
           
            <a href="transaksi.php" > 💰 Transaksi</a>
               
            <a href="cs.php" class="active"> 🎧 Customer Service</a>
                       
            <a href="laporan.php">📈 Laporan</a>

            <a href="../logout.php">🚪 Logout</a>
    </ul>

</div>


<!-- KONTEN UTAMA -->
<div class="main-content">

    <!-- HEADER -->
    <div class="header">

        <div>
            <h1>🎧 Customer Service</h1>
            <p>Kelola pertanyaan dan keluhan customer ChocoLush.</p>
        </div>

        <div class="admin-info">
            👤 Admin ChocoLush
        </div>

    </div>


    <!-- NOTIFIKASI -->
    <?php if (isset($_GET['notif'])) { ?>

        <div class="notif">
            <?php
            if ($_GET['notif'] == 'balas') {
                echo "✅ Balasan berhasil dikirim!";
            } else {
                echo "✅ Status pesan berhasil diperbarui!";
            }
            ?>
        </div>

    <?php } ?>


    <!-- STATISTIK -->
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon">📩</div>
            <div class="stat-label">Total Pesan</div>
            <h2><?php echo $total_pesan; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-label">Menunggu</div>
            <h2><?php echo $total_menunggu; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🔄</div>
            <div class="stat-label">Diproses</div>
            <h2><?php echo $total_diproses; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💬</div>
            <div class="stat-label">Dijawab</div>
            <h2><?php echo $total_dijawab; ?></h2>
        </div>

    </div>


    <!-- PESAN MASUK -->
    <h2 class="section-title">📬 Pesan Masuk Customer</h2>


    <?php if (mysqli_num_rows($query_pesan) > 0) { ?>

        <?php while ($pesan = mysqli_fetch_assoc($query_pesan)) { ?>

            <?php
            $statusClass = strtolower($pesan['status']);
            $statusClass = str_replace(' ', '-', $statusClass);
            ?>

            <div class="message-card">

                <div class="message-header">

                    <div>
                        <h3><?php echo htmlspecialchars($pesan['subjek']); ?></h3>

                        <div class="message-date">
                            📅
                            <?php echo date(
                                'd M Y H:i',
                                strtotime($pesan['tanggal_pesan'])
                            ); ?>
                        </div>
                    </div>

                    <span class="status status-<?php echo htmlspecialchars($statusClass); ?>">
                        <?php echo htmlspecialchars($pesan['status']); ?>
                    </span>

                </div>


                <!-- DATA CUSTOMER -->
                <div class="customer-info">

                    <div class="info-box">
                        <small>Nama Customer</small>
                        <strong>
                            <?php echo htmlspecialchars($pesan['nama'] ?? 'Customer'); ?>
                        </strong>
                    </div>

                    <div class="info-box">
                        <small>Kategori</small>
                        <strong>
                            <?php echo htmlspecialchars($pesan['kategori']); ?>
                        </strong>
                    </div>

                </div>


                <!-- PESAN CUSTOMER -->
                <div class="message-content">

                    <h4>💬 Pesan Customer</h4>

                    <p><?php echo htmlspecialchars($pesan['pesan']); ?></p>

                </div>


                <!-- BALASAN -->
                <?php if (!empty($pesan['balasan'])) { ?>

                    <div class="reply-content">

                        <h4>💌 Balasan CS</h4>

                        <p><?php echo htmlspecialchars($pesan['balasan']); ?></p>

                        <?php if (!empty($pesan['tanggal_balasan'])) { ?>
                            <small>
                                Dibalas:
                                <?php echo date(
                                    'd M Y H:i',
                                    strtotime($pesan['tanggal_balasan'])
                                ); ?>
                            </small>
                        <?php } ?>

                    </div>

                <?php } ?>


                <!-- FORM BALAS -->
                <form method="POST" class="form-cs">

                    <input type="hidden" name="id" value="<?php echo (int)$pesan['id']; ?>">

                    <label>
                        <?php echo !empty($pesan['balasan']) ? 'Ubah Balasan' : 'Balas Pesan'; ?>
                    </label>

                    <textarea
                        name="balasan"
                        placeholder="Tuliskan balasan untuk customer..."
                        required
                    ><?php echo htmlspecialchars($pesan['balasan'] ?? ''); ?></textarea>

                    <button type="submit" name="balas_pesan" class="btn">
                        📩 Kirim Balasan
                    </button>

                </form>


                <!-- FORM UBAH STATUS -->
                <form method="POST" class="form-cs status-form">

                    <input type="hidden" name="id" value="<?php echo (int)$pesan['id']; ?>">

                    <label>Status:</label>

                    <select name="status">

                        <option value="Menunggu" <?php if ($pesan['status'] == 'Menunggu') echo 'selected'; ?>>
                            Menunggu
                        </option>

                        <option value="Diproses" <?php if ($pesan['status'] == 'Diproses') echo 'selected'; ?>>
                            Diproses
                        </option>

                        <option value="Dijawab" <?php if ($pesan['status'] == 'Dijawab') echo 'selected'; ?>>
                            Dijawab
                        </option>

                        <option value="Selesai" <?php if ($pesan['status'] == 'Selesai') echo 'selected'; ?>>
                            Selesai
                        </option>

                    </select>

                    <button type="submit" name="ubah_status" class="btn">
                        💾 Simpan Status
                    </button>

                </form>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty-message">
            <h2>📭 Belum Ada Pesan</h2>
            <p>Pesan dari customer akan muncul di sini.</p>
        </div>

    <?php } ?>

</div>

</body>
</html>
