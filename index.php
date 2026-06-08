<?php
require_once 'config.php';
$db = getDB();
$pageTitle = 'Beranda';

// Ambil berita terbaru
$beritaTerbaru = $db->query("SELECT * FROM berita WHERE status='publish' ORDER BY created_at DESC LIMIT 3")->fetchAll();

// Statistik
$statistik = $db->query("SELECT * FROM statistik ORDER BY urutan ASC")->fetchAll();

// Prestasi terbaru
$prestasi = $db->query("SELECT * FROM prestasi ORDER BY tahun DESC, id DESC LIMIT 4")->fetchAll();

// Ekskul
$ekskul = $db->query("SELECT * FROM ekskul WHERE status='aktif' ORDER BY id ASC LIMIT 6")->fetchAll();

// Galeri terbaru
$galeri = $db->query("SELECT * FROM galeri WHERE status='aktif' ORDER BY created_at DESC LIMIT 6")->fetchAll();

$trophyMap = [
  'sekolah' => '🥉', 'kecamatan' => '🥈', 'kabupaten' => '🥇',
  'provinsi' => '🏆', 'nasional' => '🏅', 'internasional' => '🌟'
];
?>
<?php include 'includes/header.php'; ?>

<!-- ======== HERO ======== -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-pattern"></div>
  <div class="container" style="position:relative;z-index:2">
    <div class="hero-content">
      <div class="hero-badge">Sekolah Terbaik Pilihan Masyarakat</div>
      <h1>
        Selamat Datang di<br>
        <span class="accent"><?= clean($profil['nama_sekolah']) ?></span>
      </h1>
      <p>
        Membentuk generasi unggul yang berkarakter, berprestasi, dan siap menghadapi tantangan masa depan dengan landasan ilmu dan iman.
      </p>
      <div class="hero-actions">
        <a href="profil.php" class="btn btn-primary">🏫 Profil Sekolah</a>
        <a href="kontak.php" class="btn btn-outline">✉ Hubungi Kami</a>
      </div>
    </div>

    <!-- Hero Stats -->
    <?php if (!empty($statistik)): ?>
    <div class="hero-stats">
      <?php foreach (array_slice($statistik, 0, 4) as $s): ?>
      <div class="hero-stat">
        <span class="num"><?= clean($s['nilai']) ?></span>
        <span class="lbl"><?= clean($s['label']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ======== PENGUMUMAN CEPAT ======== -->
<?php
$pengumuman = $db->query("SELECT * FROM berita WHERE status='publish' AND kategori='pengumuman' ORDER BY created_at DESC LIMIT 1")->fetch();
if ($pengumuman):
?>
<div style="background:var(--gold);padding:14px 0;">
  <div class="container" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
    <span style="background:var(--navy);color:var(--gold);font-size:0.7rem;font-weight:700;letter-spacing:0.1em;padding:4px 10px;border-radius:100px;white-space:nowrap;text-transform:uppercase">📢 Pengumuman</span>
    <a href="detail_berita.php?slug=<?= urlencode($pengumuman['slug']) ?>" style="color:var(--navy);font-size:0.875rem;font-weight:600;text-decoration:none;flex:1">
      <?= clean($pengumuman['judul']) ?> — <?= tglIndo($pengumuman['created_at']) ?>
    </a>
    <a href="berita.php?kat=pengumuman" style="color:var(--navy);font-size:0.78rem;font-weight:700;white-space:nowrap;text-decoration:none">Lihat Semua →</a>
  </div>
</div>
<?php endif; ?>

<!-- ======== STATS ======== -->
<?php if (!empty($statistik)): ?>
<section class="stats-section">
  <div class="container" style="position:relative;z-index:1">
    <div class="grid grid-4 grid-auto">
      <?php foreach ($statistik as $s): ?>
      <div class="stat-box reveal">
        <span class="stat-icon"><?= $s['ikon'] ?></span>
        <span class="stat-value"><?= clean($s['nilai']) ?></span>
        <span class="stat-label"><?= clean($s['label']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ======== BERITA TERBARU ======== -->
<?php if (!empty($beritaTerbaru)): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Info Terkini</span>
      <h2 class="section-title">Berita & Kegiatan</h2>
      <p class="section-desc">Ikuti informasi terbaru seputar kegiatan, prestasi, dan pengumuman sekolah.</p>
    </div>
    <div class="grid grid-3 grid-auto">
      <?php foreach ($beritaTerbaru as $b): ?>
      <div class="card reveal">
        <?php if (!empty($b['gambar']) && file_exists(UPLOAD_PATH . 'berita/' . $b['gambar'])): ?>
          <img src="<?= UPLOAD_URL ?>berita/<?= urlencode($b['gambar']) ?>" alt="<?= clean($b['judul']) ?>" class="card-img">
        <?php else: ?>
          <div class="card-img img-placeholder" style="min-height:200px">🏫</div>
        <?php endif; ?>
        <div class="card-body">
          <span class="card-category"><?= ucfirst(clean($b['kategori'])) ?></span>
          <h3 class="card-title">
            <a href="detail_berita.php?slug=<?= urlencode($b['slug']) ?>"><?= clean($b['judul']) ?></a>
          </h3>
          <p class="card-text"><?= truncate($b['isi'], 130) ?></p>
          <div class="card-meta">
            <span>📅 <?= tglIndo($b['created_at']) ?></span>
            <span>👁 <?= number_format($b['views']) ?> dibaca</span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px">
      <a href="berita.php" class="btn btn-navy">Lihat Semua Berita →</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ======== PROFIL SINGKAT ======== -->
<section class="section-sm" style="background:var(--navy)">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center">
      <div class="reveal">
        <span class="section-label" style="margin-bottom:12px">Tentang Kami</span>
        <h2 style="font-family:'Playfair Display',serif;font-size:clamp(1.6rem,3vw,2.4rem);color:#fff;font-weight:700;line-height:1.25;margin-bottom:20px">
          <?= clean(truncate($profil['visi'] ?? 'Sekolah Unggul Berkarakter', 80)) ?>
        </h2>
        <p style="color:rgba(255,255,255,0.65);line-height:1.8;margin-bottom:28px">
          <?= clean(truncate($profil['sejarah'] ?? '', 280)) ?>
        </p>
        <div style="display:flex;gap:16px;flex-wrap:wrap">
          <div style="text-align:center;padding:16px 24px;background:rgba(255,255,255,0.06);border-radius:12px">
            <div style="font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:var(--gold)"><?= date('Y') - ($profil ? 1975 : 2000) ?>+</div>
            <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.06em">Tahun Pengalaman</div>
          </div>
          <div style="text-align:center;padding:16px 24px;background:rgba(255,255,255,0.06);border-radius:12px">
            <div style="font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:var(--gold)"><?= clean($profil['akreditasi'] ?? 'A') ?></div>
            <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.06em">Akreditasi</div>
          </div>
        </div>
        <div style="margin-top:28px">
          <a href="profil.php" class="btn btn-primary">Selengkapnya</a>
        </div>
      </div>
      <div class="reveal" style="position:relative">
        <div style="background:rgba(201,169,75,0.12);border:1px solid rgba(201,169,75,0.2);border-radius:20px;padding:36px">
          <div style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:20px">Visi Sekolah</div>
          <p style="font-family:'Playfair Display',serif;font-size:1.05rem;color:#fff;line-height:1.7;margin-bottom:24px">
            "<?= clean($profil['visi'] ?? '') ?>"
          </p>
          <div style="height:1px;background:rgba(255,255,255,0.1);margin-bottom:24px"></div>
          <div style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:12px">Kepala Sekolah</div>
          <div style="display:flex;align-items:center;gap:12px">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--gold),var(--gold-light));border-radius:50%;display:grid;place-items:center;font-size:1.2rem;color:var(--navy);font-weight:700;flex-shrink:0">👤</div>
            <div>
              <div style="color:#fff;font-weight:600;font-size:0.9rem"><?= clean($profil['kepala_sekolah'] ?? '') ?></div>
              <div style="color:rgba(255,255,255,0.45);font-size:0.78rem">Kepala Sekolah</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======== EKSKUL ======== -->
