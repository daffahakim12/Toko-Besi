<?php
session_start();

// Jika user sudah login, arahkan ke home user
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IRONCORE - Daftar User</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

<div class="login-page">
    <div class="login-box register-box">

        <div class="logo-container">
            <img src="../assets/images/IronCore.jpeg" alt="IRONCORE Logo">
        </div>

        <p class="welcome-text">Buat Akun IRONCORE</p>
        <p class="login-subtext">Silakan lengkapi data di bawah untuk mendaftar</p>

        <form action="../process/register_process.php" method="POST">
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    class="form-control"
                    id="nama_lengkap"
                    name="nama_lengkap"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                <input
                    type="tel"
                    class="form-control"
                    id="nomor_telepon"
                    name="nomor_telepon"
                    placeholder="Masukkan nomor telepon"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea
                    class="form-control"
                    id="alamat"
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"
                    rows="3"
                ></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="provinsi" class="form-label">Provinsi</label>
                    <input
                        type="text"
                        class="form-control"
                        id="provinsi"
                        name="provinsi"
                        placeholder="Provinsi"
                    >
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kota" class="form-label">Kota</label>
                    <input
                        type="text"
                        class="form-control"
                        id="kota"
                        name="kota"
                        placeholder="Kota"
                    >
                </div>
            </div>

            <div class="mb-3">
                <label for="kode_pos" class="form-label">Kode Pos</label>
                <input
                    type="text"
                    class="form-control"
                    id="kode_pos"
                    name="kode_pos"
                    placeholder="Kode Pos"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                    <button class="btn toggle-password-btn" type="button" id="togglePassword">
                        <i class="fa-solid fa-eye" id="eyeIconPassword"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label for="confirm_password" class="form-label">Ulangi Password</label>
                <div class="input-group">
                    <input
                        type="password"
                        class="form-control"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Masukkan ulang password"
                        required
                    >
                    <button class="btn toggle-password-btn" type="button" id="toggleConfirmPassword">
                        <i class="fa-solid fa-eye" id="eyeIconConfirm"></i>
                    </button>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary login-btn">
                    <i class="fas fa-user-plus me-2"></i>Daftar
                </button>
            </div>
        </form>

        <div class="bottom-text">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>

        <?php
        if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
            <div class="alert alert-danger mt-3">
                <?php
                foreach ($_SESSION['errors'] as $error) {
                    echo "<div>• " . htmlspecialchars($error) . "</div>";
                }
                unset($_SESSION['errors']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success mt-3">
                <?php
                echo htmlspecialchars($_SESSION['success']);
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
    function setupPasswordToggle(buttonId, inputId, iconId) {
        const button = document.getElementById(buttonId);
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        button.addEventListener('click', function () {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            if (isPassword) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    }

    setupPasswordToggle('togglePassword', 'password', 'eyeIconPassword');
    setupPasswordToggle('toggleConfirmPassword', 'confirm_password', 'eyeIconConfirm');
</script>

</body>
</html>