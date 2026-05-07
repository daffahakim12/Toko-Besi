<?php
require_once '../functions/auth.php';
requireLogin();

$pageTitle = 'Checkout';
include 'partials/header.php';
include 'partials/navbar.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'cart';
?>

<link rel="stylesheet" href="../assets/css/checkout.css?v=3">

<div class="container checkout-page">
    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div class="info-banner info-banner-danger" style="margin-bottom: 18px;">
            <div>
                <strong>Checkout gagal diproses</strong>
                <span><?php echo htmlspecialchars(implode(' ', $_SESSION['errors'])); ?></span>
            </div>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="home.php">Beranda</a>
        <span>/</span>
        <a href="katalog.php">Katalog</a>
        <span>/</span>
        <a href="cart.php">Keranjang</a>
        <span>/</span>
        <strong>Checkout</strong>
    </nav>

    <section class="checkout-hero checkout-hero-compact">
        <div class="hero-content">
            <span class="hero-badge">Checkout Aman</span>
            <h1>Selesaikan Pesanan Anda</h1>
            <div class="hero-meta">
                <span class="hero-pill"><?php echo $mode === 'buynow' ? 'Beli Sekarang' : 'Dari Keranjang'; ?></span>
                <span class="hero-pill">Estimasi proses 1-2 hari kerja</span>
            </div>
        </div>

        <div class="checkout-steps" aria-label="Progress checkout">
            <div class="step-item done">
                <span class="step-number">1</span>
                <div class="step-info">
                    <strong>Keranjang</strong>
                    <small>Review produk</small>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step-item active">
                <span class="step-number">2</span>
                <div class="step-info">
                    <strong>Checkout</strong>
                    <small>Alamat & pembayaran</small>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
                <span class="step-number">3</span>
                <div class="step-info">
                    <strong>Konfirmasi</strong>
                    <small>Pesanan diproses</small>
                </div>
            </div>
        </div>
    </section>

    <form method="POST" action="../functions/order.php" id="checkoutForm">
        <div class="info-banner info-banner-info checkout-callout">
            <div>
                <strong>Lengkapi detail pesanan</strong>
                <span>Isi data penerima, pilih pengiriman, lalu tentukan metode pembayaran untuk melanjutkan checkout.</span>
            </div>
        </div>

        <div class="checkout-grid">
            <div class="checkout-form">
                <div class="form-section section-highlight">
                    <div class="section-header">
                        <div>
                            <span class="section-kicker">Data Penerima</span>
                            <h3>Informasi Pelanggan</h3>
                        </div>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-group">
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-primary">*</span></label>
                            <input type="text" name="nama" id="nama" class="form-input" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-group">
                            <label for="telepon" class="form-label">Nomor Telepon <span class="text-primary">*</span></label>
                            <input type="tel" name="telepon" id="telepon" class="form-input" placeholder="08xxxxxxxxxx" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email <span class="text-primary">*</span></label>
                        <input type="email" name="email" id="email" class="form-input" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="form-section section-highlight">
                    <div class="section-header">
                        <div>
                            <span class="section-kicker">Alamat Pengiriman</span>
                            <h3>Lokasi Tujuan</h3>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat Lengkap <span class="text-primary">*</span></label>
                        <textarea name="alamat" id="alamat" class="form-textarea" placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-group">
                            <label for="kota" class="form-label">Kota <span class="text-primary">*</span></label>
                            <input type="text" name="kota" id="kota" class="form-input" placeholder="Jakarta Pusat" required>
                        </div>

                        <div class="form-group">
                            <label for="kode_pos" class="form-label">Kode Pos <span class="text-primary">*</span></label>
                            <input type="text" name="kode_pos" id="kode_pos" class="form-input" placeholder="10210" required>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-header">
                        <div>
                            <span class="section-kicker">Pengiriman</span>
                            <h3>Metode & Ongkir</h3>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="pengiriman" class="form-label">Pilih Pengiriman <span class="text-primary">*</span></label>
                        <select name="pengiriman" id="pengiriman" class="form-select" required>
                            <option value="">Pilih Metode Pengiriman</option>
                            <option value="jne">JNE Reguler</option>
                            <option value="tiki">TIKI</option>
                            <option value="pos">POS Indonesia</option>
                            <option value="ambil">Ambil di Toko - Rp0</option>
                        </select>
                    </div>

                    <div class="form-group" id="provinceContainer" style="display: none;">
                        <label for="province" class="form-label">Provinsi Tujuan</label>
                        <select name="province" id="province" class="form-select">
                            <option value="">Pilih Provinsi</option>
                        </select>
                    </div>

                    <div class="form-group" id="cityContainer" style="display: none;">
                        <label for="city" class="form-label">Kota Tujuan</label>
                        <select name="city" id="city" class="form-select">
                            <option value="">Pilih Kota</option>
                        </select>
                    </div>

                    <div class="info-banner info-banner-info" id="shippingInfoBanner">
                        <div>
                            <strong>Info Pengiriman</strong>
                            <span id="shippingInfoText">Pilih metode pengiriman untuk melihat estimasi waktu.</span>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-header">
                        <div>
                            <span class="section-kicker">Pembayaran</span>
                            <h3>Pilih Metode Bayar</h3>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="pembayaran" class="form-label">Metode Pembayaran <span class="text-primary">*</span></label>
                        <select name="pembayaran" id="pembayaran" class="form-select" required>
                            <option value="">Pilih Metode Pembayaran</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="cod">COD (Bayar di Tempat)</option>
                            <option value="ewallet">E-Wallet</option>
                        </select>
                    </div>

                    <div class="form-group" id="bankContainer" style="display: none;">
                        <label for="bank" class="form-label">Pilih Bank <span class="text-primary">*</span></label>
                        <select name="bank" id="bank" class="form-select">
                            <option value="">Pilih Bank Tujuan</option>
                            <option value="bca">BCA</option>
                            <option value="bri">BRI</option>
                            <option value="bni">BNI</option>
                            <option value="mandiri">Mandiri</option>
                        </select>
                    </div>

                    <div class="form-group" id="ewalletContainer" style="display: none;">
                        <label for="ewallet" class="form-label">Pilih E-Wallet <span class="text-primary">*</span></label>
                        <select name="ewallet" id="ewallet" class="form-select">
                            <option value="">Pilih E-Wallet</option>
                            <option value="gopay">GoPay</option>
                            <option value="ovo">OVO</option>
                            <option value="dana">DANA</option>
                            <option value="shopeepay">ShopeePay</option>
                        </select>
                    </div>

                    <div class="info-banner info-banner-warning" id="paymentInfoBanner">
                        <div>
                            <strong>Info Pembayaran</strong>
                            <span id="paymentInfoText">Pilih metode pembayaran untuk melanjutkan checkout.</span>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="checkout-summary">
                <div class="summary-header">
                    <div>
                        <span class="summary-badge">Ringkasan Pesanan</span>
                        <h3>Total Pembayaran</h3>
                    </div>
                </div>

                <div class="summary-items" id="summaryItems"></div>

                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong id="summarySubtotal">Rp0</strong>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <strong id="summaryOngkir">Rp0</strong>
                    </div>
                    <div class="summary-row summary-row-total">
                        <span>Total Pembayaran</span>
                        <strong id="summaryTotal">Rp0</strong>
                    </div>
                </div>

                <div class="summary-note">
                    <div>
                        <strong>Catatan Penting</strong>
                        <p>Pastikan alamat dan metode pembayaran sudah benar sebelum membuat pesanan.</p>
                    </div>
                </div>
            </aside>
        </div>

        <input type="hidden" name="checkout_mode" id="checkout_mode" value="<?php echo htmlspecialchars($mode); ?>">
        <input type="hidden" name="checkout_items" id="checkout_items" value="">
        <input type="hidden" name="subtotal" id="subtotal_input" value="0">
        <input type="hidden" name="ongkir" id="ongkir_input" value="0">
        <input type="hidden" name="total" id="total_input" value="0">

        <div class="checkout-actions">
            <div class="action-buttons">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='cart.php'">
                    <span class="btn-label">Kembali ke Keranjang</span>
                </button>
                <button type="submit" class="btn btn-primary">
                    <span class="btn-label">Buat Pesanan</span>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
