<?php
$pageTitle = 'Manajemen Galeri';
require_once __DIR__ . '/includes/admin_header.php';
$db = getDB();
$sukses = $error = '';

// HAPUS
if (isset($_GET['hapus'])) {
    $id=(int)$_GET['hapus'];
    $r=$db->prepare("SELECT gambar FROM galeri WHERE id=?"); $r->execute([$id]); $r=$r->fetch();
    if ($r) { hapusGambar($r['gambar'],'galeri'); $db->prepare("DELETE FROM galeri WHERE id=?")->execute([$id]); $sukses='Foto berhasil dihapus.'; }
}

// TAMBAH / EDIT
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id_edit  = (int)($_POST['id']??0);
    $judul    = clean($_POST['judul']??'');
    $album    = clean($_POST['album']??'Umum');
    $deskripsi= clean($_POST['deskripsi']??'');
    $status   = clean($_POST['status']??'aktif');

    $gambarLama='';
    if ($id_edit) { $r=$db->prepare("SELECT gambar FROM galeri WHERE id=?"); $r->execute([$id_edit]); $r=$r->fetch(); $gambarLama=$r['gambar']??''; }

    if (!$id_edit && empty($_FILES['gambar']['name'])) { $error='Gambar wajib diupload.'; }
    else {
        $gambar=$gambarLama;
        if (!empty($_FILES['gambar']['name'])) {
            $up=uploadGambar($_FILES['gambar'],'galeri');
            if (is_array($up)){$error=$up['error'];}
            elseif($up){hapusGambar($gambarLama,'galeri');$gambar=$up;}
        }
        if (!$error) {
            if ($id_edit) {
                $db->prepare("UPDATE galeri SET judul=?,album=?,deskripsi=?,gambar=?,status=? WHERE id=?")
                   ->execute([$judul,$album,$deskripsi,$gambar,$status,$id_edit]);
                $sukses='Foto berhasil diperbarui!';
            } else {
                $db->prepare("INSERT INTO galeri (judul,album,deskripsi,gambar,status) VALUES (?,?,?,?,?)")
                   ->execute([$judul,$album,$deskripsi,$gambar,$status]);
                $sukses='Foto berhasil ditambahkan!';
            }
        }
    }
}

$editData=null;
if (isset($_GET['edit'])) { $r=$db->prepare("SELECT * FROM galeri WHERE id=?"); $r->execute([(int)$_GET['edit']]); $editData=$r->fetch(); }

