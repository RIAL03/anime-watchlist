# Nama : Muhammad Rizal Alfath
# NIM : 2409106039
# Kelas : Informatika A'24

# AniWatch - Anime Watchlist

AniWatch adalah aplikasi web sederhana untuk mengelola daftar tontonan anime Anda secara personal. Setiap pengguna dapat mendaftarkan akun, menambah, mengedit, dan menghapus anime yang ingin ditonton, sedang ditonton, atau telah selesai.

---

## Fitur Utama

- **Autentikasi pengguna:** Registrasi, login, dan logout.
- **Manajemen watchlist:** Tambah, edit, hapus, dan lihat detail anime.
- **Filter & pencarian:** Cari anime berdasarkan judul/genre, filter berdasarkan status (Watching, Completed, dll).
- **Rating & review:** Simpan rating dan ulasan untuk setiap anime.
- **Notifikasi aksi:** Feedback langsung setiap operasi berhasil/gagal.

---

## Kebutuhan Sistem

- PHP 8.0 atau lebih baru
- MySQL 5.7 atau lebih baru
- Web server (Apache)
- Browser modern

---

## Instalasi & Konfigurasi

1. **Clone repository**  
   ```bash
   git clone https://github.com/RIAL03/anime-watchlist.git
   ```

2. **Import database**  
   - Buka `anime_watchlist.sql` di phpMyAdmin atau MySQL CLI dan jalankan untuk membuat database beserta tabel.

3. **Konfigurasi koneksi database**  
   - Edit file `config/database.php` sesuai informasi database lokal:
     ```php
     $host = 'localhost';
     $dbname = 'anime_watchlist_db';
     $username = 'root'; 
     $password = '';
     ```

4. **Setting folder aplikasi**  
   - Pastikan aplikasi berada di folder yang dapat diakses web server, misalnya `/laragon/www/anime-watchlist`.
   - Akses melalui browser: `http://localhost/anime-watchlist`

---

## Struktur Folder

```
anime-watchlist/
├── config/
│   └── database.php
─── gambar/
│   └── gambar1.png
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   ├── process_anime.php
│   ├── delete.php
│   └── detail.php
├── templates/
│   ├── header.php
│   └── footer.php
├── index.php
├── login.php
├── register.php
├── logout.php
├── anime_watchlist.sql
└── README.md
```

---

## Contoh Config Database (Environment)

```php
// config/database.php
$host = 'localhost';
$dbname = 'anime_watchlist_db';
$username = 'root';
$password = '';
```

## Screenshot Aplikasi

![DashBoard](gambar/gambar1.png)