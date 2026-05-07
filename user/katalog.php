<?php
$pageTitle = 'Katalog Produk';
include '../config/database.php';
include 'partials/header.php';
include 'partials/navbar.php';

// Get all active products
$products = fetchAll("
    SELECT p.id, p.nama_produk, p.harga, p.stok, p.gambar_utama, p.deskripsi,
           p.spesifikasi, p.satuan, p.material, k.id as kategori_id, k.nama_kategori,
           s.nama_supplier
    FROM produk p
    LEFT JOIN kategoris k ON p.kategori_id = k.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    WHERE p.status = 'aktif'
    ORDER BY p.tanggal_dibuat DESC
");

// Get categories for filter
$categories = fetchAll("SELECT id, nama_kategori FROM kategoris WHERE status = 'aktif' ORDER BY nama_kategori");

$wishlistIds = [];
if (isset($_SESSION['user_id'])) {
    $wishlistRows = fetchAll("SELECT produk_id FROM wishlist WHERE user_id = " . intval($_SESSION['user_id']));
    $wishlistIds = array_map('intval', array_column($wishlistRows, 'produk_id'));
}
?>

<link rel="stylesheet" href="../assets/css/katalog.css?v=20260331-1">
<link rel="stylesheet" href="../assets/css/toast.css">

<div class="container">
    <div class="page-header">
        <h1>Katalog Produk Besi</h1>
        <p>Temukan berbagai produk besi berkualitas untuk kebutuhan konstruksi Anda</p>
    </div>

    <div class="filters-bar">
        <div class="filters-container">
            <div class="search-group">
                <div class="search-input-wrapper">
                    <input type="text" id="searchInput" placeholder="Cari produk..." onkeyup="filterProducts()">
                    <i class="search-icon">🔍</i>
                </div>
            </div>

            <div class="filter-group">
                <select id="categoryFilter" onchange="filterProducts()">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['nama_kategori']); ?>"><?php echo htmlspecialchars($cat['nama_kategori']); ?></option>
                    <?php endforeach; ?>
                </select>

                <select id="sortFilter" onchange="filterProducts()">
                    <option value="nama-asc">Nama A-Z</option>
                    <option value="nama-desc">Nama Z-A</option>
                    <option value="harga-asc">Harga Terendah</option>
                    <option value="harga-desc">Harga Tertinggi</option>
                    <option value="stok-desc">Stok Terbanyak</option>
                </select>

                <button class="reset-btn" onclick="resetFilters()">Reset</button>
            </div>
        </div>

        <div class="results-info">
            <span id="resultsCount">Menampilkan <?php echo count($products); ?> produk</span>
        </div>
    </div>

    <div class="products-section">
        <div class="products-grid" id="productsGrid">
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <div class="empty-state-content">
                        <div class="empty-icon">📦</div>
                        <h3>Belum ada data produk</h3>
                        <p>Silakan tunggu sampai admin menambahkan produk ke katalog.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card"
                         data-name="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                         data-category="<?php echo htmlspecialchars($product['nama_kategori'] ?? ''); ?>"
                         data-price="<?php echo intval($product['harga']); ?>"
                         data-stock="<?php echo intval($product['stok']); ?>"
                         data-id="<?php echo $product['id']; ?>">
                        <div class="product-image-wrapper">
                            <img
                                src="<?php echo !empty($product['gambar_utama']) ? '../uploads/produk/' . htmlspecialchars($product['gambar_utama']) : '../assets/images/hollow.jfif'; ?>"
                                alt="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                                class="product-image"
                                onerror="this.src='../assets/images/hollow.jfif'"
                            >
                        </div>

                        <div class="product-content">
                            <div class="product-header">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['nama_produk']); ?></h3>
                                <span class="product-category"><?php echo htmlspecialchars($product['nama_kategori'] ?? 'Tanpa Kategori'); ?></span>
                            </div>

                            <div class="product-specs">
                                <?php
                                $previewText = !empty($product['deskripsi'])
                                    ? $product['deskripsi']
                                    : (!empty($product['spesifikasi']) ? $product['spesifikasi'] : 'Produk besi berkualitas untuk kebutuhan konstruksi Anda.');
                                echo htmlspecialchars(substr($previewText, 0, 95)) . (strlen($previewText) > 95 ? '...' : '');
                                ?>
                            </div>

                            <div class="product-price">
                                <span class="price-amount">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                                <span class="price-unit">/ <?php echo htmlspecialchars($product['satuan'] ?? 'unit'); ?></span>
                            </div>

                            <div class="product-stock">Stok tersedia: <?php echo intval($product['stok']); ?></div>

                            <div class="product-supplier">
                                <span class="supplier-name">🏢 <?php echo htmlspecialchars($product['nama_supplier'] ?? 'IRONCORE'); ?></span>
                                <span class="supplier-location">🧱 Material: <?php echo htmlspecialchars($product['material'] ?: '-'); ?></span>
                            </div>

                            <div class="product-actions">
                                <a href="detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline">
                                    <span class="btn-icon">🔍</span> Lihat Detail
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    onclick="addToCart(this)"
                                    data-id="<?php echo $product['id']; ?>"
                                    data-nama="<?php echo htmlspecialchars($product['nama_produk'], ENT_QUOTES); ?>"
                                    data-harga="<?php echo intval($product['harga']); ?>"
                                    data-gambar="<?php echo htmlspecialchars($product['gambar_utama'] ?: 'hollow.jfif', ENT_QUOTES); ?>"
                                    data-kategori="<?php echo htmlspecialchars($product['nama_kategori'] ?? 'Produk', ENT_QUOTES); ?>"
                                    data-stok="<?php echo intval($product['stok']); ?>"
                                >
                                    <span class="btn-icon">🛒</span> Keranjang
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-wishlist <?php echo in_array(intval($product['id']), $wishlistIds, true) ? 'active' : ''; ?>"
                                    onclick="toggleWishlist(this)"
                                    data-id="<?php echo $product['id']; ?>"
                                    data-nama="<?php echo htmlspecialchars($product['nama_produk'], ENT_QUOTES); ?>"
                                >
                                    <span class="btn-icon"><?php echo in_array(intval($product['id']), $wishlistIds, true) ? '❤' : '♡'; ?></span> Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="emptyState" class="empty-state" style="display: none;">
    <div class="empty-state-content">
        <div class="empty-icon">📦</div>
        <h3>Produk tidak ditemukan</h3>
        <p>Tidak ada produk yang sesuai dengan filter Anda.</p>
    </div>
