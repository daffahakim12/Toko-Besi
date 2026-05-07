<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

require_once '../config/database.php';

$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passwordBaru = $_POST['password_baru'] ?? '';
    $konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

    if ($email === '') {
        $errors[] = 'Email wajib diisi.';
    }

    if ($passwordBaru === '' || strlen($passwordBaru) < 6) {
        $errors[] = 'Password baru wajib diisi dan minimal 6 karakter.';
    }

    if ($konfirmasiPassword === '' || $passwordBaru !== $konfirmasiPassword) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (empty($errors)) {
        $user = fetchOne("SELECT id FROM users WHERE email = '" . sanitize($email) . "' LIMIT 1");
        if (!$user) {
            $errors[] = 'Email tidak ditemukan. Periksa kembali email yang terdaftar.';
        } else {
            $hashedPassword = password_hash($passwordBaru, PASSWORD_DEFAULT);
            $updateQuery = "UPDATE users SET password = '" . sanitize($hashedPassword) . "' WHERE id = " . intval($user['id']);
            if (executeQuery($updateQuery)) {
                $success = 'Password berhasil direset. Silakan masuk kembali.';
            } else {
                $errors[] = 'Tidak dapat memperbarui password. Silakan ulangi lagi nanti.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IRONCORE - Lupa Password</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <div class="logo-container">
            <img src="../assets/images/IronCore.jpeg" alt="IRONCORE Logo">
        </div>
        <p class="welcome-text">Lupa Password</p>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?> <a href="login.php">Masuk</a></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="email" class="form-label">Email Terdaftar</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password_baru" class="form-label">Password Baru</label>
                <input type="password" id="password_baru" name="password_baru" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" required minlength="6">
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">Reset Password</button>
            </div>
            <div class="text-center">
                <a href="login.php">Kembali ke Login</a>
            </div>
        </form>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>