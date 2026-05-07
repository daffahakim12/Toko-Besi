<?php
session_start();
$pageTitle = 'Profil Admin';
require_once '../config/database.php';
require_once '../functions/auth.php';

requireAdminLogin();

$adminId = intval($_SESSION['admin_id']);
$admin = fetchOne("SELECT * FROM admin_users WHERE id = $adminId");

if (!$admin) {
    $_SESSION['errors'] = ['Data admin tidak ditemukan'];
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize(trim($_POST['nama_lengkap'] ?? ''));
    $email = sanitize(trim($_POST['email'] ?? ''));
    $telepon = sanitize(trim($_POST['nomor_telepon'] ?? ''));

    $errors = [];

    if ($nama === '') $errors[] = 'Nama lengkap wajib diisi';
    if ($email === '') $errors[] = 'Email wajib diisi';

    $emailExists = fetchOne("SELECT id FROM admin_users WHERE email = '$email' AND id != $adminId");
    if ($emailExists) {
        $errors[] = 'Email admin sudah digunakan akun lain';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: profile.php');
        exit;
    }

    $updateQuery = "UPDATE admin_users SET
        nama_lengkap = '$nama',
        email = '$email',
        nomor_telepon = '$telepon'
        WHERE id = $adminId";

    if (executeQuery($updateQuery)) {
        $_SESSION['admin_nama'] = html_entity_decode($nama, ENT_QUOTES, 'UTF-8');
        $_SESSION['admin_email'] = html_entity_decode($email, ENT_QUOTES, 'UTF-8');
        $_SESSION['success'] = 'Profil admin berhasil diperbarui';
        header('Location: profile.php');
        exit;
    }

    $_SESSION['errors'] = ['Gagal menyimpan profil admin: ' . $conn->error];
    header('Location: profile.php');
    exit;
}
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

            <div class="profile-container">
                <div class="profile-card-main">
                    <div class="profile-header">
                        <div class="profile-avatar-large">👤</div>
                        <div class="profile-header-info">
                            <h2 class="profile-name-main"><?php echo htmlspecialchars($admin['nama_lengkap'] ?? 'Admin'); ?></h2>
                            <p class="profile-role">Administrator</p>
                            <div class="profile-badges">
                                <span class="badge">
                                    <span class="badge-status">Status:</span> 
                                    <span class="status-badge status-<?php echo htmlspecialchars($admin['status']); ?>">
                                        <?php echo htmlspecialchars(ucfirst($admin['status'])); ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="profile-divider"></div>

                    <div class="profile-info-grid">
                        <div class="info-box">
                            <label class="info-label">Terdaftar Sejak</label>
                            <p class="info-text"><?php echo !empty($admin['tanggal_daftar']) ? date('d M Y, H:i', strtotime($admin['tanggal_daftar'])) : '-'; ?></p>
                        </div>
                        <div class="info-box">
                            <label class="info-label">Role</label>
                            <p class="info-text"><?php echo htmlspecialchars(ucfirst($admin['role'] ?? 'admin')); ?></p>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Profil Admin</h3>
                    </div>

                    <div class="card-content profile-form-content">
                        <form method="POST" class="profile-form">
                            <div class="form-section">
                                <div class="form-group">
                                    <label class="form-label" for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                                    <input class="form-input" type="text" id="nama_lengkap" name="nama_lengkap" 
                                           value="<?php echo htmlspecialchars($admin['nama_lengkap'] ?? ''); ?>" required>
                                    <p class="form-hint">Nama yang akan ditampilkan di panel admin</p>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="email">Email <span class="required">*</span></label>
                                    <input class="form-input" type="email" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>" required>
                                    <p class="form-hint">Email untuk login dan komunikasi</p>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="nomor_telepon">Nomor Telepon</label>
                                    <input class="form-input" type="text" id="nomor_telepon" name="nomor_telepon" 
                                           value="<?php echo htmlspecialchars($admin['nomor_telepon'] ?? ''); ?>"
                                           placeholder="Contoh: 08123456789">
                                    <p class="form-hint">Nomor telepon untuk kontak (opsional)</p>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <span>💾</span> Simpan Profil
                                </button>
                                <a href="dashboard.php" class="btn btn-outline">
                                    <span>🔙</span> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="admin-overlay" id="adminOverlay"></div>
</div>

<?php include 'partials/footer.php'; ?>
