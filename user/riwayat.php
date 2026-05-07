<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
requireLogin();

function renderStarsInline(int $rating): string
{
    $rating = max(0, min(5, $rating));
    return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
}

$pageTitle = 'Riwayat Pesanan';
$userId = intval($_SESSION['user_id']);
$search = sanitize(trim($_GET['search'] ?? ''));
$status = sanitize(trim($_GET['status'] ?? ''));
$pageSuccess = $_SESSION['success'] ?? null;
$pageErrors = $_SESSION['errors'] ?? [];

unset($_SESSION['success'], $_SESSION['errors']);

$where = "WHERE p.user_id = $userId";
if ($search !== '') {
    $where .= " AND p.nomor_pesanan LIKE '%$search%'";
}
if ($status !== '') {
    $where .= " AND p.status_pesanan = '$status'";
}

$orders = fetchAll("
    SELECT p.*,
           (
               SELECT GROUP_CONCAT(CONCAT(dp.nama_produk, ' x', dp.jumlah) SEPARATOR ', ')
               FROM detail_pesanan dp
               WHERE dp.pesanan_id = p.id
           ) AS ringkasan_produk
    FROM pesanan p
    $where
    ORDER BY p.tanggal_pesanan DESC
");

$orderItemsByOrder = [];
if (!empty($orders)) {
    $orderItems = fetchAll("
        SELECT dp.pesanan_id,
               dp.produk_id,
               dp.nama_produk,
               dp.harga_satuan,
               dp.jumlah,
               dp.subtotal,
               pr.gambar_utama,
               rv.id AS review_id,
               rv.rating AS review_rating,
               rv.judul_review,
               rv.isi_review,
               rv.status AS review_status
        FROM detail_pesanan dp
        INNER JOIN pesanan p ON p.id = dp.pesanan_id
        LEFT JOIN produk pr ON pr.id = dp.produk_id
        LEFT JOIN reviews rv ON rv.id = (
            SELECT r2.id
            FROM reviews r2
            WHERE r2.user_id = $userId AND r2.produk_id = dp.produk_id
            ORDER BY r2.id DESC
            LIMIT 1
        )
        WHERE p.user_id = $userId
        ORDER BY dp.pesanan_id DESC, dp.id ASC
    ");

    foreach ($orderItems as $item) {
        $orderItemsByOrder[intval($item['pesanan_id'])][] = $item;
    }
}

$statusClassMap = [
    'menunggu_konfirmasi' => 'status-pending',
    'diproses' => 'status-diproses',
    'dikirim' => 'status-dikirim',
    'diterima' => 'status-selesai',
    'dibatalkan' => 'status-batal',
    'belum_bayar' => 'status-pending',
    'pending' => 'status-pending',
    'lunas' => 'status-selesai',
    'disetujui' => 'status-selesai',
    'ditolak' => 'status-batal',
];

include 'partials/header.php';
include 'partials/navbar.php';
?>

<link rel="stylesheet" href="../assets/css/riwayat.css?v=20260331-1">

<div class="container riwayat-shell">
    <section class="riwayat-hero-card">
        <div>
            <span class="riwayat-kicker">Area Akun</span>
            <h1>Riwayat Pesanan</h1>
            <p>Lihat seluruh pesanan Anda, pantau statusnya, dan beri ulasan untuk produk yang sudah diterima.</p>
        </div>
    </section>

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

    <div class="riwayat-filters">
        <form method="GET">
            <div class="filter-row">
                <input type="text" name="search" class="filter-input" placeholder="Cari nomor pesanan..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                <select name="status" class="filter-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu_konfirmasi" <?php echo $status === 'menunggu_konfirmasi' ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                    <option value="diproses" <?php echo $status === 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                    <option value="dikirim" <?php echo $status === 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                    <option value="diterima" <?php echo $status === 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                    <option value="dibatalkan" <?php echo $status === 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="filter-buttons">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <?php if (empty($orders)): ?>
        <div class="empty-riwayat">
            <p>Belum ada riwayat pesanan.</p>
            <p>Setelah checkout berhasil, data akan muncul di halaman ini.</p>
            <a href="katalog.php" class="btn btn-primary">Lihat Katalog</a>
        </div>
    <?php else: ?>
        <div class="order-list">
            <?php foreach ($orders as $order): ?>
                <?php
                    $statusKey = $order['status_pesanan'];
                    $paymentKey = $order['status_pembayaran'];
                    $statusClass = $statusClassMap[$statusKey] ?? 'status-pending';
                    $paymentClass = $statusClassMap[$paymentKey] ?? 'status-pending';
                    $itemsForOrder = $orderItemsByOrder[intval($order['id'])] ?? [];
                ?>
                <article class="order-card" id="order-<?php echo intval($order['id']); ?>">
                    <div class="order-card-top">
                        <div>
                            <span class="order-label">Nomor Pesanan</span>
                            <h3 class="order-number"><?php echo htmlspecialchars($order['nomor_pesanan']); ?></h3>
                        </div>
                        <div class="order-status-stack">
                            <span class="order-status <?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $statusKey))); ?>
                            </span>
                            <span class="order-status <?php echo $paymentClass; ?> payment-pill">
                                Bayar: <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $paymentKey))); ?>
                            </span>
                        </div>
                    </div>

                    <div class="order-card-grid">
                        <div class="order-meta-box">
                            <span>Tanggal Pesanan</span>
                            <strong><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($order['tanggal_pesanan']))); ?></strong>
                        </div>
                        <div class="order-meta-box">
                            <span>Total Pembayaran</span>
                            <strong>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></strong>
                        </div>
                        <div class="order-meta-box order-meta-wide">
                            <span>Produk Dipesan</span>
                            <p><?php echo htmlspecialchars($order['ringkasan_produk'] ?: '-'); ?></p>
                        </div>
                    </div>

                    <?php if (!empty($itemsForOrder)): ?>
                        <div class="order-items-section">
                            <div class="order-section-heading">
                                <h4>Item Pesanan</h4>
                                <span><?php echo count($itemsForOrder); ?> produk</span>
                            </div>

                            <div class="order-item-list">
                                <?php foreach ($itemsForOrder as $item): ?>
                                    <div class="order-item-card">
                                        <div class="order-item-main">
                                            <img
                                                src="<?php echo !empty($item['gambar_utama']) ? '../uploads/produk/' . htmlspecialchars($item['gambar_utama']) : '../assets/images/hollow.jfif'; ?>"
                                                alt="<?php echo htmlspecialchars($item['nama_produk']); ?>"
                                                class="order-item-thumb"
                                                onerror="this.src='../assets/images/hollow.jfif'"
                                            >

                                            <div class="order-item-info">
                                                <a href="detail.php?id=<?php echo intval($item['produk_id']); ?>" class="order-item-title">
                                                    <?php echo htmlspecialchars($item['nama_produk']); ?>
                                                </a>
                                                <div class="order-item-meta">
                                                    <?php echo intval($item['jumlah']); ?> x Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?>
                                                    <span>•</span>
                                                    <strong>Subtotal Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></strong>
                                                </div>

                                                <?php if (!empty($item['review_id'])): ?>
                                                    <div class="review-preview-pill">
                                                        <?php echo renderStarsInline(intval($item['review_rating'])); ?>
                                                        <span>• Status <?php echo htmlspecialchars(str_replace('_', ' ', $item['review_status'])); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <a href="detail.php?id=<?php echo intval($item['produk_id']); ?>#ulasan-pelanggan" class="order-item-link">Lihat Produk</a>
                                        </div>

                                        <?php if ($statusKey === 'diterima'): ?>
                                            <details class="review-panel" <?php echo empty($item['review_id']) ? 'open' : ''; ?>>
                                                <summary><?php echo !empty($item['review_id']) ? 'Edit ulasan produk ini' : 'Tulis ulasan produk ini'; ?></summary>

                                                <form action="../process/review_process.php" method="POST" class="review-form">
                                                    <input type="hidden" name="produk_id" value="<?php echo intval($item['produk_id']); ?>">
                                                    <input type="hidden" name="pesanan_id" value="<?php echo intval($order['id']); ?>">
                                                    <input type="hidden" name="redirect_to" value="../user/riwayat.php#order-<?php echo intval($order['id']); ?>">

                                                    <div class="review-field">
                                                        <label>Rating</label>
                                                        <div class="rating-selector">
                                                            <?php $selectedRating = intval($item['review_rating'] ?? 5); ?>
                                                            <?php for ($star = 5; $star >= 1; $star--): ?>
                                                                <label class="rating-option">
                                                                    <input type="radio" name="rating" value="<?php echo $star; ?>" <?php echo $selectedRating === $star ? 'checked' : ''; ?> required>
                                                                    <span><?php echo renderStarsInline($star); ?></span>
                                                                </label>
                                                            <?php endfor; ?>
                                                        </div>
                                                    </div>

                                                    <div class="review-field">
                                                        <label for="judul_review_<?php echo intval($order['id']); ?>_<?php echo intval($item['produk_id']); ?>">Judul Ulasan</label>
                                                        <input type="text" id="judul_review_<?php echo intval($order['id']); ?>_<?php echo intval($item['produk_id']); ?>" name="judul_review" maxlength="200" placeholder="Contoh: Kualitas bagus dan rapih" value="<?php echo htmlspecialchars($item['judul_review'] ?? ''); ?>">
                                                    </div>

                                                    <div class="review-field">
                                                        <label for="isi_review_<?php echo intval($order['id']); ?>_<?php echo intval($item['produk_id']); ?>">Isi Ulasan</label>
                                                        <textarea id="isi_review_<?php echo intval($order['id']); ?>_<?php echo intval($item['produk_id']); ?>" name="isi_review" rows="4" placeholder="Bagikan pengalaman Anda memakai produk ini..." required><?php echo htmlspecialchars($item['isi_review'] ?? ''); ?></textarea>
                                                    </div>

                                                    <div class="review-form-footer">
                                                        <span class="review-note">Ulasan dari pembeli terverifikasi akan langsung tampil di detail produk.</span>
                                                        <button type="submit" class="btn btn-primary"><?php echo !empty($item['review_id']) ? 'Perbarui Ulasan' : 'Kirim Ulasan'; ?></button>
                                                    </div>
                                                </form>
                                            </details>
                                        <?php else: ?>
                                            <div class="review-note">Ulasan bisa diberikan setelah pesanan berstatus <strong>diterima</strong>.</div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>
