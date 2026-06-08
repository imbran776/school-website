<?php
$pageTitle = 'Ekstrakurikuler';
require_once dirname(__DIR__) . '/config.php';
requireLogin();
$db = getDB();
if (isset($_GET['hapus'])) {
    $db->prepare("DELETE FROM ekskul WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: ' . BASE_URL . 'admin/ekskul.php?msg=hapus'); exit;
}
require_once __DIR__ . '/includes/admin_header.php';
$sukses = $error = '';
if (isset($_GET['msg']) && $_GET['msg']==='hapus') { $sukses='Ekskul berhasil dihapus.'; }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id_edit = (int)($_POST['id']??0);
    $nama    = clean($_POST['nama']??'');
    $desk    = clean($_POST['deskripsi']??'');
    $pembina = clean($_POST['pembina']??'');
    $jadwal  = clean($_POST['jadwal']??'');
    $ikon    = clean($_POST['ikon']??'⚜️');
    $status  = clean($_POST['status']??'aktif');
    if (!$nama) { $error='Nama ekskul wajib.'; }
    else {
        if ($id_edit)
            $db->prepare("UPDATE ekskul SET nama=?,deskripsi=?,pembina=?,jadwal=?,ikon=?,status=? WHERE id=?")
               ->execute([$nama,$desk,$pembina,$jadwal,$ikon,$status,$id_edit]);
        else
            $db->prepare("INSERT INTO ekskul (nama,deskripsi,pembina,jadwal,ikon,status) VALUES (?,?,?,?,?,?)")
               ->execute([$nama,$desk,$pembina,$jadwal,$ikon,$status]);
        $sukses = $id_edit ? 'Ekskul diperbarui!' : 'Ekskul ditambahkan!';
    }
}

$editData=null;
if (isset($_GET['edit'])) { $r=$db->prepare("SELECT * FROM ekskul WHERE id=?"); $r->execute([(int)$_GET['edit']]); $editData=$r->fetch(); }
$list=$db->query("SELECT * FROM ekskul ORDER BY id ASC")->fetchAll();
$ikonList=['⚜️','🏀','⚽','🏐','🎵','🥁','🎨','🖼','🔬','📰','🩺','🏊','🎭','🏋️','🎯','📚','💻','🤸'];
?>

<div class="page-actions" style="margin-bottom:24px">
  <div><div class="page-title">Ekstrakurikuler</div><div class="page-subtitle">Kelola kegiatan ekstrakurikuler sekolah</div></div>
</div>
<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">
  <div class="panel">
    <div class="panel-header"><div class="panel-title">Daftar Ekskul (<?= count($list) ?>)</div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Ekskul</th><th>Pembina</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($list as $e): ?>
          <tr>
            <td><span style="font-size:1.3rem;margin-right:8px"><?= $e['ikon'] ?></span><strong style="font-size:0.85rem"><?= clean($e['nama']) ?></strong></td>
            <td style="font-size:0.82rem"><?= clean($e['pembina']??'-') ?></td>
            <td style="font-size:0.82rem"><?= clean($e['jadwal']??'-') ?></td>
            <td><span class="badge <?= $e['status']==='aktif'?'badge-green':'badge-yellow' ?>"><?= ucfirst(clean($e['status'])) ?></span></td>
            <td><div style="display:flex;gap:6px"><a href="?edit=<?= $e['id'] ?>" class="btn btn-primary btn-sm">✏️</a><a href="?hapus=<?= $e['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">🗑</a></div></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($list)): ?><tr><td colspan="5" style="text-align:center;padding:32px;color:var(--gray-500)">Belum ada ekskul</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><div class="panel-title"><?= $editData?'✏️ Edit':'+ Tambah' ?> Ekskul</div><?php if ($editData): ?><a href="ekskul.php" class="btn btn-outline btn-sm">+ Baru</a><?php endif; ?></div>
    <div class="panel-body">
      <form method="POST">
        <?php if ($editData): ?><input type="hidden" name="id" value="<?= $editData['id'] ?>"><?php endif; ?>
        <div class="form-group">
          <label class="form-label">Nama Ekskul <span class="req">*</span></label>
          <input type="text" name="nama" class="form-control" value="<?= clean($editData['nama']??'') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Ikon</label>
          <select name="ikon" class="form-control" style="font-size:1.2rem">
            <?php foreach ($ikonList as $ic): ?>
            <option value="<?= $ic ?>" <?= ($editData['ikon']??'⚜️')===$ic?'selected':'' ?>><?= $ic ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3"><?= clean($editData['deskripsi']??'') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Pembina</label>
          <input type="text" name="pembina" class="form-control" value="<?= clean($editData['pembina']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Jadwal</label>
          <input type="text" name="jadwal" class="form-control" placeholder="Jumat, 14.00–16.00" value="<?= clean($editData['jadwal']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="aktif" <?= ($editData['status']??'aktif')==='aktif'?'selected':'' ?>>Aktif</option>
            <option value="nonaktif" <?= ($editData['status']??'')==='nonaktif'?'selected':'' ?>>Nonaktif</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">💾 Simpan</button>
      </form>
    </div>
  </div>
</div>
<style>@media(max-width:900px){div[style*="grid-template-columns:1fr 360px"]{grid-template-columns:1fr!important}}</style>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
