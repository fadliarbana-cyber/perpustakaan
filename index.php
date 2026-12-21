<?php
require_once 'includes/cek_login.php';
$judul = 'Dashboard';
require_once 'includes/header.php';
?>
<div class="card">
    <h1>Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</h1>
    <p>Role: <?= htmlspecialchars($_SESSION['role']) ?></p>
</div>
<?php require_once 'includes/footer.php'; ?>