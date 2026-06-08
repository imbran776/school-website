<?php
// sitemap.php — Generate sitemap.xml otomatis
require_once 'config.php';
header('Content-Type: application/xml; charset=utf-8');
$db   = getDB();
$base = BASE_URL;
$now  = date('Y-m-d');

$beritaList = $db->query(
    "SELECT slug, updated_at FROM berita WHERE status='publish' ORDER BY updated_at DESC"
)->fetchAll();
?>
<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $base ?></loc><lastmod><?= $now ?></lastmod><priority>1.0</priority></url>
  <url><loc><?= $base ?>profil.php</loc><lastmod><?= $now ?></lastmod><priority>0.8</priority></url>
  <url><loc><?= $base ?>berita.php</loc><lastmod><?= $now ?></lastmod><priority>0.8</priority></url>
  <url><loc><?= $base ?>guru.php</loc><lastmod><?= $now ?></lastmod><priority>0.7</priority></url>
  <url><loc><?= $base ?>galeri.php</loc><lastmod><?= $now ?></lastmod><priority>0.7</priority></url>
  <url><loc><?= $base ?>kontak.php</loc><lastmod><?= $now ?></lastmod><priority>0.6</priority></url>
  <?php foreach ($beritaList as $b): ?>
  <url>
    <loc><?= $base ?>detail_berita.php?slug=<?= urlencode($b['slug']) ?></loc>
    <lastmod><?= date('Y-m-d', strtotime($b['updated_at'])) ?></lastmod>
    <priority>0.6</priority>
  </url>
  <?php endforeach; ?>
</urlset>
