# 🏫 Web Sekolah Dinamis
### Full-Stack PHP + MySQL | Responsif | Panel Admin CRUD

---

## 📋 DAFTAR FITUR

### Halaman Publik
- **Beranda** — Hero animasi, statistik sekolah, berita terbaru, galeri, prestasi, ekskul
- **Profil** — Identitas sekolah, visi misi, sejarah, ekskul, prestasi
- **Berita** — List berita dengan filter kategori & pagination
- **Detail Berita** — Halaman artikel lengkap + sidebar berita lain
- **Guru & Staf** — Kartu guru dengan foto, jabatan, mata pelajaran
- **Galeri** — Grid foto dengan lightbox interaktif & filter album
- **Kontak** — Form kontak dengan simpan ke database

### Panel Admin (CRUD Lengkap)
- **Dashboard** — Statistik ringkas + grafik + quick links
- **Berita** — Tambah/edit/hapus berita + rich text editor + toggle publish
- **Galeri** — Upload/edit/hapus foto + manajemen album
- **Guru & Staf** — CRUD data guru dengan upload foto
- **Ekstrakurikuler** — Kelola daftar ekskul + ikon emoji
- **Prestasi** — Catat prestasi siswa per tingkat
- **Statistik** — Edit angka-angka di hero section
- **Profil Sekolah** — Edit semua info sekolah (visi, misi, kontak, dll)
- **Pesan Masuk** — Baca & balas pesan dari form kontak
- **Ubah Password** — Ganti password admin

### Teknis
- ✅ **Responsif** — Mobile-first, otomatis menyesuaikan semua ukuran layar
- ✅ **PDO + Prepared Statement** — Aman dari SQL Injection
- ✅ **Upload gambar** — Validasi tipe & ukuran file
- ✅ **Session-based auth** — Login admin aman
- ✅ **Scroll reveal** — Animasi saat scroll
- ✅ **Back to top** — Tombol kembali ke atas
- ✅ **Lightbox galeri** — Zoom foto interaktif
- ✅ **Views counter** — Hitung pembaca berita
- ✅ **SEO basic** — Title & meta description dinamis

---

## ⚙️ CARA INSTALASI

### 1. Persyaratan Server
- PHP 7.4 atau lebih baru (disarankan PHP 8.x)
- MySQL 5.7 atau lebih baru
- Apache dengan mod_rewrite aktif
- XAMPP / LARAGON / WAMP / hosting cPanel

### 2. Copy File ke Server
```
Letakkan folder `sekolah/` di dalam:
- XAMPP  : C:/xampp/htdocs/sekolah/
- LARAGON: C:/laragon/www/sekolah/
- Linux  : /var/www/html/sekolah/
```

### 3. Import Database
1. Buka **phpMyAdmin** di browser: `http://localhost/phpmyadmin`
2. Klik **New** → buat database baru bernama `sekolah_db`
3. Pilih database `sekolah_db` → klik tab **Import**
4. Pilih file `database.sql` → klik **Go**
5. Database berhasil terisi dengan data sample ✅

### 4. Konfigurasi Koneksi
Buka file `config.php`, sesuaikan bagian ini:

```php
define('DB_HOST', 'localhost');   // biasanya localhost
define('DB_USER', 'root');        // username MySQL Anda
define('DB_PASS', '');            // password MySQL Anda (kosong jika XAMPP default)
define('DB_NAME', 'sekolah_db'); // nama database yang dibuat tadi

define('BASE_URL', 'http://localhost/sekolah/'); // sesuaikan path Anda
```

### 5. Akses Website
- **Website**: `http://localhost/sekolah/`
- **Admin Panel**: `http://localhost/sekolah/admin/`

### 6. Login Admin
```
Username : admin
Password : admin123
```
⚠️ **WAJIB ganti password setelah login pertama!**
Masuk ke Admin → Ubah Password

---

## 🗂️ STRUKTUR FOLDER