</div>

<div id="toast" class="toast">
    <span id="toastMessage"></span>
</div>

<script>
const isUserLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

function getCart() {
    const cart = localStorage.getItem('ironcore_cart');
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem('ironcore_cart', JSON.stringify(cart));
    updateCartBadge();
}

async function syncCartItemToDatabase(productId, quantity) {
    const formData = new FormData();
    formData.append('produk_id', String(productId));
    formData.append('jumlah', String(quantity));

    const response = await fetch('../process/cart_process.php?action=set', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    });

    const result = await response.json().catch(() => ({
        success: false,
        message: 'Respon server tidak valid'
    }));

    if (!response.ok || !result.success) {
        throw new Error(result.message || 'Gagal menyimpan keranjang');
    }

    return result;
}

async function syncCartWithDatabase() {
    if (!isUserLoggedIn) {
        return;
    }

    const cart = getCart();
    for (const item of cart) {
        await syncCartItemToDatabase(item.id, item.qty);
    }
}

function setWishlistButtonState(button, isActive) {
    button.classList.toggle('active', isActive);
    const icon = button.querySelector('.btn-icon');
    if (icon) {
        icon.textContent = isActive ? '❤' : '♡';
    }
}

async function toggleWishlist(button) {
    if (!isUserLoggedIn) {
        window.location.href = 'login.php';
        return;
    }

    const productId = parseInt(button.dataset.id, 10);
    button.disabled = true;

    try {
        const formData = new FormData();
        formData.append('produk_id', String(productId));

        const response = await fetch('../process/wishlist_process.php?action=toggle', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const result = await response.json().catch(() => ({
            success: false,
            message: 'Respon server tidak valid'
        }));

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal memperbarui wishlist');
        }

        setWishlistButtonState(button, !!result.wishlisted);
        showToast(result.message || 'Wishlist berhasil diperbarui');
    } catch (error) {
        showToast(error.message || 'Gagal memperbarui wishlist');
    } finally {
        button.disabled = false;
    }
}