<?php if (!empty($ekskul)): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Pengembangan Diri</span>
      <h2 class="section-title">Ekstrakurikuler</h2>
      <p class="section-desc">Wadah pengembangan bakat dan minat siswa di luar kegiatan akademis.</p>
    </div>
    <div class="grid grid-3 grid-auto">
      <?php foreach ($ekskul as $e): ?>
      <div class="ekskul-card reveal">
        <div class="ekskul-icon"><?= $e['ikon'] ?></div>
        <div class="ekskul-name"><?= clean($e['nama']) ?></div>
        <div class="ekskul-desc"><?= clean(truncate($e['deskripsi'] ?? '', 100)) ?></div>
        <div class="ekskul-meta">⏰ <?= clean($e['jadwal'] ?? '') ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ======== PRESTASI ======== -->
<?php if (!empty($prestasi)): ?>
<section class="section-sm" style="background:var(--gray-100)">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Kebanggaan Kami</span>
      <h2 class="section-title">Prestasi Terkini</h2>
    </div>
    <div class="grid grid-2 grid-auto">
      <?php foreach ($prestasi as $p): ?>
      <div class="prestasi-card reveal">
        <div class="prestasi-trophy"><?= $trophyMap[$p['tingkat']] ?? '🏆' ?></div>
        <div class="prestasi-body">
          <span class="prestasi-tingkat"><?= ucfirst(clean($p['tingkat'])) ?></span>
          <div class="prestasi-nama"><?= clean($p['nama_prestasi']) ?></div>
          <div class="prestasi-siswa"><?= clean($p['nama_siswa'] ?? '') ?> — <?= $p['tahun'] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ======== GALERI ======== -->
