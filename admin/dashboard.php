<?php
session_start();
$pageTitle = 'Dashboard';
include '../config/database.php';
include '../functions/auth.php';

// Require admin login
requireAdminLogin();

// Get statistics
$total_produk = fetchOne("SELECT COUNT(*) as total FROM produk")['total'] ?? 0;
$total_pesanan = fetchOne("SELECT COUNT(*) as total FROM pesanan")['total'] ?? 0;
$total_pelanggan = fetchOne("SELECT COUNT(*) as total FROM users")['total'] ?? 0;
$stok_menipis = fetchOne("SELECT COUNT(*) as total FROM produk WHERE stok <= 10")['total'] ?? 0;
$total_lunas = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status_pembayaran = 'lunas'")['total'] ?? 0;

// Get total revenue
$total_revenue = fetchOne("SELECT SUM(total) as total FROM pesanan WHERE status_pembayaran = 'lunas'")['total'] ?? 0;

// Get pending orders
$pending_orders = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status_pesanan IN ('menunggu', 'diproses')")['total'] ?? 0;

// Get recent orders
$recent_orders = fetchAll("
    SELECT p.nomor_pesanan, p.total, p.status_pesanan, p.status_pembayaran, p.tanggal_pesanan, u.nama_lengkap
    FROM pesanan p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.tanggal_pesanan DESC
    LIMIT 5
");

// Get low stock products
$low_stock = fetchAll("
    SELECT id, nama_produk, stok, harga
    FROM produk
    WHERE stok <= 10
    ORDER BY stok ASC
    LIMIT 5
");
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
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <h3 class="stat-title">Total Pesanan</h3>
                            <div class="stat-icon icon-success">📋</div>
                        </div>
                        <p class="stat-value"><?php echo number_format($total_pesanan); ?></p>
                        <p class="stat-change">Semua pesanan</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <h3 class="stat-title">Total Pendapatan</h3>
                            <div class="stat-icon icon-primary">💰</div>
                        </div>
                        <p class="stat-value">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></p>
                        <p class="stat-change">Pembayaran lunas</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <h3 class="stat-title">Pesanan Menunggu</h3>
                            <div class="stat-icon icon-warning">⏳</div>
                        </div>
                        <p class="stat-value"><?php echo number_format($pending_orders); ?></p>
                        <p class="stat-change">Perlu tindakan</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <h3 class="stat-title">Total Produk</h3>
                            <div class="stat-icon icon-purple">📦</div>
                        </div>
                        <p class="stat-value"><?php echo number_format($total_produk); ?></p>
                        <p class="stat-change">Produk aktif</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <h3 class="stat-title">Stok Menipis</h3>
                            <div class="stat-icon icon-danger">⚠️</div>
                        </div>
                        <p class="stat-value"><?php echo number_format($stok_menipis); ?></p>
                        <p class="stat-change">Stok ≤ 10 unit</p>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <h3 class="stat-title">Total Pelanggan</h3>
                            <div class="stat-icon icon-primary">👥</div>
                        </div>
                        <p class="stat-value"><?php echo number_format($total_pelanggan); ?></p>
                        <p class="stat-change">Pelanggan terdaftar</p>
                    </div>
                </div>

                <div class="dashboard-grid">
                    <section class="content-card">
                        <div class="card-header card-header-row">
                            <h2 class="card-title">📥 Pesanan Terbaru</h2>
                            <a href="pesanan.php" class="btn btn-primary">Lihat Semua</a>
                        </div>

                        <div class="card-content">
                            <?php if (empty($recent_orders)): ?>
                                <div class="empty-state">
                                    <h3>Belum ada data pesanan</h3>
                                    <p>Belum ada pesanan yang masuk.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>No. Pesanan</th>
                                                <th>Pelanggan</th>
                                                <th>Total</th>
                                                <th>Status Pesanan</th>
                                                <th>Status Bayar</th>
                                                <th>Tanggal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_orders as $order): ?>
                                                <tr>
                                                    <td><strong><?php echo htmlspecialchars($order['nomor_pesanan']); ?></strong></td>
                                                    <td><?php echo htmlspecialchars($order['nama_lengkap']); ?></td>
                                                    <td>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                                                    <td>
                                                        <span class="status-badge status-<?php echo $order['status_pesanan']; ?>">
                                                            <?php echo ucfirst(str_replace('_', ' ', $order['status_pesanan'])); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="status-badge status-<?php echo $order['status_pembayaran']; ?>">
                                                            <?php echo ucfirst(str_replace('_', ' ', $order['status_pembayaran'])); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>

                    <section class="content-card">
                        <div class="card-header card-header-row">
                            <h2 class="card-title">⚠️ Produk Stok Menipis</h2>
                            <a href="produk.php" class="btn btn-primary btn-sm">Kelola Stok</a>
                        </div>

                        <div class="card-content">
                            <?php if (empty($low_stock)): ?>
                                <div class="empty-state">
                                    <h3>Stok semua produk aman</h3>
                                    <p>Semua produk memiliki stok yang cukup.</p>
                                </div>
                            <?php else: ?>
                                <div class="stock-list">
                                    <?php foreach ($low_stock as $product): ?>
                                        <div class="stock-item">
                                            <div class="stock-info">
                                                <h4><?php echo htmlspecialchars($product['nama_produk']); ?></h4>
                                                <p class="stock-value">Stok: <strong><?php echo $product['stok']; ?></strong> unit</p>
                                            </div>
                                            <div class="stock-price">
                                                <span class="price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                                                <a href="edit-produk.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>
            </main>
        </div>

        <div class="admin-overlay" id="adminOverlay"></div>
    </div>

    <?php include 'partials/footer.php'; ?>
</body>
</html>