const CART_KEY = 'ironcore_cart';
const BUY_NOW_KEY = 'ironcore_buy_now';
const checkoutMode = '<?php echo htmlspecialchars($mode); ?>';

const shippingCosts = {
    jne: 18000,
    tiki: 20000,
    pos: 15000,
    ambil: 0
};

function getCart() {
    const cart = localStorage.getItem(CART_KEY);
    return cart ? JSON.parse(cart) : [];
}

function getBuyNowItem() {
    const item = localStorage.getItem(BUY_NOW_KEY);
    return item ? JSON.parse(item) : null;
}

function formatRupiah(value) {
    return 'Rp' + Number(value).toLocaleString('id-ID');
}

function getCheckoutItems() {
    if (checkoutMode === 'buynow') {
        const item = getBuyNowItem();
        return item ? [item] : [];
    }
    return getCart();
}

function getSelectedShippingCost() {
    const shipping = document.getElementById('pengiriman').value;
    return shippingCosts[shipping] || 0;
}

function renderSummary() {
    const items = getCheckoutItems();
    const summaryItems = document.getElementById('summaryItems');

    if (!items.length) {
        summaryItems.innerHTML = `
            <div class="summary-empty">
                <strong>Keranjang kosong</strong>
                <p>Tidak ada produk untuk checkout. Silakan tambahkan produk lebih dulu.</p>
            </div>
        `;

        document.getElementById('summarySubtotal').textContent = 'Rp0';
        document.getElementById('summaryOngkir').textContent = 'Rp0';
        document.getElementById('summaryTotal').textContent = 'Rp0';
        document.getElementById('checkout_items').value = '[]';
        document.getElementById('subtotal_input').value = 0;
        document.getElementById('ongkir_input').value = 0;
        document.getElementById('total_input').value = 0;
        return;
    }

    let subtotal = 0;
    let html = '';

    items.forEach(item => {
        const itemTotal = item.harga * item.qty;
        subtotal += itemTotal;

        html += `
            <div class="summary-product">
                <div class="summary-product-info">
                    <strong>${item.nama}</strong>
                    <small>${item.qty} x ${formatRupiah(item.harga)}</small>
                </div>
                <div class="summary-product-total">${formatRupiah(itemTotal)}</div>
            </div>
        `;
    });

    const ongkir = getSelectedShippingCost();
    const total = subtotal + ongkir;

    summaryItems.innerHTML = html;
    document.getElementById('summarySubtotal').textContent = formatRupiah(subtotal);
    document.getElementById('summaryOngkir').textContent = formatRupiah(ongkir);
    document.getElementById('summaryTotal').textContent = formatRupiah(total);
    document.getElementById('checkout_items').value = JSON.stringify(items);
    document.getElementById('subtotal_input').value = subtotal;
    document.getElementById('ongkir_input').value = ongkir;
    document.getElementById('total_input').value = total;
}

