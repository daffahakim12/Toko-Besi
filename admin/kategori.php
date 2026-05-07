<?php
session_start();
$pageTitle = 'Kelola Kategori';
include '../config/database.php';
include '../functions/auth.php';

// Require admin login
requireAdminLogin();

// Get categories
$categories = fetchAll("SELECT * FROM kategoris ORDER BY tanggal_dibuat DESC");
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
            <div class="content-header">
                <div class="header-info">
                    <h1 class="page-title">Kelola Kategori</h1>
                    <p class="page-subtitle">Kelola kategori produk dari database</p>
                </div>
                <button class="btn btn-primary" type="button" onclick="openAddCategoryModal()">
                    <span>+</span> Tambah Kategori
                </button>
            </div>

            <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
                <div class="alert alert-danger">
                    <?php foreach ($_SESSION['errors'] as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
                <?php unset($_SESSION['errors']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <p><?php echo htmlspecialchars($_SESSION['success']); ?></p>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <div class="search-filters">
                <div class="search-group">
                    <div class="search-input-wrapper">
                        <input type="text" id="searchInput" placeholder="Cari kategori..." onkeyup="filterCategories()">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>

                <div class="filter-group">
                    <select id="statusFilter" onchange="filterCategories()">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="content-card">
                <div class="card-content">
                    <?php if (empty($categories)): ?>
                        <div class="empty-state">
                            <h3>Belum ada data kategori</h3>
                            <p>Belum ada kategori yang ditambahkan.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Nama Kategori</th>
                                        <th>Deskripsi</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($category['nama_kategori']); ?></td>
                                            <td><?php echo htmlspecialchars($category['deskripsi'] ?? '-'); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $category['status']; ?>">
                                                    <?php echo ucfirst($category['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($category['tanggal_dibuat'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button onclick="editCategory(<?php echo $category['id']; ?>)" class="btn btn-sm btn-warning">Edit</button>
                                                    <button onclick="toggleStatus(<?php echo $category['id']; ?>, '<?php echo $category['status']; ?>')" class="btn btn-sm btn-secondary">
                                                        <?php echo $category['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan'; ?>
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
function filterCategories() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('.admin-table tbody tr');

    rows.forEach(row => {
        const categoryName = row.cells[0].textContent.toLowerCase();
        const status = row.cells[2].textContent.toLowerCase();

        let showRow = true;

        // Search filter
        if (searchTerm && !categoryName.includes(searchTerm)) {
            showRow = false;
        }

        // Status filter
        if (statusFilter && !status.includes(statusFilter)) {
            showRow = false;
        }

        row.style.display = showRow ? '' : 'none';
    });
}

function openAddCategoryModal() {
    // Redirect to add category page (you can create this later)
    window.location.href = 'tambah-kategori.php';
}

function editCategory(categoryId) {
    // Redirect to edit category page
    window.location.href = 'edit-kategori.php?id=' + categoryId;
}

function toggleStatus(categoryId, currentStatus) {
    const newStatus = currentStatus === 'aktif' ? 'nonaktif' : 'aktif';
    const action = currentStatus === 'aktif' ? 'menonaktifkan' : 'mengaktifkan';

    if (confirm(`Apakah Anda yakin ingin ${action} kategori ini?`)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'process/toggle_category_status.php';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'category_id';
        idInput.value = categoryId;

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
