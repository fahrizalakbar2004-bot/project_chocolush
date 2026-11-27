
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
// PENGATURAN FOLDER GAMBAR
// ========================================

$folder_gambar = "../assets/img/blog/";

if (!is_dir($folder_gambar)) {
    mkdir($folder_gambar, 0775, true);
}


// ========================================
// TOKEN KEAMANAN FORM
// ========================================

if (empty($_SESSION['csrf_blog'])) {
    $_SESSION['csrf_blog'] = bin2hex(random_bytes(32));
}

$error = "";


// ========================================
// FUNGSI REDIRECT
// ========================================

function kembaliBlog($pesan) {
    header("Location: blog.php?pesan=" . urlencode($pesan));
    exit;
}


// ========================================
// PROSES TAMBAH, EDIT, HAPUS
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_blog'], $_POST['csrf_token'])
    ) {
        die("Permintaan tidak valid. Silakan refresh halaman.");
    }

    $aksi = $_POST['aksi'] ?? '';


    // ====================================
    // TAMBAH ARTIKEL
    // ====================================

    if ($aksi === 'tambah' || $aksi === 'edit') {

        $id = (int)($_POST['id'] ?? 0);

        $judul = trim($_POST['judul'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $ringkasan = trim($_POST['ringkasan'] ?? '');
        $isi = trim($_POST['isi'] ?? '');
        $status = $_POST['status'] ?? 'Draft';

        if ($judul === '' || $kategori === '' || $isi === '') {
            $error = "Judul, kategori, dan isi artikel wajib diisi.";
        } elseif (!in_array($status, ['Draft', 'Terbit'], true)) {
            $error = "Status artikel tidak valid.";
        } else {

            $gambar = trim($_POST['gambar_lama'] ?? '');

            // ====================================
            // UPLOAD GAMBAR
            // ====================================

            if (
                isset($_FILES['gambar']) &&
                $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {

                    $error = "Upload gambar gagal.";

                } elseif ($_FILES['gambar']['size'] > 5 * 1024 * 1024) {

                    $error = "Ukuran gambar maksimal 5 MB.";

                } else {

                    $info_gambar = @getimagesize($_FILES['gambar']['tmp_name']);

                    $tipe_gambar = $info_gambar['mime'] ?? '';

                    $ekstensi_valid = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!isset($ekstensi_valid[$tipe_gambar])) {

                        $error = "Format gambar harus JPG, PNG, atau WEBP.";

                    } else {

                        $nama_gambar = bin2hex(random_bytes(12))
                            . '.'
                            . $ekstensi_valid[$tipe_gambar];

                        if (
                            move_uploaded_file(
                                $_FILES['gambar']['tmp_name'],
                                $folder_gambar . $nama_gambar
                            )
                        ) {

                            // Hapus gambar lama jika mengganti gambar
                            if ($gambar !== '') {

                                $gambar_lama = basename($gambar);

                                if (is_file($folder_gambar . $gambar_lama)) {
                                    unlink($folder_gambar . $gambar_lama);
                                }

                            }

                            $gambar = $nama_gambar;

                        } else {

                            $error = "Gambar tidak dapat disimpan.";

                        }

                    }

                }

            }


            // ====================================
            // SIMPAN DATA
            // ====================================

            if ($error === '') {

                if ($aksi === 'tambah') {

                    $stmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO blog_berita
                        (judul, kategori, ringkasan, isi, gambar, status)
                        VALUES (?, ?, ?, ?, ?, ?)"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssss",
                        $judul,
                        $kategori,
                        $ringkasan,
                        $isi,
                        $gambar,
                        $status
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);
                        kembaliBlog("Artikel berhasil ditambahkan.");
                    } else {
                        $error = "Gagal menambahkan artikel: " . mysqli_stmt_error($stmt);
                        mysqli_stmt_close($stmt);
                    }

                } elseif ($aksi === 'edit' && $id > 0) {

                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE blog_berita
                         SET judul = ?,
                             kategori = ?,
                             ringkasan = ?,
                             isi = ?,
                             gambar = ?,
                             status = ?
                         WHERE id = ?"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssssi",
                        $judul,
                        $kategori,
                        $ringkasan,
                        $isi,
                        $gambar,
                        $status,
                        $id
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);
                        kembaliBlog("Artikel berhasil diperbarui.");
                    } else {
                        $error = "Gagal memperbarui artikel.";
                        mysqli_stmt_close($stmt);
                    }

                }

            }

        }

    }


    // ====================================
    // HAPUS ARTIKEL
    // ====================================

    if ($aksi === 'hapus') {

        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {

            $stmt = mysqli_prepare(
                $conn,
                "SELECT gambar FROM blog_berita WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $gambar_hapus);

            $ada_artikel = mysqli_stmt_fetch($stmt);

            mysqli_stmt_close($stmt);

            if ($ada_artikel) {

                $stmt = mysqli_prepare(
                    $conn,
                    "DELETE FROM blog_berita WHERE id = ?"
                );

                mysqli_stmt_bind_param($stmt, "i", $id);

                if (mysqli_stmt_execute($stmt)) {

                    mysqli_stmt_close($stmt);

                    if (!empty($gambar_hapus)) {

                        $nama_file = basename($gambar_hapus);

                        if (is_file($folder_gambar . $nama_file)) {
                            unlink($folder_gambar . $nama_file);
                        }

                    }

                    kembaliBlog("Artikel berhasil dihapus.");

                } else {

                    mysqli_stmt_close($stmt);
                    $error = "Gagal menghapus artikel.";

                }

            } else {

                $error = "Artikel tidak ditemukan.";

            }

        }

    }

}


