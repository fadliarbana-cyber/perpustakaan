<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM kategori WHERE id = ?');
$stmt->execute([$id]);
$kategori = $stmt->fetch();

if (!$kategori) {
    $_SESSION['flash'] = 'Kategori tidak ditemukan.';
    header('Location: index.php');
    exit;
}

$error = '';
$nama = $kategori['nama_kategori'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');

    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $error = 'Nama kategori maksimal 100 karakter.';
    } else {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM kategori WHERE nama_kategori = ? AND id <> ?');
        $cek->execute([$nama, $id]);

        if ($cek->fetchColumn() > 0) {
            $error = 'Kategori tersebut sudah ada.';
        } else {
            $upd = $pdo->prepare('UPDATE kategori SET nama_kategori = ? WHERE id = ?');
            $upd->execute([$nama, $id]);
            $_SESSION['flash'] = 'Kategori berhasil diperbarui.';
            header('Location: index.php');
            exit;
        }
    }
}

$judul = 'Edit Kategori';
require_once '../includes/header.php';
?>
<div class="card">
    <h1>Edit Kategori</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="<?= htmlspecialchars($nama) ?>" required>
        <button type="submit" class="btn">Perbarui</button>
        <a href="index.php" class="btn btn-abu">Batal</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>