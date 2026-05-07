<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = $basePath ?? '../';
$currentPage = basename($_SERVER['PHP_SELF']);
$isLogin = isset($_SESSION['user_id']);
$isUserArea = strpos($_SERVER['PHP_SELF'], '/user/') !== false;
$userName = $_SESSION['user_nama'] ?? 'Akun Saya';
$userEmail = $_SESSION['user_email'] ?? '';
$userInitial = strtoupper(substr(trim($userName), 0, 1));

/* perbaikan path profile */
$profilePage = file_exists(__DIR__ . '/../profile.php') ? 'profile.php' : 'profil.php';

function navActive(array $pages, string $currentPage): string
{
    return in_array($currentPage, $pages, true) ? 'active' : '';
}
?>

<header class="topbar">
    <div class="container navbar">
        <a href="<?= $isUserArea ? 'home.php' : $basePath . 'index.php'; ?>" class="brand" aria-label="Ke halaman IRONCORE">
            <img src="<?= $basePath; ?>assets/images/IronCore2.png" alt="IRONCORE Logo" class="brand-logo">
            <div class="brand-text">
                <h1>IRONCORE</h1>
                <span>Toko Besi • Kuat &amp; Terpercaya</span>
            </div>
        </a>

        <button
            class="nav-toggle"
            id="navToggle"
            type="button"
            aria-label="Buka navigasi"
            aria-expanded="false"
            aria-controls="navMenu"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-links" id="navMenu">
            <div class="nav-main">
                <?php if ($isUserArea): ?>
                    <a href="home.php" class="<?= navActive(['home.php'], $currentPage); ?>">Home</a>
                    <a href="katalog.php" class="<?= navActive(['katalog.php', 'detail.php'], $currentPage); ?>">Katalog</a>
                    <a href="tentangkami.php" class="<?= navActive(['tentangkami.php'], $currentPage); ?>">Tentang</a>
                    <a href="kontakkami.php" class="<?= navActive(['kontakkami.php'], $currentPage); ?>">Kontak</a>
                <?php else: ?>
                    <a href="<?= $basePath; ?>index.php" class="<?= navActive(['index.php'], $currentPage); ?>">Beranda</a>
                    <a href="<?= $basePath; ?>user/home.php" class="<?= navActive(['home.php', 'katalog.php', 'detail.php'], $currentPage); ?>">Masuk Website</a>
                    <a href="<?= $basePath; ?>user/tentangkami.php" class="<?= navActive(['tentangkami.php'], $currentPage); ?>">Tentang</a>
                    <a href="<?= $basePath; ?>user/kontakkami.php" class="<?= navActive(['kontakkami.php'], $currentPage); ?>">Kontak</a>
                <?php endif; ?>
            </div>

            <div class="nav-user">
                <?php if ($isUserArea): ?>
                    <a href="cart.php" class="cart-link <?= navActive(['cart.php', 'checkout.php'], $currentPage); ?>">
                        <span>Keranjang</span>
                        <span class="cart-badge" id="cartBadge" style="display: none;">0</span>
                    </a>
                    <?php if ($isLogin): ?>
                        <div class="user-dropdown">
                            <button class="user-btn" type="button">
                                <span class="user-avatar"><?php echo htmlspecialchars($userInitial ?: 'U'); ?></span>
                                <span class="user-meta">
                                    <small>Akun Saya</small>
                                    <strong><?php echo htmlspecialchars($userName); ?></strong>
                                </span>
                                <span class="user-arrow">▼</span>
                            </button>
                            <div class="dropdown-menu">
                                <div class="dropdown-user-summary">
                                    <strong><?php echo htmlspecialchars($userName); ?></strong>
                                    <small><?php echo htmlspecialchars($userEmail ?: 'Pelanggan IRONCORE'); ?></small>
                                </div>
                                <a href="profile.php">👤 Profil Saya</a>
                                <a href="wishlist.php">❤ Wishlist</a>
                                <a href="riwayat.php">📦 Riwayat Pesanan</a>
                                <a href="ubah-password.php">🔐 Ubah Password</a>
                                <a href="logout.php" class="logout-link">↩ Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="login-btn <?= navActive(['login.php', 'register.php'], $currentPage); ?>">Login</a>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if ($isLogin): ?>
                        <a href="<?= $basePath; ?>user/home.php" class="login-btn">Masuk Website</a>
                    <?php else: ?>
                        <a href="<?= $basePath; ?>user/login.php" class="login-btn">Login</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<script>
// Update cart badge on page load
function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('ironcore_cart') || '[]');
    const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    const badge = document.getElementById('cartBadge');

    if (badge) {
        if (totalItems > 0) {
            badge.textContent = totalItems;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }
}

// Initialize cart badge
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge();
});
</script>