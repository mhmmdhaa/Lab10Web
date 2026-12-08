# Praktikum 10: PHP OOP dan Framework Modular (`Lab10Web`)

- **Nama:** Nur Muhammad Baha Uddin Naqsabandi
- **NIM:** 312510264
- **Program Studi:** Teknik Informatika — Universitas Pelita Bangsa
- **Mata Kuliah:** Pemrograman Web
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.

---

## 1. Tujuan Project
Menerapkan konsep Object-Oriented Programming (OOP) pada PHP dengan membangun *class library* yang dapat digunakan kembali (`Form` dan `Database`), memisahkan konfigurasi koneksi database serta komponen *template* antarmuka (`header`, `sidebar`, `footer`), dan menyusun kerangka aplikasi modular dengan mekanisme *Front Controller*, *routing* berbasis *whitelist*, serta *URL rewriting* menggunakan `.htaccess`.

## 2. Kebutuhan Perangkat
- Web Server Lokal: Apache (Laragon / XAMPP) dengan modul `mod_rewrite` aktif
- PHP 8.x dengan ekstensi `mysqli`
- Database Server: MySQL / MariaDB (`latihan_oop`)
- Editor Kode: Visual Studio Code & Web Browser

## 3. Cara Menjalankan Aplikasi
1. Ekstrak folder `lab10_php_oop` ke direktori `C:\laragon\www\lab10_php_oop`.
2. Jalankan layanan **Apache** dan **MySQL** melalui Laragon.
3. Impor file `database.sql` ke phpMyAdmin / HeidiSQL atau jalankan kuerinya untuk membuat database `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel`.
4. Sesuaikan kredensial koneksi database pada `config.php` jika diperlukan.
5. Akses aplikasi modular di browser melalui `http://localhost/lab10_php_oop/artikel/index` atau uji file latihan satuan (`mobil.php`, `mahasiswa.php`, `form_input.php`, `latihan3_db.php`, `pengayaan_produk.php`).

## 4. Struktur Direktori Modular
```text
lab10_php_oop/
├── index.php
├── .htaccess
├── config.php
├── database.sql
├── mobil.php
├── mahasiswa.php
├── form_input.php
├── latihan1_mahasiswa.php
├── latihan2_form.php
├── latihan3_db.php
├── pengayaan_produk.php
├── README.md
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── dashboard/
│   │   ├── index.php
│   │   └── profil.php
│   └── kategori/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── screenshoots/
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

```markdown
![Struktur Direktori Modular](screenshoots/foto6.png)
```

## 5. Daftar Rute Aplikasi
| URL Rewrite | File Modul Target | Keterangan |
| :--- | :--- | :--- |
| `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Menampilkan seluruh daftar artikel dari database |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Form dinamis tambah artikel baru |
| `/lab10_php_oop/artikel/ubah?id={id}` | `module/artikel/ubah.php` | Form dinamis ubah data artikel berdasarkan ID |
| `/lab10_php_oop/artikel/hapus?id={id}` | `module/artikel/hapus.php` | Proses hapus artikel berdasarkan ID |
| `/lab10_php_oop/kategori/index` | `module/kategori/index.php` | Menampilkan daftar kategori artikel |
| `/lab10_php_oop/kategori/tambah` | `module/kategori/tambah.php` | Form tambah kategori baru |
| `/lab10_php_oop/kategori/ubah?id={id}` | `module/kategori/ubah.php` | Form ubah nama kategori berdasarkan ID |
| `/lab10_php_oop/kategori/hapus?id={id}` | `module/kategori/hapus.php` | Proses hapus kategori berdasarkan ID |
| `/lab10_php_oop/auth/register` | `module/auth/register.php` | Registrasi pengguna baru dengan password hash |
| `/lab10_php_oop/auth/login` | `module/auth/login.php` | Login pengguna dan pembuatan session |
| `/lab10_php_oop/auth/logout` | `module/auth/logout.php` | Menghapus session dan logout |
| `/lab10_php_oop/dashboard/index` | `module/dashboard/index.php` | Halaman dashboard pengguna (wajib login) |
| `/lab10_php_oop/dashboard/profil` | `module/dashboard/profil.php` | Halaman profil pengguna dari session (wajib login) |
| `/lab10_php_oop/admin/kelola` | `module/admin/kelola.php` | Halaman kelola khusus role `admin` |
| `/lab10_php_oop/admin/rahasia` | *(Tidak terdaftar)* | Halaman error 404 (rute ditolak oleh whitelist) |

## 6. Dokumentasi Hasil Praktikum