function handleShippingChange() {
    const shipping = document.getElementById('pengiriman').value;
    const provinceContainer = document.getElementById('provinceContainer');
    const cityContainer = document.getElementById('cityContainer');
    const shippingInfoBanner = document.getElementById('shippingInfoBanner');
    const shippingInfoText = document.getElementById('shippingInfoText');

    if (shipping === 'ambil') {
        provinceContainer.style.display = 'none';
        cityContainer.style.display = 'none';
        shippingInfoBanner.className = 'info-banner info-banner-success';
        shippingInfoText.textContent = 'Ambil di toko dipilih - Pesanan siap diambil dalam 1 hari kerja.';
    } else if (shipping) {
        provinceContainer.style.display = 'block';
        cityContainer.style.display = 'block';
        loadProvinces();
        shippingInfoBanner.className = 'info-banner info-banner-info';
        shippingInfoText.textContent = 'Pilih provinsi dan kota untuk menghitung ongkir.';
    } else {
        provinceContainer.style.display = 'none';
        cityContainer.style.display = 'none';
        shippingInfoBanner.className = 'info-banner info-banner-info';
        shippingInfoText.textContent = 'Pilih metode pengiriman untuk melihat estimasi waktu.';
    }

    renderSummary();
}

function handlePaymentChange() {
    const pembayaran = document.getElementById('pembayaran').value;
    const bankContainer = document.getElementById('bankContainer');
    const ewalletContainer = document.getElementById('ewalletContainer');
    const bankSelect = document.getElementById('bank');
    const ewalletSelect = document.getElementById('ewallet');
    const paymentInfoBanner = document.getElementById('paymentInfoBanner');
    const paymentInfoText = document.getElementById('paymentInfoText');

    bankContainer.style.display = 'none';
    ewalletContainer.style.display = 'none';
    bankSelect.required = false;
    ewalletSelect.required = false;
    bankSelect.value = '';
    ewalletSelect.value = '';

    if (pembayaran === 'transfer') {
        bankContainer.style.display = 'block';
        bankSelect.required = true;
        paymentInfoBanner.className = 'info-banner info-banner-info';
        paymentInfoText.textContent = 'Pilih bank tujuan transfer untuk melihat detail pembayaran.';
    } else if (pembayaran === 'ewallet') {
        ewalletContainer.style.display = 'block';
        ewalletSelect.required = true;
        paymentInfoBanner.className = 'info-banner info-banner-info';
        paymentInfoText.textContent = 'Pilih e-wallet yang akan digunakan untuk pembayaran.';
    } else if (pembayaran === 'cod') {
        paymentInfoBanner.className = 'info-banner info-banner-success';
        paymentInfoText.textContent = 'Pembayaran dilakukan saat barang diterima. Ongkir tetap berlaku.';
    } else {
        paymentInfoBanner.className = 'info-banner info-banner-warning';
        paymentInfoText.textContent = 'Pilih metode pembayaran untuk melanjutkan checkout.';
    }
}

