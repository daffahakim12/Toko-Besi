<?php
session_start();
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    if (empty($email)) {
        $errors[] = 'Email harus diisi';
    }

    if (empty($password)) {
        $errors[] = 'Password harus diisi';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: ../admin/login.php');
        exit;
    }

    // Cari admin berdasarkan email
    $query = "SELECT id, nama_lengkap, email, password, role, status FROM admin_users WHERE email = '$email'";
    $result = $conn->query($query);

    if ($result->num_rows === 0) {
        $_SESSION['errors'] = ['Email atau password salah'];
        header('Location: ../admin/login.php');
        exit;
    }

    $admin = $result->fetch_assoc();

    // Verifikasi password
    if (!password_verify($password, $admin['password'])) {
        $_SESSION['errors'] = ['Email atau password salah'];
        header('Location: ../admin/login.php');
        exit;
    }

    // Cek status admin
    if ($admin['status'] !== 'aktif') {
        $_SESSION['errors'] = ['Akun admin Anda telah dinonaktifkan'];
        header('Location: ../admin/login.php');
        exit;
    }

    // Set session admin
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_nama'] = $admin['nama_lengkap'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['success'] = 'Login berhasil! Selamat datang ' . $admin['nama_lengkap'];

    header('Location: ../admin/dashboard.php');
} else {
    header('Location: ../admin/login.php');
}
?>
