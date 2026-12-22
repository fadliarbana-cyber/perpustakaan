<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

$cari = trim($_GET['cari'] ?? '');
$hal = max(1, (int) ($_GET['hal'] ?? 1));
$per = 5;
$like = "%$cari%";

$hitung = $pdo->prepare('SELECT COUNT(*) FROM buku WHERE judul LIKE ? OR penulis LIKE ?');
$hitung->execute([$like, $like]);
$totalHal = max(1, (int) ceil($hitung->fetchColumn() / $per));
$hal = min($hal, $totalHal);
$offset = ($hal - 1) * $per;

$stmt = $pdo->prepare(
    "SELECT b.*, k.nama_kategori FROM buku b
     LEFT JOIN kategori k ON k.id = b.kategori_id
     WHERE b.judul LIKE ? OR b.penulis LIKE ?
     ORDER BY b.judul LIMIT $per OFFSET $offset"
);
$stmt->execute([$like, $like]);
$data = $stmt->fetchAll();

$judul = 'Buku';
require_once '../includes/header.php';
?>
<div class="card">
    <h1>Data Buku</h1>
    <a href="tambah.php" class="btn">+ Tambah Buku</a>
    <form method="GET">
        <input type="text" name="cari" placeholder="Cari judul atau penulis" value="<?= htmlspecialchars($cari) ?>">
        <button class="btn">Cari</button>
    </form>
    <table>
        <tr>
            <th>Kode</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php if (!$data): ?>
            <tr>
                <td colspan="6">Tidak ada data.</td>
            </tr>
        <?php endif; ?>
        <?php foreach ($data as $b): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($b['kode_buku']) ?>
                </td>
                <td>
                    <?= htmlspecialchars($b['judul']) ?>
                </td>
                <td>
                    <?= htmlspecialchars($b['penulis'] ?? '') ?>
                </td>
                <td>
                    <?= htmlspecialchars($b['nama_kategori'] ?? '-') ?>
                </td>
                <td>
                    <?= $b['stok'] ?>
                </td>
                <td>
                    <a href="edit.php?id=<?= $b['id'] ?>" class="btn btn-edit">Edit</a>
                    <form method="POST" action="hapus.php" class="inline"
                        onsubmit="return confirm('Yakin hapus buku ini?');">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <button class="btn btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p>
        <?php for ($i = 1; $i <= $totalHal; $i++): ?>
            <a class="btn <?= $i === $hal ? '' : 'btn-abu' ?>" href="?hal=<?= $i ?>&cari=<?= urlencode($cari) ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </p>
</div>
<?php require_once '../includes/footer.php'; ?>