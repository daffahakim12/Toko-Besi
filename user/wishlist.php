<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
requireLogin();

$pageTitle = 'Wishlist Saya';
$userId = intval($_SESSION['user_id']);

$wishlistItems = fetchAll("
    SELECT w.produk_id, w.tanggal_ditambahkan,
           p.id, p.nama_produk, p.harga, p.stok, p.gambar_utama, p.deskripsi,
           k.nama_kategori,
           s.nama_supplier
    FROM wishlist w
    INNER JOIN produk p ON p.id = w.produk_id
    LEFT JOIN kategoris k ON k.id = p.kategori_id
    LEFT JOIN suppliers s ON s.id = p.supplier_id
    WHERE w.user_id = $userId
    ORDER BY w.tanggal_ditambahkan DESC
");

include 'partials/header.php';
include 'partials/navbar.php';
?>

<link rel="stylesheet" href="../assets/css/katalog.css?v=20260331-1">
<link rel="stylesheet" href="../assets/css/wishlist.css?v=20260331-1">
<link rel="stylesheet" href="../assets/css/toast.css">

<div class="container wishlist-shell">
    <section class="wishlist-hero">
        <div>
            <span class="wishlist-chip">Favorit Saya</span>
            <h1>Wishlist Produk</h1>
            <p>Simpan produk yang Anda incar lalu lanjutkan ke keranjang kapan saja.</p>
        </div>
        <div class="wishlist-count-badge"><?php echo count($wishlistItems); ?> produk</div>
    </section>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="wishlist-alert wishlist-alert-success">
            <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div class="wishlist-alert wishlist-alert-error">
            <?php echo htmlspecialchars(implode(' ', $_SESSION['errors'])); unset($_SESSION['errors']); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($wishlistItems)): ?>
        <div class="wishlist-empty" id="wishlistEmptyState">
            <div class="wishlist-empty-icon">♡</div>
            <h3>Wishlist Anda masih kosong</h3>
            <p>Simpan produk favorit dari katalog agar lebih mudah ditemukan nanti.</p>
            <a href="katalog.php" class="btn btn-primary">Lihat Katalog</a>
        </div>
    <?php else: ?>
        <div class="products-grid wishlist-grid" id="wishlistGrid">
            <?php foreach ($wishlistItems as $item): ?>
                <div class="product-card"
                     data-id="<?php echo intval($item['id']); ?>"
                     data-nama="<?php echo htmlspecialchars($item['nama_produk'], ENT_QUOTES); ?>"
                     data-harga="<?php echo intval($item['harga']); ?>"
                     data-gambar="<?php echo htmlspecialchars($item['gambar_utama'] ?: 'hollow.jfif', ENT_QUOTES); ?>"
                     data-kategori="<?php echo htmlspecialchars($item['nama_kategori'] ?? 'Produk', ENT_QUOTES); ?>"
                     data-stok="<?php echo intval($item['stok']); ?>">
                    <div class="product-image-wrapper">
                        <img
                            src="<?php echo !empty($item['gambar_utama']) ? '../uploads/produk/' . htmlspecialchars($item['gambar_utama']) : '../assets/images/hollow.jfif'; ?>"
                            alt="<?php echo htmlspecialchars($item['nama_produk']); ?>"
                            class="product-image"
                            onerror="this.src='../assets/images/hollow.jfif'"
                        >
                    </div>

                    <div class="product-content">
                        <div class="product-header">
                            <h3 class="product-name"><?php echo htmlspecialchars($item['nama_produk']); ?></h3>
                            <span class="product-category"><?php echo htmlspecialchars($item['nama_kategori'] ?? 'Tanpa Kategori'); ?></span>
                        </div>

                        <div class="product-specs">
                            <?php
                            $previewText = !empty($item['deskripsi'])
                                ? $item['deskripsi']
                                : 'Produk favorit pilihan Anda siap untuk dipesan kapan saja.';
                            echo htmlspecialchars(substr($previewText, 0, 95)) . (strlen($previewText) > 95 ? '...' : '');
                            ?>
                        </div>

                        <div class="product-price">
                            <span class="price-amount">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></span>
                            <span class="price-unit">/ item</span>
                        </div>

                        <div class="product-stock">Stok tersedia: <?php echo intval($item['stok']); ?></div>

                        <div class="product-supplier wishlist-meta">
                            <span class="supplier-name">🏢 <?php echo htmlspecialchars($item['nama_supplier'] ?? 'IRONCORE'); ?></span>
                            <span class="supplier-location">🕒 Disimpan <?php echo date('d/m/Y', strtotime($item['tanggal_ditambahkan'])); ?></span>
                        </div>

                        <div class="product-actions">
                            <a href="detail.php?id=<?php echo intval($item['id']); ?>" class="btn btn-outline">
                                <span class="btn-icon">🔍</span> Detail
                            </a>
                            <button
                                type="button"
                                class="btn btn-primary"
                                onclick="addWishlistItemToCart(this)"
                                data-id="<?php echo intval($item['id']); ?>"
                                data-nama="<?php echo htmlspecialchars($item['nama_produk'], ENT_QUOTES); ?>"
                                data-harga="<?php echo intval($item['harga']); ?>"
                                data-gambar="<?php echo htmlspecialchars($item['gambar_utama'] ?: 'hollow.jfif', ENT_QUOTES); ?>"
                                data-kategori="<?php echo htmlspecialchars($item['nama_kategori'] ?? 'Produk', ENT_QUOTES); ?>"
                                data-stok="<?php echo intval($item['stok']); ?>"
                            >
                                <span class="btn-icon">🛒</span> Keranjang
                            </button>
                            <button
                                type="button"
                                class="btn btn-remove-wishlist"
                                onclick="removeFromWishlist(this)"
                                data-id="<?php echo intval($item['id']); ?>"
                            >
                                <span class="btn-icon">❤</span> Hapus Wishlist
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="wishlist-empty" id="wishlistEmptyState" style="display: none;">
            <div class="wishlist-empty-icon">♡</div>
            <h3>Wishlist Anda masih kosong</h3>
            <p>Semua produk favorit sudah dihapus dari wishlist.</p>
            <a href="katalog.php" class="btn btn-primary">Kembali ke Katalog</a>
        </div>
    <?php endif; ?>
