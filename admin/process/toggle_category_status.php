<?php
session_start();
include '../../config/database.php';
include '../../functions/auth.php';

// Require admin login
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = intval($_POST['category_id'] ?? 0);
    $new_status = sanitize($_POST['new_status'] ?? '');

    if ($category_id <= 0 || !in_array($new_status, ['aktif', 'nonaktif'])) {
        $_SESSION['errors'] = ['Data tidak valid'];
        header('Location: ../kategori.php');
        exit;
    }

    // Check if category exists
    $category = fetchOne("SELECT id, nama_kategori FROM kategoris WHERE id = $category_id");
    if (!$category) {
        $_SESSION['errors'] = ['Kategori tidak ditemukan'];
        header('Location: ../kategori.php');
        exit;
    }

    // Update status
    if (executeQuery("UPDATE kategoris SET status = '$new_status' WHERE id = $category_id")) {
        $_SESSION['success'] = 'Status kategori "' . $category['nama_kategori'] . '" berhasil diubah menjadi ' . $new_status;
    } else {
        $_SESSION['errors'] = ['Gagal mengubah status kategori: ' . $conn->error];
    }

    header('Location: ../kategori.php');
} else {
    header('Location: ../kategori.php');
}
?>