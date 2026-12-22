<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $cek = $pdo->prepare('SELECT COUNT(*) FROM peminjaman WHERE buku_id = ?');
    $cek->execute([$id]);

    if ($cek->fetchColumn() > 0) {
        $_SESSION['flash'] = 'Buku tidak bisa dihapus karena punya riwayat peminjaman.';
    } else {
        $pdo->prepare('DELETE FROM buku WHERE id = ?')->execute([$id]);
        $_SESSION['flash'] = 'Buku berhasil dihapus.';
    }
}
header('Location: index.php');
exit;