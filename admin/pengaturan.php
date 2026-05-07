<?php
session_start();
$pageTitle = 'Pengaturan Toko';
require_once '../config/database.php';
require_once '../functions/auth.php';

requireAdminLogin();

$settings = fetchOne("SELECT * FROM settings ORDER BY id ASC LIMIT 1");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaToko = sanitize(trim($_POST['nama_toko'] ?? ''));
    $deskripsi = sanitize(trim($_POST['deskripsi_toko'] ?? ''));
    $alamat = sanitize(trim($_POST['alamat_toko'] ?? ''));
    $email = sanitize(trim($_POST['email_toko'] ?? ''));
    $nomorTelepon = sanitize(trim($_POST['nomor_telepon_toko'] ?? ''));
    $whatsapp = sanitize(trim($_POST['whatsapp_toko'] ?? ''));
    $pajak = floatval($_POST['pajak'] ?? 0);
    $ongkirDasar = floatval($_POST['ongkir_dasar'] ?? 0);
    $statusToko = sanitize(trim($_POST['status_toko'] ?? 'buka'));

    $errors = [];
    if ($namaToko === '') $errors[] = 'Nama toko wajib diisi';
    if (!in_array($statusToko, ['buka', 'tutup'], true)) $errors[] = 'Status toko tidak valid';

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: pengaturan.php');
        exit;
    }

    if ($settings) {
        $settingsId = intval($settings['id']);
        $query = "UPDATE settings SET
            nama_toko = '$namaToko',
            deskripsi_toko = '$deskripsi',
            alamat_toko = '$alamat',
            email_toko = '$email',
            nomor_telepon_toko = '$nomorTelepon',
            whatsapp_toko = '$whatsapp',
            pajak = $pajak,
            ongkir_dasar = $ongkirDasar,
            status_toko = '$statusToko'
            WHERE id = $settingsId";
    } else {
        $query = "INSERT INTO settings (
            nama_toko, deskripsi_toko, alamat_toko, email_toko,
            nomor_telepon_toko, whatsapp_toko, pajak, ongkir_dasar, status_toko
        ) VALUES (
            '$namaToko', '$deskripsi', '$alamat', '$email',
            '$nomorTelepon', '$whatsapp', $pajak, $ongkirDasar, '$statusToko'
        )";
    }

    if (executeQuery($query)) {
        $_SESSION['success'] = 'Pengaturan toko berhasil disimpan';
    } else {
        $_SESSION['errors'] = ['Gagal menyimpan pengaturan: ' . $conn->error];
    }

    header('Location: pengaturan.php');
    exit;
}

