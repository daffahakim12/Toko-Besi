<?php
session_start();
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = sanitize($_POST['nama_lengkap'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $nomor_telepon = sanitize($_POST['nomor_telepon'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $alamat = sanitize($_POST['alamat'] ?? '');
    $kota = sanitize($_POST['kota'] ?? '');
    $provinsi = sanitize($_POST['provinsi'] ?? '');
    $kode_pos = sanitize($_POST['kode_pos'] ?? '');

    // Validasi
    $errors = [];

    if (empty($nama_lengkap)) {
        $errors[] = 'Nama lengkap harus diisi';
    }

    if (empty($email)) {
        $errors[] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    }

    if (empty($nomor_telepon)) {
        $errors[] = 'Nomor telepon harus diisi';
    }

    if (empty($password)) {
        $errors[] = 'Password harus diisi';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Password dan konfirmasi password tidak cocok';
    }

    // Cek email sudah terdaftar
    $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check_email->num_rows > 0) {
        $errors[] = 'Email sudah terdaftar';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: ../user/register.php');
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke database
    $sql = "INSERT INTO users (nama_lengkap, email, nomor_telepon, password, alamat, kota, provinsi, kode_pos, status) 
            VALUES ('$nama_lengkap', '$email', '$nomor_telepon', '$hashed_password', '$alamat', '$kota', '$provinsi', '$kode_pos', 'aktif')";

    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Registrasi berhasil! Silakan login dengan email dan password yang Anda daftarkan.';
        header('Location: ../user/login.php');
    } else {
        $_SESSION['errors'] = ['Terjadi kesalahan saat registrasi: ' . $conn->error];
        header('Location: ../user/register.php');
    }
} else {
    header('Location: ../user/register.php');
}
?>
