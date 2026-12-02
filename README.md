# Praktikum 10: PHP OOP dan Framework Modular

Implementasi konsep Object-Oriented Programming (OOP) pada PHP menggunakan *class library* (`Form` dan `Database`), pola arsitektur *Front Controller*, sistem *routing* berbasis *whitelist*, serta *URL rewriting* menggunakan `.htaccess`.

## Kebutuhan Perangkat
- PHP >= 8.0 (Laragon / XAMPP)
- Apache Web Server (dengan `mod_rewrite` aktif)
- MySQL / MariaDB
- Visual Studio Code & Web Browser

## Instalasi & Konfigurasi Database
1. Ekstrak folder `lab10_php_oop` ke dalam direktori document root (`C:\laragon\www\lab10_php_oop`).
2. Buat database baru bernama `latihan_oop` melalui phpMyAdmin atau HeidiSQL.
3. Import atau jalankan skrip `database.sql` untuk membuat tabel `users`, `kategori`, dan `artikel`.
4. Sesuaikan kredensial koneksi pada file `config.php`:
   ```php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan_oop"
   ];
   ```

## Struktur Folder
```text
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── mobil.php
├── latihan1_mahasiswa.php
├── latihan2_form.php
├── latihan3_db.php
├── pengayaan_produk.php
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   └── kategori/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Daftar Route
| URL Path | File Modul Tujuan | Keterangan |
| :--- | :--- | :--- |
| `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Menampilkan daftar artikel |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel baru |
| `/lab10_php_oop/artikel/ubah?id={id}` | `module/artikel/ubah.php` | Form ubah artikel |
| `/lab10_php_oop/artikel/hapus?id={id}` | `module/artikel/hapus.php` | Menghapus artikel |
| `/lab10_php_oop/kategori/index` | `module/kategori/index.php` | Menampilkan daftar kategori |
| `/lab10_php_oop/kategori/tambah` | `module/kategori/tambah.php` | Form tambah kategori |
| `/lab10_php_oop/kategori/ubah?id={id}` | `module/kategori/ubah.php` | Form ubah kategori |
| `/lab10_php_oop/kategori/hapus?id={id}` | `module/kategori/hapus.php` | Menghapus kategori |
| `/lab10_php_oop/admin/rahasia` | *(Tidak terdaftar)* | Menampilkan halaman error **404 Not Found** |

## Langkah Pengujian
1. Jalankan Apache dan MySQL pada Laragon.
2. Uji masing-masing file latihan di browser:
   - `http://localhost/lab10_php_oop/mobil.php`
   - `http://localhost/lab10_php_oop/latihan1_mahasiswa.php`
   - `http://localhost/lab10_php_oop/latihan2_form.php`
   - `http://localhost/lab10_php_oop/latihan3_db.php`
   - `http://localhost/lab10_php_oop/pengayaan_produk.php`
3. Uji Aplikasi Modular & Routing:
   - Buka `http://localhost/lab10_php_oop/artikel/index` dan `http://localhost/lab10_php_oop/kategori/index`.
   - Uji operasi Tambah (termasuk memasukkan teks dengan tanda kutip tunggal `'`), Ubah, dan Hapus data.
   - Uji akses URL yang tidak terdaftar seperti `http://localhost/lab10_php_oop/admin/rahasia` untuk memastikan respons **404**.

## Kendala dan Solusi
- **Kendala 1:** URL tanpa `index.php` memunculkan error *404 Not Found* dari server Apache.
  - **Solusi:** Memastikan modul `mod_rewrite` aktif pada Laragon dan mengatur `RewriteBase /lab10_php_oop/` di dalam file `.htaccess`.
- **Kendala 2:** Risiko *SQL Injection* saat menyimpan teks artikel yang mengandung tanda kutip atau karakter khusus.
  - **Solusi:** Menggunakan *prepared statement* (`prepare()`, `bind_param()`, `execute()`) pada seluruh kueri di `class/Database.php`.
