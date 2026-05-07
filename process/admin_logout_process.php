<?php
session_start();

// Hapus semua session admin
unset($_SESSION['admin_id']);
unset($_SESSION['admin_nama']);
unset($_SESSION['admin_email']);
unset($_SESSION['admin_role']);

// Destroy session
session_destroy();

// Redirect ke admin login
header('Location: ../admin/login.php');
exit;
?>
