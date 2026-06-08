<?php
// includes/header.php
require_once dirname(__DIR__) . '/config.php';
$profil      = getProfilSekolah();
$namaSekolah = $profil['nama_sekolah'] ?? 'SMA Negeri 1 Contoh';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$noHp        = $profil['telepon'] ?? '';
// Bersihkan nomor HP untuk WhatsApp (hilangkan strip, spasi, ganti 0 jadi 62)
$waNumber    = preg_replace('/[^0-9]/', '', $noHp);
if ($waNumber && $waNumber[0] === '0') $waNumber = '62' . substr($waNumber, 1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? clean($pageTitle) . ' — ' : '' ?><?= clean($namaSekolah) ?></title>
  <meta name="description" content="<?= clean(truncate($profil['visi'] ?? 'Website resmi ' . $namaSekolah, 155)) ?>">
  <meta name="base-url" content="<?= BASE_URL ?>">

  <!-- Open Graph / Social Media -->
  <meta property="og:type"        content="website">
  <meta property="og:title"       content="<?= isset($pageTitle) ? clean($pageTitle).' — ' : '' ?><?= clean($namaSekolah) ?>">
  <meta property="og:description" content="<?= clean(truncate($profil['visi'] ?? '', 155)) ?>">
  <meta property="og:url"         content="<?= BASE_URL ?>">
  <meta property="og:site_name"   content="<?= clean($namaSekolah) ?>">

  <!-- Twitter Card -->
  <meta name="twitter:card"        content="summary">
  <meta name="twitter:title"       content="<?= clean($namaSekolah) ?>">
  <meta name="twitter:description" content="<?= clean(truncate($profil['visi'] ?? '', 155)) ?>">

  <!-- Canonical -->
  <link rel="canonical" href="<?= BASE_URL . basename($_SERVER['PHP_SELF']) ?>">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">

  <!-- Stylesheet -->
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>

<!-- ===== PRELOADER ===== -->
<div id="preloader">
  <div class="preloader-logo"><?= mb_substr($namaSekolah, 0, 3) ?></div>
  <div class="preloader-bar"><div class="preloader-bar-inner"></div></div>
</div>

<!-- ===== SCROLL PROGRESS ===== -->
<div id="scrollProgress"></div>

<!-- ===== SEARCH OVERLAY ===== -->
<div class="search-overlay" id="searchOverlay">
  <div class="search-box">
    <div class="search-input-wrap">
      <span style="font-size:1.3rem;color:rgba(255,255,255,0.4)">🔍</span>
      <input type="text" id="searchInput" placeholder="Cari berita, pengumuman..." autocomplete="off">
      <button id="searchClose" style="background:none;border:none;color:rgba(255,255,255,0.4);font-size:1.4rem;cursor:pointer;padding:4px">✕</button>
    </div>
    <div class="search-hint">Tekan <kbd style="background:rgba(255,255,255,0.1);border-radius:4px;padding:2px 6px;font-size:0.75rem">Esc</kbd> untuk tutup &nbsp;·&nbsp; <kbd style="background:rgba(255,255,255,0.1);border-radius:4px;padding:2px 6px;font-size:0.75rem">Ctrl+K</kbd> untuk buka cepat</div>
    <div class="search-results" id="searchResults"></div>
  </div>
</div>

<!-- ===== TOPBAR ===== -->
<div class="topbar">
  <div class="container">
    <div class="topbar-left">
      <span>📍 <?= clean($profil['alamat'] ?? 'Alamat Sekolah') ?></span>
    </div>
    <div class="topbar-right">
      <?php if (!empty($profil['email'])): ?>
      <a href="mailto:<?= clean($profil['email']) ?>">✉ <?= clean($profil['email']) ?></a>
      <?php endif; ?>
      <?php if (!empty($profil['telepon'])): ?>
      <a href="tel:<?= clean($profil['telepon']) ?>">📞 <?= clean($profil['telepon']) ?></a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ===== NAVBAR ===== -->
<nav class="navbar" id="navbar">
  <div class="container">
    <a href="<?= BASE_URL ?>" class="navbar-brand">
      <div class="brand-logo"><?= mb_substr($namaSekolah, 0, 2) ?></div>
      <div class="brand-text">
        <span class="brand-name"><?= clean($namaSekolah) ?></span>
        <span class="brand-sub">Akreditasi <?= clean($profil['akreditasi'] ?? 'A') ?></span>
      </div>
    </a>

    <ul class="nav-menu" id="navMenu">
      <li><a href="<?= BASE_URL ?>"          class="<?= $currentPage==='index'                                   ?'active':'' ?>">Beranda</a></li>
      <li><a href="<?= BASE_URL ?>profil.php" class="<?= $currentPage==='profil'                                  ?'active':'' ?>">Profil</a></li>
      <li><a href="<?= BASE_URL ?>berita.php" class="<?= in_array($currentPage,['berita','detail_berita'])         ?'active':'' ?>">Berita</a></li>
      <li><a href="<?= BASE_URL ?>guru.php"   class="<?= $currentPage==='guru'                                    ?'active':'' ?>">Guru & Staf</a></li>
      <li><a href="<?= BASE_URL ?>galeri.php" class="<?= $currentPage==='galeri'                                  ?'active':'' ?>">Galeri</a></li>
      <li><a href="<?= BASE_URL ?>kontak.php" class="<?= $currentPage==='kontak'                                  ?'active':'' ?>">Kontak</a></li>
    </ul>

    <div style="display:flex;align-items:center;gap:8px">
      <!-- Search Button -->
      <button id="searchBtn" aria-label="Cari"
        style="background:none;border:1.5px solid var(--gray-200);border-radius:8px;
               width:38px;height:38px;cursor:pointer;font-size:1rem;
               display:flex;align-items:center;justify-content:center;
               transition:all 0.3s;color:var(--gray-500)"
        onmouseover="this.style.background='var(--gray-100)'"
        onmouseout="this.style.background='none'">🔍</button>

      <!-- Mobile Hamburger -->
      <div class="nav-toggle" id="navToggle">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>
</nav>
