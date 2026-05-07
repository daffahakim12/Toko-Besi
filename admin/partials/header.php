<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Admin Panel';
}

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="admin-header">
    <div class="header-left">
        <h1 class="page-title"><?php echo $pageTitle; ?></h1>
    </div>

    <div class="header-right">
        <div class="header-notifications">
            <button class="notification-btn" type="button" aria-label="Notifikasi">
                <span class="notification-icon">🔔</span>
                <span class="notification-badge">0</span>
            </button>
        </div>

        <div class="profile-dropdown">
            <button class="profile-btn" id="profileDropdown" type="button" aria-expanded="false">
                <div class="profile-avatar">👤</div>
                <span class="profile-name"><?php echo htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?></span>
                <span class="dropdown-arrow">▼</span>
            </button>

            <div class="dropdown-menu" id="profileMenu">
                <a href="profile.php" class="dropdown-item">Profil</a>
                <a href="pengaturan.php" class="dropdown-item">Pengaturan</a>
                <div class="dropdown-divider"></div>
                <a href="../process/admin_logout_process.php" class="dropdown-item">Logout</a>
            </div>
        </div>
    </div>
</div>