<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function renderStars(int $rating): string
{
    $rating = max(0, min(5, $rating));
    return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
}

$productId = intval($_GET['id'] ?? 0);
$product = null;
$relatedProducts = [];
$pageTitle = 'Detail Produk';
$reviewSummary = [
    'avg_rating' => 0,
    'total_review' => 0,
];
$approvedReviews = [];
$userReview = null;
$eligibleReviewOrder = null;
$pageSuccess = $_SESSION['success'] ?? null;
$pageErrors = $_SESSION['errors'] ?? [];

unset($_SESSION['success'], $_SESSION['errors']);

if ($productId > 0) {
    $product = fetchOne("SELECT p.*, k.nama_kategori, s.nama_supplier, s.kota
                         FROM produk p
                         LEFT JOIN kategoris k ON p.kategori_id = k.id
                         LEFT JOIN suppliers s ON p.supplier_id = s.id
                         WHERE p.id = $productId AND p.status = 'aktif'");

    if ($product) {
        $pageTitle = $product['nama_produk'];
        $relatedProducts = fetchAll("SELECT id, nama_produk, harga, gambar_utama
                                     FROM produk
                                     WHERE status = 'aktif'
                                       AND kategori_id = " . intval($product['kategori_id']) . "
                                       AND id != $productId
                                     ORDER BY tanggal_dibuat DESC
                                     LIMIT 4");

        $reviewSummary = fetchOne("SELECT ROUND(COALESCE(AVG(rating), 0), 1) AS avg_rating,
                                         COUNT(*) AS total_review
                                  FROM reviews
                                  WHERE produk_id = $productId AND status = 'disetujui'") ?? $reviewSummary;

        $approvedReviews = fetchAll("SELECT r.rating, r.judul_review, r.isi_review, r.tanggal_dibuat, u.nama_lengkap
                                     FROM reviews r
                                     INNER JOIN users u ON u.id = r.user_id
                                     WHERE r.produk_id = $productId AND r.status = 'disetujui'
                                     ORDER BY r.tanggal_dibuat DESC
                                     LIMIT 8");
    }
}

$isWishlisted = false;
if ($product && isset($_SESSION['user_id'])) {
    $currentUserId = intval($_SESSION['user_id']);
    $wishlistItem = fetchOne("SELECT id FROM wishlist WHERE user_id = $currentUserId AND produk_id = $productId LIMIT 1");
    $isWishlisted = !empty($wishlistItem);

    $userReview = fetchOne("SELECT id, rating, judul_review, isi_review, status
                            FROM reviews
                            WHERE user_id = $currentUserId AND produk_id = $productId
                            ORDER BY id DESC
                            LIMIT 1");

    $eligibleReviewOrder = fetchOne("SELECT p.id, p.nomor_pesanan
                                     FROM pesanan p
                                     INNER JOIN detail_pesanan dp ON dp.pesanan_id = p.id
                                     WHERE p.user_id = $currentUserId
                                       AND p.status_pesanan = 'diterima'
                                       AND dp.produk_id = $productId
                                     ORDER BY p.tanggal_pesanan DESC
                                     LIMIT 1");
}

include 'partials/header.php';
include 'partials/navbar.php';
?>

<link rel="stylesheet" href="../assets/css/detail.css?v=20260331-1">
<link rel="stylesheet" href="../assets/css/toast.css">

<div class="container">
    <?php if ($pageSuccess): ?>
        <div class="alert-success-box">
            <?php echo htmlspecialchars($pageSuccess); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($pageErrors)): ?>
        <div class="alert-error-box">
            <strong>Review belum bisa disimpan.</strong>
            <ul>
                <?php foreach ($pageErrors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!$product): ?>
        <nav class="breadcrumb">
            <a href="home.php">Home</a>
            <span>/</span>
            <a href="katalog.php">Katalog</a>
            <span>/</span>
            <span>Produk Tidak Ditemukan</span>
        </nav>

        <div class="product-description-preview" style="margin: 30px 0;">
            <h3>Produk tidak ditemukan</h3>
            <p>Produk yang Anda cari tidak tersedia atau sudah dinonaktifkan.</p>
            <br>
            <a href="katalog.php" class="btn btn-primary">Kembali ke Katalog</a>
        </div>
    <?php else: ?>
        <nav class="breadcrumb">
            <a href="home.php">Home</a>
            <span>/</span>
            <a href="katalog.php">Katalog</a>
            <span>/</span>
            <span><?php echo htmlspecialchars($product['nama_produk']); ?></span>
        </nav>

        <div class="product-detail-section">
            <div class="product-gallery">
                <div class="main-image-container">
                    <img
                        src="<?php echo !empty($product['gambar_utama']) ? '../uploads/produk/' . htmlspecialchars($product['gambar_utama']) : '../assets/images/hollow.jfif'; ?>"
                        alt="<?php echo htmlspecialchars($product['nama_produk']); ?>"
                        class="main-image"
                        onerror="this.src='../assets/images/hollow.jfif'"
                    >
                </div>
            </div>

            <div class="product-info-panel">
                <div class="product-header">
                    <span class="product-category"><?php echo htmlspecialchars($product['nama_kategori'] ?? 'Tanpa Kategori'); ?></span>
                    <h1 class="product-title"><?php echo htmlspecialchars($product['nama_produk']); ?></h1>
                    <div class="product-rating-summary">
                        <span class="review-stars"><?php echo renderStars((int) round(floatval($reviewSummary['avg_rating'] ?? 0))); ?></span>
                        <strong><?php echo number_format(floatval($reviewSummary['avg_rating'] ?? 0), 1); ?>/5</strong>
                        <span><?php echo intval($reviewSummary['total_review'] ?? 0); ?> ulasan pelanggan</span>
                    </div>
                </div>

                <div class="product-price-section">
                    <div class="price-container">
                        <span class="current-price">Rp<?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                        <span class="price-unit">/ <?php echo htmlspecialchars($product['satuan'] ?? 'unit'); ?></span>
                    </div>
                    <div class="price-info">
                        <span class="stock-status"><?php echo intval($product['stok']) > 0 ? 'Stok tersedia' : 'Stok habis'; ?></span>
                    </div>
                </div>

                <div class="product-meta-grid">
                    <div class="meta-item"><div class="meta-icon">📦</div><div class="meta-content"><div class="meta-label">Stok</div><div class="meta-value"><?php echo intval($product['stok']); ?></div></div></div>
                    <div class="meta-item"><div class="meta-icon">🏢</div><div class="meta-content"><div class="meta-label">Supplier</div><div class="meta-value"><?php echo htmlspecialchars($product['nama_supplier'] ?? 'IRONCORE'); ?></div></div></div>
                    <div class="meta-item"><div class="meta-icon">📍</div><div class="meta-content"><div class="meta-label">Lokasi</div><div class="meta-value"><?php echo htmlspecialchars($product['kota'] ?? 'Gudang Utama'); ?></div></div></div>
                    <div class="meta-item"><div class="meta-icon">🚚</div><div class="meta-content"><div class="meta-label">Pengiriman</div><div class="meta-value">Siap kirim 1-2 hari</div></div></div>
                </div>

                <div class="product-description-preview">
                    <h3>Deskripsi Singkat</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['deskripsi'] ?: 'Produk berkualitas tinggi untuk kebutuhan konstruksi Anda.')); ?></p>
                </div>

                <div class="purchase-section">
                    <div class="quantity-selector">
                        <label>Jumlah:</label>
                        <div class="quantity-controls">
                            <button class="qty-btn" type="button" onclick="changeQty(-1)">−</button>
                            <input type="number" id="qty" value="1" min="1" max="<?php echo max(1, intval($product['stok'])); ?>" readonly>
                            <button class="qty-btn" type="button" onclick="changeQty(1)">+</button>
                        </div>
                        <span class="unit-text"><?php echo htmlspecialchars($product['satuan'] ?? 'unit'); ?></span>
                    </div>

                    <div class="action-buttons">
                        <button class="btn btn-primary add-to-cart-btn" id="addToCartBtn" type="button" onclick="addCurrentProductToCart()">Tambah ke Keranjang</button>
                        <button class="btn btn-wishlist <?php echo $isWishlisted ? 'active' : ''; ?>" id="wishlistBtn" type="button" onclick="toggleWishlist(this)" data-id="<?php echo intval($product['id']); ?>">
                            <?php echo $isWishlisted ? '❤ Tersimpan di Wishlist' : '♡ Simpan ke Wishlist'; ?>
                        </button>
                        <button class="btn btn-secondary buy-now-btn" type="button" onclick="buyNow()">Beli Sekarang</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="specifications-section">
            <h2>Spesifikasi Produk</h2>
            <div class="specs-grid">
                <div class="spec-item"><div class="spec-label">Material</div><div class="spec-value"><?php echo htmlspecialchars($product['material'] ?: '-'); ?></div></div>
                <div class="spec-item"><div class="spec-label">Ukuran</div><div class="spec-value"><?php echo htmlspecialchars($product['spesifikasi'] ?: '-'); ?></div></div>
                <div class="spec-item"><div class="spec-label">Ketebalan</div><div class="spec-value">-</div></div>
                <div class="spec-item"><div class="spec-label">Panjang</div><div class="spec-value">-</div></div>
                <div class="spec-item"><div class="spec-label">Berat</div><div class="spec-value"><?php echo !empty($product['berat']) ? htmlspecialchars($product['berat']) . ' kg' : '-'; ?></div></div>
                <div class="spec-item"><div class="spec-label">Satuan Jual</div><div class="spec-value"><?php echo htmlspecialchars($product['satuan'] ?? '-'); ?></div></div>
                <div class="spec-item"><div class="spec-label">Kategori</div><div class="spec-value"><?php echo htmlspecialchars($product['nama_kategori'] ?? '-'); ?></div></div>
                <div class="spec-item"><div class="spec-label">Supplier</div><div class="spec-value"><?php echo htmlspecialchars($product['nama_supplier'] ?? 'IRONCORE'); ?></div></div>
            </div>
        </div>

        <div class="description-section">
            <h2>Deskripsi Lengkap</h2>
            <div class="description-content">
                <p><?php echo nl2br(htmlspecialchars($product['deskripsi'] ?: 'Belum ada deskripsi lengkap untuk produk ini.')); ?></p>
            </div>
        </div>

        <div class="reviews-section" id="ulasan-pelanggan">
            <div class="reviews-header">
                <div>
                    <h2>Ulasan Pelanggan</h2>
                    <p>Semua ulasan berasal dari pembeli yang telah menerima pesanan mereka.</p>
                </div>
                <div class="reviews-summary-badge">
                    <strong><?php echo number_format(floatval($reviewSummary['avg_rating'] ?? 0), 1); ?>/5</strong>
                    <span><?php echo intval($reviewSummary['total_review'] ?? 0); ?> ulasan</span>
                </div>
            </div>

            <?php if ($eligibleReviewOrder): ?>
                <div class="review-form-card">
                    <div class="review-form-intro">
                        <h3><?php echo $userReview ? 'Perbarui ulasan Anda' : 'Bagikan pengalaman Anda'; ?></h3>
                        <p>Pesanan terverifikasi: <?php echo htmlspecialchars($eligibleReviewOrder['nomor_pesanan']); ?></p>
                    </div>
                    <form action="../process/review_process.php" method="POST" class="review-form-grid">
                        <input type="hidden" name="produk_id" value="<?php echo intval($product['id']); ?>">
                        <input type="hidden" name="pesanan_id" value="<?php echo intval($eligibleReviewOrder['id']); ?>">
                        <input type="hidden" name="redirect_to" value="../user/detail.php?id=<?php echo intval($product['id']); ?>#ulasan-pelanggan">

                        <div class="review-field review-field-full">
                            <label>Rating</label>
                            <div class="rating-selector">
                                <?php $selectedRating = intval($userReview['rating'] ?? 5); ?>
                                <?php for ($star = 5; $star >= 1; $star--): ?>
                                    <label class="rating-option">
                                        <input type="radio" name="rating" value="<?php echo $star; ?>" <?php echo $selectedRating === $star ? 'checked' : ''; ?> required>
                                        <span><?php echo renderStars($star); ?></span>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="review-field">
                            <label for="judul_review">Judul Ulasan</label>
                            <input type="text" id="judul_review" name="judul_review" maxlength="200" placeholder="Contoh: Besi kokoh dan sesuai deskripsi" value="<?php echo htmlspecialchars($userReview['judul_review'] ?? ''); ?>">
                        </div>

                        <div class="review-field review-field-full">
                            <label for="isi_review">Ceritakan pengalaman Anda</label>
                            <textarea id="isi_review" name="isi_review" rows="4" placeholder="Tulis kelebihan produk, kualitas, atau pengalaman pengiriman..." required><?php echo htmlspecialchars($userReview['isi_review'] ?? ''); ?></textarea>
                        </div>

                        <div class="review-form-footer">
                            <?php if ($userReview): ?>
                                <span class="review-status-badge">Status ulasan: <?php echo htmlspecialchars(ucfirst($userReview['status'])); ?></span>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary"><?php echo $userReview ? 'Simpan Perubahan' : 'Kirim Ulasan'; ?></button>
                        </div>
                    </form>
                </div>
            <?php elseif (isset($_SESSION['user_id'])): ?>
                <div class="review-empty-state">
                    <p>Anda bisa memberi ulasan setelah produk ini ada di pesanan yang berstatus <strong>diterima</strong>.</p>
                    <a href="riwayat.php" class="btn btn-secondary">Lihat Riwayat Pesanan</a>
                </div>
            <?php else: ?>
                <div class="review-empty-state">
                    <p>Masuk ke akun Anda untuk melihat riwayat pembelian dan menulis ulasan terverifikasi.</p>
                    <a href="login.php" class="btn btn-primary">Masuk untuk Review</a>
                </div>
            <?php endif; ?>

            <div class="review-list">
                <?php if (empty($approvedReviews)): ?>
                    <div class="review-empty-state">
                        <p>Belum ada ulasan publik untuk produk ini. Jadilah yang pertama setelah pembelian selesai.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($approvedReviews as $review): ?>
                        <article class="review-card">
                            <div class="review-card-top">
                                <div>
                                    <h4><?php echo htmlspecialchars($review['judul_review'] ?: 'Ulasan Pelanggan'); ?></h4>
                                    <span class="review-author"><?php echo htmlspecialchars($review['nama_lengkap']); ?> • <?php echo date('d M Y', strtotime($review['tanggal_dibuat'])); ?></span>
                                </div>
                                <span class="review-stars"><?php echo renderStars(intval($review['rating'])); ?></span>
                            </div>
                            <p><?php echo nl2br(htmlspecialchars($review['isi_review'] ?: 'Produk sesuai kebutuhan.')); ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="related-products-section">
            <h2>Produk Terkait</h2>
            <div class="related-products-grid">
                <?php if (empty($relatedProducts)): ?>
                    <p>Belum ada produk terkait lainnya.</p>
                <?php else: ?>
                    <?php foreach ($relatedProducts as $related): ?>
                        <a href="detail.php?id=<?php echo $related['id']; ?>" class="btn btn-outline" style="margin: 6px 6px 0 0; display: inline-flex;">
                            <?php echo htmlspecialchars($related['nama_produk']); ?> - Rp<?php echo number_format($related['harga'], 0, ',', '.'); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<div id="toast" class="toast">
    <span id="toastMessage"></span>
</div>

<script>
const isUserLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
const BUY_NOW_KEY = 'ironcore_buy_now';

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
    button.textContent = isActive ? '❤ Tersimpan di Wishlist' : '♡ Simpan ke Wishlist';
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

function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    toastMessage.textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2000);
}

function changeQty(delta) {
    const qtyInput = document.getElementById('qty');
    const max = parseInt(qtyInput.max || '1', 10);
    let current = parseInt(qtyInput.value || '1', 10);
    current += delta;
    if (current < 1) current = 1;
    if (current > max) current = max;
    qtyInput.value = current;
}

function buildCurrentProduct() {
    const qty = parseInt(document.getElementById('qty').value || '1', 10);

    return {
        id: <?php echo intval($product['id'] ?? 0); ?>,
        nama: <?php echo json_encode($product['nama_produk'] ?? ''); ?>,
        name: <?php echo json_encode($product['nama_produk'] ?? ''); ?>,
        harga: <?php echo intval($product['harga'] ?? 0); ?>,
        price: <?php echo intval($product['harga'] ?? 0); ?>,
        gambar: <?php echo json_encode((!empty($product['gambar_utama']) ? $product['gambar_utama'] : 'hollow.jfif')); ?>,
        kategori: <?php echo json_encode($product['nama_kategori'] ?? 'Produk'); ?>,
        stok: <?php echo intval($product['stok'] ?? 0); ?>,
        qty: qty
    };
}

async function addCurrentProductToCart() {
    if (!isUserLoggedIn) {
        window.location.href = 'login.php';
        return false;
    }

    const product = buildCurrentProduct();

    if (product.stok < 1) {
        showToast('Stok produk sedang habis');
        return false;
    }

    const cart = getCart();
    const existingItem = cart.find(item => Number(item.id) === Number(product.id));
    const nextQty = existingItem ? existingItem.qty + product.qty : product.qty;

    if (nextQty > product.stok) {
        showToast('Jumlah di keranjang sudah mencapai stok maksimal');
        return false;
    }

    const addButton = document.getElementById('addToCartBtn');
    if (addButton) {
        addButton.disabled = true;
    }

    try {
        await syncCartItemToDatabase(product.id, nextQty);

        if (existingItem) {
            existingItem.qty = nextQty;
        } else {
            cart.push(product);
        }

        saveCart(cart);
        showToast(product.nama + ' ditambahkan ke keranjang');
        return true;
    } catch (error) {
        showToast(error.message || 'Gagal menambahkan produk ke keranjang');
        return false;
    } finally {
        if (addButton) {
            addButton.disabled = false;
        }
    }
}

function buyNow() {
    if (!isUserLoggedIn) {
        window.location.href = 'login.php';
        return;
    }

    const product = buildCurrentProduct();

    if (product.stok < 1) {
        showToast('Stok produk sedang habis');
        return;
    }

    localStorage.setItem(BUY_NOW_KEY, JSON.stringify(product));
    window.location.href = 'checkout.php?mode=buynow';
}

document.addEventListener('DOMContentLoaded', function() {
    if (typeof updateCartBadge === 'function') {
        updateCartBadge();
    }

    syncCartWithDatabase().catch(() => {
        // Abaikan error sinkronisasi awal agar halaman detail tetap berjalan.
    });
});
</script>

<?php include 'partials/footer.php'; ?>
