<?php
// ============================================
// edit_berita.php
// SEMUA logika PHP di atas, termasuk $pageTitle
// ============================================
$pageTitle = 'Edit Berita';
require_once __DIR__ . '/includes/admin_header.php';

$db     = getDB();
$id     = (int)($_GET['id'] ?? 0);
$sukses = $error = '';

// --- HAPUS: diproses SEBELUM HTML (sudah benar di sini) ---
if (isset($_GET['hapus']) && $id) {
    $row = $db->prepare("SELECT gambar FROM berita WHERE id=?");
    $row->execute([$id]);
    $row = $row->fetch();
    if ($row) {
        hapusGambar($row['gambar'], 'berita');
        $db->prepare("DELETE FROM berita WHERE id=?")->execute([$id]);
    }
    header('Location: ' . BASE_URL . 'admin/berita.php?msg=hapus');
    exit;
}

// --- Load data berita ---
$stmt = $db->prepare("SELECT * FROM berita WHERE id=?");
$stmt->execute([$id]);
$berita = $stmt->fetch();
if (!$berita) {
    header('Location: ' . BASE_URL . 'admin/berita.php');
    exit;
}

// --- Proses UPDATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = clean($_POST['judul'] ?? '');
    $isi      = $_POST['isi'] ?? '';
    $kategori = clean($_POST['kategori'] ?? 'berita');
    $status   = clean($_POST['status'] ?? 'draft');

    if (!$judul || !$isi) {
        $error = 'Judul dan isi wajib diisi.';
    } else {
        $gambar = $berita['gambar'];
        if (!empty($_FILES['gambar']['name'])) {
            $up = uploadGambar($_FILES['gambar'], 'berita');
            if (is_array($up)) {
                $error = $up['error'];
            } elseif ($up) {
                hapusGambar($berita['gambar'], 'berita');
                $gambar = $up;
            }
        }
        if (!$error) {
            $db->prepare("UPDATE berita SET judul=?,isi=?,gambar=?,kategori=?,status=? WHERE id=?")
               ->execute([$judul, $isi, $gambar, $kategori, $status, $id]);
            $sukses = 'Berita berhasil diperbarui!';
            $berita = array_merge($berita, [
                'judul'    => $judul,
                'isi'      => $isi,
                'gambar'   => $gambar,
                'kategori' => $kategori,
                'status'   => $status,
            ]);
        }
    }
}
?>

<div class="page-actions" style="margin-bottom:24px">
  <div>
    <div class="page-title">Edit Berita</div>
    <div class="page-subtitle">Perbarui konten berita yang sudah ada</div>
  </div>
  <div style="display:flex;gap:8px">
    <a href="<?= BASE_URL ?>detail_berita.php?slug=<?= urlencode($berita['slug']) ?>"
       target="_blank" class="btn btn-outline">👁 Preview</a>
    <a href="<?= BASE_URL ?>admin/berita.php" class="btn btn-outline">← Kembali</a>
  </div>
</div>

