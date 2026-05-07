<?php
session_start();
include '../../config/database.php';
include '../../functions/auth.php';

// Require admin login
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);

    if ($product_id <= 0) {
        $_SESSION['errors'] = ['ID produk tidak valid'];
        header('Location: ../produk.php');
        exit;
    }

    // Check if product exists
    $product = fetchOne("SELECT id, nama_produk FROM produk WHERE id = $product_id");
    if (!$product) {
        $_SESSION['errors'] = ['Produk tidak ditemukan'];
        header('Location: ../produk.php');
        exit;
    }

    // Check if product is in any orders
    $in_orders = fetchOne("SELECT COUNT(*) as count FROM detail_pesanan WHERE produk_id = $product_id")['count'] ?? 0;
    if ($in_orders > 0) {
        $_SESSION['errors'] = ['Produk tidak dapat dihapus karena sudah ada dalam pesanan'];
        header('Location: ../produk.php');
        exit;
    }

    // Delete product
    if (executeQuery("DELETE FROM produk WHERE id = $product_id")) {
        $_SESSION['success'] = 'Produk "' . $product['nama_produk'] . '" berhasil dihapus';
    } else {
        $_SESSION['errors'] = ['Gagal menghapus produk: ' . $conn->error];
    }

    header('Location: ../produk.php');
} else {
    header('Location: ../produk.php');
}
?>