$page = max(1,(int)($_GET['page']??1)); $perPage=12; $offset=($page-1)*$perPage;
$total=$db->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$list=$db->query("SELECT * FROM galeri ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
$albumList=$db->query("SELECT DISTINCT album FROM galeri ORDER BY album")->fetchAll(PDO::FETCH_COLUMN);
$totalPage=ceil($total/$perPage);
?>

<div class="page-actions" style="margin-bottom:24px">
  <div><div class="page-title">Galeri Foto</div><div class="page-subtitle">Kelola foto-foto kegiatan sekolah</div></div>
</div>

<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start">
  <!-- Grid Foto -->
  <div>
    <div class="panel">
      <div class="panel-header"><div class="panel-title">Total: <?= $total ?> foto</div></div>
      <div style="padding:16px;display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px">
        <?php foreach ($list as $g): ?>
        <div style="position:relative;border-radius:10px;overflow:hidden;aspect-ratio:4/3;background:var(--gray-100)">
          <?php if (!empty($g['gambar']) && file_exists(UPLOAD_PATH.'galeri/'.$g['gambar'])): ?>
            <img src="<?= UPLOAD_URL ?>galeri/<?= urlencode($g['gambar']) ?>" style="width:100%;height:100%;object-fit:cover">
          <?php else: ?>
            <div style="width:100%;height:100%;display:grid;place-items:center;font-size:2rem">🖼</div>
          <?php endif; ?>
          <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.7) 0%,transparent 50%);opacity:0;transition:opacity 0.3s" class="galeri-hover-overlay"></div>
          <div style="position:absolute;bottom:0;left:0;right:0;padding:10px;opacity:0;transition:opacity 0.3s" class="galeri-hover-actions">
            <div style="display:flex;gap:6px;justify-content:center">
              <a href="?edit=<?= $g['id'] ?>" style="background:rgba(255,255,255,0.9);border:none;border-radius:6px;padding:4px 8px;font-size:0.75rem;text-decoration:none;color:var(--navy)">✏️</a>
              <a href="?hapus=<?= $g['id'] ?>" onclick="return confirm('Hapus foto ini?')" style="background:rgba(239,68,68,0.9);border:none;border-radius:6px;padding:4px 8px;font-size:0.75rem;text-decoration:none;color:#fff">🗑</a>
            </div>
          </div>
          <div style="position:absolute;top:6px;right:6px">
            <span style="background:<?= $g['status']==='aktif'?'rgba(16,185,129,0.9)':'rgba(239,68,68,0.9)' ?>;color:#fff;font-size:0.65rem;font-weight:700;padding:2px 6px;border-radius:100px"><?= $g['status']==='aktif'?'●':'○' ?></span>
          </div>
          <?php if (!empty($g['judul'])): ?>
          <div style="position:absolute;bottom:0;left:0;right:0;padding:8px;background:linear-gradient(to top,rgba(0,0,0,0.6),transparent)">
            <div style="font-size:0.72rem;color:#fff;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= clean($g['judul']) ?></div>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php if (empty($list)): ?>
          <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--gray-500)">Belum ada foto di galeri.</div>
        <?php endif; ?>
      </div>
      <?php if ($totalPage > 1): ?>
      <div style="padding:12px 16px;border-top:1px solid var(--gray-200)">
        <div class="pagination" style="justify-content:center">
          <?php for ($i=1;$i<=$totalPage;$i++): ?>
            <?php if ($i==$page): ?><span class="current"><?= $i ?></span>
            <?php else: ?><a href="?page=<?= $i ?>"><?= $i ?></a><?php endif; ?>
          <?php endfor; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Form Upload -->
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title"><?= $editData ? '✏️ Edit Foto' : '📷 Upload Foto' ?></div>
      <?php if ($editData): ?><a href="galeri.php" class="btn btn-outline btn-sm">+ Baru</a><?php endif; ?>
    </div>
    <div class="panel-body">
      <form method="POST" enctype="multipart/form-data">
        <?php if ($editData): ?><input type="hidden" name="id" value="<?= $editData['id'] ?>"><?php endif; ?>
        <?php if ($editData && !empty($editData['gambar']) && file_exists(UPLOAD_PATH.'galeri/'.$editData['gambar'])): ?>
          <div style="margin-bottom:16px;border-radius:8px;overflow:hidden;aspect-ratio:16/10">
            <img src="<?= UPLOAD_URL ?>galeri/<?= urlencode($editData['gambar']) ?>" style="width:100%;height:100%;object-fit:cover">
          </div>
        <?php endif; ?>
        <div class="form-group">
          <label class="form-label">Gambar <?= !$editData ? '<span class="req">*</span>' : '' ?></label>
          <input type="file" name="gambar" class="form-control" accept="image/*" data-preview="galPreview" <?= !$editData ? 'required' : '' ?>>
          <div class="img-preview-wrap" style="display:none;margin-top:8px;border-radius:8px;overflow:hidden">
            <img id="galPreview" src="" alt="" style="width:100%">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Judul Foto</label>
          <input type="text" name="judul" class="form-control" placeholder="Contoh: Upacara 17 Agustus" value="<?= clean($editData['judul']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Album</label>
          <input type="text" name="album" class="form-control" list="albumList" placeholder="Kegiatan Sekolah" value="<?= clean($editData['album']??'Umum') ?>">
          <datalist id="albumList">
            <?php foreach ($albumList as $a): ?><option value="<?= clean($a) ?>"><?php endforeach; ?>
          </datalist>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat..."><?= clean($editData['deskripsi']??'') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="aktif" <?= ($editData['status']??'aktif')==='aktif'?'selected':'' ?>>Tampilkan</option>
            <option value="nonaktif" <?= ($editData['status']??'')==='nonaktif'?'selected':'' ?>>Sembunyikan</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">💾 <?= $editData?'Perbarui':'Upload' ?> Foto</button>
      </form>
    </div>
  </div>
</div>

<style>
@media(max-width:900px){div[style*="grid-template-columns:1fr 340px"]{grid-template-columns:1fr!important}}
.galeri-hover-overlay,.galeri-hover-actions{opacity:0}
div:hover>.galeri-hover-overlay,div:hover>.galeri-hover-actions{opacity:1}
</style>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
