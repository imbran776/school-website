# 🏫 School Website

> **Modern, fully-featured school website with admin panel, built with PHP & MySQL**

[![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql)](https://www.mysql.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Active-success?style=flat-square)](https://github.com/imbran776/school-website)

---

## 📖 About

A comprehensive school management website featuring a public-facing portal and a complete admin control panel. Built with vanilla PHP and MySQL, it provides schools with an easy-to-use platform to showcase information, manage content, and communicate with visitors.

### Key Highlights
- ✨ **Fully Responsive** — Mobile-first design adapts to all screen sizes
- 🔒 **Secure** — PDO prepared statements, bcrypt hashing, SQL injection protection
- ⚡ **Lightweight** — No heavy frameworks, pure PHP for maximum control
- 📱 **Admin Panel** — Complete CRUD operations for all content
- 🎯 **SEO Friendly** — Dynamic titles and meta descriptions

---

## ✨ Features

### 📄 Public Pages
- **Homepage** — Hero section, school statistics, latest news, gallery, achievements
- **About** — School identity, vision & mission, history, extracurriculars, achievements
- **News** — Article listings with category filtering and pagination
- **News Detail** — Full article view with sidebar of related posts
- **Teachers & Staff** — Staff directory with photos and positions
- **Gallery** — Photo gallery with interactive lightbox and album filters
- **Contact** — Contact form with database integration

### 🎛️ Admin Panel (Full CRUD)
- **Dashboard** — Statistics overview, quick links, activity tracking
- **News Management** — Add, edit, delete articles with rich text editor
- **Gallery Management** — Upload, manage, and organize photos by album
- **Staff Management** — Manage teacher and staff profiles with photos
- **Extracurricular** — Manage school activities with emoji icons
- **Achievements** — Track student achievements by grade level
- **Statistics** — Update homepage statistics and metrics
- **School Profile** — Edit all school information (vision, mission, contact)
- **Messages** — View and respond to contact form submissions
- **Security** — Change admin password

---

## 🛠️ Tech Stack

| Component | Technology |
|-----------|------------|
| **Backend** | PHP 7.4+ |
| **Database** | MySQL 5.7+ |
| **Frontend** | HTML5, CSS3, Vanilla JavaScript |
| **Server** | Apache with mod_rewrite |
| **Security** | PDO, bcrypt, prepared statements |
| **Authentication** | PHP Sessions |
| **Responsive** | CSS Grid, Flexbox, Media Queries |

---

## 📋 Requirements

- PHP 7.4 or higher (recommended PHP 8.x)
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- Web server: XAMPP, LARAGON, WAMP, or cPanel hosting

---

## 🚀 Quick Start

### 1. Setup Project
```bash
# Place the folder in your server root:
# - XAMPP:   C:/xampp/htdocs/sekolah/
# - LARAGON: C:/laragon/www/sekolah/
# - Linux:   /var/www/html/sekolah/

cd sekolah
```

### 2. Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create new database: `sekolah_db`
3. Go to Import tab → Select `database.sql` → Import

### 3. Configure Connection
Edit `config.php`:
```php
define('DB_HOST', 'localhost');      // Database host
define('DB_USER', 'root');           // MySQL username
define('DB_PASS', '');               // MySQL password
define('DB_NAME', 'sekolah_db');     // Database name
define('BASE_URL', 'http://localhost/sekolah/'); // Your domain/path
```

### 4. Access the Site
- **Website:** `http://localhost/sekolah/`
- **Admin Panel:** `http://localhost/sekolah/admin/`

### 5. Login
```
Username: admin
Password: admin123
```
⚠️ **Change password immediately after first login!**

---

## 📁 Project Structure

```
sekolah/
├── admin/                      # Admin panel
│   ├── includes/               # Admin components
│   ├── index.php               # Dashboard
│   ├── login.php               # Admin login
│   ├── berita.php              # News management
│   ├── galeri.php              # Gallery management
│   ├── guru.php                # Staff management
│   ├── ekskul.php              # Extracurricular management
│   ├── prestasi.php            # Achievement management
│   ├── statistik.php           # Statistics
│   ├── profil_sekolah.php      # School profile
│   ├── pesan.php               # Messages
│   └── password.php            # Change password
│
├── assets/                     # Static files
│   ├── css/                    # Stylesheets
│   │   ├── style.css           # Public site styles
│   │   └── admin.css           # Admin panel styles
│   └── js/
│       └── main.js             # JavaScript functionality
│
├── includes/                   # Public site components
│   ├── header.php              # Navigation
│   └── footer.php              # Footer
│
├── uploads/                    # User uploads
│   ├── berita/                 # News images
│   ├── galeri/                 # Gallery photos
│   └── guru/                   # Staff photos
│
├── index.php                   # Homepage
├── berita.php                  # News listing
├── detail_berita.php           # News detail
├── profil.php                  # About page
├── guru.php                    # Staff page
├── galeri.php                  # Gallery page
├── kontak.php                  # Contact page
├── config.php                  # Configuration & DB connection
├── database.sql                # Database schema & sample data
├── .htaccess                   # Apache configuration
└── README.md                   # This file
```

---

## 🎨 Customization

### Change School Name & Info
1. Login to admin panel
2. Go to **Profil Sekolah** (School Profile)
3. Edit all information → Save

### Change Theme Colors
Edit `assets/css/style.css` — Find the `:root` section:
```css
:root {
  --navy:  #0D1B2A;    /* Primary color */
  --gold:  #C9A94B;    /* Accent color */
  --cream: #F9F5EE;    /* Background color */
}
```

### Upload Folder Permissions
Ensure `uploads/` folder is writable:
```bash
# On Linux/hosting:
chmod -R 775 uploads/
```

### Deploy to Hosting (cPanel)
1. Compress `sekolah/` folder to ZIP
2. Upload to `public_html/` via File Manager
3. Extract the ZIP file
4. Import `database.sql` via phpMyAdmin
5. Edit `config.php` with hosting credentials
6. Access site at your domain

---

## 🔒 Security Features

- ✅ Passwords hashed with **bcrypt** (`password_hash()`)
- ✅ Input sanitization with **htmlspecialchars()**
- ✅ **PDO Prepared Statements** prevent SQL injection
- ✅ Upload folder protected from PHP execution (`.htaccess`)
- ✅ Configuration file protected from direct access
- ✅ Session-based authentication

---

## 📝 Database

The included `database.sql` contains:
- User accounts table with sample admin
- News articles with categories
- Staff and teacher information
- Photo gallery and albums
- Student achievements
- Contact messages
- School profile information

---

## 🤝 Contributing

Contributions are welcome! Feel free to:
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/awesome-feature`)
3. Commit your changes (`git commit -m 'Add awesome feature'`)
4. Push to the branch (`git push origin feature/awesome-feature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).

---

## 👨‍💻 Author

**Imbran Darwis**
- **GitHub:** [@imbran776](https://github.com/imbran776)
- **Education:** S1 Teknik Informatika, Universitas Nusa Nipa Maumere (2025)
- **Portfolio Project:** Modern School Website Management System

---

## 🎯 Roadmap

- [ ] Student portal integration
- [ ] Online admission system
- [ ] Event calendar
- [ ] Announcement notifications
- [ ] Multi-language support
- [ ] Dark mode theme
- [ ] REST API

---

<div align="center">

**Made with ❤️ by Imbran Darwis**

Version 1.0 • April 2026

</div>
