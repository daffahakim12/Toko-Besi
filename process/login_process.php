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
        header('Location: ../user/login.php');
        exit;
    }

    // Cari user berdasarkan email
    $query = "SELECT id, nama_lengkap, email, password, status FROM users WHERE email = '$email'";
    $result = $conn->query($query);

    if ($result->num_rows === 0) {
        $_SESSION['errors'] = ['Email atau password salah'];
        header('Location: ../user/login.php');
        exit;
    }

    $user = $result->fetch_assoc();

    // Verifikasi password
    if (!password_verify($password, $user['password'])) {
        $_SESSION['errors'] = ['Email atau password salah'];
        header('Location: ../user/login.php');
        exit;
    }

    // Cek status user
    if ($user['status'] !== 'aktif') {
        $_SESSION['errors'] = ['Akun Anda telah dinonaktifkan'];
        header('Location: ../user/login.php');
        exit;
    }

    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nama'] = $user['nama_lengkap'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['success'] = 'Login berhasil! Selamat datang ' . $user['nama_lengkap'];

    header('Location: ../user/home.php');
} else {
    header('Location: ../user/login.php');
}
?>
