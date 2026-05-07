<?php
session_start();
include '../config/database.php';
include '../functions/auth.php';

requireLogin();

$action = $_GET['action'] ?? '';
$user_id = intval($_SESSION['user_id']);
$defaultRedirect = '../user/cart.php';
$redirectBack = $_SERVER['HTTP_REFERER'] ?? $defaultRedirect;

function isAjaxRequest(): bool
{
    $requestedWith = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
    $accept = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');

    return $requestedWith === 'xmlhttprequest' || strpos($accept, 'application/json') !== false;
}

function getCartCount(int $user_id): int
{
    $row = fetchOne("SELECT COALESCE(SUM(jumlah), 0) AS total FROM cart_items WHERE user_id = $user_id");
    return intval($row['total'] ?? 0);
}

function respondCart(bool $success, string $message, string $redirect, int $user_id, int $statusCode = 200): void
{
    if (isAjaxRequest()) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'cart_count' => getCartCount($user_id),
            'redirect' => $success ? null : $redirect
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

function getCartItemByProduct(int $user_id, int $produk_id): ?array
{
    return fetchOne("SELECT id, jumlah FROM cart_items WHERE user_id = $user_id AND produk_id = $produk_id");
}

if ($action === 'add' || $action === 'set') {
    $produk_id = intval($_POST['produk_id'] ?? $_GET['produk_id'] ?? 0);
    $jumlah = intval($_POST['jumlah'] ?? $_GET['jumlah'] ?? 1);

    if ($produk_id <= 0 || $jumlah <= 0) {
        respondCart(false, 'Data tidak valid', $redirectBack, $user_id, 422);
    }

    $produk = fetchOne("SELECT id, stok FROM produk WHERE id = $produk_id");
    if (!$produk) {
        respondCart(false, 'Produk tidak ditemukan', $redirectBack, $user_id, 404);
    }

    if ($jumlah > intval($produk['stok'])) {
        respondCart(false, 'Stok tidak cukup', $redirectBack, $user_id, 422);
    }

    $existing = getCartItemByProduct($user_id, $produk_id);

    if ($existing) {
        $new_qty = $action === 'set'
            ? $jumlah
            : intval($existing['jumlah']) + $jumlah;

        if ($new_qty > intval($produk['stok'])) {
            respondCart(false, 'Total stok tidak cukup', $redirectBack, $user_id, 422);
        }

        executeQuery("UPDATE cart_items SET jumlah = $new_qty WHERE id = " . intval($existing['id']));
    } else {
        executeQuery("INSERT INTO cart_items (user_id, produk_id, jumlah) VALUES ($user_id, $produk_id, $jumlah)");
    }

    respondCart(true, 'Produk ditambahkan ke keranjang', $redirectBack, $user_id);

} elseif ($action === 'remove') {
    $cart_id = intval($_GET['cart_id'] ?? $_POST['cart_id'] ?? 0);
    $produk_id = intval($_GET['produk_id'] ?? $_POST['produk_id'] ?? 0);

    if ($cart_id > 0) {
        executeQuery("DELETE FROM cart_items WHERE id = $cart_id AND user_id = $user_id");
        respondCart(true, 'Produk dihapus dari keranjang', $defaultRedirect, $user_id);
    }

    if ($produk_id > 0) {
        executeQuery("DELETE FROM cart_items WHERE user_id = $user_id AND produk_id = $produk_id");
        respondCart(true, 'Produk dihapus dari keranjang', $defaultRedirect, $user_id);
    }

    respondCart(false, 'Item keranjang tidak ditemukan', $defaultRedirect, $user_id, 404);

} elseif ($action === 'update') {
    $cart_id = intval($_POST['cart_id'] ?? 0);
    $produk_id = intval($_POST['produk_id'] ?? 0);
    $jumlah = intval($_POST['jumlah'] ?? 1);

    if (($cart_id <= 0 && $produk_id <= 0) || $jumlah <= 0) {
        respondCart(false, 'Data tidak valid', $defaultRedirect, $user_id, 422);
    }

    $cart = $cart_id > 0
        ? fetchOne("SELECT id, produk_id FROM cart_items WHERE id = $cart_id AND user_id = $user_id")
        : fetchOne("SELECT id, produk_id FROM cart_items WHERE user_id = $user_id AND produk_id = $produk_id");

    if (!$cart) {
        respondCart(false, 'Item keranjang tidak ditemukan', $defaultRedirect, $user_id, 404);
    }

    $produk = fetchOne("SELECT stok FROM produk WHERE id = " . intval($cart['produk_id']));
    if (!$produk) {
        respondCart(false, 'Produk tidak ditemukan', $defaultRedirect, $user_id, 404);
    }

    if ($jumlah > intval($produk['stok'])) {
        respondCart(false, 'Stok tidak cukup', $defaultRedirect, $user_id, 422);
    }

    executeQuery("UPDATE cart_items SET jumlah = $jumlah WHERE id = " . intval($cart['id']));
    respondCart(true, 'Quantity berhasil diupdate', $defaultRedirect, $user_id);

} else {
    header('Location: ' . $defaultRedirect);
    exit;
}
?>
