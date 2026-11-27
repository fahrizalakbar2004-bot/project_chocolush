
<?php
session_start();
include "../config/database.php";

// CEK LOGIN CUSTOMER
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = (int)($_SESSION['id'] ?? 0);
$error = "";

// FOLDER FOTO PROFIL
$folder_foto = "../assets/img/profil/";

// TOKEN CSRF
if (empty($_SESSION['csrf_edit_profil'])) {
    $_SESSION['csrf_edit_profil'] = bin2hex(random_bytes(32));
}

// AMBIL DATA CUSTOMER
$stmt = mysqli_prepare(
    $conn,
    "SELECT nama, email, username, no_hp, alamat, foto_profil
     FROM users WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

// PROSES SIMPAN
if (isset($_POST['simpan_profil'])) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_edit_profil'], $_POST['csrf_token'])
    ) {
        $error = "Permintaan tidak valid. Silakan refresh halaman.";
    } else {

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        $foto_lama = $user['foto_profil'] ?? '';
        $foto_baru = $foto_lama;

        // VALIDASI
        if ($nama == "" || $email == "") {
            $error = "Nama dan email wajib diisi.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid.";
        } elseif (strlen($username) > 50) {
            $error = "Username maksimal 50 karakter.";
        } elseif (strlen($no_hp) > 20) {
            $error = "Nomor HP maksimal 20 karakter.";
        } else {

            // CEK EMAIL DUPLIKAT
            $stmt_cek = mysqli_prepare(
                $conn,
                "SELECT id FROM users
                 WHERE email = ? AND id != ?
                 LIMIT 1"
            );

            mysqli_stmt_bind_param($stmt_cek, "si", $email, $user_id);
            mysqli_stmt_execute($stmt_cek);

            $result_cek = mysqli_stmt_get_result($stmt_cek);

            if (mysqli_num_rows($result_cek) > 0) {
                $error = "Email sudah digunakan akun lain.";
            }

            // CEK USERNAME DUPLIKAT
            if ($error == "" && $username != "") {

                $stmt_username = mysqli_prepare(
                    $conn,
                    "SELECT id FROM users
                     WHERE username = ? AND id != ?
                     LIMIT 1"
                );

                mysqli_stmt_bind_param(
                    $stmt_username,
                    "si",
                    $username,
                    $user_id
                );

                mysqli_stmt_execute($stmt_username);

                $result_username = mysqli_stmt_get_result($stmt_username);

                if (mysqli_num_rows($result_username) > 0) {
                    $error = "Username sudah digunakan.";
                }
            }

            // PROSES UPLOAD FOTO
            if (
                $error == "" &&
                isset($_FILES['foto_profil']) &&
                $_FILES['foto_profil']['error'] != UPLOAD_ERR_NO_FILE
            ) {

                if ($_FILES['foto_profil']['error'] != UPLOAD_ERR_OK) {
                    $error = "Foto gagal diupload.";
                } elseif ($_FILES['foto_profil']['size'] > 2 * 1024 * 1024) {
                    $error = "Ukuran foto maksimal 2 MB.";
                } else {

                    $tmp_file = $_FILES['foto_profil']['tmp_name'];

                    // CEK FORMAT FOTO
                    $mime = mime_content_type($tmp_file);

                    $format_diizinkan = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!array_key_exists($mime, $format_diizinkan)) {
                        $error = "Format foto harus JPG, PNG, atau WEBP.";
                    } else {

                        // BUAT NAMA FILE UNIK
                        $ekstensi = $format_diizinkan[$mime];

                        $nama_file = 'profil_' . $user_id . '_' .
                            bin2hex(random_bytes(8)) . '.' . $ekstensi;

                        // PASTIKAN FOLDER ADA
                        if (!is_dir($folder_foto)) {
                            mkdir($folder_foto, 0775, true);
                        }

                        // PINDAHKAN FOTO
                        if (move_uploaded_file(
                            $tmp_file,
                            $folder_foto . $nama_file
                        )) {
                            $foto_baru = $nama_file;
                        } else {
                            $error = "Foto gagal disimpan.";
                        }
                    }
                }
            }

            // UPDATE DATABASE
            if ($error == "") {

                $stmt_update = mysqli_prepare(
                    $conn,
                    "UPDATE users
                     SET nama = ?, email = ?, username = ?,
                         no_hp = ?, alamat = ?, foto_profil = ?
                     WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $stmt_update,
                    "ssssssi",
                    $nama,
                    $email,
                    $username,
                    $no_hp,
                    $alamat,
                    $foto_baru,
                    $user_id
                );

                if (mysqli_stmt_execute($stmt_update)) {

                    // UPDATE SESSION
                    $_SESSION['nama'] = $nama;
                    $_SESSION['email'] = $email;

                    // HAPUS FOTO LAMA JIKA ADA FOTO BARU
                    if (
                        $foto_baru != $foto_lama &&
                        $foto_lama != "" &&
                        file_exists($folder_foto . $foto_lama)
                    ) {
                        unlink($folder_foto . $foto_lama);
                    }

                    header("Location: profil.php?berhasil=1");
                    exit;

                } else {
                    $error = "Profil gagal diperbarui.";

                    // HAPUS FOTO BARU JIKA UPDATE GAGAL
                    if ($foto_baru != $foto_lama) {
                        if (file_exists($folder_foto . $foto_baru)) {
                            unlink($folder_foto . $foto_baru);
                        }
                    }
                }
            }
        }

        // TAMPILKAN INPUT KEMBALI JIKA ERROR
        $user['nama'] = $nama;
        $user['email'] = $email;
        $user['username'] = $username;
        $user['no_hp'] = $no_hp;
        $user['alamat'] = $alamat;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profil - ChocoLush</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
