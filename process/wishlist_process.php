<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/auth.php';

$defaultRedirect = '../user/katalog.php';
$redirectBack = $_SERVER['HTTP_REFERER'] ?? $defaultRedirect;

function isAjaxRequest(): bool
{
    $requestedWith = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
    $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');

    return $requestedWith === 'xmlhttprequest' || strpos($accept, 'application/json') !== false;
}

function getWishlistCount(int $userId): int
{
    if ($userId <= 0) {
        return 0;
    }

    $row = fetchOne("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = $userId");
    return intval($row['total'] ?? 0);
}

function respondWishlist(bool $success, string $message, string $redirect, int $userId = 0, ?bool $wishlisted = null, int $statusCode = 200): void
{
    if (isAjaxRequest()) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'wishlisted' => $wishlisted,
            'wishlist_count' => getWishlistCount($userId),
            'redirect' => $success ? null : $redirect,
        ]);
        exit;
    }

    if ($success) {
        $_SESSION['success'] = $message;
        unset($_SESSION['errors']);
    } else {
        $_SESSION['errors'] = [$message];
        unset($_SESSION['success']);
    }

    header('Location: ' . $redirect);
    exit;
}

if (!isLoggedIn()) {
    respondWishlist(false, 'Silakan login terlebih dahulu untuk menggunakan wishlist', '../user/login.php', 0, false, 401);
}

$userId = intval($_SESSION['user_id']);
$action = strtolower(trim($_GET['action'] ?? $_POST['action'] ?? 'toggle'));
$produkId = intval($_POST['produk_id'] ?? $_GET['produk_id'] ?? 0);

if ($produkId <= 0) {
    respondWishlist(false, 'Produk tidak valid', $redirectBack, $userId, false, 422);
}

$produk = fetchOne("SELECT id, nama_produk FROM produk WHERE id = $produkId LIMIT 1");
if (!$produk) {
    respondWishlist(false, 'Produk tidak ditemukan', $redirectBack, $userId, false, 404);
}

$existing = fetchOne("SELECT id FROM wishlist WHERE user_id = $userId AND produk_id = $produkId LIMIT 1");
$wishlisted = false;
$message = 'Wishlist diperbarui';

if ($action === 'add') {
    if (!$existing) {
        executeQuery("INSERT INTO wishlist (user_id, produk_id) VALUES ($userId, $produkId)");
        $message = 'Produk ditambahkan ke wishlist';
    } else {
        $message = 'Produk sudah ada di wishlist';
    }
    $wishlisted = true;
} elseif ($action === 'remove') {
    if ($existing) {
        executeQuery("DELETE FROM wishlist WHERE id = " . intval($existing['id']));
        $message = 'Produk dihapus dari wishlist';
    } else {
        $message = 'Produk sudah tidak ada di wishlist';
    }
    $wishlisted = false;
} else {
    if ($existing) {
        executeQuery("DELETE FROM wishlist WHERE id = " . intval($existing['id']));
        $message = 'Produk dihapus dari wishlist';
        $wishlisted = false;
    } else {
        executeQuery("INSERT INTO wishlist (user_id, produk_id) VALUES ($userId, $produkId)");
        $message = 'Produk ditambahkan ke wishlist';
        $wishlisted = true;
    }
}

respondWishlist(true, $message, $redirectBack, $userId, $wishlisted);
