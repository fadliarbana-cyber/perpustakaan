<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

$error = '';
$nama = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');

    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $error = 'Nama kategori maksimal 100 karakter.';
    } else {
        $cek = $pdo->prepare('SELECT COUNT(*) FROM kategori WHERE nama_kategori = ?');
        $cek->execute([$nama]);

        if ($cek->fetchColumn() > 0) {
            $error = 'Kategori tersebut sudah ada.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)');
            $stmt->execute([$nama]);
            $_SESSION['flash'] = 'Kategori berhasil ditambahkan.';
            header('Location: index.php');
            exit;
        }
    }
}

$judul = 'Tambah Kategori';
require_once '../includes/header.php';
?>
<div class="card">
    <h1>Tambah Kategori</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="<?= htmlspecialchars($nama) ?>" required>
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn btn-abu">Batal</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>