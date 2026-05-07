<?php
session_start();
$pageTitle = 'Tambah Produk';
include '../config/database.php';
include '../functions/auth.php';

// Require admin login
requireAdminLogin();

$errors = [];
$suppliers = fetchAll("SELECT id, nama_supplier FROM suppliers WHERE status = 'aktif' ORDER BY nama_supplier");
$categories = fetchAll("SELECT id, nama_kategori FROM kategoris WHERE status = 'aktif' ORDER BY nama_kategori");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_produk = sanitize(trim($_POST['nama_produk'] ?? ''));
    $kategori_id = intval($_POST['kategori_id'] ?? 0);
    $harga = floatval($_POST['harga'] ?? 0);
    $harga_modal = floatval($_POST['harga_modal'] ?? 0);
    $stok = intval($_POST['stok'] ?? 0);
    $satuan = sanitize(trim($_POST['satuan'] ?? ''));
    $supplier_id = intval($_POST['supplier_id'] ?? 0);
    $material = sanitize(trim($_POST['material'] ?? ''));
    $deskripsi = sanitize(trim($_POST['deskripsi'] ?? ''));
    $spesifikasi = sanitize(trim($_POST['spesifikasi'] ?? ''));
    $status = in_array($_POST['status'] ?? 'aktif', ['aktif', 'nonaktif']) ? $_POST['status'] : 'aktif';

    // Validasi
    if (empty($nama_produk)) {
        $errors[] = 'Nama produk harus diisi.';
    }
    if ($kategori_id <= 0) {
        $errors[] = 'Kategori harus dipilih.';
    }
    if ($harga <= 0) {
        $errors[] = 'Harga harus lebih dari 0.';
    }
    if ($stok < 0) {
        $errors[] = 'Stok tidak boleh negatif.';
    }
    if (empty($satuan)) {
        $errors[] = 'Satuan harus dipilih.';
    }
    if ($supplier_id <= 0) {
        $errors[] = 'Supplier harus dipilih.';
    }

    // Handle file upload
    $gambar_utama = '';
    if (!empty($_FILES['gambar_utama']['name'])) {
        $file = $_FILES['gambar_utama'];
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = 'Format gambar tidak didukung. Gunakan JPG, PNG, atau GIF.';
        } elseif ($file['size'] > 2097152) { // 2MB
            $errors[] = 'Ukuran gambar terlalu besar. Maksimal 2MB.';
        } else {
            $gambar_utama = 'produk_' . time() . '_' . basename($filename);
            $upload_path = '../uploads/produk/' . $gambar_utama;
            if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                $errors[] = 'Gagal mengupload gambar.';
                $gambar_utama = '';
            }
        }
    }

    // Insert ke database jika tidak ada error
    if (empty($errors)) {
        $query = "INSERT INTO produk (
            nama_produk, kategori_id, harga, harga_modal, stok, satuan,
            supplier_id, material, deskripsi, spesifikasi, gambar_utama, status
        ) VALUES (
            '$nama_produk', $kategori_id, $harga, $harga_modal, $stok, '$satuan',
            $supplier_id, '$material', '$deskripsi', '$spesifikasi', '$gambar_utama', '$status'
        )";

        if (executeQuery($query)) {
            $_SESSION['success'] = 'Produk baru berhasil ditambahkan.';
            header('Location: produk.php');
            exit;
        } else {
            $errors[] = 'Gagal menambahkan produk: ' . $conn->error;
        }
    }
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
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Tambah Produk Baru</h2>
                </div>
                <div class="card-content">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p><?php echo htmlspecialchars($error); ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama_produk" class="form-label">Nama Produk *</label>
                                <input type="text" id="nama_produk" name="nama_produk" class="form-input" required value="<?php echo htmlspecialchars($_POST['nama_produk'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="kategori_id" class="form-label">Kategori *</label>
                                <select id="kategori_id" name="kategori_id" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo (intval($_POST['kategori_id'] ?? 0) === $cat['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="harga" class="form-label">Harga Jual (Rp) *</label>
                                <input type="number" id="harga" name="harga" class="form-input" min="0" step="100" required value="<?php echo htmlspecialchars($_POST['harga'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="harga_modal" class="form-label">Harga Modal (Rp)</label>
                                <input type="number" id="harga_modal" name="harga_modal" class="form-input" min="0" step="100" value="<?php echo htmlspecialchars($_POST['harga_modal'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="stok" class="form-label">Stok *</label>
                                <input type="number" id="stok" name="stok" class="form-input" min="0" required value="<?php echo htmlspecialchars($_POST['stok'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="satuan" class="form-label">Satuan *</label>
                                <select id="satuan" name="satuan" class="form-select" required>
                                    <option value="">Pilih Satuan</option>
                                    <option value="batang" <?php echo (($_POST['satuan'] ?? '') === 'batang') ? 'selected' : ''; ?>>Batang</option>
                                    <option value="lembar" <?php echo (($_POST['satuan'] ?? '') === 'lembar') ? 'selected' : ''; ?>>Lembar</option>
                                    <option value="kg" <?php echo (($_POST['satuan'] ?? '') === 'kg') ? 'selected' : ''; ?>>Kg</option>
                                    <option value="meter" <?php echo (($_POST['satuan'] ?? '') === 'meter') ? 'selected' : ''; ?>>Meter</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="supplier_id" class="form-label">Supplier *</label>
                                <select id="supplier_id" name="supplier_id" class="form-select" required>
                                    <option value="">Pilih Supplier</option>
                                    <?php foreach ($suppliers as $supp): ?>
                                        <option value="<?php echo $supp['id']; ?>" <?php echo (intval($_POST['supplier_id'] ?? 0) === $supp['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($supp['nama_supplier']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="material" class="form-label">Material</label>
                                <select id="material" name="material" class="form-select">
                                    <option value="">Pilih Material</option>
                                    <option value="galvanis" <?php echo (($_POST['material'] ?? '') === 'galvanis') ? 'selected' : ''; ?>>Galvanis</option>
                                    <option value="hitam" <?php echo (($_POST['material'] ?? '') === 'hitam') ? 'selected' : ''; ?>>Hitam</option>
                                    <option value="stainless" <?php echo (($_POST['material'] ?? '') === 'stainless') ? 'selected' : ''; ?>>Stainless</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="gambar_utama" class="form-label">Gambar Produk</label>
                            <input type="file" id="gambar_utama" name="gambar_utama" class="form-input" accept="image/*">
                            <small class="form-help">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi" class="form-label">Deskripsi Produk</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-textarea" rows="4" placeholder="Deskripsi lengkap produk..."><?php echo htmlspecialchars($_POST['deskripsi'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="spesifikasi" class="form-label">Spesifikasi Produk</label>
                            <textarea id="spesifikasi" name="spesifikasi" class="form-textarea" rows="3" placeholder="Spesifikasi teknis produk (opsional)..."><?php echo htmlspecialchars($_POST['spesifikasi'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="aktif" <?php echo (($_POST['status'] ?? 'aktif') === 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?php echo (($_POST['status'] ?? '') === 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan Produk</button>
                            <a href="produk.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <div class="admin-overlay" id="adminOverlay"></div>
</div>

<script>
// Form styling sudah handled oleh admin.css
</script>

<style>
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}
@media (max-width: 768px) {
    .form-row { grid-template-columns: 1fr; }
}
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}
.form-help {
    display: block;
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 4px;
}
.alert {
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
}
.alert-danger {
    background-color: #fee;
    border: 1px solid #fcc;
    color: #c33;
}
.alert-danger p {
    margin: 5px 0;
}
</style>

<?php include 'partials/footer.php'; ?>
</body>
</html>
