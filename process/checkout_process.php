<?php
session_start();
include '../config/database.php';
include '../functions/auth.php';

// Require login
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_penerima = sanitize($_POST['nama_penerima'] ?? '');
    $email_penerima = sanitize($_POST['email_penerima'] ?? '');
    $nomor_telepon = sanitize($_POST['nomor_telepon'] ?? '');
    $alamat_pengirim = sanitize($_POST['alamat_pengirim'] ?? '');
    $provinsi = sanitize($_POST['provinsi'] ?? '');
    $kota = sanitize($_POST['kota'] ?? '');
    $kode_pos = sanitize($_POST['kode_pos'] ?? '');
    $catatan = sanitize($_POST['catatan'] ?? '');
    $metode_pembayaran = sanitize($_POST['metode_pembayaran'] ?? 'transfer');

    $errors = [];

    if (empty($nama_penerima)) $errors[] = 'Nama penerima harus diisi';
    if (empty($email_penerima)) $errors[] = 'Email harus diisi';
    if (empty($nomor_telepon)) $errors[] = 'Nomor telepon harus diisi';
    if (empty($alamat_pengirim)) $errors[] = 'Alamat harus diisi';
    if (empty($provinsi)) $errors[] = 'Provinsi harus diisi';
    if (empty($kota)) $errors[] = 'Kota harus diisi';

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: ../user/checkout.php');
        exit;
    }

    // Get cart items
    $cart_query = $conn->query("
        SELECT ci.produk_id, ci.jumlah, p.nama_produk, p.harga, p.stok
        FROM cart_items ci
        JOIN produk p ON ci.produk_id = p.id
        WHERE ci.user_id = $user_id
    ");

    if ($cart_query->num_rows === 0) {
        $_SESSION['errors'] = ['Keranjang belanja kosong'];
        header('Location: ../user/cart.php');
        exit;
    }

    // Hitung total
    $subtotal = 0;
    $cart_items = [];
    while ($item = $cart_query->fetch_assoc()) {
        if ($item['jumlah'] > $item['stok']) {
            $_SESSION['errors'] = ['Stok ' . $item['nama_produk'] . ' tidak cukup'];
            header('Location: ../user/cart.php');
            exit;
        }
        $cart_items[] = $item;
        $subtotal += $item['harga'] * $item['jumlah'];
    }

    $biaya_pengiriman = isset($_POST['biaya_pengiriman']) ? floatval($_POST['biaya_pengiriman']) : 0;
    $total = $subtotal + $biaya_pengiriman;

    // Generate nomor pesanan
    $nomor_pesanan = 'PSN-' . date('YmdHis') . '-' . $user_id;

    // Insert pesanan
    $sql = "INSERT INTO pesanan 
            (nomor_pesanan, user_id, nama_penerima, email_penerima, nomor_telepon_penerima, 
             alamat_pengirim, provinsi, kota, kode_pos, catatan_pesanan, 
             subtotal, biaya_pengiriman, total, metode_pembayaran, status_pembayaran, status_pesanan)
            VALUES 
            ('$nomor_pesanan', $user_id, '$nama_penerima', '$email_penerima', '$nomor_telepon',
             '$alamat_pengirim', '$provinsi', '$kota', '$kode_pos', '$catatan',
             $subtotal, $biaya_pengiriman, $total, '$metode_pembayaran', 'belum_bayar', 'menunggu_konfirmasi')";

    if ($conn->query($sql)) {
        $pesanan_id = $conn->insert_id;

        // Insert detail pesanan
        foreach ($cart_items as $item) {
            $produk_id = $item['produk_id'];
            $jumlah = $item['jumlah'];
            $harga = $item['harga'];
            $nama_produk = sanitize($item['nama_produk']);
            $subtotal_item = $harga * $jumlah;

            $detail_sql = "INSERT INTO detail_pesanan 
                          (pesanan_id, produk_id, nama_produk, harga_satuan, jumlah, subtotal)
                          VALUES 
                          ($pesanan_id, $produk_id, '$nama_produk', $harga, $jumlah, $subtotal_item)";
            $conn->query($detail_sql);

            // Update stok
            $conn->query("UPDATE produk SET stok = stok - $jumlah WHERE id = $produk_id");
        }

        // Hapus cart items
        $conn->query("DELETE FROM cart_items WHERE user_id = $user_id");

        $_SESSION['success'] = 'Pesanan berhasil dibuat! Nomor pesanan: ' . $nomor_pesanan;
        header('Location: ../user/riwayat.php');
    } else {
        $_SESSION['errors'] = ['Terjadi kesalahan: ' . $conn->error];
        header('Location: ../user/checkout.php');
    }
} else {
    header('Location: ../user/checkout.php');
}
?>