// ========================================
// AMBIL DATA UNTUK EDIT
// ========================================

$data_edit = null;

if (isset($_GET['edit'])) {

    $id_edit = (int)$_GET['edit'];

    if ($id_edit > 0) {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM blog_berita WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id_edit);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $id_db,
            $judul_db,
            $kategori_db,
            $ringkasan_db,
            $isi_db,
            $gambar_db,
            $tanggal_db,
            $status_db
        );

        if (mysqli_stmt_fetch($stmt)) {

            $data_edit = [
                'id' => $id_db,
                'judul' => $judul_db,
                'kategori' => $kategori_db,
                'ringkasan' => $ringkasan_db,
                'isi' => $isi_db,
                'gambar' => $gambar_db,
                'status' => $status_db
            ];

        }

        mysqli_stmt_close($stmt);

    }

}


// ========================================
// AMBIL SEMUA ARTIKEL
// ========================================

$query_artikel = mysqli_query(
    $conn,
    "SELECT * FROM blog_berita
     ORDER BY tanggal_publikasi DESC, id DESC"
);

$total_artikel = mysqli_num_rows($query_artikel);


// ========================================
// HITUNG DRAFT DAN TERBIT
// ========================================

$query_status = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Terbit') AS terbit,
        SUM(status = 'Draft') AS draft
     FROM blog_berita"
);

$statistik = mysqli_fetch_assoc($query_status);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Blog & Berita - ChocoLush</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff7f8;
    color: #593838;
}

