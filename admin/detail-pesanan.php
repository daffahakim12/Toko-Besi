<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = 'Detail Pesanan';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/auth.php';

requireAdminLogin();

$orderId = intval($_GET['id'] ?? 0);
if ($orderId <= 0) {
    $_SESSION['errors'] = ['ID pesanan tidak valid'];
    header('Location: pesanan.php');
    exit;
}

$order = fetchOne("SELECT p.*, u.nama_lengkap, u.email, u.nomor_telepon, u.alamat, u.kota AS user_kota, u.provinsi AS user_provinsi
    FROM pesanan p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = $orderId
    LIMIT 1");

if (!$order) {
    $_SESSION['errors'] = ['Data pesanan tidak ditemukan'];
    header('Location: pesanan.php');
    exit;
}

$orderItems = fetchAll("SELECT nama_produk, harga_satuan, jumlah, subtotal FROM detail_pesanan WHERE pesanan_id = $orderId ORDER BY id ASC");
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
                        <h2 class="card-title">Detail Pesanan</h2>
                        <p style="margin: 6px 0 0; color: #64748b;"><?php echo htmlspecialchars($order['nomor_pesanan']); ?></p>
                    </div>
                    <a href="pesanan.php" class="btn btn-outline">Kembali</a>
                </div>
                <div class="card-content">
                    <div class="profile-info" style="margin-bottom: 20px;">
                        <div class="info-item">
                            <div class="info-label">Pelanggan</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['nama_lengkap']); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Kontak</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['email']); ?><br><?php echo htmlspecialchars($order['nomor_telepon_penerima']); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Status Pesanan</div>
                            <div class="info-value"><span class="status-badge status-<?php echo htmlspecialchars($order['status_pesanan']); ?>"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['status_pesanan']))); ?></span></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Status Pembayaran</div>
                            <div class="info-value"><span class="status-badge status-<?php echo htmlspecialchars($order['status_pembayaran']); ?>"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['status_pembayaran']))); ?></span></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Tanggal Pesanan</div>
                            <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Total</div>
                            <div class="info-value">Rp <?php echo number_format(floatval($order['total']), 0, ',', '.'); ?></div>
                        </div>
                    </div>

                    <div class="content-card" style="box-shadow:none; border:1px solid #e5e7eb; margin-bottom:20px;">
                        <div class="card-header">
                            <h3 class="card-title">Aksi Cepat</h3>
                        </div>
                        <div class="card-content quick-update-stack">
                            <form method="POST" action="process/update_order_status.php" class="quick-update-form">
                                <input type="hidden" name="order_id" value="<?php echo intval($order['id']); ?>">
                                <input type="hidden" name="status_type" value="status_pembayaran">
                                <label class="quick-label">Update Pembayaran</label>
                                <select name="new_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="belum_bayar" <?php echo $order['status_pembayaran'] === 'belum_bayar' ? 'selected' : ''; ?>>Belum Bayar</option>
                                    <option value="pending" <?php echo $order['status_pembayaran'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="lunas" <?php echo $order['status_pembayaran'] === 'lunas' ? 'selected' : ''; ?>>Lunas</option>
                                </select>
                            </form>

                            <form method="POST" action="process/update_order_status.php" class="quick-update-form">
                                <input type="hidden" name="order_id" value="<?php echo intval($order['id']); ?>">
                                <input type="hidden" name="status_type" value="status_pesanan">
                                <label class="quick-label">Update Pesanan</label>
                                <select name="new_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="menunggu_konfirmasi" <?php echo $order['status_pesanan'] === 'menunggu_konfirmasi' ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                                    <option value="diproses" <?php echo $order['status_pesanan'] === 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                    <option value="dikirim" <?php echo $order['status_pesanan'] === 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                    <option value="diterima" <?php echo $order['status_pesanan'] === 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                                    <option value="dibatalkan" <?php echo $order['status_pesanan'] === 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <div class="content-card" style="box-shadow:none; border:1px solid #e5e7eb; margin-bottom:20px;">
                        <div class="card-header">
                            <h3 class="card-title">Alamat Pengiriman</h3>
                        </div>
                        <div class="card-content">
                            <p style="margin:0; color:#334155; line-height:1.7;">
                                <?php echo nl2br(htmlspecialchars($order['alamat_pengirim'] ?: '-')); ?><br>
                                <?php echo htmlspecialchars($order['kota'] ?: '-'); ?>, <?php echo htmlspecialchars($order['provinsi'] ?: '-'); ?> <?php echo htmlspecialchars($order['kode_pos'] ?: ''); ?>
                            </p>
                        </div>
                    </div>

                    <div class="content-card" style="box-shadow:none; border:1px solid #e5e7eb;">
                        <div class="card-header">
                            <h3 class="card-title">Item Pesanan</h3>
                        </div>
                        <div class="card-content">
                            <?php if (empty($orderItems)): ?>
                                <div class="empty-state">
                                    <h3>Belum ada detail item</h3>
                                    <p>Item pesanan tidak ditemukan di database.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>Produk</th>
                                                <th>Harga</th>
                                                <th>Jumlah</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($orderItems as $item): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                                                    <td>Rp <?php echo number_format(floatval($item['harga_satuan']), 0, ',', '.'); ?></td>
                                                    <td><?php echo intval($item['jumlah']); ?></td>
                                                    <td>Rp <?php echo number_format(floatval($item['subtotal']), 0, ',', '.'); ?></td>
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
