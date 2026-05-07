<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

requireLogin();

function redirectBackToCheckout(array $errors): void
{
    $_SESSION['errors'] = $errors;
    header('Location: ../user/checkout.php');
    exit;
}

function formatRupiah(float $amount): string
{
    return 'Rp' . number_format($amount, 0, ',', '.');
}

function escapeText($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$shippingMap = [
    'jne' => ['label' => 'JNE Reguler', 'cost' => 18000],
    'tiki' => ['label' => 'TIKI', 'cost' => 20000],
    'pos' => ['label' => 'POS Indonesia', 'cost' => 15000],
    'ambil' => ['label' => 'Ambil di Toko', 'cost' => 0],
];

$paymentMap = [
    'transfer' => 'Transfer Bank',
    'cod' => 'COD (Bayar di Tempat)',
    'ewallet' => 'E-Wallet',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_SESSION['user_id']);
    $nama = sanitize(trim($_POST['nama'] ?? ''));
    $telepon = sanitize(trim($_POST['telepon'] ?? ''));
    $email = sanitize(trim($_POST['email'] ?? ''));
    $alamat = sanitize(trim($_POST['alamat'] ?? ''));
    $kota = sanitize(trim($_POST['kota'] ?? ''));
    $kode_pos = sanitize(trim($_POST['kode_pos'] ?? ''));
    $pengiriman = trim($_POST['pengiriman'] ?? '');
    $pembayaran = trim($_POST['pembayaran'] ?? '');
    $bank = sanitize(trim($_POST['bank'] ?? ''));
    $ewallet = sanitize(trim($_POST['ewallet'] ?? ''));
    $checkoutMode = trim($_POST['checkout_mode'] ?? 'cart');
    $submittedItems = json_decode($_POST['checkout_items'] ?? '[]', true);

    $errors = [];

    if ($nama === '') $errors[] = 'Nama lengkap wajib diisi';
    if ($telepon === '') $errors[] = 'Nomor telepon wajib diisi';
    if ($email === '') $errors[] = 'Email wajib diisi';
    if ($alamat === '') $errors[] = 'Alamat wajib diisi';
    if ($kota === '') $errors[] = 'Kota wajib diisi';
    if ($kode_pos === '') $errors[] = 'Kode pos wajib diisi';
    if (!isset($shippingMap[$pengiriman])) $errors[] = 'Metode pengiriman tidak valid';
    if (!array_key_exists($pembayaran, $paymentMap)) $errors[] = 'Metode pembayaran tidak valid';
    if ($pembayaran === 'transfer' && $bank === '') $errors[] = 'Pilih bank tujuan transfer';
    if ($pembayaran === 'ewallet' && $ewallet === '') $errors[] = 'Pilih e-wallet terlebih dahulu';
    if (!is_array($submittedItems) || empty($submittedItems)) $errors[] = 'Tidak ada item checkout yang diproses';

    if (!empty($errors)) {
        redirectBackToCheckout($errors);
    }

    $requestedItems = [];
    foreach ($submittedItems as $item) {
        $productId = intval($item['id'] ?? 0);
        $qty = intval($item['qty'] ?? 0);

        if ($productId <= 0 || $qty <= 0) {
            continue;
        }

        if (!isset($requestedItems[$productId])) {
            $requestedItems[$productId] = 0;
        }

        $requestedItems[$productId] += $qty;
    }

    if (empty($requestedItems)) {
        redirectBackToCheckout(['Item checkout tidak valid']);
    }

    $productIds = implode(',', array_map('intval', array_keys($requestedItems)));
    $productRows = fetchAll("SELECT id, nama_produk, harga, stok FROM produk WHERE id IN ($productIds)");
    $productMap = [];

    foreach ($productRows as $row) {
        $productMap[intval($row['id'])] = $row;
    }

    $orderItems = [];
    $subtotal = 0;

    foreach ($requestedItems as $productId => $qty) {
        if (!isset($productMap[$productId])) {
            redirectBackToCheckout(['Salah satu produk tidak ditemukan']);
        }

        $dbProduct = $productMap[$productId];
        $stock = intval($dbProduct['stok']);
        $price = floatval($dbProduct['harga']);

        if ($qty > $stock) {
            redirectBackToCheckout(['Stok produk ' . $dbProduct['nama_produk'] . ' tidak mencukupi']);
        }

        $lineTotal = $price * $qty;
        $subtotal += $lineTotal;
        $orderItems[] = [
            'produk_id' => $productId,
            'nama_produk' => $dbProduct['nama_produk'],
            'harga' => $price,
            'qty' => $qty,
            'subtotal' => $lineTotal,
        ];
    }

    $ongkir = floatval($shippingMap[$pengiriman]['cost']);
    $total = $subtotal + $ongkir;
    $nomorPesanan = 'PSN-' . date('YmdHis') . '-' . mt_rand(100, 999);
    $metodePembayaranDb = $pembayaran === 'cod' ? 'cod' : 'transfer';
    $statusPembayaran = $pembayaran === 'cod' ? 'belum_bayar' : 'pending';

    $paymentDetail = '';
    if ($pembayaran === 'transfer' && $bank !== '') {
        $paymentDetail = 'Bank ' . strtoupper($bank);
    } elseif ($pembayaran === 'ewallet' && $ewallet !== '') {
        $paymentDetail = 'E-Wallet ' . strtoupper($ewallet);
    }

    $catatanPesananParts = ['Pengiriman: ' . $shippingMap[$pengiriman]['label']];
    if ($paymentDetail !== '') {
        $catatanPesananParts[] = 'Pembayaran: ' . $paymentDetail;
    }
    $catatanPesanan = sanitize(implode(' | ', $catatanPesananParts));

    try {
        $conn->begin_transaction();

        $insertOrderSql = "INSERT INTO pesanan (
                nomor_pesanan,
                user_id,
                nama_penerima,
                email_penerima,
                nomor_telepon_penerima,
                alamat_pengirim,
                provinsi,
                kota,
                kode_pos,
                catatan_pesanan,
                subtotal,
                biaya_pengiriman,
                total,
                metode_pembayaran,
                status_pembayaran,
                status_pesanan
            ) VALUES (
                '$nomorPesanan',
                $user_id,
                '$nama',
                '$email',
                '$telepon',
                '$alamat',
                '',
                '$kota',
                '$kode_pos',
                '$catatanPesanan',
                $subtotal,
                $ongkir,
                $total,
                '$metodePembayaranDb',
                '$statusPembayaran',
                'menunggu_konfirmasi'
            )";

        if (!$conn->query($insertOrderSql)) {
            throw new Exception('Gagal menyimpan data pesanan: ' . $conn->error);
        }

        $pesananId = intval($conn->insert_id);

        foreach ($orderItems as $item) {
            $produkId = intval($item['produk_id']);
            $qty = intval($item['qty']);
            $harga = floatval($item['harga']);
            $namaProduk = sanitize($item['nama_produk']);
            $lineTotal = floatval($item['subtotal']);

            $detailSql = "INSERT INTO detail_pesanan (
                    pesanan_id,
                    produk_id,
                    nama_produk,
                    harga_satuan,
                    jumlah,
                    subtotal
                ) VALUES (
                    $pesananId,
                    $produkId,
                    '$namaProduk',
                    $harga,
                    $qty,
                    $lineTotal
                )";

            if (!$conn->query($detailSql)) {
                throw new Exception('Gagal menyimpan detail pesanan: ' . $conn->error);
            }

            if (!$conn->query("UPDATE produk SET stok = stok - $qty WHERE id = $produkId")) {
                throw new Exception('Gagal memperbarui stok produk: ' . $conn->error);
            }
        }

        if ($checkoutMode !== 'buynow') {
            if (!$conn->query("DELETE FROM cart_items WHERE user_id = $user_id AND produk_id IN ($productIds)")) {
                throw new Exception('Gagal membersihkan keranjang: ' . $conn->error);
            }
        }

        $conn->commit();

        $_SESSION['success'] = 'Pesanan berhasil dibuat dengan nomor ' . $nomorPesanan;
        $_SESSION['last_order'] = [
            'id' => $pesananId,
            'nomor_pesanan' => $nomorPesanan,
            'nama_penerima' => $nama,
            'telepon' => $telepon,
            'email' => $email,
            'alamat' => $alamat,
            'kota' => $kota,
            'kode_pos' => $kode_pos,
            'shipping_label' => $shippingMap[$pengiriman]['label'],
            'payment_label' => $paymentMap[$pembayaran] . ($paymentDetail !== '' ? ' • ' . $paymentDetail : ''),
            'status_pesanan' => 'menunggu_konfirmasi',
            'status_pembayaran' => $statusPembayaran,
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'total' => $total,
            'items' => $orderItems,
            'checkout_mode' => $checkoutMode,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        header('Location: order.php?success=1');
        exit;
    } catch (Throwable $exception) {
        $conn->rollback();
        redirectBackToCheckout(['Pesanan gagal diproses: ' . $exception->getMessage()]);
    }
}

