<?php
$pageTitle = 'Manajemen Berita';

// Proses redirect SEBELUM output HTML
require_once dirname(__DIR__) . '/config.php';
requireLogin();
$db = getDB();

if (isset($_GET['hapus'])) {
    $id  = (int)$_GET['hapus'];
    $row = $db->prepare("SELECT gambar FROM berita WHERE id=?");
    $row->execute([$id]);
    $row = $row->fetch();
    if ($row) {
        hapusGambar($row['gambar'], 'berita');
        $db->prepare("DELETE FROM berita WHERE id=?")->execute([$id]);
    }
    header('Location: ' . BASE_URL . 'admin/berita.php?msg=hapus'); exit;
}
if (isset($_GET['toggle'])) {
    $db->prepare("UPDATE berita SET status=IF(status='publish','draft','publish') WHERE id=?")
       ->execute([(int)$_GET['toggle']]);
    header('Location: ' . BASE_URL . 'admin/berita.php'); exit;
}

// Sekarang output HTML boleh dimulai
require_once __DIR__ . '/includes/admin_header.php';

$sukses = $error = '';
if (isset($_GET['msg'])) {
    $msgMap = ['hapus'=>'Berita berhasil dihapus.','ok'=>'Berita berhasil disimpan!'];
    $sukses = $msgMap[clean($_GET['msg'])] ?? '';
}
if (isset($_GET['ok'])) {
    $sukses = 'Berita berhasil dipublikasikan!';
}

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;
$search  = clean($_GET['q'] ?? '');
$where   = $search ? "WHERE judul LIKE ?" : '';
$params  = $search ? ["%$search%"] : [];

$total = $db->prepare("SELECT COUNT(*) FROM berita $where");
$total->execute($params);
$total     = $total->fetchColumn();
$totalPage = ceil($total / $perPage) ?: 1;

$stmt = $db->prepare(
    "SELECT b.*, a.nama_lengkap AS penulis
     FROM berita b LEFT JOIN admin a ON b.id_admin=a.id
     $where ORDER BY b.created_at DESC
     LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);
$list = $stmt->fetchAll();
?>

<div class="page-actions" style="margin-bottom:24px">
  <div>
    <div class="page-title">Berita & Pengumuman</div>
    <div class="page-subtitle">Kelola seluruh konten berita, pengumuman, dan kegiatan sekolah</div>
  </div>
  <a href="tambah_berita.php" class="btn btn-primary">+ Tambah Berita</a>
</div>

<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>

<div class="panel" style="margin-bottom:20px">
  <div class="panel-body" style="padding:16px">
    <form method="GET" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <input type="text" name="q" class="form-control" placeholder="Cari judul berita..."
             value="<?= clean($search) ?>" style="max-width:300px">
      <button type="submit" class="btn btn-primary btn-sm">🔍 Cari</button>
      <?php if ($search): ?>
        <a href="berita.php" class="btn btn-outline btn-sm">✕ Reset</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-header">
    <div class="panel-title">Total: <?= $total ?> berita</div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Views</th><th>Tanggal</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($list as $b): ?>
        <tr>
          <td>
            <?php if (!empty($b['gambar']) && file_exists(UPLOAD_PATH.'berita/'.$b['gambar'])): ?>
              <img src="<?= UPLOAD_URL ?>berita/<?= urlencode($b['gambar']) ?>"
                   style="width:60px;height:44px;object-fit:cover;border-radius:6px">
            <?php else: ?>
              <div style="width:60px;height:44px;background:var(--gray-100);border-radius:6px;
                          display:grid;place-items:center;font-size:1.2rem">🏫</div>
            <?php endif; ?>
          </td>
          <td style="max-width:200px">
            <span style="font-weight:600;font-size:0.85rem">
              <?= clean(truncate($b['judul'], 55)) ?>
            </span>
          </td>
          <td><span class="badge badge-blue"><?= ucfirst(clean($b['kategori'])) ?></span></td>
          <td>
            <a href="?toggle=<?= $b['id'] ?>" title="Klik untuk toggle status">
              <?php if ($b['status']==='publish'): ?>
                <span class="badge badge-green">✅ Publish</span>
              <?php else: ?>
                <span class="badge badge-yellow">✏️ Draft</span>
              <?php endif; ?>
            </a>
          </td>
          <td><?= number_format($b['views']) ?></td>
          <td style="white-space:nowrap;font-size:0.8rem">
            <?= date('d/m/Y', strtotime($b['created_at'])) ?>
          </td>
          <td>
            <div style="display:flex;gap:6px;flex-wrap:nowrap">
              <a href="<?= BASE_URL ?>detail_berita.php?slug=<?= urlencode($b['slug']) ?>"
                 target="_blank" class="btn btn-outline btn-sm" title="Preview">👁</a>
              <a href="edit_berita.php?id=<?= $b['id'] ?>" class="btn btn-primary btn-sm">✏️</a>
              <a href="?hapus=<?= $b['id'] ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('Hapus berita ini?')">🗑</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="7" style="text-align:center;padding:40px;color:var(--gray-500)">
            <?= $search
              ? 'Tidak ada hasil untuk "<strong>'.clean($search).'</strong>"'
              : 'Belum ada berita. <a href="tambah_berita.php">Tambahkan sekarang →</a>' ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($totalPage > 1): ?>
  <div style="padding:16px 20px">
    <div class="pagination">
      <?php if ($page>1): ?>
        <a href="?<?= $search?'q='.urlencode($search).'&':'' ?>page=<?= $page-1 ?>">‹</a>
      <?php endif; ?>
      <?php for ($i=1;$i<=$totalPage;$i++): ?>
        <?php if ($i===$page): ?><span class="current"><?= $i ?></span>
        <?php else: ?><a href="?<?= $search?'q='.urlencode($search).'&':'' ?>page=<?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
      <?php if ($page<$totalPage): ?>
        <a href="?<?= $search?'q='.urlencode($search).'&':'' ?>page=<?= $page+1 ?>">›</a>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