async function addToCart(button) {
    if (!isUserLoggedIn) {
        window.location.href = 'login.php';
        return;
    }

    const id = parseInt(button.dataset.id, 10);
    const nama = button.dataset.nama;
    const harga = parseInt(button.dataset.harga, 10);
    const gambar = button.dataset.gambar || 'hollow.jfif';
    const kategori = button.dataset.kategori || 'Produk';
    const stok = parseInt(button.dataset.stok, 10) || 0;

    if (stok < 1) {
        showToast('Stok produk sedang habis');
        return;
    }

    const cart = getCart();
    const existingItem = cart.find(item => Number(item.id) === id);
    const nextQty = existingItem ? existingItem.qty + 1 : 1;

    if (nextQty > stok) {
        showToast('Jumlah di keranjang sudah mencapai stok maksimal');
        return;
    }

    button.disabled = true;

    try {
        await syncCartItemToDatabase(id, nextQty);

        if (existingItem) {
            existingItem.qty = nextQty;
        } else {
            cart.push({
                id: id,
                nama: nama,
                name: nama,
                harga: harga,
                price: harga,
                gambar: gambar,
                kategori: kategori,
                stok: stok,
                qty: 1
            });
        }

        saveCart(cart);
        showToast(nama + ' ditambahkan ke keranjang');
    } catch (error) {
        showToast(error.message || 'Gagal menambahkan produk ke keranjang');
    } finally {
        button.disabled = false;
    }
}

function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    toastMessage.textContent = message;
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
    }, 2000);
}

function filterProducts() {
    const products = document.querySelectorAll('.product-card');
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const sortFilter = document.getElementById('sortFilter').value;

    let visibleProducts = [];

    products.forEach(product => {
        const productName = (product.dataset.name || '').toLowerCase();
        const productCategory = product.dataset.category || '';

        let isVisible = true;

        if (searchTerm && !productName.includes(searchTerm)) {
            isVisible = false;
        }

        if (categoryFilter && productCategory !== categoryFilter) {
            isVisible = false;
        }

        product.style.display = isVisible ? 'block' : 'none';
        if (isVisible) visibleProducts.push(product);
    });

    sortProducts(visibleProducts, sortFilter);
    updateResultsCount(visibleProducts.length);
    toggleEmptyState(visibleProducts.length === 0);
}

function sortProducts(products, sortBy) {
    const productsGrid = document.getElementById('productsGrid');

    products.sort((a, b) => {
        switch (sortBy) {
            case 'nama-asc':
                return (a.dataset.name || '').localeCompare(b.dataset.name || '');
            case 'nama-desc':
                return (b.dataset.name || '').localeCompare(a.dataset.name || '');
            case 'harga-asc':
                return (parseInt(a.dataset.price || 0) - parseInt(b.dataset.price || 0));
            case 'harga-desc':
                return (parseInt(b.dataset.price || 0) - parseInt(a.dataset.price || 0));
            case 'stok-desc':
                return (parseInt(b.dataset.stock || 0) - parseInt(a.dataset.stock || 0));
            default:
                return 0;
        }
    });

    products.forEach(product => productsGrid.appendChild(product));
}

function updateResultsCount(count) {
    document.getElementById('resultsCount').textContent = `Menampilkan ${count} produk`;
}

function toggleEmptyState(show) {
    document.getElementById('emptyState').style.display = show ? 'block' : 'none';
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('sortFilter').value = 'nama-asc';
    filterProducts();
}

document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge();
    filterProducts();

    syncCartWithDatabase().catch(() => {
        // Abaikan error sinkronisasi awal agar halaman tetap bisa dipakai.
    });
});
</script>

<?php include 'partials/footer.php'; ?>
