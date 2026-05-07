<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? 'IRONCORE';
$basePath = $basePath ?? '../';
$cssVersion = $cssVersion ?? '61';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?= $basePath; ?>assets/css/style.css?v=<?= $cssVersion; ?>">
</head>
<body>