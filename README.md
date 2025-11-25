# Belajar PDO

Proyek pembelajaran tentang menggunakan PHP PDO (PHP Data Objects) untuk berkomunikasi dengan database MySQL.

## Deskripsi Proyek

Proyek ini adalah aplikasi sederhana untuk menampilkan daftar siswa dan detail informasi siswa menggunakan PHP PDO. Aplikasi ini mendemonstrasikan cara menggunakan prepared statements untuk query database yang aman dari SQL injection.

## Struktur Proyek

```
belajarPDO/
├── config.php      # Konfigurasi koneksi database
├── students.php    # Halaman untuk menampilkan daftar siswa
├── student.php     # Halaman untuk menampilkan detail siswa
└── README.md       # File dokumentasi ini
```

## File-File

### config.php

File konfigurasi untuk menghubungkan aplikasi ke database MySQL.

- **Host**: localhost
- **User**: root
- **Database**: belajar-laravel
- Menggunakan PDO untuk koneksi database

### students.php

Halaman utama yang menampilkan daftar semua siswa dalam bentuk tabel.

- Mengambil data dari tabel `students`
- Menampilkan kolom: Id, Nama, Email, Nomor Telepon
- Setiap baris memiliki link untuk melihat detail siswa

### student.php

Halaman detail untuk menampilkan informasi lengkap seorang siswa.

- Menerima parameter `id` dari URL
- Menampilkan nama, email, dan nomor telepon siswa
- Menggunakan prepared statement untuk keamanan query

## Persyaratan

- PHP 5.3.6 atau lebih tinggi (untuk dukungan PDO)
- MySQL Server
- XAMPP atau web server lokal lainnya
- Database dengan tabel `students` yang memiliki struktur:
  ```sql
  CREATE TABLE students (
    id INT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255),
    telp VARCHAR(20)
  );
  ```

## Cara Menggunakan

1. Pastikan XAMPP sudah berjalan
2. Letakkan proyek di folder `htdocs` (sudah berada di `c:\xampp\htdocs\belajarPDO`)
3. Update konfigurasi database di `config.php` sesuai dengan setting lokal Anda jika berbeda
4. Akses aplikasi melalui browser:
   - Daftar siswa: `http://localhost/belajarPDO/students.php`
   - Detail siswa: `http://localhost/belajarPDO/student.php?id=1`

## Fitur Utama

✅ Koneksi database menggunakan PDO  
✅ Prepared statements untuk keamanan SQL  
✅ Menampilkan daftar siswa dari database  
✅ Menampilkan detail informasi siswa individual

## Catatan Pengembangan

- Gunakan prepared statements seperti yang sudah diimplementasikan untuk mencegah SQL injection
- Database name saat ini adalah `belajar-laravel`, pastikan database ini sudah dibuat
- Untuk pengembangan lebih lanjut, pertimbangkan untuk menambahkan:
  - Validasi input
  - Error handling yang lebih baik
  - Styling/CSS untuk UI yang lebih baik
  - Fitur CRUD lengkap (Create, Read, Update, Delete)

## Lisensi

Proyek pembelajaran pribadi
