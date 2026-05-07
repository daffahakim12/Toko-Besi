<?php
session_start();
$pageTitle = 'Edit Kategori';
include '../config/database.php';
include '../functions/auth.php';

requireAdminLogin();

$categoryId = intval($_GET['id'] ?? 0);
if ($categoryId <= 0) {
    $_SESSION['errors'] = ['Kategori tidak valid'];
    header('Location: kategori.php');
    exit;
}

$category = fetchOne("SELECT * FROM kategoris WHERE id = $categoryId");
if (!$category) {
    $_SESSION['errors'] = ['Kategori tidak ditemukan'];
    header('Location: kategori.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kategori = sanitize(trim($_POST['nama_kategori'] ?? ''));
    $deskripsi = sanitize(trim($_POST['deskripsi'] ?? ''));
    $icon = sanitize(trim($_POST['icon'] ?? ''));
    $status = in_array($_POST['status'] ?? 'aktif', ['aktif', 'nonaktif']) ? $_POST['status'] : 'aktif';

    if ($nama_kategori === '') {
        $errors[] = 'Nama kategori harus diisi.';
    }

    if (empty($errors)) {
        // cek duplikat nama (selain dirinya)
        $existing = fetchOne("SELECT id FROM kategoris WHERE nama_kategori = '$nama_kategori' AND id != $categoryId");
        if ($existing) {
            $errors[] = 'Nama kategori sudah dipakai oleh kategori lain.';
        } else {
            $updateQuery = "UPDATE kategoris SET nama_kategori = '$nama_kategori', deskripsi = '$deskripsi', icon = '$icon', status = '$status' WHERE id = $categoryId";
            if (executeQuery($updateQuery)) {
                $_SESSION['success'] = 'Kategori berhasil diperbarui.';
                header('Location: kategori.php');
                exit;
            } else {
                $errors[] = 'Gagal memperbarui kategori: ' . $conn->error;
            }
        }
    }
}

// Gunakan nilai form POST jika ada (untuk mempertahankan input saat error)
$form_nama = $_POST['nama_kategori'] ?? $category['nama_kategori'];
$form_deskripsi = $_POST['deskripsi'] ?? $category['deskripsi'];
$form_icon = $_POST['icon'] ?? $category['icon'];
$form_status = $_POST['status'] ?? $category['status'];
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
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Edit Kategori</h2>
                </div>
                <div class="card-content">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p><?php echo htmlspecialchars($error); ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama_kategori" class="form-label">Nama Kategori *</label>
                                <input type="text" id="nama_kategori" name="nama_kategori" class="form-input" required value="<?php echo htmlspecialchars($form_nama); ?>">
                            </div>

                            <div class="form-group">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="aktif" <?php echo ($form_status === 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="nonaktif" <?php echo ($form_status === 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-textarea" rows="4"><?php echo htmlspecialchars($form_deskripsi); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="icon" class="form-label">Ikon (opsional)</label>
                            <input type="text" id="icon" name="icon" class="form-input" value="<?php echo htmlspecialchars($form_icon); ?>" placeholder="Contoh: fa-solid fa-hammer">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="kategori.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <div class="admin-overlay" id="adminOverlay"></div>
</div>

<?php include 'partials/footer.php'; ?>
</body>
</html>