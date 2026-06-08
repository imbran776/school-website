<?php
require_once 'config.php';
$db = getDB();
$pageTitle = 'Guru & Staf';

$guruList = $db->query("SELECT * FROM guru WHERE status='aktif' ORDER BY urutan ASC, id ASC")->fetchAll();
$kepala = array_filter($guruList, fn($g) => stripos($g['jabatan'],'kepala sekolah') !== false);
$wakilList = array_filter($guruList, fn($g) => stripos($g['jabatan'],'wakil') !== false);
$guruBiasa = array_filter($guruList, fn($g) => stripos($g['jabatan'],'kepala') === false && stripos($g['jabatan'],'wakil') === false);
?>
<?php include 'includes/header.php'; ?>

<div class="breadcrumb-wrap">
  <div class="container">
    <h1 class="breadcrumb-title">Guru & Tenaga Kependidikan</h1>
    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>">Beranda</a>
      <span>Guru & Staf</span>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">

    <!-- Kepala Sekolah -->
    <?php foreach ($kepala as $g): ?>
    <div style="max-width:360px;margin:0 auto 64px;text-align:center" class="reveal">
      <div style="font-size:0.72rem;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--gold);margin-bottom:12px">Pimpinan Sekolah</div>
      <div class="card" style="padding:36px;border-top:4px solid var(--gold)">
        <?php if (!empty($g['foto']) && file_exists(UPLOAD_PATH.'guru/'.$g['foto'])): ?>
          <img src="<?= UPLOAD_URL ?>guru/<?= urlencode($g['foto']) ?>" alt="<?= clean($g['nama']) ?>" style="width:110px;height:110px;border-radius:50%;object-fit:cover;margin:0 auto 16px;display:block;border:4px solid var(--gold)">
        <?php else: ?>
          <div style="width:110px;height:110px;border-radius:50%;background:linear-gradient(135deg,var(--navy),var(--navy-light));margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:2.8rem;color:var(--gold);border:4px solid var(--gold)">👤</div>
        <?php endif; ?>
        <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--navy);margin-bottom:6px"><?= clean($g['nama']) ?></div>
        <div style="font-size:0.78rem;font-weight:700;color:var(--gold);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px"><?= clean($g['jabatan']) ?></div>
        <?php if (!empty($g['pendidikan'])): ?>
        <div style="font-size:0.82rem;color:var(--gray-500)">Pendidikan: <?= clean($g['pendidikan']) ?></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Wakil Kepala -->
    <?php if (!empty($wakilList)): ?>
    <div class="section-header" style="margin-bottom:36px">
      <span class="section-label">Struktural</span>
      <h2 class="section-title">Wakil Kepala Sekolah</h2>
    </div>
    <div class="grid grid-3 grid-auto" style="margin-bottom:64px">
      <?php foreach ($wakilList as $g): ?>
      <div class="guru-card reveal">
        <?php if (!empty($g['foto']) && file_exists(UPLOAD_PATH.'guru/'.$g['foto'])): ?>
          <img src="<?= UPLOAD_URL ?>guru/<?= urlencode($g['foto']) ?>" alt="<?= clean($g['nama']) ?>" class="guru-avatar">
        <?php else: ?>
          <div class="guru-avatar"><?= mb_strtoupper(mb_substr($g['nama'],0,2)) ?></div>
        <?php endif; ?>
        <div class="guru-name"><?= clean($g['nama']) ?></div>
        <div class="guru-jabatan"><?= clean($g['jabatan']) ?></div>
        <div class="guru-mapel"><?= clean($g['mapel'] ?? '') ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Guru Mata Pelajaran -->
    <?php if (!empty($guruBiasa)): ?>
    <div class="section-header" style="margin-bottom:36px">
      <span class="section-label">Tenaga Pengajar</span>
      <h2 class="section-title">Guru Mata Pelajaran</h2>
    </div>
    <div class="grid grid-4 grid-auto">
      <?php foreach ($guruBiasa as $g): ?>
      <div class="guru-card reveal">
        <?php if (!empty($g['foto']) && file_exists(UPLOAD_PATH.'guru/'.$g['foto'])): ?>
          <img src="<?= UPLOAD_URL ?>guru/<?= urlencode($g['foto']) ?>" alt="<?= clean($g['nama']) ?>" class="guru-avatar">
        <?php else: ?>
          <div class="guru-avatar" style="font-size:1.4rem"><?= mb_strtoupper(mb_substr($g['nama'],0,2)) ?></div>
        <?php endif; ?>
        <div class="guru-name"><?= clean($g['nama']) ?></div>
        <div class="guru-jabatan"><?= clean($g['mapel'] ?? $g['jabatan']) ?></div>
        <?php if (!empty($g['nip'])): ?>
        <div class="guru-mapel">NIP: <?= clean($g['nip']) ?></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($guruList)): ?>
    <div style="text-align:center;padding:80px 0;color:var(--gray-500)">
      <div style="font-size:3rem;margin-bottom:16px">👨‍🏫</div>
      <p>Data guru belum tersedia.</p>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
