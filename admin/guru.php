<?php
$pageTitle = 'Manajemen Guru & Staf';
require_once __DIR__ . '/includes/admin_header.php';
$db = getDB();
$sukses = $error = '';

// HAPUS
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $row = $db->prepare("SELECT foto FROM guru WHERE id=?"); $row->execute([$id]); $row=$row->fetch();
    if ($row) { hapusGambar($row['foto'],'guru'); $db->prepare("DELETE FROM guru WHERE id=?")->execute([$id]); $sukses='Data guru berhasil dihapus.'; }
}

// TAMBAH / EDIT
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id_edit  = (int)($_POST['id']??0);
    $nip      = clean($_POST['nip']??'');
    $nama     = clean($_POST['nama']??'');
    $jabatan  = clean($_POST['jabatan']??'');
    $mapel    = clean($_POST['mapel']??'');
    $pend     = clean($_POST['pendidikan']??'');
    $email    = clean($_POST['email']??'');
    $telp     = clean($_POST['telepon']??'');
    $status   = clean($_POST['status']??'aktif');
    $urutan   = (int)($_POST['urutan']??0);

    if (!$nama) { $error='Nama wajib diisi.'; }
    else {
        $fotoLama = '';
        if ($id_edit) { $r=$db->prepare("SELECT foto FROM guru WHERE id=?"); $r->execute([$id_edit]); $r=$r->fetch(); $fotoLama=$r['foto']??''; }
        $foto = $fotoLama;
        if (!empty($_FILES['foto']['name'])) {
            $up=uploadGambar($_FILES['foto'],'guru');
            if (is_array($up)){$error=$up['error'];}
            elseif($up){hapusGambar($fotoLama,'guru');$foto=$up;}
        }
        if (!$error) {
            if ($id_edit) {
                $db->prepare("UPDATE guru SET nip=?,nama=?,jabatan=?,mapel=?,pendidikan=?,email=?,telepon=?,foto=?,status=?,urutan=? WHERE id=?")
                   ->execute([$nip,$nama,$jabatan,$mapel,$pend,$email,$telp,$foto,$status,$urutan,$id_edit]);
                $sukses='Data guru berhasil diperbarui!';
            } else {
                $db->prepare("INSERT INTO guru (nip,nama,jabatan,mapel,pendidikan,email,telepon,foto,status,urutan) VALUES (?,?,?,?,?,?,?,?,?,?)")
                   ->execute([$nip,$nama,$jabatan,$mapel,$pend,$email,$telp,$foto,$status,$urutan]);
                $sukses='Data guru berhasil ditambahkan!';
            }
        }
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt=$db->prepare("SELECT * FROM guru WHERE id=?"); $stmt->execute([(int)$_GET['edit']]); $editData=$stmt->fetch();
}

$list = $db->query("SELECT * FROM guru ORDER BY urutan ASC, nama ASC")->fetchAll();
?>

<div class="page-actions" style="margin-bottom:24px">
  <div><div class="page-title">Guru & Tenaga Kependidikan</div><div class="page-subtitle">Kelola data seluruh guru dan staf sekolah</div></div>
</div>

