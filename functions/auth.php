<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to check if the user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect to login page if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../user/login.php');
        exit;
    }
}

// Function to check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect to admin login page if not logged in
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ../admin/login.php');
        exit;
    }
}

// Function to check if admin is superadmin
function requireSuperAdmin() {
    if (!isAdminLoggedIn() || $_SESSION['admin_role'] !== 'superadmin') {
        header('Location: ../admin/dashboard.php');
        exit;
    }
}
?>