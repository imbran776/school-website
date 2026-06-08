<?php
// admin/includes/admin_header.php
require_once dirname(dirname(__DIR__)) . '/config.php';
requireLogin();
$profil = getProfilSekolah();
$namaSekolah = $profil['nama_sekolah'] ?? 'SMA MUHAMMADIYAH MAUMERE';
$adminNama = $_SESSION['admin_nama'] ?? 'Admin';
$adminUser = $_SESSION['admin_user'] ?? 'admin';

// Hitung pesan belum baca
$db = getDB();
$unreadMsg = $db->query("SELECT COUNT(*) FROM kontak WHERE status='belum_dibaca'")->fetchColumn();

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? clean($pageTitle) . ' — ' : '' ?>Admin Panel | <?= clean($namaSekolah) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body>

<!-- Hamburger -->
<button class="hamburger" id="hamburger">
  <span></span><span></span><span></span>
</button>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <a href="<?= BASE_URL ?>admin/" class="sidebar-brand">
    <div class="brand-icon"><?= mb_substr($namaSekolah,0,2) ?></div>
    <div class="brand-info">
      <span class="brand-title"><?= clean($namaSekolah) ?></span>
      <span class="brand-sub">Admin Panel</span>
    </div>
  </a>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Utama</div>
    <a href="<?= BASE_URL ?>admin/" class="nav-item <?= $currentPage==='index' ? 'active' : '' ?>">
      <span class="nav-icon">🏠</span> Dashboard
    </a>

    <div class="nav-section-label">Konten</div>
    <a href="<?= BASE_URL ?>admin/berita.php" class="nav-item <?= in_array($currentPage,['berita','tambah_berita','edit_berita']) ? 'active' : '' ?>">
      <span class="nav-icon">📰</span> Berita
    </a>
    <a href="<?= BASE_URL ?>admin/galeri.php" class="nav-item <?= in_array($currentPage,['galeri','tambah_galeri','edit_galeri']) ? 'active' : '' ?>">
      <span class="nav-icon">🖼</span> Galeri
    </a>
    <a href="<?= BASE_URL ?>admin/prestasi.php" class="nav-item <?= in_array($currentPage,['prestasi','tambah_prestasi','edit_prestasi']) ? 'active' : '' ?>">
      <span class="nav-icon">🏆</span> Prestasi
    </a>

    <div class="nav-section-label">Data Sekolah</div>
    <a href="<?= BASE_URL ?>admin/guru.php" class="nav-item <?= in_array($currentPage,['guru','tambah_guru','edit_guru']) ? 'active' : '' ?>">
      <span class="nav-icon">👨‍🏫</span> Guru & Staf
    </a>
    <a href="<?= BASE_URL ?>admin/ekskul.php" class="nav-item <?= in_array($currentPage,['ekskul','tambah_ekskul','edit_ekskul']) ? 'active' : '' ?>">
      <span class="nav-icon">⚜️</span> Ekstrakurikuler
    </a>
    <a href="<?= BASE_URL ?>admin/statistik.php" class="nav-item <?= $currentPage==='statistik' ? 'active' : '' ?>">
      <span class="nav-icon">📊</span> Statistik
    </a>

    <div class="nav-section-label">Pengaturan</div>
    <a href="<?= BASE_URL ?>admin/profil_sekolah.php" class="nav-item <?= $currentPage==='profil_sekolah' ? 'active' : '' ?>">
      <span class="nav-icon">🏫</span> Profil Sekolah
    </a>
    <a href="<?= BASE_URL ?>admin/pesan.php" class="nav-item <?= $currentPage==='pesan' ? 'active' : '' ?>">
      <span class="nav-icon">✉</span> Pesan Masuk
      <?php if ($unreadMsg > 0): ?><span class="nav-badge"><?= $unreadMsg ?></span><?php endif; ?>
    </a>
    <a href="<?= BASE_URL ?>admin/password.php" class="nav-item <?= $currentPage==='password' ? 'active' : '' ?>">
      <span class="nav-icon">🔐</span> Ubah Password
    </a>

    <div class="nav-section-label">Aksi</div>
    <a href="<?= BASE_URL ?>" target="_blank" class="nav-item">
      <span class="nav-icon">🌐</span> Lihat Website
    </a>
    <a href="<?= BASE_URL ?>admin/logout.php" class="nav-item" style="color:rgba(239,68,68,0.8)">
      <span class="nav-icon">🚪</span> Keluar
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar"><?= mb_strtoupper(mb_substr($adminNama,0,2)) ?></div>
      <div>
        <div class="user-name"><?= clean($adminNama) ?></div>
        <div class="user-role">@<?= clean($adminUser) ?></div>
      </div>
    </div>
  </div>
</aside>

<!-- MAIN LAYOUT -->
<div class="admin-layout">
  <header class="admin-header">
    <div class="header-title">
      <?= isset($pageTitle) ? clean($pageTitle) : 'Dashboard' ?>
      <?php if (isset($pageSubtitle)): ?><span><?= clean($pageSubtitle) ?></span><?php endif; ?>
    </div>
    <div class="header-actions">
      <?php if ($unreadMsg > 0): ?>
      <a href="<?= BASE_URL ?>admin/pesan.php" class="notif-btn" title="Pesan belum dibaca">
        ✉ <span class="notif-dot"></span>
      </a>
      <?php endif; ?>
      <a href="<?= BASE_URL ?>" target="_blank" class="btn btn-outline btn-sm">🌐 Website</a>
    </div>
  </header>
  <main class="admin-content">
