<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

$stmt = $pdo->query(
    'SELECT k.id, k.nama_kategori, COUNT(b.id) AS jumlah_buku
     FROM kategori k
     LEFT JOIN buku b ON b.kategori_id = k.id
     GROUP BY k.id, k.nama_kategori
     ORDER BY k.nama_kategori'
);
$data = $stmt->fetchAll();

$judul = 'Kategori';
require_once '../includes/header.php';
?>
<div class="card">
    <h1>Kategori Buku</h1>
    <a href="tambah.php" class="btn">+ Tambah Kategori</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Jumlah Buku</th>
            <th>Aksi</th>
        </tr>
        <?php if (!$data): ?>
            <tr>
                <td colspan="4">Belum ada kategori.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($data as $i => $k): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                <td><?= $k['jumlah_buku'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $k['id'] ?>" class="btn btn-edit">Edit</a>
                    <form method="POST" action="hapus.php" class="inline"
                        onsubmit="return confirm('Yakin hapus kategori ini?');">
                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                        <button type="submit" class="btn btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>