</div>

<div id="toast" class="toast">
    <span id="toastMessage"></span>
</div>

<script>
function getCart() {
    const cart = localStorage.getItem('ironcore_cart');
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem('ironcore_cart', JSON.stringify(cart));
    if (typeof updateCartBadge === 'function') {
        updateCartBadge();
    }
}

function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    toastMessage.textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2200);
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

    const result = await response.json().catch(() => ({ success: false, message: 'Respon server tidak valid' }));
    if (!response.ok || !result.success) {
        throw new Error(result.message || 'Gagal menyimpan keranjang');
    }

    return result;
}

async function addWishlistItemToCart(button) {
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

async function removeFromWishlist(button) {
    const productId = parseInt(button.dataset.id, 10);
    button.disabled = true;

    try {
        const formData = new FormData();
        formData.append('produk_id', String(productId));

        const response = await fetch('../process/wishlist_process.php?action=remove', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const result = await response.json().catch(() => ({ success: false, message: 'Respon server tidak valid' }));
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal menghapus wishlist');
        }

        const card = button.closest('.product-card');
        if (card) {
            card.remove();
        }

        const badge = document.querySelector('.wishlist-count-badge');
        if (badge && typeof result.wishlist_count !== 'undefined') {
            badge.textContent = `${result.wishlist_count} produk`;
        }

        updateWishlistEmptyState();
        showToast(result.message || 'Produk dihapus dari wishlist');
    } catch (error) {
        showToast(error.message || 'Gagal menghapus wishlist');
        button.disabled = false;
    }
}

function updateWishlistEmptyState() {
    const cards = document.querySelectorAll('#wishlistGrid .product-card');
    const emptyState = document.getElementById('wishlistEmptyState');
    const grid = document.getElementById('wishlistGrid');

    if (!cards.length) {
        if (grid) {
            grid.style.display = 'none';
        }
        if (emptyState) {
            emptyState.style.display = 'block';
        }
    }
}
</script>

<?php include 'partials/footer.php'; ?>