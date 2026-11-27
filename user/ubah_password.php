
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
$berhasil = "";

// PROSES UBAH PASSWORD
if (isset($_POST['ubah_password'])) {

    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($password_lama == "" || $password_baru == "" || $konfirmasi == "") {
        $error = "Semua kolom password wajib diisi.";
    } elseif (strlen($password_baru) < 8) {
        $error = "Password baru minimal 8 karakter.";
    } elseif ($password_baru != $konfirmasi) {
        $error = "Konfirmasi password tidak sama.";
    } elseif ($password_lama == $password_baru) {
        $error = "Password baru tidak boleh sama dengan password lama.";
    } else {

        // AMBIL PASSWORD DARI DATABASE
        $stmt = mysqli_prepare(
            $conn,
            "SELECT password FROM users WHERE id = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        // CEK PASSWORD LAMA
        if (!$data || md5($password_lama) != $data['password']) {

            $error = "Password lama yang kamu masukkan salah.";

        } else {

            // SESUAI SISTEM LOGIN LAMA (MD5)
            $password_hash = md5($password_baru);

            // UPDATE PASSWORD
            $stmt_update = mysqli_prepare(
                $conn,
                "UPDATE users SET password = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt_update,
                "si",
                $password_hash,
                $user_id
            );

            if (mysqli_stmt_execute($stmt_update)) {

                header("Location: ubah_password.php?berhasil=1");
                exit;

            } else {
                $error = "Password gagal diperbarui.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ubah Password - ChocoLush</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>

body {
    background: #fff8fa;
    font-family: Arial, sans-serif;
    color: #603535;
}

.password-container {
    max-width: 650px;
    margin: 45px auto;
    padding: 20px;
}

.password-card {
    background: white;
    border: 1px solid #f0d2dc;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(100,50,50,0.07);
    overflow: hidden;
}

.password-header {
    background: linear-gradient(135deg, #ffe0e9, #ffcbd9);
    padding: 30px;
    text-align: center;
}

.password-header h1 {
    color: #754343;
    margin-bottom: 10px;
}

.password-header p {
    color: #936565;
    margin: 0;
}

.password-content {
    padding: 30px;
}

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #754343;
}

.password-wrapper {
    position: relative;
}

.password-wrapper input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 45px 13px 13px;
    border: 1px solid #e6cbd3;
    border-radius: 12px;
    font-size: 15px;
    outline: none;
}

.password-wrapper input:focus {
    border-color: #d77d96;
    box-shadow: 0 0 5px rgba(215,125,150,0.2);
}

.btn-eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 18px;
}

.password-info {
    background: #fff3f6;
    border: 1px solid #f2d5df;
    border-radius: 12px;
    padding: 14px;
    font-size: 13px;
    color: #936565;
    margin-bottom: 22px;
    line-height: 1.6;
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
    transition: 0.3s;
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
    .password-container {
        padding: 12px;
        margin: 20px auto;
    }

    .password-header {
        padding: 22px;
    }

    .password-content {
        padding: 20px;
    }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <div class="logo">
        🍫 ChocoLush
    </div>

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


<div class="password-container">

    <div class="password-card">

        <!-- HEADER -->
        <div class="password-header">

            <h1>🔒 Ubah Password</h1>

            <p>Jaga keamanan akun ChocoLush kamu.</p>

        </div>


        <div class="password-content">

            <!-- NOTIFIKASI BERHASIL -->
            <?php if (isset($_GET['berhasil'])) { ?>

                <div class="success-message">
                    ✅ Password berhasil diperbarui!
                </div>

            <?php } ?>


            <!-- NOTIFIKASI ERROR -->
            <?php if ($error != "") { ?>

                <div class="error-message">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>

            <?php } ?>


            <div class="password-info">
                🔐 Password baru harus terdiri dari minimal 8 karakter.
                Jangan gunakan password yang mudah ditebak.
            </div>


            <form method="POST">

                <!-- PASSWORD LAMA -->
                <div class="form-group">

                    <label>Password Lama</label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password_lama"
                            id="password_lama"
                            placeholder="Masukkan password lama"
                            required>

                        <button
                            type="button"
                            class="btn-eye"
                            onclick="togglePassword('password_lama', this)">
                            👁️
                        </button>

                    </div>

                </div>


                <!-- PASSWORD BARU -->
                <div class="form-group">

                    <label>Password Baru</label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password_baru"
                            id="password_baru"
                            placeholder="Masukkan password baru"
                            minlength="8"
                            required>

                        <button
                            type="button"
                            class="btn-eye"
                            onclick="togglePassword('password_baru', this)">
                            👁️
                        </button>

                    </div>

                </div>


                <!-- KONFIRMASI PASSWORD -->
                <div class="form-group">

                    <label>Konfirmasi Password Baru</label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="konfirmasi_password"
                            id="konfirmasi_password"
                            placeholder="Ulangi password baru"
                            minlength="8"
                            required>

                        <button
                            type="button"
                            class="btn-eye"
                            onclick="togglePassword('konfirmasi_password', this)">
                            👁️
                        </button>

                    </div>

                </div>


                <button
                    type="submit"
                    name="ubah_password"
                    class="btn-simpan">
                    🔒 Simpan Password Baru
                </button>


                <a href="profil.php" class="btn-kembali">
                    ← Kembali ke Profil
                </a>

            </form>

        </div>

    </div>

</div>


<footer class="footer">

    <h3>🍫 ChocoLush</h3>

    <p>chocolush@gmail.com | 087772209130 | Tapos, Depok</p>

    <p>© 2026 ChocoLush</p>

</footer>


<script>

function togglePassword(id, button) {

    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        button.textContent = "🙈";
    } else {
        input.type = "password";
        button.textContent = "👁️";
    }

}

</script>

</body>
</html>