document.getElementById('pengiriman').addEventListener('change', handleShippingChange);
document.getElementById('pembayaran').addEventListener('change', handlePaymentChange);

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const submitBtn = document.querySelector('.btn-primary');
    const items = getCheckoutItems();
    const pembayaran = document.getElementById('pembayaran').value;
    const bank = document.getElementById('bank').value;
    const ewallet = document.getElementById('ewallet').value;
    const pengiriman = document.getElementById('pengiriman').value;

    clearFormErrors();

    if (!items.length) {
        e.preventDefault();
        showFormError('Tidak ada item untuk diproses di checkout.');
        return;
    }

    if (!pengiriman) {
        e.preventDefault();
        showFormError('Silakan pilih metode pengiriman.');
        highlightField('pengiriman');
        return;
    }

    if (!pembayaran) {
        e.preventDefault();
        showFormError('Silakan pilih metode pembayaran.');
        highlightField('pembayaran');
        return;
    }

    if (pembayaran === 'transfer' && !bank) {
        e.preventDefault();
        showFormError('Silakan pilih bank untuk transfer.');
        highlightField('bank');
        return;
    }

    if (pembayaran === 'ewallet' && !ewallet) {
        e.preventDefault();
        showFormError('Silakan pilih e-wallet.');
        highlightField('ewallet');
        return;
    }

    const requiredFields = ['nama', 'telepon', 'email', 'alamat', 'kota', 'kode_pos'];
    for (const field of requiredFields) {
        const element = document.getElementById(field);
        if (!element.value.trim()) {
            e.preventDefault();
            const label = element.closest('.form-group')?.querySelector('.form-label')?.textContent || field;
            showFormError(`Field ${label.replace('*', '').trim()} wajib diisi.`);
            highlightField(field);
            return;
        }
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="btn-label">Memproses Pesanan...</span>';
});

function clearFormErrors() {
    const fields = document.querySelectorAll('.form-input, .form-textarea, .form-select');
    fields.forEach(field => field.classList.remove('error'));

    const errorBanner = document.getElementById('formErrorBanner');
    if (errorBanner) {
        errorBanner.style.display = 'none';
    }
}

