<?php
require_once 'config.php';
$db = getDB();
$pageTitle = 'Berita & Pengumuman';

$kat = isset($_GET['kat']) ? clean($_GET['kat']) : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$where = "WHERE status='publish'";
$params = [];
if ($kat) { $where .= " AND kategori=?"; $params[] = $kat; }

$total = $db->prepare("SELECT COUNT(*) FROM berita $where");
$total->execute($params);
$total = $total->fetchColumn();
$totalPage = ceil($total / $perPage);

$stmt = $db->prepare("SELECT * FROM berita $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$beritaList = $stmt->fetchAll();

$katList = ['berita'=>'Berita','pengumuman'=>'Pengumuman','kegiatan'=>'Kegiatan','prestasi'=>'Prestasi'];
?>
<?php include 'includes/header.php'; ?>

<div class="breadcrumb-wrap">
  <div class="container">
    <h1 class="breadcrumb-title">Berita & Pengumuman</h1>
    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>">Beranda</a>
      <span>Berita</span>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <!-- Filter Kategori -->
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:40px;justify-content:center">
      <a href="berita.php" class="btn <?= !$kat ? 'btn-navy' : 'btn-outline' ?> btn-sm">Semua</a>
      <?php foreach ($katList as $k => $v): ?>
      <a href="berita.php?kat=<?= $k ?>" class="btn <?= $kat===$k ? 'btn-navy' : 'btn-outline' ?> btn-sm"><?= $v ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($beritaList)): ?>
      <div style="text-align:center;padding:80px 0;color:var(--gray-500)">
        <div style="font-size:3rem;margin-bottom:16px">📰</div>
        <p>Belum ada berita untuk kategori ini.</p>
      </div>
    <?php else: ?>
      <div class="grid grid-3 grid-auto">
        <?php foreach ($beritaList as $b): ?>
        <div class="card reveal">
          <?php if (!empty($b['gambar']) && file_exists(UPLOAD_PATH.'berita/'.$b['gambar'])): ?>
            <img src="<?= UPLOAD_URL ?>berita/<?= urlencode($b['gambar']) ?>" alt="<?= clean($b['judul']) ?>" class="card-img">
          <?php else: ?>
            <div class="card-img img-placeholder" style="min-height:200px;font-size:3rem">🏫</div>
          <?php endif; ?>
          <div class="card-body">
            <span class="card-category"><?= $katList[$b['kategori']] ?? ucfirst(clean($b['kategori'])) ?></span>
            <h3 class="card-title"><a href="detail_berita.php?slug=<?= urlencode($b['slug']) ?>"><?= clean($b['judul']) ?></a></h3>
            <p class="card-text"><?= truncate($b['isi'], 120) ?></p>
            <div class="card-meta">
              <span>📅 <?= tglIndo($b['created_at']) ?></span>
              <span>👁 <?= number_format($b['views']) ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPage > 1): ?>
      <div class="pagination">
        <?php if ($page > 1): ?>
          <a href="?<?= $kat ? 'kat='.$kat.'&' : '' ?>page=<?= $page-1 ?>">‹ Prev</a>
        <?php endif; ?>
        <?php for ($i=1; $i<=$totalPage; $i++): ?>
          <?php if ($i==$page): ?>
            <span class="current"><?= $i ?></span>
          <?php else: ?>
            <a href="?<?= $kat ? 'kat='.$kat.'&' : '' ?>page=<?= $i ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $totalPage): ?>
          <a href="?<?= $kat ? 'kat='.$kat.'&' : '' ?>page=<?= $page+1 ?>">Next ›</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