<?php if (!empty($galeri)): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Momen Bersama</span>
      <h2 class="section-title">Galeri Foto</h2>
    </div>
    <div class="galeri-grid">
      <?php foreach ($galeri as $g): ?>
      <div class="galeri-item reveal" onclick="window.location='galeri.php'">
        <?php if (!empty($g['gambar']) && file_exists(UPLOAD_PATH . 'galeri/' . $g['gambar'])): ?>
          <img src="<?= UPLOAD_URL ?>galeri/<?= urlencode($g['gambar']) ?>" alt="<?= clean($g['judul'] ?? '') ?>">
        <?php else: ?>
          <div style="width:100%;height:100%;background:linear-gradient(135deg,#1e3a5f,#0d1b2a);display:flex;align-items:center;justify-content:center;font-size:3rem">
            🖼
          </div>
        <?php endif; ?>
        <div class="galeri-overlay">
          <span><?= clean($g['judul'] ?? 'Foto') ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:36px">
      <a href="galeri.php" class="btn btn-navy">Lihat Semua Galeri →</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ======== CTA KONTAK ======== -->
<section class="section-sm" style="background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%)">
  <div class="container" style="text-align:center;max-width:600px">
    <span class="section-label">Bersama Kami</span>
    <h2 style="font-family:'Playfair Display',serif;font-size:clamp(1.6rem,3vw,2.2rem);color:#fff;font-weight:700;margin:12px 0 16px">
      Punya Pertanyaan? Kami Siap Membantu
    </h2>
    <p style="color:rgba(255,255,255,0.65);margin-bottom:32px;line-height:1.7">
      Hubungi kami untuk informasi lebih lanjut tentang pendaftaran, akademis, atau kegiatan sekolah.
    </p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a href="kontak.php" class="btn btn-primary">✉ Kirim Pesan</a>
      <?php if (!empty($profil['telepon'])): ?>
      <a href="tel:<?= clean($profil['telepon']) ?>" class="btn btn-outline">📞 <?= clean($profil['telepon']) ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