function showFormError(message) {
    let errorBanner = document.getElementById('formErrorBanner');
    if (!errorBanner) {
        errorBanner = document.createElement('div');
        errorBanner.id = 'formErrorBanner';
        errorBanner.className = 'info-banner info-banner-danger';
        errorBanner.innerHTML = `
            <div>
                <strong>Error validasi</strong>
                <span id="errorMessage">${message}</span>
            </div>
        `;
        const form = document.getElementById('checkoutForm');
        form.insertBefore(errorBanner, form.firstChild);
    } else {
        document.getElementById('errorMessage').textContent = message;
        errorBanner.style.display = 'flex';
    }

    errorBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function highlightField(fieldId) {
    const field = document.getElementById(fieldId);
    if (field) {
        field.classList.add('error');
        field.focus();
        field.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

async function loadProvinces() {
    const provinceSelect = document.getElementById('province');
    provinceSelect.innerHTML = '<option value="">Memuat provinsi...</option>';

    try {
        const response = await fetch('../api/shipping.php?action=provinces');
        const data = await response.json();

        if (data.success) {
            provinceSelect.innerHTML = '<option value="">Pilih Provinsi</option>';
            data.results.forEach(province => {
                provinceSelect.innerHTML += `<option value="${province.province_id}">${province.province}</option>`;
            });
        } else {
            provinceSelect.innerHTML = `<option value="">Gagal memuat provinsi: ${data.message}</option>`;
        }
    } catch (error) {
        provinceSelect.innerHTML = '<option value="">Gagal memuat provinsi</option>';
    }
}

async function loadCities() {
    const provinceId = document.getElementById('province').value;
    const citySelect = document.getElementById('city');
    citySelect.innerHTML = '<option value="">Memuat kota...</option>';

    if (!provinceId) {
        citySelect.innerHTML = '<option value="">Pilih provinsi terlebih dahulu</option>';
        return;
    }

    try {
        const response = await fetch(`../api/shipping.php?action=cities&province=${provinceId}`);
        const data = await response.json();

        if (data.success) {
            citySelect.innerHTML = '<option value="">Pilih Kota</option>';
            data.results.forEach(city => {
                citySelect.innerHTML += `<option value="${city.city_id}">${city.city_name}</option>`;
            });
        } else {
            citySelect.innerHTML = `<option value="">Gagal memuat kota: ${data.message}</option>`;
        }
    } catch (error) {
        citySelect.innerHTML = '<option value="">Gagal memuat kota</option>';
    }
}

async function updateShippingCost() {
    const cityId = document.getElementById('city').value;
    const courier = document.getElementById('pengiriman').value;

    if (!cityId || !courier || courier === 'ambil') {
        renderSummary();
        return;
    }

    // Hitung berat total dari checkout items
    const items = getCheckoutItems();
    const totalWeight = items.reduce((sum, item) => sum + (item.berat * item.qty), 0);

    try {
        const response = await fetch(`../api/shipping.php?action=cost&destination_city_id=${cityId}&weight=${totalWeight}&courier=${courier}`);
        const data = await response.json();

        if (data.success) {
            // Update shippingCosts dinamis
            shippingCosts[courier] = data.cost;
            document.getElementById('shippingInfoText').textContent = `${courier.toUpperCase()} ke kota yang dipilih - Ongkir: Rp${data.cost.toLocaleString('id-ID')}`;
        } else {
            // Fallback
            shippingCosts[courier] = data.fallback_cost || 0;
            document.getElementById('shippingInfoText').textContent = `Ongkir: Rp${shippingCosts[courier].toLocaleString('id-ID')}`;
        }
    } catch (error) {
        console.error('Error fetching shipping cost:', error);
        // Gunakan template default
    }

    renderSummary();
}

document.addEventListener('DOMContentLoaded', function() {
    renderSummary();
    handleShippingChange();
    handlePaymentChange();

    // Event listeners untuk dropdown
    document.getElementById('province').addEventListener('change', loadCities);
    document.getElementById('city').addEventListener('change', updateShippingCost);
    document.getElementById('pengiriman').addEventListener('change', function() {
        handleShippingChange();
        updateShippingCost();
    });
});
</script>

<?php include 'partials/footer.php'; ?>
