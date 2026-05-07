<?php
session_start();
include '../../config/database.php';
include '../../functions/auth.php';

// Require admin login
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = intval($_POST['customer_id'] ?? 0);
    $new_status = sanitize($_POST['new_status'] ?? '');

    if ($customer_id <= 0 || !in_array($new_status, ['aktif', 'nonaktif'])) {
        $_SESSION['errors'] = ['Data tidak valid'];
        header('Location: ../pelanggan.php');
        exit;
    }

    // Check if customer exists
    $customer = fetchOne("SELECT id, nama_lengkap FROM users WHERE id = $customer_id");
    if (!$customer) {
        $_SESSION['errors'] = ['Pelanggan tidak ditemukan'];
        header('Location: ../pelanggan.php');
        exit;
    }

    // Update status
    if (executeQuery("UPDATE users SET status = '$new_status' WHERE id = $customer_id")) {
        $_SESSION['success'] = 'Status pelanggan "' . $customer['nama_lengkap'] . '" berhasil diubah menjadi ' . $new_status;
    } else {
        $_SESSION['errors'] = ['Gagal mengubah status pelanggan: ' . $conn->error];
    }

    header('Location: ../pelanggan.php');
} else {
    header('Location: ../pelanggan.php');
}
?>