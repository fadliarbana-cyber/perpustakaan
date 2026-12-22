<?php $base = '/perpustakaan'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judul ?? 'Perpustakaan') ?></title>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>

<body>
    <nav>
        <a href="<?= $base ?>/index.php">Dashboard</a>
        <a href="<?= $base ?>/kategori/index.php">Kategori</a>
        <a href="<?= $base ?>/buku/index.php">Buku</a>
        <span class="kanan">
            <?= htmlspecialchars($_SESSION['nama']) ?> |
            <a href="<?= $base ?>/auth/logout.php">Logout</a>
        </span>
    </nav>
    <div class="container">
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert alert-sukses"><?= htmlspecialchars($_SESSION['flash']) ?></div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>