.admin-header {
    background: linear-gradient(120deg, #754343, #bd6376);
    color: white;
    padding: 25px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.admin-header h2 {
    margin: 0;
}

.admin-header p {
    margin-bottom: 0;
}

.admin-header a {
    background: white;
    color: #754343;
    padding: 11px 18px;
    text-decoration: none;
    border-radius: 20px;
    font-weight: bold;
}

.container {
    max-width: 1250px;
    margin: 35px auto;
    padding: 0 20px;
}

.judul-halaman {
    margin-bottom: 25px;
}

.judul-halaman h2 {
    color: #754343;
    font-size: 28px;
}

.statistik {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 23px;
    border-radius: 15px;
    border: 1px solid #f1d8dc;
    box-shadow: 0 4px 12px rgba(100, 50, 50, 0.05);
}

.stat-card h3 {
    color: #d95772;
    font-size: 28px;
    margin: 10px 0 0;
}

.form-card,
.table-card {
    background: white;
    padding: 25px;
    border-radius: 16px;
    border: 1px solid #f1d8dc;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(100, 50, 50, 0.05);
}

.form-card h2,
.table-card h2 {
    color: #754343;
    margin-top: 0;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #e6c9ce;
    border-radius: 9px;
    font-size: 14px;
    font-family: inherit;
}

.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #d95772;
}

.form-button {
    background: #754343;
    color: white;
    border: none;
    padding: 13px 22px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: bold;
}

.form-button:hover {
    background: #d95772;
}

.cancel-button {
    display: inline-block;
    margin-left: 8px;
    background: #eee;
    color: #555;
    padding: 13px 20px;
    border-radius: 25px;
    text-decoration: none;
}

.alert {
    padding: 14px;
    background: #ffe6ec;
    color: #9d3e57;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-success {
    background: #e4f5e9;
    color: #287c43;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #f1e2e5;
    text-align: left;
}

th {
    background: #fff0f3;
    color: #754343;
}

td img {
    width: 75px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-terbit {
    background: #e1f5e7;
    color: #238044;
}

.status-draft {
    background: #fff0d8;
    color: #9a6a16;
}

.btn-edit,
.btn-hapus {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 7px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
}

.btn-edit {
    background: #fff0d8;
    color: #956415;
}

.btn-hapus {
    background: #ffe1e1;
    color: #bd3434;
}

.hapus-form {
    display: inline;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #888;
}

.preview-gambar {
    max-width: 150px;
    max-height: 110px;
    object-fit: cover;
    border-radius: 8px;
    display: block;
    margin-top: 10px;
}

@media(max-width: 700px) {

    .statistik {
        grid-template-columns: 1fr;
    }

    .admin-header {
        padding: 20px;
    }

    .container {
        padding: 0 12px;
    }

    .form-card,
    .table-card {
        padding: 18px;
    }

}

</style>

</head>

<body>


<!-- =================================
     HEADER ADMIN
================================= -->

<header class="admin-header">

    <div>

        <h2>🍫 ChocoLush Admin</h2>

        <p>Manajemen Blog & Berita</p>

    </div>

    <a href="dashboard.php">
        ← Dashboard Admin
    </a>

</header>


<main class="container">


    <div class="judul-halaman">

        <h2>📰 Kelola Blog & Berita</h2>

        <p>
            Tambahkan dan kelola artikel serta berita ChocoLush.
        </p>

    </div>


    <!-- =================================
         PESAN
    ================================== -->

    <?php if (isset($_GET['pesan'])) { ?>

        <div class="alert alert-success">

            <?php echo htmlspecialchars($_GET['pesan']); ?>

        </div>

    <?php } ?>


    <?php if ($error !== '') { ?>

        <div class="alert">

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php } ?>


    <!-- =================================
         STATISTIK
    ================================== -->

    <div class="statistik">

        <div class="stat-card">

            Total Artikel

            <h3>
                <?php echo $statistik['total'] ?? 0; ?>
            </h3>

        </div>


        <div class="stat-card">

            Artikel Terbit

            <h3>
                <?php echo $statistik['terbit'] ?? 0; ?>
            </h3>

        </div>


        <div class="stat-card">

            Artikel Draft

            <h3>
                <?php echo $statistik['draft'] ?? 0; ?>
            </h3>

        </div>

    </div>


    <!-- =================================
         FORM TAMBAH / EDIT
    ================================== -->

    <section class="form-card">

        <h2>

            <?php echo $data_edit ? '✏️ Edit Artikel' : '➕ Tambah Artikel Baru'; ?>

        </h2>


        <form method="POST" enctype="multipart/form-data">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_blog']); ?>"
            >

            <input
                type="hidden"
                name="aksi"
                value="<?php echo $data_edit ? 'edit' : 'tambah'; ?>"
            >

            <input
                type="hidden"
                name="id"
                value="<?php echo $data_edit['id'] ?? ''; ?>"
            >

            <input
                type="hidden"
                name="gambar_lama"
                value="<?php echo htmlspecialchars($data_edit['gambar'] ?? ''); ?>"
            >


            <div class="form-group">

                <label>Judul Artikel</label>

                <input
                    type="text"
                    name="judul"
                    placeholder="Masukkan judul artikel"
                    maxlength="200"
                    required
                    value="<?php echo htmlspecialchars($data_edit['judul'] ?? ''); ?>"
                >

            </div>


            <div class="form-group">

                <label>Kategori</label>

                <select name="kategori" required>

                    <?php

                    $kategori_pilihan = [
                        'Artikel',
                        'Berita',
                        'Tips',
                        'Promo',
                        'Informasi'
                    ];

                    $kategori_sekarang = $data_edit['kategori'] ?? 'Artikel';

                    foreach ($kategori_pilihan as $kategori) {

                        $selected = ($kategori_sekarang === $kategori)
                            ? 'selected'
                            : '';

                        echo '<option value="' .
                            htmlspecialchars($kategori) .
                            '" ' . $selected . '>' .
                            htmlspecialchars($kategori) .
                            '</option>';

                    }

                    ?>

                </select>

            </div>


            <div class="form-group">

                <label>Ringkasan Artikel</label>

                <textarea
                    name="ringkasan"
                    placeholder="Masukkan ringkasan artikel..."
                ><?php echo htmlspecialchars($data_edit['ringkasan'] ?? ''); ?></textarea>

            </div>


            <div class="form-group">

                <label>Isi Artikel</label>

                <textarea
                    name="isi"
                    placeholder="Tuliskan isi artikel atau berita..."
                    required
                ><?php echo htmlspecialchars($data_edit['isi'] ?? ''); ?></textarea>

            </div>


            <div class="form-group">

                <label>Upload Gambar</label>

                <input
                    type="file"
                    name="gambar"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small>
                    Format JPG, PNG, WEBP. Maksimal 5 MB.
                </small>


                <?php if (!empty($data_edit['gambar'])) { ?>

                    <img
                        src="../assets/img/blog/<?php echo htmlspecialchars($data_edit['gambar']); ?>"
                        class="preview-gambar"
                        alt="Gambar artikel saat ini"
                    >

                <?php } ?>

            </div>


            <div class="form-group">

                <label>Status Artikel</label>

                <select name="status" required>

                    <option
                        value="Draft"
                        <?php echo (($data_edit['status'] ?? 'Draft') === 'Draft') ? 'selected' : ''; ?>
                    >
                        Draft
                    </option>

                    <option
                        value="Terbit"
                        <?php echo (($data_edit['status'] ?? '') === 'Terbit') ? 'selected' : ''; ?>
                    >
                        Terbit
                    </option>

                </select>

            </div>


            <button type="submit" class="form-button">

                <?php echo $data_edit ? 'Simpan Perubahan' : 'Terbitkan / Simpan Artikel'; ?>

            </button>


            <?php if ($data_edit) { ?>

                <a href="blog.php" class="cancel-button">
                    Batal Edit
                </a>

            <?php } ?>


        </form>

    </section>


    <!-- =================================
         TABEL ARTIKEL
    ================================== -->

    <section class="table-card">

        <h2>📚 Daftar Artikel & Berita</h2>

        <div class="table-responsive">

            <table>

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Gambar</th>

                        <th>Judul</th>

                        <th>Kategori</th>

                        <th>Tanggal</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>


                    <?php if ($total_artikel > 0) { ?>

                        <?php $no = 1; ?>

                        <?php while ($artikel = mysqli_fetch_assoc($query_artikel)) { ?>


                            <tr>

                                <td>
                                    <?php echo $no++; ?>
                                </td>


                                <td>

                                    <?php if (!empty($artikel['gambar'])) { ?>

                                        <img
                                            src="../assets/img/blog/<?php echo htmlspecialchars($artikel['gambar']); ?>"
                                            alt="Gambar artikel"
                                        >

                                    <?php } else { ?>

                                        🍫

                                    <?php } ?>

                                </td>


                                <td>

                                    <?php echo htmlspecialchars($artikel['judul']); ?>

                                </td>


                                <td>

                                    <?php echo htmlspecialchars($artikel['kategori']); ?>

                                </td>


                                <td>

                                    <?php echo date(
                                        'd-m-Y',
                                        strtotime($artikel['tanggal_publikasi'])
                                    ); ?>

                                </td>


                                <td>

                                    <?php if ($artikel['status'] === 'Terbit') { ?>

                                        <span class="status status-terbit">
                                            Terbit
                                        </span>

                                    <?php } else { ?>

                                        <span class="status status-draft">
                                            Draft
                                        </span>

                                    <?php } ?>

                                </td>


                                <td>

                                    <a
                                        href="blog.php?edit=<?php echo (int)$artikel['id']; ?>"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>


                                    <form
                                        method="POST"
                                        class="hapus-form"
                                        onsubmit="return confirm('Yakin ingin menghapus artikel ini?')"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?php echo htmlspecialchars($_SESSION['csrf_blog']); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="aksi"
                                            value="hapus"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?php echo (int)$artikel['id']; ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-hapus"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>


                        <?php } ?>


                    <?php } else { ?>


                        <tr>

                            <td colspan="7" class="empty">

                                Belum ada artikel atau berita.

                            </td>

                        </tr>


                    <?php } ?>


                </tbody>

            </table>

        </div>

    </section>


</main>


</body>

</html>
