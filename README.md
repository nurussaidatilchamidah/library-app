# Library App

Aplikasi perpustakaan berbasis web untuk mengelola data buku, anggota, dan peminjaman.

## Fitur
- Pengelolaan data buku (tambah, ubah, hapus)
- Pengelolaan data mahasiswa/anggota
- Pencatatan peminjaman dan pengembalian buku
- [Tambahkan fitur lain yang benar-benar ada di kode]

## Teknologi
- Laravel (Blade)
- PHP [versi]
- MySQL

## Cara Menjalankan

```bash
git clone https://github.com/nurussaidatilchamidah/library-app.git
cd library-app
composer install
cp .env.example .env
php artisan key:generate
# Atur koneksi database di .env
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Peran
Full-Stack Developer (proyek akademik, 2025).

