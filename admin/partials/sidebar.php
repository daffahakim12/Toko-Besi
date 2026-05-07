<?php
$currentPage = basename($_SERVER['PHP_SELF']);

function isAdminMenuActive(array $pages): string
{
    global $currentPage;
    return in_array($currentPage, $pages, true) ? 'active' : '';
}
?>
<div class="admin-sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <h2>IRONCORE</h2>
            <span class="logo-subtitle">Admin Panel</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo isAdminMenuActive(['dashboard.php']); ?>">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="produk.php" class="nav-link <?php echo isAdminMenuActive(['produk.php', 'tambah-produk.php', 'edit-produk.php']); ?>">
                    <span class="nav-icon">📦</span>
                    <span class="nav-text">Produk</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="kategori.php" class="nav-link <?php echo isAdminMenuActive(['kategori.php']); ?>">
                    <span class="nav-icon">🏷️</span>
                    <span class="nav-text">Kategori</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="pesanan.php" class="nav-link <?php echo isAdminMenuActive(['pesanan.php', 'detail-pesanan.php']); ?>">
                    <span class="nav-icon">📋</span>
                    <span class="nav-text">Pesanan</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="pelanggan.php" class="nav-link <?php echo isAdminMenuActive(['pelanggan.php', 'detail-pelanggan.php']); ?>">
                    <span class="nav-icon">👥</span>
                    <span class="nav-text">Pelanggan</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="laporan.php" class="nav-link <?php echo isAdminMenuActive(['laporan.php']); ?>">
                    <span class="nav-icon">📈</span>
                    <span class="nav-text">Laporan</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="profile.php" class="nav-link <?php echo isAdminMenuActive(['profile.php']); ?>">
                    <span class="nav-icon">👤</span>
                    <span class="nav-text">Profil Admin</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="pengaturan.php" class="nav-link <?php echo isAdminMenuActive(['pengaturan.php']); ?>">
                    <span class="nav-icon">⚙️</span>
                    <span class="nav-text">Pengaturan</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="../user/home.php" class="nav-link">
            <span class="nav-icon">🏠</span>
            <span class="nav-text">Kembali ke Toko</span>
        </a>
    </div>
</div>