### 6.1 Praktik Class Mobil (`mobil.php`)
Implementasi dasar OOP pada PHP menggunakan `class Mobil` dengan *property* `private` (`$warna`, `$merk`, `$harga`), `__construct()`, serta *method* `gantiWarna()` dan `tampilkanInfo()`. Perubahan warna pada objek `$mobilA` tidak memengaruhi objek `$mobilB`.

```markdown
![Praktik Class Mobil](screenshoots/foto1.png)
```

### 6.2 Latihan 1: Class Mahasiswa (`mahasiswa.php`)
Membuat `class Mahasiswa` dengan tiga *property* (`$nim`, `$nama`, `$programStudi`), *constructor*, dan *method* `ubahProgramStudi()` serta `tampilkanData()`. Pengujian pada tiga objek membuktikan setiap *instance* bersifat independen.

```markdown
![Latihan 1 Class Mahasiswa](screenshoots/foto2.png)
```

### 6.3 Membangun Class Form (`form_input.php` & `class/Form.php`)
Class library `Form` membangkitkan berbagai elemen input HTML (`text`, `date`, `password`, `radio`, `select`, `checkbox`, `textarea`) secara dinamis melalui `addField()` dan `displayForm()`, lengkap dengan validasi `required`, nilai *default*, serta *escaping* HTML (`htmlspecialchars`) pada output `POST`.

```markdown
![Tampilan Form Input Mahasiswa](screenshoots/foto3.png)

![Hasil Submit Form dengan Escaping HTML](screenshoots/foto4.png)
```

### 6.4 Koneksi Database (`latihan3_db.php` & `class/Database.php`)
Class library `Database` membaca kredensial dari `config.php` dan menjalankan operasi baca, tambah (`insertUser`), serta hapus (`deleteUser`) menggunakan *prepared statement* (`prepare()`, `bind_param()`, `execute()`) untuk mencegah *SQL Injection*.

```markdown
![Pengujian Koneksi dan CRUD Database](screenshoots/foto5.png)
```

### 6.5 Template Layout (`template/`)
Komponen antarmuka dipecah menjadi `template/header.php`, `template/sidebar.php`, dan `template/footer.php` agar kerangka halaman konsisten di seluruh modul tanpa duplikasi kode HTML.

```markdown
![Template Layout Modular](screenshoots/foto7.png)
```

### 6.6 Pengamanan Rute dan Pengaksesan Panel Admin (`.htaccess` & `index.php`)
File `.htaccess` mengalihkan permintaan URL bersih tanpa `index.php` ke *Front Controller* (`index.php`), yang kemudian mencocokkan segmen rute terhadap daftar *whitelist* `$routes`. Akses ke rute ilegal seperti `/lab10_php_oop/admin/rahasia` ditolak dengan kode status HTTP `404`.

```markdown
![Pengamanan Rute dan Pengaksesan Panel Admin](screenshoots/foto8.png)
```

### 6.7 Hasil Pengujian CRUD (`module/artikel/` & `module/kategori/`)
Seluruh operasi CRUD terintegrasi penuh antara `Form.php`, `Database.php`, sistem *template*, dan *routing* modular dengan URL bersih `/lab10_php_oop/artikel/index`.

```markdown
![Hasil Pengujian CRUD Modular](screenshoots/foto9.png)
```

## 7. Kendala dan Solusi
- **Kendala 1 (`Unknown database 'latihan_oop'` saat pertama kali menguji koneksi):** Muncul ketika `latihan3_db.php` dijalankan sebelum database dibuat di server MySQL Laragon.  
  **Solusi:** Menjalankan skrip `database.sql` melalui phpMyAdmin / HeidiSQL untuk membuat database `latihan_oop` beserta seluruh tabel awal (`users`, `kategori`, dan `artikel`).
- **Kendala 2 (`Cannot modify header information - headers already sent` saat aksi hapus/redirect):** Terjadi apabila rute aksi seperti `artikel/hapus` atau `kategori/hapus` dieksekusi setelah `template/header.php` mengirimkan output HTML ke browser.  
  **Solusi:** Menangani rute aksi hapus dan proses `header("Location: ...")` di `index.php` sebelum baris `include __DIR__ . "/template/header.php";` dipanggil.
- **Kendala 3 (URL Rewrite `.htaccess` tidak terbaca jika nama folder berbeda):** Aturan `RewriteBase` tidak akan mengarahkan permintaan ke `index.php` dengan benar apabila nama folder proyek tidak sesuai.  
  **Solusi:** Menyesuaikan `RewriteBase /lab10_php_oop/` di `.htaccess` dan memastikan modul `mod_rewrite` Apache pada Laragon dalam keadaan aktif.

