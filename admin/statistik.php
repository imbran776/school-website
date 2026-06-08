<?php
$pageTitle = 'Statistik Sekolah';
require_once dirname(__DIR__) . '/config.php';
requireLogin();
$db = getDB();
if (isset($_GET['hapus'])) {
    $db->prepare("DELETE FROM statistik WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: ' . BASE_URL . 'admin/statistik.php?msg=hapus'); exit;
}
require_once __DIR__ . '/includes/admin_header.php';
$sukses = $error = '';
if (isset($_GET['msg']) && $_GET['msg']==='hapus') { $sukses='Data statistik berhasil dihapus.'; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_edit = (int)($_POST['id'] ?? 0);
    $label   = clean($_POST['label'] ?? '');
    $nilai   = clean($_POST['nilai'] ?? '');
    $ikon    = clean($_POST['ikon'] ?? '📊');
    $urutan  = (int)($_POST['urutan'] ?? 0);

    if (!$label || !$nilai) { $error = 'Label dan nilai wajib diisi.'; }
    else {
        if ($id_edit)
            $db->prepare("UPDATE statistik SET label=?,nilai=?,ikon=?,urutan=? WHERE id=?")->execute([$label,$nilai,$ikon,$urutan,$id_edit]);
        else
            $db->prepare("INSERT INTO statistik (label,nilai,ikon,urutan) VALUES (?,?,?,?)")->execute([$label,$nilai,$ikon,$urutan]);
        $sukses = 'Data statistik disimpan!';
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $r = $db->prepare("SELECT * FROM statistik WHERE id=?");
    $r->execute([(int)$_GET['edit']]);
    $editData = $r->fetch();
}

$list = $db->query("SELECT * FROM statistik ORDER BY urutan ASC")->fetchAll();
$ikonOpt = ['👨‍🎓','👩‍🏫','🏫','🏆','📚','🔬','💻','📐','🎓','⭐','📊','🌟'];
?>

<div class="page-actions" style="margin-bottom:24px">
  <div>
    <div class="page-title">Statistik Sekolah</div>
    <div class="page-subtitle">Angka-angka ini tampil di hero dan halaman beranda</div>
  </div>
</div>

<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start">

  <div class="panel">
    <div class="panel-header"><div class="panel-title">Data Statistik (<?= count($list) ?>)</div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Ikon</th><th>Label</th><th>Nilai</th><th>Urutan</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($list as $s): ?>
          <tr>
            <td style="font-size:1.5rem;text-align:center"><?= $s['ikon'] ?></td>
            <td style="font-weight:600"><?= clean($s['label']) ?></td>
            <td style="font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--navy);font-weight:700"><?= clean($s['nilai']) ?></td>
            <td><?= $s['urutan'] ?></td>
            <td>
              <div style="display:flex;gap:6px">
                <a href="?edit=<?= $s['id'] ?>" class="btn btn-primary btn-sm">✏️</a>
                <a href="?hapus=<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus statistik ini?')">🗑</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($list)): ?>
          <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--gray-500)">Belum ada data statistik</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Preview kartu statistik -->
    <?php if (!empty($list)): ?>
    <div style="padding:20px;border-top:1px solid var(--gray-100)">
      <div style="font-size:0.75rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--gray-500);margin-bottom:12px">Preview Tampilan</div>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <?php foreach ($list as $s): ?>
        <div style="background:var(--navy);border-radius:10px;padding:16px 20px;text-align:center;min-width:120px">
          <span style="font-size:1.4rem;display:block;margin-bottom:6px"><?= $s['ikon'] ?></span>
          <span style="font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:#C9A94B;display:block"><?= clean($s['nilai']) ?></span>
          <span style="font-size:0.65rem;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.06em"><?= clean($s['label']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <div class="panel">
    <div class="panel-header">
      <div class="panel-title"><?= $editData ? '✏️ Edit' : '+ Tambah' ?> Statistik</div>
      <?php if ($editData): ?><a href="statistik.php" class="btn btn-outline btn-sm">+ Baru</a><?php endif; ?>
    </div>
    <div class="panel-body">
      <form method="POST">
        <?php if ($editData): ?><input type="hidden" name="id" value="<?= $editData['id'] ?>"><?php endif; ?>
        <div class="form-group">
          <label class="form-label">Label <span class="req">*</span></label>
          <input type="text" name="label" class="form-control" placeholder="Siswa Aktif" value="<?= clean($editData['label'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nilai <span class="req">*</span></label>
          <input type="text" name="nilai" class="form-control" placeholder="1.200+" value="<?= clean($editData['nilai'] ?? '') ?>" required>
          <div class="form-hint">Bisa berupa angka, contoh: "1.200+", "65", "A"</div>
        </div>
        <div class="form-group">
          <label class="form-label">Ikon</label>
          <select name="ikon" class="form-control" style="font-size:1.1rem">
            <?php foreach ($ikonOpt as $ic): ?>
            <option value="<?= $ic ?>" <?= ($editData['ikon'] ?? '📊') === $ic ? 'selected' : '' ?>><?= $ic ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Urutan Tampil</label>
          <input type="number" name="urutan" class="form-control" value="<?= (int)($editData['urutan'] ?? 0) ?>" min="0">
          <div class="form-hint">Angka kecil tampil lebih dulu</div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">💾 Simpan</button>
      </form>
    </div>
  </div>

</div>

<style>@media(max-width:900px){div[style*="grid-template-columns:1fr 340px"]{grid-template-columns:1fr!important}}</style>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
