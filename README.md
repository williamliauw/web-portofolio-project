# Portofolio Pribadi

Website portofolio dengan halaman publik dan panel admin untuk mengelola mata kuliah, proyek, sertifikat, dan pengalaman organisasi. Dibuat tanpa framework: HTML, CSS, JavaScript, PHP native, dan MySQL/MariaDB.
(Status: dalam pengembangan, isi masih data contoh)

## Fitur

- Halaman publik yang membaca data dari database
- Filter kategori dan pencarian proyek, modal detail dengan cuplikan kode
- Panel admin dengan login berbasis sesi dan CRUD untuk empat jenis data
- Unggah gambar atau PDF (maksimal 2 MB) dengan pratinjau dan dialog konfirmasi hapus
- Responsif dan menghormati pengaturan `prefers-reduced-motion`

## Menjalankan di XAMPP

1. Salin folder proyek ke `htdocs/` dan nyalakan Apache serta MySQL.
2. Buat database `portfolio_db` di phpMyAdmin, pilih database itu, lalu import `database/database.sql`.
3. Salin `config/database.example.php` menjadi `config/database.php` dan sesuaikan akun MySQL.
4. Situs: `http://localhost/<nama-folder>/`. Admin: `http://localhost/<nama-folder>/admin/login.php`.

Akun awal `admin` dengan password `Admin#12345`. Ganti sebelum dipublikasikan.

Jika database dibuat sebelum fitur foto organisasi ada, jalankan `database/migrations/001_organizations_photo.sql`.

## Struktur

```
admin/        halaman admin (login, dashboard, daftar, form)
assets/       css, js, images (foto profil), uploads (hasil unggah), docs (CV)
config/       koneksi database
database/     skema SQL dan migrasi
includes/     fungsi bersama dan definisi data
index.php     halaman publik
```

Foto profil: simpan sebagai `assets/images/profil.jpg` (atau `.png`, `.webp`).

## Keamanan

Query memakai prepared statement, output di-escape, form memakai token CSRF, ID sesi diganti setelah login, dan unggahan dicek tipe aslinya lalu disimpan dengan nama acak. Folder `config/`, `includes/`, `database/`, dan `assets/uploads/` dilindungi lewat `.htaccess` (butuh Apache).

## Batasan

- Belum ada pembatasan percobaan login dan belum ada fitur ganti password lewat panel
- Belum ada tes otomatis, baru diuji manual di XAMPP
- Data contoh dan teks `TODO` di `index.php` harus diganti sebelum dipublikasikan
- Bagian profil dan hero masih diedit langsung di `index.php`

## Tangkapan layar

![Layar utama](docs/screenshots/layar-utama.png)

![Tentang saya dan akademik (1)](docs/screenshots/tentang-akademik-1.png)

![Tentang saya dan akademik (2)](docs/screenshots/tentang-akademik-2.png)

![Proyek](docs/screenshots/proyek.png)

![Sertifikat dan organisasi](docs/screenshots/sertifikat-organisasi.png)

![Kontak](docs/screenshots/kontak.png)
