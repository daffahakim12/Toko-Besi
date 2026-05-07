<?php
$pageTitle = 'Keranjang Belanja';
include 'partials/header.php';
include 'partials/navbar.php';
?>

<link rel="stylesheet" href="../assets/css/cart.css">
<link rel="stylesheet" href="../assets/css/toast.css">

<div class="container">
    <div class="cart-header">
        <h1>Keranjang Belanja</h1>
    </div>

    <div id="cartContent">
        <!-- Cart content will be loaded by JavaScript -->
    </div>
</div>

<!-- Toast Notification -->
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
    renderCart();
}

async function syncCartItemToDatabase(productId, quantity) {
    if (!isUserLoggedIn) {
        return;
    }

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

async function syncRemoveCartItem(productId) {
    if (!isUserLoggedIn) {
        return;
    }

    const response = await fetch(`../process/cart_process.php?action=remove&produk_id=${productId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    });

    const result = await response.json().catch(() => ({
        success: false,
        message: 'Respon server tidak valid'
    }));

    if (!response.ok || !result.success) {
        throw new Error(result.message || 'Gagal menghapus item keranjang');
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

function updateCartBadge() {
    const cart = getCart();
    const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    const badge = document.getElementById('cartBadge');

    if (badge) {
        if (totalItems > 0) {
            badge.textContent = totalItems;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }
}

function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    toastMessage.textContent = message;
    toast.classList.add('show');

    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function renderCart() {
    const cart = getCart();
    const cartContent = document.getElementById('cartContent');

    if (cart.length === 0) {
        cartContent.innerHTML = `
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Keranjang Anda Kosong</h2>
                <p>Yuk mulai belanja dan isi keranjang Anda dengan produk berkualitas!</p>
                <a href="katalog.php" class="btn btn-primary">Mulai Belanja</a>
            </div>
        `;
        return;
    }

    const subtotal = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
    const ongkir = 0;
    const total = subtotal + ongkir;

    let cartHTML = '<div class="cart-container">';

    cartHTML += '<div class="cart-items">';
    cart.forEach(item => {
        const itemName = item.nama || item.name || 'Produk';
        const itemPrice = Number(item.harga ?? item.price ?? 0);
        const itemCategory = item.kategori || item.category || 'Produk';
        const itemStock = Number(item.stok ?? item.stock ?? 0);
        const imageValue = item.gambar || item.image || 'hollow.jfif';
        const defaultAssets = ['hollow.jfif', 'plat strip.jfif', 'IronCore2.png'];
        const imageSrc = imageValue.includes('/')
            ? imageValue
            : (defaultAssets.includes(imageValue)
                ? `../assets/images/${imageValue}`
                : `../uploads/produk/${imageValue}`);
        const subtotal_item = itemPrice * item.qty;

        cartHTML += `
            <div class="cart-item">
                <input type="checkbox" class="item-checkbox" checked onchange="updateTotal()">
                <img src="${imageSrc}" alt="${itemName}" class="item-image" onerror="this.src='../assets/images/hollow.jfif'">
                <div class="item-details">
                    <a href="detail.php?id=${item.id}" class="item-name">${itemName}</a>
                    <span class="item-category">${itemCategory}</span>
                    <div class="item-price">Rp${itemPrice.toLocaleString('id-ID')}</div>
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="changeQuantity(${item.id}, -1)">-</button>
                        <input type="number" class="quantity-input" value="${item.qty}" min="1" max="${itemStock}" onchange="updateQuantity(${item.id}, this.value)">
                        <button class="quantity-btn" onclick="changeQuantity(${item.id}, 1)">+</button>
                        <span class="stock-badge">Stok: ${itemStock}</span>
                    </div>
                    <div class="item-subtotal">Rp${subtotal_item.toLocaleString('id-ID')}</div>
                </div>
                <div class="item-actions">
                    <button class="delete-btn" onclick="removeItem(${item.id})">Hapus</button>
                </div>
            </div>
        `;
    });
    cartHTML += '</div>';

    cartHTML += `
        <div class="cart-summary">
            <div class="summary-title">Ringkasan Belanja</div>
            <div class="summary-row">
                <span class="summary-label">Subtotal (${cart.length} produk)</span>
                <span class="summary-value">Rp${subtotal.toLocaleString('id-ID')}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Ongkos Kirim</span>
                <span class="summary-value">Rp${ongkir.toLocaleString('id-ID')}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Total</span>
                <span class="summary-value">Rp${total.toLocaleString('id-ID')}</span>
            </div>
            <button class="checkout-btn" onclick="checkout()">Checkout</button>
            <a href="katalog.php" class="continue-shopping">Lanjut Belanja</a>
        </div>
    `;

    cartHTML += '</div>';
    cartContent.innerHTML = cartHTML;
}

async function changeQuantity(id, delta) {
    const cart = getCart();
    const item = cart.find(item => Number(item.id) === Number(id));
    if (!item) return;

    let newQty = item.qty + delta;
    if (newQty < 1) newQty = 1;
    if (newQty > item.stok) newQty = item.stok;

    try {
        await syncCartItemToDatabase(id, newQty);
        item.qty = newQty;
        saveCart(cart);
    } catch (error) {
        showToast(error.message || 'Gagal memperbarui jumlah produk');
    }
}

async function updateQuantity(id, qty) {
    const cart = getCart();
    const item = cart.find(item => Number(item.id) === Number(id));
    if (!item) return;

    const newQty = parseInt(qty, 10);
    if (Number.isNaN(newQty) || newQty < 1 || newQty > item.stok) {
        renderCart();
        return;
    }

    try {
        await syncCartItemToDatabase(id, newQty);
        item.qty = newQty;
        saveCart(cart);
    } catch (error) {
        showToast(error.message || 'Gagal memperbarui jumlah produk');
    }
}

function updateTotal() {
    const checkedItems = document.querySelectorAll('.cart-item input[type="checkbox"]:checked');
    let total = 0;

    checkedItems.forEach(checkbox => {
        const item = checkbox.closest('.cart-item');
        const subtotal = parseInt(item.querySelector('.item-subtotal').textContent.replace(/[^\d]/g, ''), 10);
        total += subtotal;
    });

    const totalElement = document.querySelector('.summary-value:last-child');
    if (totalElement) {
        totalElement.textContent = 'Rp' + total.toLocaleString('id-ID');
    }
}

async function removeItem(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus item ini dari keranjang?')) return;

    try {
        await syncRemoveCartItem(id);

        let cart = getCart();
        cart = cart.filter(item => Number(item.id) !== Number(id));
        saveCart(cart);
        showToast('Produk berhasil dihapus dari keranjang');
    } catch (error) {
        showToast(error.message || 'Gagal menghapus item keranjang');
    }
}

function checkout() {
    const checkedItems = document.querySelectorAll('.cart-item input[type="checkbox"]:checked');
    if (checkedItems.length === 0) {
        alert('Pilih minimal satu produk untuk checkout');
        return;
    }

    window.location.href = 'checkout.php?mode=cart';
}

document.addEventListener('DOMContentLoaded', function() {
    renderCart();
    updateCartBadge();

    syncCartWithDatabase().catch(() => {
        // Abaikan error sinkronisasi awal agar keranjang tetap bisa dibuka.
    });
});
</script>

<?php include 'partials/footer.php'; ?>