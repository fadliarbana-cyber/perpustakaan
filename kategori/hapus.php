<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

$cek = $pdo->prepare('SELECT COUNT(*) FROM buku WHERE kategori_id = ?');
$cek->execute([$id]);

if ($cek->fetchColumn() > 0) {
    $_SESSION['flash'] = 'Kategori tidak bisa dihapus karena masih dipakai oleh buku.';
} else {
    $stmt = $pdo->prepare('DELETE FROM kategori WHERE id = ?');
    $stmt->execute([$id]);
    $_SESSION['flash'] = 'Kategori berhasil dihapus.';
}

header('Location: index.php');
exit;