$lastOrder = $_SESSION['last_order'] ?? null;
if (!$lastOrder) {
    header('Location: ../user/home.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - IRONCORE</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --success: #16a34a;
            --text: #1f2937;
            --muted: #6b7280;
            --bg: #f3f4f6;
            --card: #ffffff;
            --border: #e5e7eb;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 24px;
        }
        .success-shell {
            max-width: 960px;
            margin: 0 auto;
        }
        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 18px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        }
        .hero {
            text-align: center;
            padding: 32px 24px;
        }
        .hero-badge {
            width: 72px;
            height: 72px;
            margin: 0 auto 16px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            font-size: 34px;
            background: rgba(22, 163, 74, 0.12);
            color: var(--success);
        }
        h1, h2 { margin-top: 0; }
        .muted { color: var(--muted); }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }
        .meta-box {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            background: #fafafa;
        }
        .meta-box span {
            display: block;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }
        th {
            background: #f9fafb;
        }
        .total-box {
            max-width: 320px;
            margin-left: auto;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--border);
        }
        .total-row.total-final {
            font-size: 1.1rem;
            font-weight: bold;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-primary {
            background: var(--primary);
            color: #fff;
        }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary {
            background: #eef2ff;
            color: var(--primary);
        }
        .help-note {
            margin-top: 12px;
            color: var(--muted);
        }
        @media print {
            body { background: #fff; padding: 0; }
            .card { box-shadow: none; border: 1px solid #ddd; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="success-shell">
        <section class="card hero">
            <div class="hero-badge">✓</div>
            <h1>Pesanan berhasil dibuat</h1>
            <p class="muted">Nomor pesanan <strong><?php echo escapeText($lastOrder['nomor_pesanan']); ?></strong> sudah tersimpan di database dan bisa dilihat di riwayat akun Anda.</p>
        </section>

        <section class="card">
            <h2>Informasi Pesanan</h2>
            <div class="meta-grid">
                <div class="meta-box">
                    <span>Nomor Pesanan</span>
                    <strong><?php echo escapeText($lastOrder['nomor_pesanan']); ?></strong>
                </div>
                <div class="meta-box">
                    <span>Tanggal</span>
                    <strong><?php echo escapeText(date('d/m/Y H:i', strtotime($lastOrder['created_at']))); ?></strong>
                </div>
                <div class="meta-box">
                    <span>Status Pesanan</span>
                    <strong><?php echo escapeText(ucwords(str_replace('_', ' ', $lastOrder['status_pesanan']))); ?></strong>
                </div>
                <div class="meta-box">
                    <span>Status Pembayaran</span>
                    <strong><?php echo escapeText(ucwords(str_replace('_', ' ', $lastOrder['status_pembayaran']))); ?></strong>
                </div>
                <div class="meta-box">
                    <span>Penerima</span>
                    <strong><?php echo escapeText($lastOrder['nama_penerima']); ?></strong><br>
                    <small><?php echo escapeText($lastOrder['telepon']); ?></small>
                </div>
                <div class="meta-box">
                    <span>Pengiriman & Pembayaran</span>
                    <strong><?php echo escapeText($lastOrder['shipping_label']); ?></strong><br>
                    <small><?php echo escapeText($lastOrder['payment_label']); ?></small>
                </div>
            </div>
            <p class="help-note"><strong>Alamat:</strong> <?php echo escapeText($lastOrder['alamat']); ?>, <?php echo escapeText($lastOrder['kota']); ?>, <?php echo escapeText($lastOrder['kode_pos']); ?></p>
        </section>

        <section class="card">
            <h2>Rincian Produk</h2>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lastOrder['items'] as $item): ?>
                        <tr>
                            <td><?php echo escapeText($item['nama_produk']); ?></td>
                            <td><?php echo intval($item['qty']); ?></td>
                            <td><?php echo escapeText(formatRupiah(floatval($item['harga']))); ?></td>
                            <td><?php echo escapeText(formatRupiah(floatval($item['subtotal']))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-box">
                <div class="total-row"><span>Subtotal</span><strong><?php echo escapeText(formatRupiah(floatval($lastOrder['subtotal']))); ?></strong></div>
                <div class="total-row"><span>Ongkir</span><strong><?php echo escapeText(formatRupiah(floatval($lastOrder['ongkir']))); ?></strong></div>
                <div class="total-row total-final"><span>Total</span><strong><?php echo escapeText(formatRupiah(floatval($lastOrder['total']))); ?></strong></div>
            </div>

            <div class="actions no-print">
                <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
                <a href="../user/riwayat.php" class="btn btn-secondary">Lihat Riwayat Pesanan</a>
                <a href="../user/home.php" class="btn btn-secondary">Kembali ke Halaman Utama</a>
            </div>
            <p class="help-note no-print">Jika ingin PDF, klik tombol cetak lalu pilih <strong>Save as PDF</strong> pada dialog print browser.</p>
        </section>
    </div>

    <script>
        (function () {
            const checkoutMode = <?php echo json_encode($lastOrder['checkout_mode']); ?>;
            if (checkoutMode === 'buynow') {
                localStorage.removeItem('ironcore_buy_now');
            } else {
                localStorage.removeItem('ironcore_cart');
            }
        })();
    </script>
</body>
</html>
