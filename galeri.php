<?php
require_once 'config.php';
$db = getDB();
$pageTitle = 'Galeri Foto';

$album = clean($_GET['album'] ?? '');
$where = "WHERE status='aktif'";
$params = [];
if ($album) { $where .= " AND album=?"; $params[] = $album; }

$albumList = $db->query("SELECT DISTINCT album FROM galeri WHERE status='aktif' ORDER BY album ASC")->fetchAll(PDO::FETCH_COLUMN);

$stmt = $db->prepare("SELECT * FROM galeri $where ORDER BY created_at DESC");
$stmt->execute($params);
$galeriList = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<div class="breadcrumb-wrap">
  <div class="container">
    <h1 class="breadcrumb-title">Galeri Foto</h1>
    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>">Beranda</a>
      <span>Galeri</span>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <!-- Filter Album -->
    <?php if (!empty($albumList)): ?>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:40px;justify-content:center">
      <a href="galeri.php" class="btn <?= !$album ? 'btn-navy' : 'btn-outline' ?> btn-sm">Semua Album</a>
      <?php foreach ($albumList as $a): ?>
      <a href="galeri.php?album=<?= urlencode($a) ?>" class="btn <?= $album===$a ? 'btn-navy' : 'btn-outline' ?> btn-sm"><?= clean($a) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($galeriList)): ?>
      <div style="text-align:center;padding:80px 0;color:var(--gray-500)">
        <div style="font-size:3rem;margin-bottom:16px">🖼</div>
        <p>Belum ada foto di galeri ini.</p>
      </div>
    <?php else: ?>
      <div class="galeri-grid" id="galeriGrid">
        <?php foreach ($galeriList as $g): ?>
        <div class="galeri-item reveal" onclick="openLightbox('<?= UPLOAD_URL ?>galeri/<?= urlencode($g['gambar']) ?>','<?= clean(addslashes($g['judul'] ?? '')) ?>')">
          <?php if (!empty($g['gambar']) && file_exists(UPLOAD_PATH.'galeri/'.$g['gambar'])): ?>
            <img src="<?= UPLOAD_URL ?>galeri/<?= urlencode($g['gambar']) ?>" alt="<?= clean($g['judul'] ?? '') ?>" loading="lazy">
          <?php else: ?>
            <div style="width:100%;height:100%;background:linear-gradient(135deg,#1e3a5f,#0d1b2a);display:flex;align-items:center;justify-content:center;font-size:3rem">🖼</div>
          <?php endif; ?>
          <div class="galeri-overlay">
            <div>
              <span style="display:block;margin-bottom:4px"><?= clean($g['judul'] ?? 'Foto') ?></span>
              <span style="font-size:0.75rem;opacity:0.7"><?= clean($g['album'] ?? '') ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox -->
<div id="lightbox" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.92);z-index:9999;align-items:center;justify-content:center;flex-direction:column;padding:20px" onclick="closeLightbox()">
  <button onclick="closeLightbox()" style="position:absolute;top:20px;right:20px;background:rgba(255,255,255,0.1);border:none;color:#fff;width:44px;height:44px;border-radius:50%;font-size:1.4rem;cursor:pointer;z-index:10000">✕</button>
  <img id="lightboxImg" src="" alt="" style="max-width:90vw;max-height:80vh;object-fit:contain;border-radius:12px;box-shadow:0 24px 64px rgba(0,0,0,0.5)">
  <p id="lightboxCaption" style="color:rgba(255,255,255,0.75);margin-top:16px;font-size:0.9rem;text-align:center"></p>
</div>

<script>
function openLightbox(src, caption) {
  const lb = document.getElementById('lightbox');
  document.getElementById('lightboxImg').src = src;
  document.getElementById('lightboxCaption').textContent = caption;
  lb.style.display = 'flex';
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('lightbox').style.display = 'none';
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>

<?php include 'includes/footer.php'; ?>
