<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
requireLogin();

$pageTitle = 'Profil Saya';
$userId = intval($_SESSION['user_id']);
$user = fetchOne("SELECT * FROM users WHERE id = $userId");

if (!$user) {
    $_SESSION['errors'] = ['Data user tidak ditemukan'];
    header('Location: home.php');
    exit;
}

$orderStats = fetchOne("
    SELECT
        COUNT(*) AS total_pesanan,
        SUM(CASE WHEN status_pesanan = 'diterima' THEN 1 ELSE 0 END) AS pesanan_selesai,
        SUM(CASE WHEN status_pesanan IN ('menunggu_konfirmasi', 'diproses', 'dikirim') THEN 1 ELSE 0 END) AS pesanan_pending,
        COALESCE(SUM(CASE WHEN status_pesanan != 'dibatalkan' THEN total ELSE 0 END), 0) AS total_belanja
    FROM pesanan
    WHERE user_id = $userId
");

$memberSince = !empty($user['tanggal_daftar']) ? date('d M Y', strtotime($user['tanggal_daftar'])) : '-';
$profileName = $user['nama_lengkap'] ?: 'Pelanggan';
$profileInitial = strtoupper(substr(trim($profileName), 0, 1));
$lokasiSingkat = trim(($user['kota'] ?? '') . (!empty($user['provinsi']) ? ', ' . $user['provinsi'] : ''));

include 'partials/header.php';
include 'partials/navbar.php';
?>

<link rel="stylesheet" href="../assets/css/profile.css?v=20260330-3">

<div class="container profile-shell">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert-box alert-success">
            <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div class="alert-box alert-error">
            <?php echo htmlspecialchars(implode(' ', $_SESSION['errors'])); unset($_SESSION['errors']); ?>
        </div>
    <?php endif; ?>

    <section class="profile-hero-card">
        <div class="profile-hero-main">
            <div class="profile-avatar-large"><?php echo htmlspecialchars($profileInitial ?: 'U'); ?></div>
            <div class="profile-hero-copy">
                <span class="profile-chip">Akun Aktif</span>
                <h1><?php echo htmlspecialchars($profileName); ?></h1>
                <p><?php echo htmlspecialchars($user['email'] ?: 'Belum ada email'); ?></p>
                <div class="profile-mini-meta">
                    <span>📞 <?php echo htmlspecialchars($user['nomor_telepon'] ?: 'Lengkapi nomor telepon'); ?></span>
                    <span>📍 <?php echo htmlspecialchars($lokasiSingkat ?: 'Lengkapi alamat Anda'); ?></span>
                    <span>🗓 Member sejak <?php echo htmlspecialchars($memberSince); ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="profile-stat-grid">
        <div class="profile-stat-card">
            <span>Total Pesanan</span>
            <strong><?php echo intval($orderStats['total_pesanan'] ?? 0); ?></strong>
            <small>Semua order yang pernah dibuat</small>
        </div>
        <div class="profile-stat-card accent-green">
            <span>Pesanan Selesai</span>
            <strong><?php echo intval($orderStats['pesanan_selesai'] ?? 0); ?></strong>
            <small>Pesanan yang sudah diterima</small>
        </div>
        <div class="profile-stat-card accent-amber">
            <span>Pesanan Pending</span>
            <strong><?php echo intval($orderStats['pesanan_pending'] ?? 0); ?></strong>
            <small>Masih diproses atau dikirim</small>
        </div>
        <div class="profile-stat-card accent-blue">
            <span>Total Belanja</span>
            <strong>Rp<?php echo number_format(floatval($orderStats['total_belanja'] ?? 0), 0, ',', '.'); ?></strong>
            <small>Akumulasi transaksi berhasil</small>
        </div>
    </section>

    <div class="profile-layout">
        <div class="profile-card">
            <div class="profile-section">
                <h3>Informasi Personal</h3>
                <div class="profile-info">
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['nama_lengkap'] ?: '-'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['email'] ?: '-'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Nomor Telepon</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['nomor_telepon'] ?: '-'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Bergabung</div>
                        <div class="info-value"><?php echo !empty($user['tanggal_daftar']) ? date('d/m/Y H:i', strtotime($user['tanggal_daftar'])) : '-'; ?></div>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <h3>Alamat Pengiriman</h3>
                <div class="profile-info">
                    <div class="info-item info-item-wide">
                        <div class="info-label">Alamat Lengkap</div>
                        <div class="info-value">
                            <?php
                            $alamatParts = array_filter([
                                $user['alamat'] ?? '',
                                $user['kota'] ?? '',
                                $user['provinsi'] ?? '',
                                $user['kode_pos'] ?? ''
                            ]);
                            echo htmlspecialchars(!empty($alamatParts) ? implode(', ', $alamatParts) : '-');
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <aside class="profile-side-card">
            <h3>Pengaturan Akun</h3>
            <p>Kelola data profil dan keamanan akun Anda dari menu yang lebih rapi di samping ini.</p>
            <div class="quick-link-list">
                <a href="edit-profile.php">✏️ Edit Profil</a>
                <a href="ubah-password.php">🔐 Ubah Password</a>
            </div>
        </aside>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