<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
<?php if ($error):  ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">

    <!-- Konten -->
    <div class="panel">
      <div class="panel-header"><div class="panel-title">Konten Berita</div></div>
      <div class="panel-body">
        <div class="form-group">
          <label class="form-label">Judul Berita <span class="req">*</span></label>
          <input type="text" name="judul" class="form-control"
                 value="<?= clean($berita['judul']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Isi Berita <span class="req">*</span></label>
          <!-- Toolbar editor sederhana -->
          <div style="display:flex;gap:6px;flex-wrap:wrap;padding:8px;background:var(--gray-100);
                      border:1.5px solid var(--gray-200);border-bottom:none;border-radius:10px 10px 0 0">
            <button type="button" onclick="fmt('bold')"
              style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;
                     padding:4px 10px;cursor:pointer;font-weight:700;font-size:0.85rem">B</button>
            <button type="button" onclick="fmt('italic')"
              style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;
                     padding:4px 10px;cursor:pointer;font-style:italic;font-size:0.85rem">I</button>
            <button type="button" onclick="fmt('underline')"
              style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;
                     padding:4px 10px;cursor:pointer;font-size:0.85rem">U</button>
            <button type="button" onclick="fmt('insertUnorderedList')"
              style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;
                     padding:4px 10px;cursor:pointer;font-size:0.85rem">• List</button>
            <button type="button" onclick="fmt('insertOrderedList')"
              style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;
                     padding:4px 10px;cursor:pointer;font-size:0.85rem">1. List</button>
            <button type="button" onclick="fmtBlock('h2')"
              style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;
                     padding:4px 10px;cursor:pointer;font-size:0.85rem">H2</button>
            <button type="button" onclick="fmtBlock('p')"
              style="background:var(--white);border:1px solid var(--gray-200);border-radius:6px;
                     padding:4px 10px;cursor:pointer;font-size:0.85rem">¶</button>
          </div>
          <div id="editorDiv" contenteditable="true"
               style="min-height:280px;border:1.5px solid var(--gray-200);border-radius:0 0 10px 10px;
                      padding:14px;font-size:0.9rem;line-height:1.8;outline:none;
                      font-family:'Plus Jakarta Sans',sans-serif"><?= $berita['isi'] ?></div>
          <textarea name="isi" id="isiHidden"
                    style="display:none"><?= htmlspecialchars($berita['isi']) ?></textarea>
        </div>
      </div>
    </div>

    <!-- Sidebar pengaturan -->
    <div style="display:flex;flex-direction:column;gap:16px">

      <div class="panel">
        <div class="panel-header"><div class="panel-title">Pengaturan</div></div>
        <div class="panel-body">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-control">
              <?php foreach (['berita'=>'Berita','pengumuman'=>'Pengumuman',
                              'kegiatan'=>'Kegiatan','prestasi'=>'Prestasi'] as $k=>$v): ?>
              <option value="<?= $k ?>" <?= $berita['kategori']===$k ? 'selected' : '' ?>>
                <?= $v ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status Publikasi</label>
            <select name="status" class="form-control">
              <option value="draft"   <?= $berita['status']==='draft'   ? 'selected':'' ?>>
                ✏️ Draft
              </option>
              <option value="publish" <?= $berita['status']==='publish' ? 'selected':'' ?>>
                ✅ Publish
              </option>
            </select>
          </div>
          <div style="font-size:0.8rem;color:var(--gray-500);padding:8px 0;
                      border-top:1px solid var(--gray-100)">
            👁 <?= number_format($berita['views']) ?> views
            &nbsp;·&nbsp;
            📅 <?= tglIndo($berita['created_at']) ?>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header"><div class="panel-title">Gambar Utama</div></div>
        <div class="panel-body">
          <?php if (!empty($berita['gambar']) &&
                    file_exists(UPLOAD_PATH . 'berita/' . $berita['gambar'])): ?>
          <div style="margin-bottom:12px;border-radius:8px;overflow:hidden">
            <img src="<?= UPLOAD_URL ?>berita/<?= urlencode($berita['gambar']) ?>"
                 style="width:100%;border-radius:8px" alt="Gambar berita">
          </div>
          <?php endif; ?>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Ganti Gambar</label>
            <input type="file" name="gambar" class="form-control"
                   accept="image/*" data-preview="imgPreview">
            <div class="form-hint">Kosongkan jika tidak ingin mengganti. Maks 5MB.</div>
            <div class="img-preview-wrap" style="display:none;margin-top:12px">
              <img id="imgPreview" src="" alt="" style="width:100%;border-radius:8px">
            </div>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary"
              style="width:100%;justify-content:center;padding:14px">
        💾 Simpan Perubahan
      </button>

      <a href="?id=<?= $id ?>&hapus=1"
         class="btn btn-danger btn-sm"
         style="width:100%;justify-content:center"
         onclick="return confirm('Yakin hapus berita ini? Tidak dapat dibatalkan.')">
        🗑 Hapus Berita Ini
      </a>

    </div>
  </div>
</form>

<style>
@media(max-width:900px){
  form > div[style*="grid-template-columns:1fr 320px"]{
    grid-template-columns: 1fr !important;
  }
}
</style>
<script>
function fmt(cmd) {
  document.execCommand(cmd, false, null);
  document.getElementById('editorDiv').focus();
}
function fmtBlock(tag) {
  document.execCommand('formatBlock', false, tag);
  document.getElementById('editorDiv').focus();
}
document.querySelector('form').addEventListener('submit', function() {
  document.getElementById('isiHidden').value =
    document.getElementById('editorDiv').innerHTML;
});
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
