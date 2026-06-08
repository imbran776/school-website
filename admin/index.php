<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();
$stats = [
  ['icon'=>'📰','label'=>'Total Berita',    'val'=> $db->query("SELECT COUNT(*) FROM berita")->fetchColumn(),           'color'=>'navy'],
  ['icon'=>'👨‍🏫','label'=>'Guru & Staf',    'val'=> $db->query("SELECT COUNT(*) FROM guru WHERE status='aktif'")->fetchColumn(), 'color'=>'gold'],
  ['icon'=>'🖼','label'=>'Foto Galeri',     'val'=> $db->query("SELECT COUNT(*) FROM galeri")->fetchColumn(),           'color'=>'green'],
  ['icon'=>'🏆','label'=>'Prestasi',        'val'=> $db->query("SELECT COUNT(*) FROM prestasi")->fetchColumn(),         'color'=>'blue'],
  ['icon'=>'✉','label'=>'Pesan Masuk',     'val'=> $db->query("SELECT COUNT(*) FROM kontak")->fetchColumn(),           'color'=>'red'],
  ['icon'=>'👁','label'=>'Total Views',     'val'=> number_format($db->query("SELECT SUM(views) FROM berita")->fetchColumn() ?: 0), 'color'=>'navy'],
];

$beritaTerbaru = $db->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT 5")->fetchAll();
$pesanTerbaru  = $db->query("SELECT * FROM kontak ORDER BY created_at DESC LIMIT 5")->fetchAll();
$kategoriStats = $db->query("SELECT kategori, COUNT(*) as total FROM berita GROUP BY kategori")->fetchAll();
?>

<!-- Stat Cards -->
<div class="stat-cards">
  <?php foreach ($stats as $s): ?>
  <div class="stat-card">
    <div class="stat-card-icon <?= $s['color'] ?>"><?= $s['icon'] ?></div>
    <div>
      <div class="stat-card-value"><?= $s['val'] ?></div>
      <div class="stat-card-label"><?= $s['label'] ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Row 2 -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">

  <!-- Berita Terbaru -->
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title">📰 Berita Terbaru</div>
      <a href="berita.php" class="btn btn-outline btn-sm">Kelola Berita</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Views</th></tr></thead>
        <tbody>
          <?php foreach ($beritaTerbaru as $b): ?>
          <tr>
            <td style="max-width:240px"><a href="edit_berita.php?id=<?= $b['id'] ?>" style="color:var(--navy);font-weight:600;text-decoration:none;font-size:0.85rem"><?= clean(truncate($b['judul'],50)) ?></a></td>
            <td><span class="badge badge-blue"><?= ucfirst(clean($b['kategori'])) ?></span></td>
            <td>
              <?php if ($b['status']==='publish'): ?>
                <span class="badge badge-green">Publish</span>
              <?php else: ?>
                <span class="badge badge-yellow">Draft</span>
              <?php endif; ?>
            </td>
            <td style="white-space:nowrap"><?= date('d/m/Y', strtotime($b['created_at'])) ?></td>
            <td><?= number_format($b['views']) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($beritaTerbaru)): ?><tr><td colspan="5" style="text-align:center;padding:24px;color:var(--gray-500)">Belum ada berita</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pesan & Statistik -->
  <div style="display:flex;flex-direction:column;gap:20px">

    <!-- Kategori Chart -->
    <div class="panel">
      <div class="panel-header"><div class="panel-title">📊 Berita per Kategori</div></div>
      <div class="panel-body" style="padding:20px">
        <?php foreach ($kategoriStats as $k): ?>
        <div style="margin-bottom:12px">
          <div style="display:flex;justify-content:space-between;font-size:0.8rem;margin-bottom:4px">
            <span style="font-weight:600;color:var(--gray-700)"><?= ucfirst(clean($k['kategori'])) ?></span>
            <span style="color:var(--gray-500)"><?= $k['total'] ?></span>
          </div>
          <?php $max = max(array_column($kategoriStats,'total')); ?>
          <div style="background:var(--gray-100);border-radius:100px;height:6px;overflow:hidden">
            <div style="width:<?= round($k['total']/$max*100) ?>%;height:100%;background:linear-gradient(90deg,var(--navy),var(--navy-light));border-radius:100px"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($kategoriStats)): ?><div style="text-align:center;color:var(--gray-500);font-size:0.85rem;padding:16px">Belum ada data</div><?php endif; ?>
      </div>
    </div>

    <!-- Pesan Terbaru -->
    <div class="panel">
      <div class="panel-header">
        <div class="panel-title">✉ Pesan Masuk</div>
        <a href="pesan.php" class="btn btn-outline btn-sm">Lihat Semua</a>
      </div>
      <div class="panel-body" style="padding:16px">
        <?php foreach ($pesanTerbaru as $p): ?>
        <div style="padding:10px;border-radius:8px;<?= $p['status']==='belum_dibaca' ? 'background:rgba(59,130,246,0.05);border-left:3px solid var(--blue)' : '' ?>;margin-bottom:8px">
          <div style="font-weight:600;font-size:0.82rem;color:var(--navy)"><?= clean($p['nama']) ?></div>
          <div style="font-size:0.75rem;color:var(--gray-500)"><?= clean(truncate($p['subjek'] ?? $p['pesan'],50)) ?></div>
          <div style="font-size:0.72rem;color:var(--gray-500);margin-top:2px"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($pesanTerbaru)): ?><div style="text-align:center;color:var(--gray-500);font-size:0.85rem;padding:16px">Belum ada pesan</div><?php endif; ?>
      </div>
    </div>
  </div>

</div>

<!-- Quick Links -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-top:20px">
  <?php $qlinks = [
    ['href'=>'tambah_berita.php','icon'=>'📝','label'=>'Tambah Berita'],
    ['href'=>'guru.php','icon'=>'👤','label'=>'Tambah Guru'],
    ['href'=>'galeri.php','icon'=>'📷','label'=>'Upload Foto'],
    ['href'=>'prestasi.php','icon'=>'🏆','label'=>'Tambah Prestasi'],
    ['href'=>'profil_sekolah.php','icon'=>'⚙','label'=>'Edit Profil'],
    ['href'=>'pesan.php','icon'=>'✉','label'=>'Baca Pesan'],
  ]; ?>
  <?php foreach ($qlinks as $q): ?>
  <a href="<?= $q['href'] ?>" style="display:flex;align-items:center;gap:10px;padding:14px;background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow-sm);text-decoration:none;color:var(--navy);font-size:0.85rem;font-weight:600;border:1.5px solid var(--gray-200);transition:all 0.25s" onmouseover="this.style.borderColor='var(--navy)';this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='var(--gray-200)';this.style.transform=''">
    <span style="font-size:1.2rem"><?= $q['icon'] ?></span>
    <?= $q['label'] ?>
  </a>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
