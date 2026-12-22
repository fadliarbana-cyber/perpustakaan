<?php
require_once '../includes/cek_login.php';
require_once '../config/koneksi.php';

$id = $id ?? 0;
$kolom = ['kode_buku', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'kategori_id', 'stok'];
$buku = array_fill_keys($kolom, '');

if ($id) {
    $s = $pdo->prepare('SELECT * FROM buku WHERE id = ?');
    $s->execute([$id]);
    $buku = $s->fetch();
    if (!$buku) {
        header('Location: index.php');
        exit;
    }
}

$kategori = $pdo->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($kolom as $k) {
        $buku[$k] = trim($_POST[$k] ?? '');
    }

    $cek = $pdo->prepare('SELECT COUNT(*) FROM buku WHERE kode_buku = ? AND id <> ?');
    $cek->execute([$buku['kode_buku'], $id]);

    if ($buku['kode_buku'] === '' || $buku['judul'] === '' || $buku['kategori_id'] === '') {
        $error = 'Kode, judul, dan kategori wajib diisi.';
    } elseif ($cek->fetchColumn() > 0) {
        $error = 'Kode buku sudah dipakai.';
    } elseif (!ctype_digit($buku['stok'])) {
        $error = 'Stok harus angka 0 atau lebih.';
    } elseif ($buku['tahun_terbit'] !== '' && ($buku['tahun_terbit'] < 1901 || $buku['tahun_terbit'] > date('Y'))) {
        $error = 'Tahun terbit tidak valid.';
    } else {
        $nilai = [];
        foreach ($kolom as $k) {
            $nilai[] = $buku[$k] === '' ? null : $buku[$k];
        }

        if ($id) {
            $sql = 'UPDATE buku SET ' . implode(' = ?, ', $kolom) . ' = ? WHERE id = ?';
            $nilai[] = $id;
        } else {
            $sql = 'INSERT INTO buku (' . implode(', ', $kolom) . ') VALUES (?,?,?,?,?,?,?)';
        }
        $pdo->prepare($sql)->execute($nilai);
        $_SESSION['flash'] = 'Data buku berhasil disimpan.';
        header('Location: index.php');
        exit;
    }
}

$judul = $id ? 'Edit Buku' : 'Tambah Buku';
require_once '../includes/header.php';
?>
<div class="card">
    <h1>
        <?= $judul ?>
    </h1>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= $error ?>
        </div>
    <?php endif; ?>
    <form method="POST">
        <?php foreach ([
            'kode_buku' => 'Kode Buku',
            'judul' => 'Judul',
            'penulis' => 'Penulis',
            'penerbit' => 'Penerbit',
            'tahun_terbit' => 'Tahun Terbit',
            'stok' => 'Stok'
        ] as $k => $label): ?>
            <label>
                <?= $label ?>
            </label>
            <input type="text" name="<?= $k ?>" value="<?= htmlspecialchars($buku[$k] ?? '') ?>">
        <?php endforeach; ?>
        <label>Kategori</label>
        <select name="kategori_id">
            <option value="">-- Pilih --</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $k['id'] == $buku['kategori_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="btn">Simpan</button>
        <a href="index.php" class="btn btn-abu">Batal</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>