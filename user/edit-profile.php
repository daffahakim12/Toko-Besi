<?php
require_once '../config/database.php';
require_once '../functions/auth.php';
requireLogin();

$userId = intval($_SESSION['user_id']);
$user = fetchOne("SELECT * FROM users WHERE id = $userId");

if (!$user) {
    $_SESSION['errors'] = ['Data user tidak ditemukan'];
    header('Location: profile.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize(trim($_POST['nama'] ?? ''));
    $email = sanitize(trim($_POST['email'] ?? ''));
    $telepon = sanitize(trim($_POST['telepon'] ?? ''));
    $alamat = sanitize(trim($_POST['alamat'] ?? ''));
    $kota = sanitize(trim($_POST['kota'] ?? ''));
    $provinsi = sanitize(trim($_POST['provinsi'] ?? ''));
    $kodePos = sanitize(trim($_POST['kode_pos'] ?? ''));

    $errors = [];

    if ($nama === '') $errors[] = 'Nama lengkap wajib diisi';
    if ($email === '') $errors[] = 'Email wajib diisi';

    $existingEmail = fetchOne("SELECT id FROM users WHERE email = '$email' AND id != $userId");
    if ($existingEmail) {
        $errors[] = 'Email sudah digunakan akun lain';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: edit-profile.php');
        exit;
    }

    $updateQuery = "UPDATE users SET
        nama_lengkap = '$nama',
        email = '$email',
        nomor_telepon = '$telepon',
        alamat = '$alamat',
        kota = '$kota',
        provinsi = '$provinsi',
        kode_pos = '$kodePos'
        WHERE id = $userId";

    if (executeQuery($updateQuery)) {
        $_SESSION['user_nama'] = html_entity_decode($nama, ENT_QUOTES, 'UTF-8');
        $_SESSION['user_email'] = html_entity_decode($email, ENT_QUOTES, 'UTF-8');
        $_SESSION['success'] = 'Profil berhasil diperbarui';
        header('Location: profile.php');
        exit;
    }

    $_SESSION['errors'] = ['Gagal menyimpan profil: ' . $conn->error];
    header('Location: edit-profile.php');
    exit;
}

$pageTitle = 'Edit Profil';
include 'partials/header.php';
include 'partials/navbar.php';
?>

<link rel="stylesheet" href="../assets/css/profile.css?v=20260330-2">

<div class="container">
    <div class="page-header">
        <h1>Edit Profil</h1>
        <p>Perbarui informasi profil Anda</p>
    </div>

    <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
        <div class="alert-box alert-error">
            <?php echo htmlspecialchars(implode(' ', $_SESSION['errors'])); unset($_SESSION['errors']); ?>
        </div>
    <?php endif; ?>

    <div class="profile-form">
        <form action="" method="post">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama_lengkap'] ?? ''); ?>" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" placeholder="Masukkan email" required>
            </div>

            <div class="form-group">
                <label for="telepon">Nomor Telepon</label>
                <input type="tel" id="telepon" name="telepon" value="<?php echo htmlspecialchars($user['nomor_telepon'] ?? ''); ?>" placeholder="Masukkan nomor telepon">
            </div>

            <div class="form-grid-two">
                <div class="form-group">
                    <label for="kota">Kota</label>
                    <input type="text" id="kota" name="kota" value="<?php echo htmlspecialchars($user['kota'] ?? ''); ?>" placeholder="Masukkan kota">
                </div>

                <div class="form-group">
                    <label for="provinsi">Provinsi</label>
                    <input type="text" id="provinsi" name="provinsi" value="<?php echo htmlspecialchars($user['provinsi'] ?? ''); ?>" placeholder="Masukkan provinsi">
                </div>
            </div>

            <div class="form-group">
                <label for="kode_pos">Kode Pos</label>
                <input type="text" id="kode_pos" name="kode_pos" value="<?php echo htmlspecialchars($user['kode_pos'] ?? ''); ?>" placeholder="Masukkan kode pos">
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="4" placeholder="Masukkan alamat lengkap"><?php echo htmlspecialchars($user['alamat'] ?? ''); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="profile.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
