# UAS Rekayasa Web: Sarana & Prasarana Kantin Al Hasra

Laravel 13 + Bootstrap 5 + jQuery DataTables. Kategori NIM berakhiran 6: **Data Sarana Prasarana**
(ID Sarana, Gambar, Nama Sarana, Jenis, Kondisi, Lokasi, plus kolom pendukung Jumlah dan Keterangan).

## Fitur
| Fitur | Keterangan |
|---|---|
| Halaman publik | Beranda, Data Sarana (pencarian, filter jenis/kondisi, pagination 9 data), Detail, Tentang |
| Login | Tabel `users` (kolom `username` + `password` bcrypt), session manual, middleware `admin` |
| CRUD admin | index, create, show, store, edit, update, destroy + upload gambar |
| DataTables | Tabel admin (cari, urut, pagination) |
| Validasi | `$request->validate()` dengan pesan Bahasa Indonesia |
| Export PDF | `/admin/sarana/laporan` (DomPDF) |
| Tanpa paket terlarang | Tidak memakai Filament, Livewire, Jetstream, Breeze, Nova, Voyager |

## Akun login
Username `admin` / Password `admin12345`

## Setup lokal (Laragon/XAMPP, PHP 8.3+, MySQL)
1. Ganti `NIM` di nama folder dan `.env` (`DB_DATABASE=db_uas_NIM`).
2. Buat database kosong `db_uas_NIM` di MySQL (phpMyAdmin).
3. Jalankan:
```bash
composer install
cp .env.example .env        # lewati jika .env sudah ada
php artisan key:generate    # lewati jika APP_KEY sudah terisi
php artisan migrate:fresh --seed
php artisan serve
```
Buka http://localhost:8000 (publik) dan http://localhost:8000/login (admin).
Semua aset (Bootstrap, jQuery, DataTables) sudah lokal di `public/assets`, tidak perlu npm.

## Test
```bash
php artisan test
```

## Deploy Wasmer
Lihat `app.yaml.contoh`. Wasmer menyuntikkan `DB_HOST, DB_PORT, DB_NAME, DB_USERNAME, DB_PASSWORD`
(config sudah membaca `DB_NAME`). Setelah deploy, jalankan `php artisan migrate --force --seed` sekali
(lewat SSH/jobs Wasmer). Gambar hasil upload baru bisa hilang jika filesystem Wasmer tidak persisten.
