<?php
// ============================================
// pesan.php — Semua redirect SEBELUM require admin_header
// ============================================
$pageTitle = 'Pesan Masuk';

// Proses GET yang butuh redirect — HARUS sebelum include apapun
require_once dirname(__DIR__) . '/config.php';
requireLogin();

$db = getDB();

if (isset($_GET['hapus'])) {
    $db->prepare("DELETE FROM kontak WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: ' . BASE_URL . 'admin/pesan.php?msg=hapus'); exit;
}
if (isset($_GET['all_baca'])) {
    $db->query("UPDATE kontak SET status='sudah_dibaca'");
    header('Location: ' . BASE_URL . 'admin/pesan.php?msg=baca'); exit;

// Export CSV
if (isset($_GET['export'])) {
    $rows = $db->query("SELECT nama, email, telepon, subjek, pesan, status, created_at FROM kontak ORDER BY created_at DESC")->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pesan_masuk_' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
    fputcsv($out, ['Nama','Email','Telepon','Subjek','Pesan','Status','Tanggal']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['nama'], $r['email'], $r['telepon'] ?? '',
            $r['subjek'] ?? '', $r['pesan'],
            $r['status'], $r['created_at']
        ]);
    }
    fclose($out);
    exit;
}

}
if (isset($_GET['baca'])) {
    $db->prepare("UPDATE kontak SET status='sudah_dibaca' WHERE id=?")
       ->execute([(int)$_GET['baca']]);
    // Tidak redirect — lanjut tampilkan detail
}

// Sekarang boleh include admin_header (sudah selesai redirect)
require_once __DIR__ . '/includes/admin_header.php';

$sukses = '';
if (isset($_GET['msg'])) {
    $map = ['hapus'=>'Pesan berhasil dihapus.','baca'=>'Semua pesan ditandai sudah dibaca.'];
    $sukses = $map[clean($_GET['msg'])] ?? '';
}

$detail = null;
if (isset($_GET['baca'])) {
    $r = $db->prepare("SELECT * FROM kontak WHERE id=?");
    $r->execute([(int)$_GET['baca']]);
    $detail = $r->fetch();
}

$list    = $db->query("SELECT * FROM kontak ORDER BY created_at DESC")->fetchAll();
$unread  = $db->query("SELECT COUNT(*) FROM kontak WHERE status='belum_dibaca'")->fetchColumn();
?>

<div class="page-actions" style="margin-bottom:24px">
  <div>
    <div class="page-title">Pesan Masuk</div>
    <div class="page-subtitle">
      <?= $unread ?> pesan belum dibaca dari total <?= count($list) ?> pesan
    </div>
  </div>
  <a href="?export=1" class="btn btn-outline btn-sm">📥 Export CSV</a>
  <?php if ($unread > 0): ?>
  <a href="?all_baca=1"
     onclick="return confirm('Tandai semua pesan sebagai sudah dibaca?')"
     class="btn btn-outline btn-sm">✅ Tandai Semua Dibaca</a>
  <?php endif; ?>
</div>

<?php if ($sukses): ?>
  <div class="alert alert-success">✅ <?= $sukses ?></div>
<?php endif; ?>

<!-- Detail Pesan -->
<?php if ($detail): ?>
<div class="panel" style="margin-bottom:20px">
  <div class="panel-header">
    <div class="panel-title">📨 Detail Pesan dari <?= clean($detail['nama']) ?></div>
    <a href="pesan.php" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
  </div>
  <div class="panel-body">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px">
      <?php foreach ([
        ['Pengirim',  $detail['nama']],
        ['Email',     $detail['email']],
        ['Telepon',   $detail['telepon'] ?: '-'],
        ['Subjek',    $detail['subjek']  ?: '-'],
        ['Tanggal',   tglIndo($detail['created_at'])],
        ['Status',    $detail['status'] === 'belum_dibaca' ? '🔵 Baru' : '✅ Dibaca'],
      ] as $row): ?>
      <div style="background:var(--gray-50);padding:12px 16px;border-radius:8px">
        <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;
                    text-transform:uppercase;color:var(--gray-500);margin-bottom:4px">
          <?= $row[0] ?>
        </div>
        <div style="font-size:0.875rem;color:var(--navy);font-weight:600">
          <?= clean($row[1]) ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="background:var(--gray-50);padding:20px;border-radius:8px;
                border-left:4px solid var(--navy-light)">
      <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.08em;
                  text-transform:uppercase;color:var(--gray-500);margin-bottom:12px">
        Isi Pesan
      </div>
      <p style="color:var(--gray-700);line-height:1.8;font-size:0.9rem;margin:0">
        <?= nl2br(clean($detail['pesan'])) ?>
      </p>
    </div>
    <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap">
      <a href="mailto:<?= clean($detail['email']) ?>?subject=Re:+<?= urlencode(clean($detail['subjek'] ?? '')) ?>"
         class="btn btn-primary btn-sm">✉ Balas via Email</a>
      <a href="?hapus=<?= $detail['id'] ?>"
         class="btn btn-danger btn-sm"
         onclick="return confirm('Hapus pesan ini secara permanen?')">🗑 Hapus</a>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Daftar Pesan -->
<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Pengirim</th><th>Email</th><th>Subjek / Pesan</th>
          <th>Tanggal</th><th>Status</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($list as $p): ?>
        <tr style="<?= $p['status']==='belum_dibaca' ? 'background:rgba(59,130,246,0.03)' : '' ?>">
          <td style="font-weight:<?= $p['status']==='belum_dibaca' ? '700':'400' ?>">
            <?= clean($p['nama']) ?>
          </td>
          <td style="font-size:0.82rem;color:var(--gray-500)"><?= clean($p['email']) ?></td>
          <td style="font-size:0.82rem">
            <?= clean(truncate($p['subjek'] ?: $p['pesan'], 55)) ?>
          </td>
          <td style="font-size:0.8rem;white-space:nowrap">
            <?= date('d/m/Y H:i', strtotime($p['created_at'])) ?>
          </td>
          <td>
            <?php if ($p['status'] === 'belum_dibaca'): ?>
              <span class="badge badge-blue">🔵 Baru</span>
            <?php else: ?>
              <span class="badge badge-gray">Dibaca</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="?baca=<?= $p['id'] ?>" class="btn btn-primary btn-sm">👁 Buka</a>
              <a href="?hapus=<?= $p['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Hapus pesan ini?')">🗑</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($list)): ?>
        <tr>
          <td colspan="6"
              style="text-align:center;padding:40px;color:var(--gray-500)">
            Belum ada pesan masuk.
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
@media(max-width:700px){
  .panel-body div[style*="grid-template-columns:1fr 1fr"]{
    grid-template-columns:1fr !important;
  }
}
</style>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