```
sekolah/
├── admin/                    # Panel admin
│   ├── includes/
│   │   ├── admin_header.php  # Header sidebar admin
│   │   └── admin_footer.php  # Footer + JS admin
│   ├── index.php             # Dashboard
│   ├── login.php             # Halaman login
│   ├── logout.php            # Proses logout
│   ├── berita.php            # Kelola berita
│   ├── tambah_berita.php     # Form tambah berita
│   ├── edit_berita.php       # Form edit berita
│   ├── galeri.php            # Kelola galeri
│   ├── guru.php              # Kelola guru
│   ├── ekskul.php            # Kelola ekskul
│   ├── prestasi.php          # Kelola prestasi
│   ├── statistik.php         # Kelola statistik
│   ├── profil_sekolah.php    # Edit profil sekolah
│   ├── pesan.php             # Baca pesan masuk
│   └── password.php          # Ganti password
│
├── assets/
│   ├── css/
│   │   ├── style.css         # CSS halaman publik
│   │   └── admin.css         # CSS panel admin
│   └── js/
│       └── main.js           # JavaScript utama
│
├── includes/
│   ├── header.php            # Header + navbar publik
│   └── footer.php            # Footer + JS publik
│
├── uploads/                  # Folder upload gambar
│   ├── berita/               # Gambar berita
│   ├── galeri/               # Foto galeri
│   └── guru/                 # Foto guru
│
├── index.php                 # Halaman beranda
├── berita.php                # Daftar berita
├── detail_berita.php         # Detail artikel
├── profil.php                # Profil sekolah
├── guru.php                  # Halaman guru
├── galeri.php                # Halaman galeri
├── kontak.php                # Halaman kontak
├── config.php                # Konfigurasi & koneksi DB
├── database.sql              # File SQL import database
├── .htaccess                 # Konfigurasi Apache
└── README.md                 # Dokumentasi ini
```

---

## 🎨 KUSTOMISASI

### Ganti Nama Sekolah
Login admin → **Profil Sekolah** → edit semua informasi → Simpan

### Ganti Warna Tema
Buka `assets/css/style.css`, cari bagian `:root` di atas file:
```css
:root {
  --navy:  #0D1B2A;    /* Warna utama (biru tua) */
  --gold:  #C9A94B;    /* Warna aksen (emas) */
  --cream: #F9F5EE;    /* Warna background */
}
```
Ganti nilai hex sesuai warna sekolah Anda.

### Upload Foto
Semua upload gambar tersimpan di folder `uploads/`. Pastikan folder ini memiliki permission **write** (755 atau 775 di Linux).

```bash
# Jika di Linux/hosting:
chmod -R 775 uploads/
```

### Deploy ke Hosting (cPanel)
1. Compress folder `sekolah/` menjadi ZIP
2. Upload ke `public_html/` via File Manager cPanel
3. Extract file ZIP
4. Import `database.sql` via phpMyAdmin cPanel
5. Edit `config.php`: ubah DB_USER, DB_PASS, BASE_URL
6. Akses website di domain Anda

---

## 🔐 KEAMANAN

- Password di-hash dengan **bcrypt** (password_hash)
- Semua input dibersihkan dengan **htmlspecialchars**
- Query database menggunakan **PDO Prepared Statement**
- Folder `uploads/` diblokir eksekusi PHP via `.htaccess`
- File `config.php` diproteksi dari akses langsung

---

## 📞 INFO TEKNIS

| Item | Detail |
|------|--------|
| Bahasa | PHP 7.4+ |
| Database | MySQL 5.7+ |
| Frontend | HTML5 + CSS3 + Vanilla JS |
| Font | Playfair Display + Plus Jakarta Sans |
| Upload | PDO + move_uploaded_file |
| Auth | PHP Session |
| Responsif | CSS Grid + Flexbox + Media Query |

---

## 👨‍💻 Developed By 
**Imbran Darwis** — S1 Teknik Informatika  
Universitas Nusa Nipa Maumere, 2025  
Portfolio Project: Web Dinamis Sekolah (PHP/MySQL)

---
*Versi 1.0 — April 2026*