<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start">
  <!-- Tabel -->
  <div class="panel">
    <div class="panel-header"><div class="panel-title">Daftar Guru (<?= count($list) ?>)</div></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Mapel</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($list as $g): ?>
          <tr>
            <td>
              <?php if (!empty($g['foto']) && file_exists(UPLOAD_PATH.'guru/'.$g['foto'])): ?>
                <img src="<?= UPLOAD_URL ?>guru/<?= urlencode($g['foto']) ?>" style="width:44px;height:44px;border-radius:50%;object-fit:cover">
              <?php else: ?>
                <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--navy),var(--navy-light));display:grid;place-items:center;color:var(--gold);font-weight:700"><?= mb_strtoupper(mb_substr($g['nama'],0,2)) ?></div>
              <?php endif; ?>
            </td>
            <td><span style="font-weight:600;font-size:0.85rem"><?= clean($g['nama']) ?></span><?php if($g['nip']): ?><br><span style="font-size:0.75rem;color:var(--gray-500)"><?= clean($g['nip']) ?></span><?php endif; ?></td>
            <td style="font-size:0.82rem"><?= clean($g['jabatan']) ?></td>
            <td style="font-size:0.82rem"><?= clean($g['mapel'] ?? '-') ?></td>
            <td><span class="badge <?= $g['status']==='aktif'?'badge-green':'badge-yellow' ?>"><?= ucfirst(clean($g['status'])) ?></span></td>
            <td>
              <div style="display:flex;gap:6px">
                <a href="?edit=<?= $g['id'] ?>" class="btn btn-primary btn-sm">✏️</a>
                <a href="?hapus=<?= $g['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data guru ini?')">🗑</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($list)): ?><tr><td colspan="6" style="text-align:center;padding:32px;color:var(--gray-500)">Belum ada data guru</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Form -->
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title"><?= $editData ? '✏️ Edit Guru' : '+ Tambah Guru' ?></div>
      <?php if ($editData): ?><a href="guru.php" class="btn btn-outline btn-sm">+ Baru</a><?php endif; ?>
    </div>
    <div class="panel-body">
      <form method="POST" enctype="multipart/form-data">
        <?php if ($editData): ?><input type="hidden" name="id" value="<?= $editData['id'] ?>"><?php endif; ?>
        <div class="form-group">
          <label class="form-label">Nama Lengkap <span class="req">*</span></label>
          <input type="text" name="nama" class="form-control" value="<?= clean($editData['nama']??'') ?>" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" class="form-control" value="<?= clean($editData['nip']??'') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Pendidikan</label>
            <select name="pendidikan" class="form-control">
              <?php foreach (['D3','S1','S2','S3'] as $p): ?>
              <option value="<?= $p ?>" <?= ($editData['pendidikan']??'')===$p?'selected':'' ?>><?= $p ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Jabatan</label>
          <input type="text" name="jabatan" class="form-control" placeholder="Kepala Sekolah / Guru / dll" value="<?= clean($editData['jabatan']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Mata Pelajaran</label>
          <input type="text" name="mapel" class="form-control" placeholder="Matematika, IPA, dll" value="<?= clean($editData['mapel']??'') ?>">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= clean($editData['email']??'') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= clean($editData['telepon']??'') ?>">
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <option value="aktif" <?= ($editData['status']??'aktif')==='aktif'?'selected':'' ?>>Aktif</option>
              <option value="tidak_aktif" <?= ($editData['status']??'')==='tidak_aktif'?'selected':'' ?>>Tidak Aktif</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Urutan Tampil</label>
            <input type="number" name="urutan" class="form-control" value="<?= (int)($editData['urutan']??0) ?>" min="0">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Foto</label>
          <?php if (!empty($editData['foto']) && file_exists(UPLOAD_PATH.'guru/'.$editData['foto'])): ?>
            <img src="<?= UPLOAD_URL ?>guru/<?= urlencode($editData['foto']) ?>" style="width:80px;height:80px;border-radius:50%;object-fit:cover;display:block;margin-bottom:8px">
          <?php endif; ?>
          <input type="file" name="foto" class="form-control" accept="image/*" data-preview="fotoPreview">
          <div class="img-preview-wrap" style="display:none;margin-top:8px;max-width:80px;border-radius:50%;overflow:hidden">
            <img id="fotoPreview" src="" alt="" style="width:80px;height:80px;object-fit:cover">
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">💾 <?= $editData ? 'Perbarui' : 'Simpan' ?> Data</button>
      </form>
    </div>
  </div>
</div>

<style>@media(max-width:900px){div[style*="grid-template-columns:1fr 380px"]{grid-template-columns:1fr!important}}</style>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
