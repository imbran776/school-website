<?php
require_once 'config.php';
$db  = getDB();

$slug = clean($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . BASE_URL . 'berita.php'); exit; }

$stmt = $db->prepare(
    "SELECT b.*, a.nama_lengkap AS penulis
     FROM berita b LEFT JOIN admin a ON b.id_admin=a.id
     WHERE b.slug=? AND b.status='publish'"
);
$stmt->execute([$slug]);
$berita = $stmt->fetch();
if (!$berita) { header('Location: ' . BASE_URL . 'berita.php'); exit; }

// Increment views
$db->prepare("UPDATE berita SET views=views+1 WHERE id=?")->execute([$berita['id']]);

$pageTitle = $berita['judul'];

// Berita lainnya
$lainnya = $db->prepare(
    "SELECT * FROM berita WHERE status='publish' AND id!=?
     ORDER BY created_at DESC LIMIT 4"
);
$lainnya->execute([$berita['id']]);
$lainnya = $lainnya->fetchAll();

$katList = ['berita'=>'Berita','pengumuman'=>'Pengumuman','kegiatan'=>'Kegiatan','prestasi'=>'Prestasi'];
?>
<?php include 'includes/header.php'; ?>

<div class="breadcrumb-wrap">
  <div class="container">
    <h1 class="breadcrumb-title"><?= clean(truncate($berita['judul'], 60)) ?></h1>
    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>">Beranda</a>
      <span><a href="<?= BASE_URL ?>berita.php" style="color:var(--gold-light);text-decoration:none">Berita</a></span>
      <span><?= clean(truncate($berita['judul'], 40)) ?></span>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 320px;gap:40px;align-items:start">

      <!-- Konten Utama -->
      <div>
        <article class="card" style="overflow:hidden">
          <?php if (!empty($berita['gambar']) && file_exists(UPLOAD_PATH.'berita/'.$berita['gambar'])): ?>
            <img src="<?= UPLOAD_URL ?>berita/<?= urlencode($berita['gambar']) ?>"
                 alt="<?= clean($berita['judul']) ?>"
                 style="width:100%;max-height:440px;object-fit:cover">
          <?php endif; ?>
          <div class="card-body" style="padding:36px">
            <!-- Meta -->
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:20px">
              <span class="card-category">
                <?= $katList[$berita['kategori']] ?? ucfirst(clean($berita['kategori'])) ?>
              </span>
              <span style="font-size:0.8rem;color:var(--gray-500)">
                📅 <?= tglIndo($berita['created_at']) ?>
              </span>
              <span style="font-size:0.8rem;color:var(--gray-500)">
                👁 <?= number_format($berita['views']) ?> dibaca
              </span>
              <?php if (!empty($berita['penulis'])): ?>
              <span style="font-size:0.8rem;color:var(--gray-500)">
                ✍ <?= clean($berita['penulis']) ?>
              </span>
              <?php endif; ?>
            </div>

            <!-- Judul -->
            <h1 style="font-family:'Playfair Display',serif;
                        font-size:clamp(1.4rem,3vw,2rem);
                        color:var(--navy);font-weight:700;
                        line-height:1.35;margin-bottom:28px">
              <?= clean($berita['judul']) ?>
            </h1>

            <!-- Isi -->
            <div class="post-content"><?= $berita['isi'] ?></div>

            <!-- Share + Print -->
            <div style="margin-top:36px;padding-top:24px;border-top:2px solid var(--gray-100)">
              <div style="font-size:0.78rem;font-weight:700;letter-spacing:0.08em;
                          text-transform:uppercase;color:var(--gray-500);margin-bottom:12px">
                Bagikan artikel ini
              </div>
              <div class="share-wrap">
                <button class="share-btn share-wa"  data-share="whatsapp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                  WhatsApp
                </button>
                <button class="share-btn share-fb"  data-share="facebook">📘 Facebook</button>
                <button class="share-btn share-tw"  data-share="twitter">🐦 Twitter</button>
                <button class="share-btn share-copy" data-share="copy">🔗 Salin Link</button>
                <button class="share-btn share-copy" data-print style="border-color:var(--gray-200)">🖨 Cetak</button>
              </div>
            </div>
          </div>
        </article>

        <div style="margin-top:20px">
          <a href="berita.php" class="btn btn-navy">← Kembali ke Berita</a>
        </div>
      </div>

      <!-- Sidebar -->
      <aside>
        <div class="card" style="position:sticky;top:90px">
          <div class="card-body">
            <h3 style="font-family:'Playfair Display',serif;font-size:1.05rem;
                        color:var(--navy);font-weight:700;
                        margin-bottom:20px;padding-bottom:12px;
                        border-bottom:3px solid var(--gold)">
              Berita Lainnya
            </h3>
            <?php foreach ($lainnya as $l): ?>
            <a href="detail_berita.php?slug=<?= urlencode($l['slug']) ?>"
               style="display:flex;gap:12px;margin-bottom:16px;padding-bottom:16px;
                      border-bottom:1px solid var(--gray-200);text-decoration:none;
                      transition:opacity 0.2s"
               onmouseover="this.style.opacity='0.8'"
               onmouseout="this.style.opacity='1'">
              <?php if (!empty($l['gambar']) && file_exists(UPLOAD_PATH.'berita/'.$l['gambar'])): ?>
                <img src="<?= UPLOAD_URL ?>berita/<?= urlencode($l['gambar']) ?>"
                     style="width:68px;height:52px;object-fit:cover;border-radius:8px;flex-shrink:0"
                     alt="">
              <?php else: ?>
                <div style="width:68px;height:52px;background:var(--gray-100);
                             border-radius:8px;display:grid;place-items:center;
                             font-size:1.3rem;flex-shrink:0">🏫</div>
              <?php endif; ?>
              <div>
                <div style="font-size:0.82rem;font-weight:600;color:var(--navy);
                             line-height:1.45;margin-bottom:4px">
                  <?= clean(truncate($l['judul'], 65)) ?>
                </div>
                <div style="font-size:0.75rem;color:var(--gray-500)">
                  📅 <?= tglIndo($l['created_at']) ?>
                </div>
              </div>
            </a>
            <?php endforeach; ?>
            <?php if (empty($lainnya)): ?>
              <p style="color:var(--gray-500);font-size:0.85rem;text-align:center;padding:16px 0">
                Belum ada berita lain.
              </p>
            <?php endif; ?>
          </div>
        </div>
      </aside>

    </div>
  </div>
</section>

<style>
@media(max-width:900px){
  section .container>div[style*="grid-template-columns:1fr 320px"]{
    grid-template-columns:1fr !important;
  }
  aside { display: none; }
}
</style>

<?php include 'includes/footer.php'; ?>