body {
    background: #fff8fa;
    font-family: Arial, sans-serif;
    color: #603535;
}

.edit-container {
    max-width: 750px;
    margin: 45px auto;
    padding: 20px;
}

.edit-card {
    background: white;
    border: 1px solid #f0d2dc;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(100,50,50,0.07);
    overflow: hidden;
}

.edit-header {
    background: linear-gradient(135deg, #ffe0e9, #ffcbd9);
    padding: 30px;
    text-align: center;
}

.edit-header h1 {
    color: #754343;
    margin-bottom: 10px;
}

.edit-header p {
    color: #936565;
}

.edit-content {
    padding: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #754343;
}

.form-group input,
.form-group textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 13px;
    border: 1px solid #e6cbd3;
    border-radius: 12px;
    font-size: 15px;
    font-family: Arial, sans-serif;
    outline: none;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #d77d96;
    box-shadow: 0 0 5px rgba(215,125,150,0.2);
}

.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.photo-section {
    text-align: center;
    margin-bottom: 25px;
}

.photo-preview {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #fbe5ec;
    display: block;
    margin: 0 auto 15px;
    background: #f9e4ec;
}

.photo-placeholder {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: #f9e4ec;
    border: 5px solid #fbe5ec;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 55px;
    margin: 0 auto 15px;
}

.photo-section p {
    color: #936565;
    font-size: 13px;
}

.success-message {
    background: #e8f8ec;
    color: #26783a;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.error-message {
    background: #ffe5e5;
    color: #a83232;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.btn-simpan {
    width: 100%;
    padding: 14px;
    border: none;
    background: #a65c70;
    color: white;
    border-radius: 12px;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
}

.btn-simpan:hover {
    background: #854456;
}

.btn-kembali {
    display: block;
    text-align: center;
    margin-top: 15px;
    padding: 13px;
    border: 1px solid #d8a1af;
    color: #a65c70;
    border-radius: 12px;
    text-decoration: none;
}

.btn-kembali:hover {
    background: #fff0f4;
}

