<?php
session_start();
$pageTitle = 'Kelola Pelanggan';
include '../config/database.php';
include '../functions/auth.php';

// Require admin login
requireAdminLogin();

// Get customers
$customers = fetchAll("
    SELECT u.*,
           (SELECT COUNT(*) FROM pesanan WHERE user_id = u.id) as total_pesanan,
           (SELECT SUM(total) FROM pesanan WHERE user_id = u.id AND status_pesanan != 'dibatalkan') as total_belanja
    FROM users u
    ORDER BY u.tanggal_daftar DESC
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
            <div class="search-filters">
                <div class="search-group">
                    <div class="search-input-wrapper">
                        <input type="text" id="searchInput" placeholder="Cari pelanggan..." onkeyup="filterCustomers()">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>
            </div>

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

            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Daftar Pelanggan (<?php echo count($customers); ?>)</h2>
                </div>
                <div class="card-content">
                    <?php if (empty($customers)): ?>
                        <div class="empty-state">
                            <h3>Belum ada data pelanggan</h3>
                            <p>Belum ada pelanggan yang mendaftar.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Nama Lengkap</th>
                                        <th>Email</th>
                                        <th>No. Telepon</th>
                                        <th>Alamat</th>
                                        <th>Total Pesanan</th>
                                        <th>Total Belanja</th>
                                        <th>Status</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($customers as $customer): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($customer['nama_lengkap']); ?></td>
                                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                            <td><?php echo htmlspecialchars($customer['nomor_telepon'] ?? '-'); ?></td>
                                            <td>
                                                <?php
                                                $alamat = [];
                                                if ($customer['alamat']) $alamat[] = $customer['alamat'];
                                                if ($customer['kota']) $alamat[] = $customer['kota'];
                                                if ($customer['provinsi']) $alamat[] = $customer['provinsi'];
                                                echo htmlspecialchars(implode(', ', $alamat) ?: '-');
                                                ?>
                                            </td>
                                            <td><?php echo $customer['total_pesanan'] ?? 0; ?></td>
                                            <td>Rp <?php echo number_format($customer['total_belanja'] ?? 0, 0, ',', '.'); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $customer['status']; ?>">
                                                    <?php echo ucfirst($customer['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($customer['tanggal_daftar'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="detail-pelanggan.php?id=<?php echo $customer['id']; ?>" class="btn btn-sm btn-outline">Detail</a>
                                                    <button onclick="toggleCustomerStatus(<?php echo $customer['id']; ?>, '<?php echo $customer['status']; ?>')" class="btn btn-sm btn-secondary">
                                                        <?php echo $customer['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                                    </button>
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
function filterCustomers() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('.admin-table tbody tr');

    rows.forEach(row => {
        const customerName = row.cells[0].textContent.toLowerCase();
        const customerEmail = row.cells[1].textContent.toLowerCase();
        const customerPhone = row.cells[2].textContent.toLowerCase();

        let showRow = true;

        // Search filter
        if (searchTerm && !customerName.includes(searchTerm) &&
            !customerEmail.includes(searchTerm) && !customerPhone.includes(searchTerm)) {
            showRow = false;
        }

        row.style.display = showRow ? '' : 'none';
    });
}

function toggleCustomerStatus(customerId, currentStatus) {
    const newStatus = currentStatus === 'aktif' ? 'nonaktif' : 'aktif';
    const action = currentStatus === 'aktif' ? 'menonaktifkan' : 'mengaktifkan';

    if (confirm(`Apakah Anda yakin ingin ${action} pelanggan ini?`)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'process/toggle_customer_status.php';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'customer_id';
        idInput.value = customerId;

        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'new_status';
        statusInput.value = newStatus;

        form.appendChild(idInput);
        form.appendChild(statusInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'partials/footer.php'; ?>
</body>
</html>
