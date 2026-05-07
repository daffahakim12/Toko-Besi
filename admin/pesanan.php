<?php
session_start();
$pageTitle = 'Kelola Pesanan';
include '../config/database.php';
include '../functions/auth.php';

// Require admin login
requireAdminLogin();

// Get orders
$orders = fetchAll("
    SELECT p.*, u.nama_lengkap, u.email
    FROM pesanan p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.tanggal_pesanan DESC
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

            <div class="search-filters">
                <div class="search-group">
                    <div class="search-input-wrapper">
                        <input type="text" id="searchInput" placeholder="Cari pesanan atau pelanggan..." onkeyup="filterOrders()">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>

                <div class="filter-group">
                    <select id="statusFilter" onchange="filterOrders()">
                        <option value="">Semua Status</option>
                        <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                        <option value="diproses">Diproses</option>
                        <option value="dikirim">Dikirim</option>
                        <option value="diterima">Diterima</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>

                    <select id="dateFilter" onchange="filterOrders()">
                        <option value="">Semua Tanggal</option>
                        <option value="today">Hari Ini</option>
                        <option value="week">Minggu Ini</option>
                        <option value="month">Bulan Ini</option>
                    </select>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Daftar Pesanan (<?php echo count($orders); ?>)</h2>
                </div>
                <div class="card-content">
                    <?php if (empty($orders)): ?>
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
                                        <th>Status Pembayaran</th>
                                        <th>Status Pesanan</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($order['nomor_pesanan']); ?></td>
                                            <td>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($order['nama_lengkap']); ?></strong><br>
                                                    <small><?php echo htmlspecialchars($order['email']); ?></small>
                                                </div>
                                            </td>
                                            <td>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $order['status_pembayaran']; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $order['status_pembayaran'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo $order['status_pesanan']; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $order['status_pesanan'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
                                            <td>
                                                <div class="quick-update-stack">
                                                    <a href="detail-pesanan.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline">Detail</a>

                                                    <form method="POST" action="process/update_order_status.php" class="quick-update-form">
                                                        <input type="hidden" name="order_id" value="<?php echo intval($order['id']); ?>">
                                                        <input type="hidden" name="status_type" value="status_pembayaran">
                                                        <label class="quick-label">Pembayaran</label>
                                                        <select name="new_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                            <option value="belum_bayar" <?php echo $order['status_pembayaran'] === 'belum_bayar' ? 'selected' : ''; ?>>Belum Bayar</option>
                                                            <option value="pending" <?php echo $order['status_pembayaran'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="lunas" <?php echo $order['status_pembayaran'] === 'lunas' ? 'selected' : ''; ?>>Lunas</option>
                                                        </select>
                                                    </form>

                                                    <form method="POST" action="process/update_order_status.php" class="quick-update-form">
                                                        <input type="hidden" name="order_id" value="<?php echo intval($order['id']); ?>">
                                                        <input type="hidden" name="status_type" value="status_pesanan">
                                                        <label class="quick-label">Pesanan</label>
                                                        <select name="new_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                            <option value="menunggu_konfirmasi" <?php echo $order['status_pesanan'] === 'menunggu_konfirmasi' ? 'selected' : ''; ?>>Menunggu</option>
                                                            <option value="diproses" <?php echo $order['status_pesanan'] === 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                                            <option value="dikirim" <?php echo $order['status_pesanan'] === 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                                            <option value="diterima" <?php echo $order['status_pesanan'] === 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                                                            <option value="dibatalkan" <?php echo $order['status_pesanan'] === 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                                                        </select>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <div class="admin-overlay" id="adminOverlay"></div>
</div>

<script>
function filterOrders() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const dateFilter = document.getElementById('dateFilter').value;
    const rows = document.querySelectorAll('.admin-table tbody tr');

    rows.forEach(row => {
        const orderNumber = row.cells[0].textContent.toLowerCase();
        const customerName = row.cells[1].textContent.toLowerCase();
        const status = row.cells[4].textContent.toLowerCase();
        const dateText = row.cells[5].textContent;

        let showRow = true;

        // Search filter
        if (searchTerm && !orderNumber.includes(searchTerm) && !customerName.includes(searchTerm)) {
            showRow = false;
        }

        // Status filter
        if (statusFilter && !status.includes(statusFilter)) {
            showRow = false;
        }

        // Date filter
        if (dateFilter) {
            const orderDate = new Date(dateText.split(' ')[0].split('/').reverse().join('-'));
            const today = new Date();

            if (dateFilter === 'today') {
                const todayStr = today.toLocaleDateString('id-ID');
                const orderDateStr = orderDate.toLocaleDateString('id-ID');
                if (todayStr !== orderDateStr) showRow = false;
            } else if (dateFilter === 'week') {
                const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                if (orderDate < weekAgo) showRow = false;
            } else if (dateFilter === 'month') {
                const monthAgo = new Date(today.getFullYear(), today.getMonth() - 1, today.getDate());
                if (orderDate < monthAgo) showRow = false;
            }
        }

        row.style.display = showRow ? '' : 'none';
    });
}

</script>

<?php include 'partials/footer.php'; ?>
</body>
</html>
