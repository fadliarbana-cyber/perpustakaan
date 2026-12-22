# Sistem Informasi Perpustakaan

Aplikasi web untuk mengelola data perpustakaan: buku, kategori, anggota, dan peminjaman.

## Tech Stack
PHP (native, PDO), MySQL, HTML, CSS

## Fitur
- [x] Login / logout dengan password hash dan session
- [x] CRUD kategori buku
- [ ] CRUD buku (pencarian, pagination)
- [ ] CRUD anggota
- [ ] Peminjaman dan pengembalian, hitung denda
- [ ] Laporan

## Cara Menjalankan
1. Install XAMPP, lalu nyalakan Apache dan MySQL
2. Taruh folder project di `C:\xampp\htdocs\perpustakaan`
3. Import `database.sql` lewat phpMyAdmin
4. Buat akun admin pertama (lihat catatan di bawah)
5. Buka `http://localhost/perpustakaan/auth/login.php`