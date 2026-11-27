<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = (int) $_SESSION['id'];
$product_id = (int) ($_POST['product_id'] ?? 0);

if ($product_id > 0) {

    // CEK PRODUK
    $cek = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $cek->bind_param("i", $product_id);
    $cek->execute();

    if ($cek->get_result()->num_rows > 0) {

        // SIMPAN WISHLIST (TIDAK DUPLIKAT)
        $simpan = $conn->prepare("
            INSERT IGNORE INTO wishlist (user_id, product_id)
            VALUES (?, ?)
        ");

        $simpan->bind_param("ii", $user_id, $product_id);
        $simpan->execute();
    }
}

header("Location: user.php#produk");
exit;
?>