<?php
$pageTitle = 'Manajemen Prestasi';
require_once dirname(__DIR__) . '/config.php';
requireLogin();
$db = getDB();
if (isset($_GET['hapus'])) {
    $db->prepare("DELETE FROM prestasi WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: ' . BASE_URL . 'admin/prestasi.php?msg=hapus'); exit;
}
require_once __DIR__ . '/includes/admin_header.php';
$sukses = $error = '';
if (isset($_GET['msg']) && $_GET['msg']==='hapus') { $sukses='Prestasi berhasil dihapus.'; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_edit= (int)($_POST['id']??0);
    $nama   = clean($_POST['nama_prestasi']??'');
    $siswa  = clean($_POST['nama_siswa']??'');
    $tingkat= clean($_POST['tingkat']??'sekolah');
    $tahun  = (int)($_POST['tahun']??date('Y'));
    $desk   = clean($_POST['deskripsi']??'');
    if (!$nama) { $error='Nama prestasi wajib diisi.'; }
    else {
        if ($id_edit)
            $db->prepare("UPDATE prestasi SET nama_prestasi=?,nama_siswa=?,tingkat=?,tahun=?,deskripsi=? WHERE id=?")
               ->execute([$nama,$siswa,$tingkat,$tahun,$desk,$id_edit]);
        else
            $db->prepare("INSERT INTO prestasi (nama_prestasi,nama_siswa,tingkat,tahun,deskripsi) VALUES (?,?,?,?,?)")
               ->execute([$nama,$siswa,$tingkat,$tahun,$desk]);
        $sukses = $id_edit ? 'Prestasi diperbarui!' : 'Prestasi ditambahkan!';
    }
}

$editData=null;
if (isset($_GET['edit'])) { $r=$db->prepare("SELECT * FROM prestasi WHERE id=?"); $r->execute([(int)$_GET['edit']]); $editData=$r->fetch(); }
$list=$db->query("SELECT * FROM prestasi ORDER BY tahun DESC, id DESC")->fetchAll();
$tingkatMap=['sekolah'=>'🥉','kecamatan'=>'🥈','kabupaten'=>'🥇','provinsi'=>'🏆','nasional'=>'🏅','internasional'=>'🌟'];
?>

<div class="page-actions" style="margin-bottom:24px">
  <div><div class="page-title">Data Prestasi</div><div class="page-subtitle">Catat prestasi siswa dan sekolah</div></div>
</div>
<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">
  <div class="panel">
    <div class="panel-header"><div class="panel-title">Daftar Prestasi (<?= count($list) ?>)</div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Prestasi</th><th>Siswa</th><th>Tingkat</th><th>Tahun</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($list as $p): ?>
          <tr>
            <td><span style="font-size:1.2rem;margin-right:6px"><?= $tingkatMap[$p['tingkat']]??'🏆' ?></span><strong style="font-size:0.85rem"><?= clean($p['nama_prestasi']) ?></strong></td>
            <td style="font-size:0.82rem"><?= clean($p['nama_siswa']??'-') ?></td>
            <td><span class="badge badge-blue"><?= ucfirst(clean($p['tingkat'])) ?></span></td>
            <td><?= clean((string)$p['tahun']) ?></td>
            <td><div style="display:flex;gap:6px"><a href="?edit=<?= $p['id'] ?>" class="btn btn-primary btn-sm">✏️</a><a href="?hapus=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">🗑</a></div></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($list)): ?><tr><td colspan="5" style="text-align:center;padding:32px;color:var(--gray-500)">Belum ada data prestasi</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><div class="panel-title"><?= $editData?'✏️ Edit':'+ Tambah' ?> Prestasi</div><?php if ($editData): ?><a href="prestasi.php" class="btn btn-outline btn-sm">+ Baru</a><?php endif; ?></div>
    <div class="panel-body">
      <form method="POST">
        <?php if ($editData): ?><input type="hidden" name="id" value="<?= $editData['id'] ?>"><?php endif; ?>
        <div class="form-group">
          <label class="form-label">Nama Prestasi <span class="req">*</span></label>
          <input type="text" name="nama_prestasi" class="form-control" placeholder="Juara 1 Olimpiade Matematika" value="<?= clean($editData['nama_prestasi']??'') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Siswa / Tim</label>
          <input type="text" name="nama_siswa" class="form-control" placeholder="Ahmad Rizki / Tim A" value="<?= clean($editData['nama_siswa']??'') ?>">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label class="form-label">Tingkat</label>
            <select name="tingkat" class="form-control">
              <?php foreach (['sekolah'=>'Sekolah','kecamatan'=>'Kecamatan','kabupaten'=>'Kabupaten/Kota','provinsi'=>'Provinsi','nasional'=>'Nasional','internasional'=>'Internasional'] as $k=>$v): ?>
              <option value="<?= $k ?>" <?= ($editData['tingkat']??'sekolah')===$k?'selected':'' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control" value="<?= (int)($editData['tahun']??date('Y')) ?>" min="2000" max="<?= date('Y')+1 ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3" placeholder="Keterangan tambahan..."><?= clean($editData['deskripsi']??'') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">💾 <?= $editData?'Perbarui':'Simpan' ?></button>
      </form>
    </div>
  </div>
</div>
<style>@media(max-width:900px){div[style*="grid-template-columns:1fr 360px"]{grid-template-columns:1fr!important}}</style>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
