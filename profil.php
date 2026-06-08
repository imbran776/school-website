<?php
require_once 'config.php';
$db = getDB();
$pageTitle = 'Profil Sekolah';

$ekskul  = $db->query("SELECT * FROM ekskul WHERE status='aktif' ORDER BY id ASC")->fetchAll();
$prestasi = $db->query("SELECT * FROM prestasi ORDER BY tahun DESC LIMIT 8")->fetchAll();
$trophyMap = ['sekolah'=>'🥉','kecamatan'=>'🥈','kabupaten'=>'🥇','provinsi'=>'🏆','nasional'=>'🏅','internasional'=>'🌟'];
?>
<?php include 'includes/header.php'; ?>

<div class="breadcrumb-wrap">
  <div class="container">
    <h1 class="breadcrumb-title">Profil Sekolah</h1>
    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>">Beranda</a>
      <span>Profil</span>
    </div>
  </div>
</div>

<!-- Identitas Sekolah -->
<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center">
      <div class="reveal">
        <span class="section-label">Identitas</span>
        <h2 class="section-title" style="text-align:left"><?= clean($profil['nama_sekolah'] ?? '') ?></h2>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:24px">
          <?php $info = [
            ['NSS', $profil['nss'] ?? '-'],['NPSN', $profil['npsn'] ?? '-'],
            ['Akreditasi', $profil['akreditasi'] ?? '-'],['Kepala Sekolah', $profil['kepala_sekolah'] ?? '-'],
            ['Telepon', $profil['telepon'] ?? '-'],['Email', $profil['email'] ?? '-'],
          ]; ?>
          <?php foreach ($info as $item): ?>
          <div style="background:var(--gray-100);border-radius:10px;padding:14px 16px">
            <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px"><?= $item[0] ?></div>
            <div style="font-size:0.875rem;font-weight:600;color:var(--navy)"><?= clean($item[1]) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:16px;background:var(--gray-100);border-radius:10px;padding:14px 16px">
          <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:4px">Alamat</div>
          <div style="font-size:0.875rem;color:var(--navy)"><?= clean($profil['alamat'] ?? '-') ?></div>
        </div>
      </div>
      <div class="reveal">
        <div style="background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);border-radius:20px;padding:40px;position:relative;overflow:hidden">
          <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;background:rgba(201,169,75,0.1);border-radius:50%"></div>
          <div style="font-family:'Playfair Display',serif;font-size:4rem;text-align:center;margin-bottom:16px">🏫</div>
          <div style="text-align:center">
            <div style="font-family:'Playfair Display',serif;font-size:1.4rem;color:#fff;font-weight:700;margin-bottom:8px"><?= clean($profil['nama_sekolah'] ?? '') ?></div>
            <div style="display:inline-block;background:var(--gold);color:var(--navy);font-size:0.8rem;font-weight:700;padding:6px 16px;border-radius:100px;margin-bottom:20px">Akreditasi <?= clean($profil['akreditasi'] ?? 'A') ?></div>
          </div>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:8px">
            <?php $stats = $db->query("SELECT * FROM statistik ORDER BY urutan LIMIT 3")->fetchAll(); ?>
            <?php foreach ($stats as $s): ?>
            <div style="background:rgba(255,255,255,0.07);border-radius:10px;padding:14px 8px;text-align:center">
              <div style="font-size:1.4rem;margin-bottom:4px"><?= $s['ikon'] ?></div>
              <div style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--gold);font-weight:700"><?= clean($s['nilai']) ?></div>
              <div style="font-size:0.65rem;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.06em;margin-top:2px"><?= clean($s['label']) ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Visi Misi -->
<section class="section-sm" id="visi-misi" style="background:var(--gray-100)">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Arah & Tujuan</span>
      <h2 class="section-title">Visi & Misi</h2>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">
      <div class="card reveal" style="padding:36px;border-top:4px solid var(--gold)">
        <div style="font-size:1.8rem;margin-bottom:16px">🎯</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--navy);margin-bottom:16px">Visi</h3>
        <p style="font-style:italic;color:var(--gray-700);line-height:1.8;font-size:0.95rem">"<?= clean($profil['visi'] ?? '') ?>"</p>
      </div>
      <div class="card reveal" style="padding:36px;border-top:4px solid var(--navy-light)">
        <div style="font-size:1.8rem;margin-bottom:16px">📋</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--navy);margin-bottom:16px">Misi</h3>
        <?php $misiLines = explode("\n", $profil['misi'] ?? ''); ?>
        <ul style="padding-left:20px;color:var(--gray-700);line-height:2;font-size:0.9rem">
          <?php foreach ($misiLines as $m): if(trim($m)): ?>
            <li><?= clean(ltrim($m,'1234567890. ')) ?></li>
          <?php endif; endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Sejarah -->
<?php if (!empty($profil['sejarah'])): ?>
<section class="section">
  <div class="container" style="max-width:800px">
    <div class="section-header">
      <span class="section-label">Latar Belakang</span>
      <h2 class="section-title">Sejarah Singkat</h2>
    </div>
    <div class="card reveal" style="padding:40px">
      <p style="font-size:1rem;color:var(--gray-700);line-height:1.9"><?= nl2br(clean($profil['sejarah'])) ?></p>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Ekstrakurikuler -->
<?php if (!empty($ekskul)): ?>
<section class="section-sm" id="ekskul" style="background:var(--gray-100)">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Pengembangan Diri</span>
      <h2 class="section-title">Ekstrakurikuler</h2>
    </div>
    <div class="grid grid-3 grid-auto">
      <?php foreach ($ekskul as $e): ?>
      <div class="ekskul-card reveal">
        <div class="ekskul-icon"><?= $e['ikon'] ?></div>
        <div class="ekskul-name"><?= clean($e['nama']) ?></div>
        <div class="ekskul-desc"><?= clean($e['deskripsi'] ?? '') ?></div>
        <div style="font-size:0.78rem;color:var(--gray-500);margin-bottom:4px">Pembina: <?= clean($e['pembina'] ?? '-') ?></div>
        <div class="ekskul-meta">⏰ <?= clean($e['jadwal'] ?? '') ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Prestasi -->
<?php if (!empty($prestasi)): ?>
<section class="section" id="prestasi">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Kebanggaan</span>
      <h2 class="section-title">Prestasi Sekolah</h2>
    </div>
    <div class="grid grid-2 grid-auto">
      <?php foreach ($prestasi as $p): ?>
      <div class="prestasi-card reveal">
        <div class="prestasi-trophy"><?= $trophyMap[$p['tingkat']] ?? '🏆' ?></div>
        <div class="prestasi-body">
          <span class="prestasi-tingkat"><?= ucfirst(clean($p['tingkat'])) ?></span>
          <div class="prestasi-nama"><?= clean($p['nama_prestasi']) ?></div>
          <div class="prestasi-siswa"><?= clean($p['nama_siswa'] ?? '') ?> &mdash; <?= clean((string)$p['tahun']) ?></div>
          <?php if (!empty($p['deskripsi'])): ?>
          <div style="font-size:0.8rem;color:var(--gray-500);margin-top:4px"><?= clean($p['deskripsi']) ?></div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<style>
@media(max-width:768px){
  section .container>div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important}
  section .container>div[style*="grid-template-columns:1fr 1fr;gap:32px"]{grid-template-columns:1fr!important}
}
</style>

<?php include 'includes/footer.php'; ?>
