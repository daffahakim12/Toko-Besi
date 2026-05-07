<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = 'Laporan';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/auth.php';

requireAdminLogin();

$selectedMonth = $_GET['bulan'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
    $selectedMonth = date('Y-m');
}

$reportStats = fetchOne("SELECT
    COUNT(*) AS total_pesanan,
    COALESCE(SUM(total), 0) AS total_omzet,
    COALESCE(SUM(CASE WHEN status_pembayaran = 'lunas' THEN total ELSE 0 END), 0) AS omzet_lunas,
    SUM(CASE WHEN status_pesanan = 'dibatalkan' THEN 1 ELSE 0 END) AS pesanan_batal
    FROM pesanan
    WHERE DATE_FORMAT(tanggal_pesanan, '%Y-%m') = '$selectedMonth'") ?: [];

$dailyReports = fetchAll("SELECT
    DATE(tanggal_pesanan) AS tanggal,
    COUNT(*) AS jumlah_pesanan,
    COALESCE(SUM(total), 0) AS omzet_harian
    FROM pesanan
    WHERE DATE_FORMAT(tanggal_pesanan, '%Y-%m') = '$selectedMonth'
    GROUP BY DATE(tanggal_pesanan)
    ORDER BY tanggal DESC");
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
            <form method="GET" class="search-filters">
                <div class="search-group" style="max-width: 240px;">
                    <label class="form-label" for="bulan">Pilih Bulan Laporan</label>
                    <input class="form-input" type="month" id="bulan" name="bulan" value="<?php echo htmlspecialchars($selectedMonth); ?>">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </div>
            </form>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <h3 class="stat-title">Total Pesanan</h3>
                        <div class="stat-icon icon-primary">📋</div>
                    </div>
                    <p class="stat-value"><?php echo number_format(intval($reportStats['total_pesanan'] ?? 0)); ?></p>
                    <p class="stat-change">Periode <?php echo htmlspecialchars($selectedMonth); ?></p>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <h3 class="stat-title">Omzet</h3>
                        <div class="stat-icon icon-success">💰</div>
                    </div>
                    <p class="stat-value">Rp <?php echo number_format(floatval($reportStats['total_omzet'] ?? 0), 0, ',', '.'); ?></p>
                    <p class="stat-change">Semua transaksi bulan ini</p>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <h3 class="stat-title">Pembayaran Lunas</h3>
                        <div class="stat-icon icon-success">✅</div>
                    </div>
                    <p class="stat-value">Rp <?php echo number_format(floatval($reportStats['omzet_lunas'] ?? 0), 0, ',', '.'); ?></p>
                    <p class="stat-change">Omzet yang sudah lunas</p>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <h3 class="stat-title">Pesanan Batal</h3>
                        <div class="stat-icon icon-warning">⚠️</div>
                    </div>
                    <p class="stat-value"><?php echo number_format(intval($reportStats['pesanan_batal'] ?? 0)); ?></p>
                    <p class="stat-change">Transaksi dibatalkan</p>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header card-header-row">
                    <h2 class="card-title">Ringkasan Harian</h2>
                    <span class="status-badge status-buka">Periode <?php echo htmlspecialchars($selectedMonth); ?></span>
                </div>
                <div class="card-content">
                    <?php if (empty($dailyReports)): ?>
                        <div class="empty-state">
                            <h3>Belum ada transaksi</h3>
                            <p>Tidak ada data pesanan untuk periode yang dipilih.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jumlah Pesanan</th>
                                        <th>Omzet Harian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dailyReports as $report): ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y', strtotime($report['tanggal'])); ?></td>
                                            <td><?php echo intval($report['jumlah_pesanan']); ?> pesanan</td>
                                            <td>Rp <?php echo number_format(floatval($report['omzet_harian']), 0, ',', '.'); ?></td>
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

<?php include 'partials/footer.php'; ?>
</body>
</html>
