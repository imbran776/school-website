<?php
$pageTitle = 'Tambah Berita';
require_once __DIR__ . '/includes/admin_header.php';

$db = getDB();
$sukses = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = clean($_POST['judul'] ?? '');
    $isi      = $_POST['isi'] ?? '';
    $kategori = clean($_POST['kategori'] ?? 'berita');
    $status   = clean($_POST['status'] ?? 'draft');
    $slug     = makeSlug($judul);

    if (!$judul || !$isi) {
        $error = 'Judul dan isi wajib diisi.';
    } else {
        // Cek duplikat slug
        $cek = $db->prepare("SELECT id FROM berita WHERE slug=?");
        $cek->execute([$slug]);
        if ($cek->fetch()) { $slug .= '-' . time(); }

        $gambar = null;
        if (!empty($_FILES['gambar']['name'])) {
            $up = uploadGambar($_FILES['gambar'], 'berita');
            if (is_array($up)) { $error = $up['error']; }
            else if ($up) { $gambar = $up; }
        }

        if (!$error) {
            $stmt = $db->prepare("INSERT INTO berita (judul,slug,isi,gambar,kategori,status,id_admin) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$judul,$slug,$isi,$gambar,$kategori,$status,$_SESSION['admin_id']]);
            $sukses = 'Berita berhasil ditambahkan!';
            // selesai — tampilkan pesan sukses (tidak redirect agar aman)
        }
    }
}
?>

<div class="page-actions" style="margin-bottom:24px">
  <div>
    <div class="page-title">Tambah Berita</div>
    <div class="page-subtitle">Buat artikel, berita, atau pengumuman baru</div>
  </div>
  <a href="berita.php" class="btn btn-outline">← Kembali</a>
</div>

<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?> <a href="berita.php">Lihat daftar →</a></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
    <div>
      <div class="panel">
        <div class="panel-header"><div class="panel-title">Konten Berita</div></div>
        <div class="panel-body">
          <div class="form-group">
            <label class="form-label">Judul Berita <span class="req">*</span></label>
            <input type="text" name="judul" class="form-control" placeholder="Tulis judul berita yang menarik..." value="<?= clean($_POST['judul'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Isi Berita <span class="req">*</span></label>
            <div id="editorToolbar" style="display:flex;gap:6px;flex-wrap:wrap;padding:8px;background:var(--gray-100);border:1.5px solid var(--gray-200);border-bottom:none;border-radius:10px 10px 0 0">
              <button type="button" onclick="fmt('bold')" style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;padding:4px 10px;cursor:pointer;font-weight:700;font-size:0.85rem">B</button>
              <button type="button" onclick="fmt('italic')" style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;padding:4px 10px;cursor:pointer;font-style:italic;font-size:0.85rem">I</button>
              <button type="button" onclick="fmt('underline')" style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;padding:4px 10px;cursor:pointer;text-decoration:underline;font-size:0.85rem">U</button>
              <button type="button" onclick="fmt('insertUnorderedList')" style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;padding:4px 10px;cursor:pointer;font-size:0.85rem">• List</button>
              <button type="button" onclick="fmt('insertOrderedList')" style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;padding:4px 10px;cursor:pointer;font-size:0.85rem">1. List</button>
              <button type="button" onclick="fmtBlock('h2')" style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;padding:4px 10px;cursor:pointer;font-size:0.85rem">H2</button>
              <button type="button" onclick="fmtBlock('p')" style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;padding:4px 10px;cursor:pointer;font-size:0.85rem">P</button>
            </div>
            <div id="editorDiv" contenteditable="true" style="min-height:280px;border:1.5px solid var(--gray-200);border-radius:0 0 10px 10px;padding:14px;font-size:0.9rem;line-height:1.8;outline:none;font-family:'Plus Jakarta Sans',sans-serif"><?= $_POST['isi'] ?? '' ?></div>
            <textarea name="isi" id="isiHidden" style="display:none" required></textarea>
          </div>
        </div>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="panel">
        <div class="panel-header"><div class="panel-title">Pengaturan</div></div>
        <div class="panel-body">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-control">
              <?php foreach (['berita'=>'Berita','pengumuman'=>'Pengumuman','kegiatan'=>'Kegiatan','prestasi'=>'Prestasi'] as $k=>$v): ?>
              <option value="<?= $k ?>" <?= (($_POST['kategori']??'berita')===$k)?'selected':'' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status Publikasi</label>
            <select name="status" class="form-control">
              <option value="draft" <?= (($_POST['status']??'')==='draft')?'selected':'' ?>>✏️ Draft (Simpan)</option>
              <option value="publish" <?= (($_POST['status']??'')==='publish')?'selected':'' ?>>✅ Publish (Tampilkan)</option>
            </select>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header"><div class="panel-title">Gambar Utama</div></div>
        <div class="panel-body">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Upload Gambar</label>
            <input type="file" name="gambar" class="form-control" accept="image/*" data-preview="imgPreview">
            <div class="form-hint">JPG, PNG, WebP. Maks 5MB.</div>
            <div class="img-preview-wrap" style="display:none;margin-top:12px">
              <img id="imgPreview" src="" alt="Preview" style="width:100%;border-radius:8px">
            </div>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">💾 Simpan Berita</button>
    </div>
  </div>
</form>

<style>
@media(max-width:900px){
  form > div[style*="grid-template-columns:1fr 320px"]{grid-template-columns:1fr!important}
}
</style>
<script>
function fmt(cmd) { document.execCommand(cmd,false,null); document.getElementById('editorDiv').focus(); }
function fmtBlock(tag) { document.execCommand('formatBlock',false,tag); document.getElementById('editorDiv').focus(); }
document.querySelector('form').addEventListener('submit', function() {
  document.getElementById('isiHidden').value = document.getElementById('editorDiv').innerHTML;
});
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
