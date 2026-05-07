<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../functions/auth.php';

requireAdminLogin();

function redirectToOrders(): void
{
    header('Location: ../pesanan.php');
    exit;
}

function normalizeStatusInput(string $value): string
{
    $normalized = strtolower(trim($value));
    $aliases = [
        'belum bayar' => 'belum_bayar',
        'menunggu konfirmasi' => 'menunggu_konfirmasi',
        'proses' => 'diproses',
        'selesai' => 'diterima',
        'cancel' => 'dibatalkan',
        'batal' => 'dibatalkan',
    ];

    if (isset($aliases[$normalized])) {
        return $aliases[$normalized];
    }

    return str_replace(' ', '_', $normalized);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToOrders();
}

$order_id = intval($_POST['order_id'] ?? 0);
$new_status = normalizeStatusInput($_POST['new_status'] ?? '');
$status_type = normalizeStatusInput($_POST['status_type'] ?? '');

$order_statuses = ['menunggu_konfirmasi', 'diproses', 'dikirim', 'diterima', 'dibatalkan'];
$payment_statuses = ['belum_bayar', 'pending', 'lunas'];

if ($status_type === '') {
    if (in_array($new_status, $payment_statuses, true)) {
        $status_type = 'status_pembayaran';
    } elseif (in_array($new_status, $order_statuses, true)) {
        $status_type = 'status_pesanan';
    }
}

if ($order_id <= 0 || $new_status === '') {
    $_SESSION['errors'] = ['Data update pesanan tidak valid'];
    redirectToOrders();
}

$order = fetchOne("SELECT id, nomor_pesanan, status_pesanan, status_pembayaran FROM pesanan WHERE id = $order_id");
if (!$order) {
    $_SESSION['errors'] = ['Pesanan tidak ditemukan'];
    redirectToOrders();
}

$update_fields = [];
$messageLabel = '';

if ($status_type === 'status_pembayaran') {
    if (!in_array($new_status, $payment_statuses, true)) {
        $_SESSION['errors'] = ['Status pembayaran tidak dikenali. Gunakan: belum_bayar, pending, atau lunas'];
        redirectToOrders();
    }

    $update_fields[] = "status_pembayaran = '$new_status'";
    if ($new_status === 'lunas') {
        $update_fields[] = "tanggal_transfer = COALESCE(tanggal_transfer, NOW())";
    }
    $messageLabel = 'Status pembayaran';
} elseif ($status_type === 'status_pesanan') {
    if (!in_array($new_status, $order_statuses, true)) {
        $_SESSION['errors'] = ['Status pesanan tidak dikenali. Gunakan: menunggu_konfirmasi, diproses, dikirim, diterima, atau dibatalkan'];
        redirectToOrders();
    }

    $update_fields[] = "status_pesanan = '$new_status'";
    if ($new_status === 'dikirim') {
        $update_fields[] = "tanggal_dikirim = NOW()";
    }
    if ($new_status === 'diterima') {
        $update_fields[] = "tanggal_diterima = NOW()";
    }
    $messageLabel = 'Status pesanan';
} else {
    $_SESSION['errors'] = ['Jenis status tidak valid'];
    redirectToOrders();
}

$update_query = "UPDATE pesanan SET " . implode(', ', $update_fields) . " WHERE id = $order_id";

if (executeQuery($update_query)) {
    $_SESSION['success'] = $messageLabel . ' untuk pesanan "' . $order['nomor_pesanan'] . '" berhasil diubah menjadi ' . str_replace('_', ' ', $new_status);
} else {
    $_SESSION['errors'] = ['Gagal mengubah status pesanan: ' . $conn->error];
}

redirectToOrders();
?>