---

# Tambahan Praktikum 11: Autentikasi dan Manajemen Sesi PHP

## 8. Perubahan Skema Database (`latihan_oop.users`)
Menambahkan kolom `password_hash` dan `role` serta indeks `UNIQUE` pada kolom `email` pada tabel `users`:

```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NOT NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

ALTER TABLE users ADD UNIQUE (email);
```

### 8.1 Akun Uji (Tanpa Password Asli)
- **User Biasa:** `nur.muhamad.baha@gmail.com` (Role: `user`)
- **Administrator:** `admin@example.com` (Role: `admin` — diubah melalui `UPDATE users SET role = 'admin'`)

## 9. Dokumentasi Hasil Praktikum 11

### 9.1 Persiapan Database (`users`)
Menjalankan query `ALTER TABLE users` pada phpMyAdmin untuk menambahkan kolom `password_hash`, `role`, dan indeks `UNIQUE` pada `email`.

```markdown
![Persiapan Database Praktikum 11](screenshoots/foto10.png)
```

### 9.2 Tambahan Method pada `class/Database.php`
Menambahkan method `findUserByEmail($email)` dan `registerUser($nama, $email, $passwordHash)` menggunakan *prepared statement*.

```markdown
![Tambahan Method Database.php](screenshoots/foto11.png)
```

### 9.3 Pembuatan Class `Auth.php`
Membuat `class/Auth.php` berisi method `check()`, `user()`, `requireLogin()`, dan `requireRole($role)` untuk pengecekan sesi dan pembatasan hak akses di sisi server.

```markdown
![Menambahkan Auth pada Class](screenshoots/foto12.png)
```

### 9.4 Halaman Registrasi & Validasi Input
Pengujian halaman autentikasi serta validasi saat registrasi (data kosong, format email salah, password kurang dari 8 karakter, dan email sudah terdaftar):

```markdown
![Halaman Login](screenshoots/foto13.png)

![Submit Data Kosong](screenshoots/foto14.png)

![Submit Email Salah](screenshoots/foto15.png)

![Submit Password Kurang dari 8 Karakter](screenshoots/foto16.png)

![Submit Email Sudah Terdaftar](screenshoots/foto17.png)
```

### 9.5 Pengujian Login, Dashboard, dan Ketahanan Sesi (`F5`)
Pengujian penolakan password salah dengan pesan umum, keberhasilan login menuju `/dashboard/index`, serta ketahanan sesi saat halaman di-refresh (`F5`):

```markdown
![Login Password Tidak Sesuai](screenshoots/foto18.png)

![Login Berhasil dan Dashboard](screenshoots/foto19.png)

![Refresh F5 Halaman Dashboard](screenshoots/foto20.png)
```

### 9.6 Pengujian Logout, Rute Tidak Terdaftar (`404`), dan Hak Akses Role (`403`)
Pengujian penghapusan sesi saat logout (redirect ke login jika akses `/dashboard/index`), penolakan rute tak terdaftar (`404`), serta penolakan akses `/admin/kelola` untuk akun role `user` (`403`):

```markdown
![Logout dan Redirect ke Login](screenshoots/foto21.png)

![Mengakses Artikel Tidak Terdaftar 404](screenshoots/foto22.png)

![Pengaksesan Dashboard Admin Sebagai User 403](screenshoots/foto23.png)
```

## 10. Kendala dan Solusi Praktikum 11
- **Kendala 4 (`Warning: session_start(): Cannot send session cookie - headers already sent`):** Terjadi apabila `session_start()` dipanggil setelah template `header.php` menghasilkan output HTML.  
  **Solusi:** Meletakkan pemanggilan `session_start();` di baris paling awal pada `index.php` sebelum pemanggilan `require_once` dan `template/header.php`.
- **Kendala 5 (Akses autentikasi dan halaman admin menghasilkan `404 Not Found` atau `403 Forbidden`):** Terjadi karena perbedaan nama folder proyek (`/Lab10Web/` vs `/lab10_php_oop/`) pada *redirect*, rute baru belum masuk *whitelist*, atau kolom `role` di database masih bernilai `'user'`.  
  **Solusi:** Menyesuaikan seluruh URL *redirect* menjadi `/lab10_php_oop/`, mendaftarkan semua rute baru ke array `$routes` di `index.php`, dan memperbarui role akun admin di database melalui query `UPDATE users SET role = 'admin'`.