@media(max-width:600px) {
    .edit-container {
        padding: 12px;
        margin: 20px auto;
    }

    .edit-header {
        padding: 22px;
    }

    .edit-content {
        padding: 20px;
    }
    /* CUSTOM UPLOAD FOTO */
.upload-foto-wrapper {
    margin-top: 12px;
}

.btn-pilih-foto {
    display: inline-block;
    padding: 10px 20px;
    background: #a65c70;
    color: white;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.btn-pilih-foto:hover {
    background: #854456;
    transform: translateY(-2px);
}

#foto_profil {
    display: none;
}

.nama-file {
    display: block;
    margin-top: 10px;
    font-size: 13px;
    color: #754343;
}

.photo-section p {
    margin-top: 8px;
    font-size: 12px;
    color: #a08080;
}
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🍫 ChocoLush</div>

    <div class="menu">
        <a href="user.php">Home</a>
        <a href="keranjang.php">Keranjang</a>
        <a href="pesanan.php">Pesanan</a>
        <a href="promo.php">Promo Saya</a>
        <a href="cs.php">Bantuan</a>
        <a href="profil.php">Profil</a>
        <a href="../logout.php">Logout</a>
    </div>
</nav>

<div class="edit-container">

    <div class="edit-card">

        <div class="edit-header">
            <h1>✏️ Edit Profil</h1>
            <p>Perbarui informasi akun ChocoLush kamu.</p>
        </div>

        <div class="edit-content">

            <?php if (isset($_GET['berhasil'])) { ?>
                <div class="success-message">
                    ✅ Profil berhasil diperbarui!
                </div>
            <?php } ?>

            <?php if ($error != "") { ?>
                <div class="error-message">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <input type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_edit_profil']); ?>">

                
                    <!-- FOTO PROFIL -->
                    <div class="photo-section">

                        <?php if (!empty($user['foto_profil'])) { ?>

                            <img
                                src="../assets/img/profil/<?php echo htmlspecialchars($user['foto_profil']); ?>"
                                class="photo-preview"
                                id="previewFoto"
                                alt="Foto Profil">

                        <?php } else { ?>

                            <div class="photo-placeholder" id="placeholderFoto">
                                👤
                            </div>

                            <img
                                src=""
                                class="photo-preview"
                                id="previewFoto"
                                style="display:none;"
                                alt="Preview Foto">

                        <?php } ?>

                        <div style="margin-top:15px;">

                            <label for="foto_profil"
                                style="
                                    display:inline-block;
                                    background:#a65c70;
                                    color:white;
                                    padding:11px 22px;
                                    border-radius:25px;
                                    cursor:pointer;
                                    font-weight:bold;
                                    font-size:14px;
                                    border:none;
                                ">
                                📷 Pilih Foto
                            </label>

                            <input
                                type="file"
                                name="foto_profil"
                                id="foto_profil"
                                accept="image/jpeg,image/png,image/webp"
                                style="display:none !important;">

                            <div
                                id="namaFile"
                                style="
                                    margin-top:10px;
                                    font-size:13px;
                                    color:#754343;
                                ">
                                Belum ada foto dipilih
                            </div>

                        </div>

                        <p>Format JPG, PNG, WEBP. Maksimal 2 MB.</p>

                    </div>


                <!-- NAMA -->
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input
                        type="text"
                        name="nama"
                        value="<?php echo htmlspecialchars($user['nama'] ?? ''); ?>"
                        maxlength="100"
                        required>
                </div>

                <!-- EMAIL -->
                <div class="form-group">
                    <label>Email *</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                        maxlength="100"
                        required>
                </div>

                <!-- USERNAME -->
                <div class="form-group">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>"
                        maxlength="50"
                        placeholder="Masukkan username">
                </div>

                <!-- NOMOR HP -->
                <div class="form-group">
                    <label>Nomor HP</label>
                    <input
                        type="tel"
                        name="no_hp"
                        value="<?php echo htmlspecialchars($user['no_hp'] ?? ''); ?>"
                        maxlength="20"
                        placeholder="Contoh: 081234567890">
                </div>

                <!-- ALAMAT -->
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea
                        name="alamat"
                        placeholder="Masukkan alamat lengkap"><?php echo htmlspecialchars($user['alamat'] ?? ''); ?></textarea>
                </div>

                <button
                    type="submit"
                    name="simpan_profil"
                    class="btn-simpan">
                    💾 Simpan Perubahan
                </button>

                <a href="profil.php" class="btn-kembali">
                    ← Kembali ke Profil
                </a>

            </form>

        </div>
    </div>
</div>

<footer class="footer">
    <h3>Kontak Kami</h3>
    <p>chocolush@gmail.com | 087772209130 | Tapos, Depok</p>
    <p>© 2026 ChocoLush</p>
</footer>

<script>
const inputFoto = document.getElementById('foto_profil');
const previewFoto = document.getElementById('previewFoto');
const placeholderFoto = document.getElementById('placeholderFoto');
const namaFile = document.getElementById('namaFile');

inputFoto.addEventListener('change', function() {

    if (this.files && this.files.length > 0) {

        const file = this.files[0];
        namaFile.textContent = "📁 " + file.name;

        const reader = new FileReader();

        reader.onload = function(e) {
            previewFoto.src = e.target.result;
            previewFoto.style.display = 'block';

            if (placeholderFoto) {
                placeholderFoto.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    }
});
</script>


</body>
</html>
