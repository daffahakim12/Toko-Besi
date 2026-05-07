<?php
session_start();
$pageTitle = 'Kelola Produk';
include '../config/database.php';
include '../functions/auth.php';

// Require admin login
requireAdminLogin();

// Get categories for filter
$categories = fetchAll("SELECT id, nama_kategori FROM kategoris WHERE status = 'aktif' ORDER BY nama_kategori");

// Get products
$products = fetchAll("
    SELECT p.*, k.nama_kategori
    FROM produk p
    LEFT JOIN kategoris k ON p.kategori_id = k.id
    ORDER BY p.tanggal_dibuat DESC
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
                        <input type="text" id="searchInput" placeholder="Cari produk..." onkeyup="filterProducts()">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>

                <div class="filter-group">
                    <select id="categoryFilter" onchange="filterProducts()">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['nama_kategori']); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select id="stockFilter" onchange="filterProducts()">
                        <option value="">Semua Stok</option>
                        <option value="low">Stok Rendah (≤10)</option>
                        <option value="normal">Stok Normal (11-50)</option>
                        <option value="high">Stok Tinggi (>50)</option>
                    </select>

                    <a href="tambah-produk.php" class="btn btn-primary">
                        <span>+</span>
                        Tambah Produk
                    </a>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Daftar Produk (<?php echo count($products); ?>)</h2>
                </div>
                <div class="card-content">
                    <?php if (empty($products)): ?>
                        <div class="empty-state">
                            <h3>Belum ada data produk</h3>
                            <p>Belum ada produk yang ditambahkan.</p>
                            <a href="tambah-produk.php" class="btn btn-primary">Tambah Produk Pertama</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Gambar</th>
                                        <th>Nama Produk</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td>
                                                <?php if ($product['gambar_utama']): ?>
                                                    <img src="../uploads/produk/<?php echo htmlspecialchars($product['gambar_utama']); ?>"
                                                         alt="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                                                         class="product-thumb">
                                                <?php else: ?>
                                                    <div class="no-image">📦</div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['nama_produk']); ?></td>
                                            <td><?php echo htmlspecialchars($product['nama_kategori'] ?? 'Tidak ada kategori'); ?></td>
                                            <td>Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                                            <td>
                                                <span class="stock-badge stock-<?php echo $product['stok'] <= 10 ? 'low' : ($product['stok'] <= 50 ? 'normal' : 'high'); ?>">
                                                    <?php echo $product['stok']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo $product['status']; ?>">
                                                    <?php echo ucfirst($product['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="edit-produk.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                    <button onclick="deleteProduct(<?php echo $product['id']; ?>)" class="btn btn-sm btn-danger">Hapus</button>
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
function filterProducts() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const stockFilter = document.getElementById('stockFilter').value;
    const rows = document.querySelectorAll('.admin-table tbody tr');

    rows.forEach(row => {
        const productName = row.cells[1].textContent.toLowerCase();
        const category = row.cells[2].textContent;
        const stockText = row.cells[4].textContent;
        const stock = parseInt(stockText);

        let showRow = true;

        // Search filter
        if (searchTerm && !productName.includes(searchTerm)) {
            showRow = false;
        }

        // Category filter
        if (categoryFilter && !category.includes(categoryFilter)) {
            showRow = false;
        }

        // Stock filter
        if (stockFilter) {
            if (stockFilter === 'low' && stock > 10) showRow = false;
            if (stockFilter === 'normal' && (stock <= 10 || stock > 50)) showRow = false;
            if (stockFilter === 'high' && stock <= 50) showRow = false;
        }

        row.style.display = showRow ? '' : 'none';
    });
}

function deleteProduct(productId) {
    if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
        // Create form and submit to delete process
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'process/delete_product.php';

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'product_id';
        input.value = productId;

        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'partials/footer.php'; ?>
</body>
</html>