$settings = fetchOne("SELECT * FROM settings ORDER BY id ASC LIMIT 1") ?: [
    'nama_toko' => 'IRONCORE',
    'deskripsi_toko' => '',
    'alamat_toko' => '',
    'email_toko' => '',
    'nomor_telepon_toko' => '',
    'whatsapp_toko' => '',
    'pajak' => 0,
    'ongkir_dasar' => 0,
    'status_toko' => 'buka',
];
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
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert-box alert-success">
                    ✓ <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
                <div class="alert-box alert-error">
                    ✕ <?php echo htmlspecialchars(implode(', ', $_SESSION['errors'])); unset($_SESSION['errors']); ?>
                </div>
            <?php endif; ?>

            <div class="settings-container">
                <div class="settings-intro">
                    <h1 class="settings-title">Pengaturan Toko</h1>
                    <p class="settings-subtitle">Kelola informasi dan konfigurasi toko Anda</p>
                </div>

                <div class="content-card">
                    <form method="POST" class="settings-form">
                        <!-- Informasi Dasar -->
                        <div class="settings-section">
                            <div class="section-header">
                                <h3 class="section-title">ℹ️ Informasi Dasar</h3>
                                <p class="section-desc">Data utama toko yang akan ditampilkan ke pelanggan</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="nama_toko">Nama Toko <span class="required">*</span></label>
                                <input class="form-input form-input-lg" type="text" id="nama_toko" name="nama_toko" 
                                       value="<?php echo htmlspecialchars($settings['nama_toko'] ?? ''); ?>" required>
                                <p class="form-hint">Nama toko yang akan ditampilkan di website</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="deskripsi_toko">Deskripsi Toko</label>
                                <textarea class="form-textarea" id="deskripsi_toko" name="deskripsi_toko" rows="4"><?php echo htmlspecialchars($settings['deskripsi_toko'] ?? ''); ?></textarea>
                                <p class="form-hint">Deskripsi singkat tentang toko Anda</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="status_toko">Status Toko <span class="required">*</span></label>
                                <select class="form-select form-select-lg" id="status_toko" name="status_toko">
                                    <option value="buka" <?php echo ($settings['status_toko'] ?? 'buka') === 'buka' ? 'selected' : ''; ?>>
                                        🟢 Buka (Pelanggan dapat berbelanja)
                                    </option>
                                    <option value="tutup" <?php echo ($settings['status_toko'] ?? 'buka') === 'tutup' ? 'selected' : ''; ?>>
                                        🔴 Tutup (Toko sedang ditutup)
                                    </option>
                                </select>
                                <p class="form-hint">Tentukan status operasional toko</p>
                            </div>
                        </div>

                        <div class="settings-divider"></div>

                        <!-- Kontak -->
                        <div class="settings-section">
                            <div class="section-header">
                                <h3 class="section-title">📞 Informasi Kontak</h3>
                                <p class="section-desc">Data kontak untuk pelanggan menghubungi toko</p>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="email_toko">Email Toko</label>
                                    <input class="form-input" type="email" id="email_toko" name="email_toko" 
                                           value="<?php echo htmlspecialchars($settings['email_toko'] ?? ''); ?>"
                                           placeholder="info@tokobesi.com">
                                    <p class="form-hint">Email untuk komunikasi pelanggan</p>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="nomor_telepon_toko">Nomor Telepon</label>
                                    <input class="form-input" type="text" id="nomor_telepon_toko" name="nomor_telepon_toko" 
                                           value="<?php echo htmlspecialchars($settings['nomor_telepon_toko'] ?? ''); ?>"
                                           placeholder="08123456789">
                                    <p class="form-hint">Nomor telepon toko</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="whatsapp_toko">WhatsApp Toko</label>
                                <input class="form-input" type="text" id="whatsapp_toko" name="whatsapp_toko" 
                                       value="<?php echo htmlspecialchars($settings['whatsapp_toko'] ?? ''); ?>"
                                       placeholder="08123456789">
                                <p class="form-hint">Nomor WhatsApp untuk customer service</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="alamat_toko">Alamat Toko</label>
                                <textarea class="form-textarea" id="alamat_toko" name="alamat_toko" rows="3"><?php echo htmlspecialchars($settings['alamat_toko'] ?? ''); ?></textarea>
                                <p class="form-hint">Alamat lengkap toko untuk ditampilkan ke pelanggan</p>
                            </div>
                        </div>

                        <div class="settings-divider"></div>

                        <!-- Konfigurasi Transaksi -->
                        <div class="settings-section">
                            <div class="section-header">
                                <h3 class="section-title">💳 Konfigurasi Transaksi</h3>
                                <p class="section-desc">Atur pajak dan biaya pengiriman dasar</p>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="pajak">Pajak (%)</label>
                                    <input class="form-input form-currency" type="number" step="0.01" id="pajak" name="pajak" 
                                           value="<?php echo htmlspecialchars($settings['pajak'] ?? 0); ?>">
                                    <p class="form-hint">Persentase pajak yang dikenakan pada setiap transaksi</p>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="ongkir_dasar">Ongkir Dasar (Rp)</label>
                                    <input class="form-input form-currency" type="number" step="0.01" id="ongkir_dasar" name="ongkir_dasar" 
                                           value="<?php echo htmlspecialchars($settings['ongkir_dasar'] ?? 0); ?>">
                                    <p class="form-hint">Biaya pengiriman dasar (dalam Rupiah)</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <span>💾</span> Simpan Pengaturan
                            </button>
                            <a href="dashboard.php" class="btn btn-outline btn-lg">
                                <span>🔙</span> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <div class="admin-overlay" id="adminOverlay"></div>
</div>

<?php include 'partials/footer.php'; ?>
