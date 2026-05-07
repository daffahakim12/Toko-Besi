<?php
require_once '../config/database.php';
require_once '../functions/auth.php';

requireLogin();

function redirectAfterReview(string $target, array $errors = [], ?string $success = null): void
{
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
    }

    if ($success !== null) {
        $_SESSION['success'] = $success;
    }

    header('Location: ' . $target);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/riwayat.php');
    exit;
}

$userId = intval($_SESSION['user_id']);
$productId = intval($_POST['produk_id'] ?? 0);
$orderId = intval($_POST['pesanan_id'] ?? 0);
$rating = intval($_POST['rating'] ?? 0);
$titleRaw = trim($_POST['judul_review'] ?? '');
$contentRaw = trim($_POST['isi_review'] ?? '');
$redirectTo = trim($_POST['redirect_to'] ?? '');

if ($productId > 0 && $redirectTo === '') {
    $redirectTo = '../user/detail.php?id=' . $productId . '#ulasan-pelanggan';
}

if ($redirectTo === '' || strpos($redirectTo, '../user/') !== 0) {
    $redirectTo = '../user/riwayat.php';
}

$errors = [];

if ($productId <= 0) {
    $errors[] = 'Produk untuk direview tidak valid.';
}

if ($orderId <= 0) {
    $errors[] = 'Data pesanan untuk review tidak valid.';
}

if ($rating < 1 || $rating > 5) {
    $errors[] = 'Pilih rating antara 1 sampai 5 bintang.';
}

if ($contentRaw === '') {
    $errors[] = 'Isi ulasan wajib diisi.';
} elseif (strlen($contentRaw) < 10) {
    $errors[] = 'Isi ulasan minimal 10 karakter agar lebih bermanfaat.';
}

if (strlen($titleRaw) > 200) {
    $errors[] = 'Judul ulasan maksimal 200 karakter.';
}

if (!empty($errors)) {
    redirectAfterReview($redirectTo, $errors);
}

$orderItem = fetchOne("SELECT p.id AS pesanan_id, p.nomor_pesanan, dp.produk_id, dp.nama_produk
                       FROM pesanan p
                       INNER JOIN detail_pesanan dp ON dp.pesanan_id = p.id
                       WHERE p.id = $orderId
                         AND p.user_id = $userId
                         AND p.status_pesanan = 'diterima'
                         AND dp.produk_id = $productId
                       LIMIT 1");

if (!$orderItem) {
    redirectAfterReview($redirectTo, ['Anda hanya bisa memberi ulasan untuk produk dari pesanan yang sudah diterima.']);
}

$title = sanitize($titleRaw);
$content = sanitize($contentRaw);
$titleSql = $title !== '' ? "'$title'" : 'NULL';
$productName = $orderItem['nama_produk'] ?? 'produk ini';
$existingReview = fetchOne("SELECT id FROM reviews WHERE user_id = $userId AND produk_id = $productId ORDER BY id DESC LIMIT 1");

if ($existingReview) {
    $reviewId = intval($existingReview['id']);
    $updateSql = "UPDATE reviews
                  SET rating = $rating,
                      judul_review = $titleSql,
                      isi_review = '$content',
                      status = 'disetujui',
                      tanggal_update = NOW()
                  WHERE id = $reviewId";

    if (!$conn->query($updateSql)) {
        redirectAfterReview($redirectTo, ['Gagal memperbarui ulasan: ' . $conn->error]);
    }

    redirectAfterReview($redirectTo, [], 'Ulasan untuk ' . $productName . ' berhasil diperbarui.');
}

$insertSql = "INSERT INTO reviews (produk_id, user_id, rating, judul_review, isi_review, status)
              VALUES ($productId, $userId, $rating, $titleSql, '$content', 'disetujui')";

if (!$conn->query($insertSql)) {
    redirectAfterReview($redirectTo, ['Gagal menyimpan ulasan: ' . $conn->error]);
}

redirectAfterReview($redirectTo, [], 'Terima kasih, ulasan untuk ' . $productName . ' berhasil dikirim.');
?>