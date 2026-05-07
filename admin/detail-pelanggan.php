<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = 'Detail Pelanggan';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/auth.php';

requireAdminLogin();

$customerId = intval($_GET['id'] ?? 0);
if ($customerId <= 0) {
    $_SESSION['errors'] = ['ID pelanggan tidak valid'];
    header('Location: pelanggan.php');
    exit;
}

$customer = fetchOne("SELECT u.*, 
    COUNT(p.id) AS total_pesanan,
    COALESCE(SUM(CASE WHEN p.status_pesanan != 'dibatalkan' THEN p.total ELSE 0 END), 0) AS total_belanja
    FROM users u
    LEFT JOIN pesanan p ON p.user_id = u.id
    WHERE u.id = $customerId
    GROUP BY u.id
    LIMIT 1");

if (!$customer) {
    $_SESSION['errors'] = ['Data pelanggan tidak ditemukan'];
    header('Location: pelanggan.php');
    exit;
}

$recentOrders = fetchAll("SELECT id, nomor_pesanan, total, status_pesanan, status_pembayaran, tanggal_pesanan
    FROM pesanan
    WHERE user_id = $customerId
    ORDER BY tanggal_pesanan DESC
    LIMIT 10");

$wishlistCount = fetchOne("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = $customerId");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - IronCore Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'partials/sidebar.php'; ?>

    <div class="admin-main">
        <?php include 'partials/header.php'; ?>

        <main class="admin-content">
            <div class="content-card">
                <div class="card-header card-header-row">
                    <div>
                        <h2 class="card-title">Detail Pelanggan</h2>
                        <p style="margin: 6px 0 0; color: #64748b;"><?php echo htmlspecialchars($customer['nama_lengkap']); ?></p>
                    </div>
                    <a href="pelanggan.php" class="btn btn-outline">Kembali</a>
                </div>
                <div class="card-content">
                    <div class="stats-grid" style="margin-bottom: 20px;">
                        <div class="stat-card">
                            <div class="stat-header">
                                <h3 class="stat-title">Total Pesanan</h3>
                                <div class="stat-icon icon-primary">📋</div>
                            </div>
                            <p class="stat-value"><?php echo number_format(intval($customer['total_pesanan'] ?? 0)); ?></p>
                            <p class="stat-change">Semua transaksi pelanggan</p>
                        </div>

                        <div class="stat-card">
                            <div class="stat-header">
                                <h3 class="stat-title">Total Belanja</h3>
                                <div class="stat-icon icon-success">💰</div>
                            </div>
                            <p class="stat-value">Rp <?php echo number_format(floatval($customer['total_belanja'] ?? 0), 0, ',', '.'); ?></p>
                            <p class="stat-change">Belanja yang tidak dibatalkan</p>
                        </div>

                        <div class="stat-card">
                            <div class="stat-header">
                                <h3 class="stat-title">Wishlist</h3>
                                <div class="stat-icon icon-warning">❤</div>
                            </div>
                            <p class="stat-value"><?php echo number_format(intval($wishlistCount['total'] ?? 0)); ?></p>
                            <p class="stat-change">Produk favorit tersimpan</p>
                        </div>
                    </div>

                    <div class="profile-info" style="margin-bottom: 20px;">
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?php echo htmlspecialchars($customer['email'] ?: '-'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Nomor Telepon</div>
                            <div class="info-value"><?php echo htmlspecialchars($customer['nomor_telepon'] ?: '-'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Status Akun</div>
                            <div class="info-value"><span class="status-badge status-<?php echo htmlspecialchars($customer['status']); ?>"><?php echo htmlspecialchars(ucfirst($customer['status'])); ?></span></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Tanggal Daftar</div>
                            <div class="info-value"><?php echo !empty($customer['tanggal_daftar']) ? date('d/m/Y H:i', strtotime($customer['tanggal_daftar'])) : '-'; ?></div>
                        </div>
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <div class="info-label">Alamat</div>
                            <div class="info-value"><?php echo htmlspecialchars(implode(', ', array_filter([$customer['alamat'] ?? '', $customer['kota'] ?? '', $customer['provinsi'] ?? '', $customer['kode_pos'] ?? ''])) ?: '-'); ?></div>
                        </div>
                    </div>

                    <div class="content-card" style="box-shadow:none; border:1px solid #e5e7eb;">
                        <div class="card-header">
                            <h3 class="card-title">Riwayat Pesanan Terbaru</h3>
                        </div>
                        <div class="card-content">
                            <?php if (empty($recentOrders)): ?>
                                <div class="empty-state">
                                    <h3>Belum ada pesanan</h3>
                                    <p>Pelanggan ini belum pernah membuat transaksi.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>No. Pesanan</th>
                                                <th>Total</th>
                                                <th>Status Bayar</th>
                                                <th>Status Pesanan</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentOrders as $order): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($order['nomor_pesanan']); ?></td>
                                                    <td>Rp <?php echo number_format(floatval($order['total']), 0, ',', '.'); ?></td>
                                                    <td><span class="status-badge status-<?php echo htmlspecialchars($order['status_pembayaran']); ?>"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['status_pembayaran']))); ?></span></td>
                                                    <td><span class="status-badge status-<?php echo htmlspecialchars($order['status_pesanan']); ?>"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['status_pesanan']))); ?></span></td>
                                                    <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
                                                    <td><a href="detail-pesanan.php?id=<?php echo intval($order['id']); ?>" class="btn btn-sm btn-outline">Lihat Pesanan</a></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="admin-overlay" id="adminOverlay"></div>
</div>

<?php include 'partials/footer.php'; ?>
</body>
</html>