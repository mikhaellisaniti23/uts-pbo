# Buku Keuangan (Laravel 13)

Aplikasi CRUD sederhana untuk mengelola data **Keuangan** menggunakan pola
**Route → Controller → Blade**. Data disimpan di **session** (`SESSION_DRIVER=file`),
tanpa koneksi database.

## Kebutuhan

- PHP 8.3 atau lebih baru
- Composer

## Langkah Menjalankan Proyek

1. Clone repository:
   ```bash
   git clone <url-repository>
   cd buku_keuangan
   ```
2. Install dependency:
   ```bash
   composer install
   ```
3. Salin file environment dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Pastikan pada file `.env` terdapat:
   ```
   SESSION_DRIVER=file
   ```
   dan folder `storage/framework/sessions` dapat ditulisi.
5. Jalankan server:
   ```bash
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000/keuangan` di browser.

## Daftar Route

| No | HTTP Method | URI                     | Nama Route        | Aksi Controller |
|----|-------------|-------------------------|-------------------|-----------------|
| 1  | GET         | /keuangan               | keuangan.index    | index           |
| 2  | GET         | /keuangan/create        | keuangan.create   | create          |
| 3  | POST        | /keuangan               | keuangan.store    | store           |
| 4  | GET         | /keuangan/{kode}        | keuangan.show     | show            |
| 5  | GET         | /keuangan/{kode}/edit   | keuangan.edit     | edit            |
| 6  | PUT/PATCH   | /keuangan/{kode}        | keuangan.update   | update          |
| 7  | DELETE      | /keuangan/{kode}        | keuangan.destroy  | destroy         |

Lihat daftar route dengan:
```bash
php artisan route:list
```

## File Utama

- `routes/web.php` — definisi route bernama yang terhubung ke `KeuanganController`.
- `app/Http/Controllers/KeuanganController.php` — logika CRUD (index, create, store, show, edit, update, destroy) dengan data di session.
- `resources/views/layouts/app.blade.php` — layout utama (judul, navigasi, konten, footer).
- `resources/views/keuangan/index.blade.php` — halaman daftar keuangan.
- `resources/views/keuangan/show.blade.php` — halaman detail keuangan.
- `resources/views/keuangan/create.blade.php` — form tambah keuangan.
- `resources/views/keuangan/edit.blade.php` — form edit keuangan.
- `resources/views/keuangan/_form.blade.php` — field form yang dipakai bersama oleh form tambah dan edit.
