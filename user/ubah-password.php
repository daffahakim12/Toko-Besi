<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
requireLogin();

$userId = intval($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $passwordLama = $_POST['password_lama'] ?? '';
    $passwordBaru = $_POST['password_baru'] ?? '';
    $konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

    $errors = [];

    if ($passwordLama === '') {
        $errors[] = 'Password lama wajib diisi';
    }

    if ($passwordBaru === '') {
        $errors[] = 'Password baru wajib diisi';
    } elseif (strlen($passwordBaru) < 6) {
        $errors[] = 'Password baru minimal 6 karakter';
    }

    if ($konfirmasiPassword === '') {
        $errors[] = 'Konfirmasi password wajib diisi';
    } elseif ($passwordBaru !== $konfirmasiPassword) {
        $errors[] = 'Konfirmasi password baru tidak cocok';
    }

    if ($passwordLama !== '' && $passwordBaru !== '' && $passwordLama === $passwordBaru) {
        $errors[] = 'Password baru harus berbeda dari password lama';
    }

    $user = fetchOne("SELECT id, password FROM users WHERE id = $userId LIMIT 1");
    if (!$user) {
        $errors[] = 'Data user tidak ditemukan';
    } elseif ($passwordLama !== '' && !password_verify($passwordLama, $user['password'])) {
        $errors[] = 'Password lama tidak sesuai';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: ubah-password.php');
        exit;
    }

    $hashedPassword = sanitize(password_hash($passwordBaru, PASSWORD_DEFAULT));
    $updateQuery = "UPDATE users SET password = '$hashedPassword' WHERE id = $userId";

    if (executeQuery($updateQuery)) {
        $_SESSION['success'] = 'Password berhasil diperbarui';
        header('Location: profile.php');
        exit;
    }

    $_SESSION['errors'] = ['Gagal memperbarui password: ' . $conn->error];
    header('Location: ubah-password.php');
    exit;
}

$pageTitle = 'Ubah Password';
include 'partials/header.php';
include 'partials/navbar.php';
?>

<link rel="stylesheet" href="../assets/css/profile.css?v=20260331-1">

<div class="container">
    <div class="page-header">
        <h1>Ubah Password</h1>
        <p>Perbarui password akun Anda untuk keamanan</p>
    </div>

    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div class="alert-box alert-error">
            <?php echo htmlspecialchars(implode(' ', $_SESSION['errors'])); unset($_SESSION['errors']); ?>
        </div>
    <?php endif; ?>

    <div class="profile-form">
        <form action="" method="post">
            <div class="form-group">
                <label for="password_lama">Password Lama</label>
                <input type="password" id="password_lama" name="password_lama" required>
            </div>

            <div class="form-group">
                <label for="password_baru">Password Baru</label>
                <input type="password" id="password_baru" name="password_baru" minlength="6" required>
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" minlength="6" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Password Baru</button>
                <a href="profile.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'partials/footer.php'; ?>