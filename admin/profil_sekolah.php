<?php
$pageTitle = 'Profil Sekolah';
require_once __DIR__ . '/includes/admin_header.php';
$db = getDB();
$sukses = $error = '';

$profil = $db->query("SELECT * FROM profil_sekolah LIMIT 1")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'nama_sekolah'  => clean($_POST['nama_sekolah'] ?? ''),
        'nss'           => clean($_POST['nss'] ?? ''),
        'npsn'          => clean($_POST['npsn'] ?? ''),
        'akreditasi'    => clean($_POST['akreditasi'] ?? 'A'),
        'kepala_sekolah'=> clean($_POST['kepala_sekolah'] ?? ''),
        'alamat'        => clean($_POST['alamat'] ?? ''),
        'telepon'       => clean($_POST['telepon'] ?? ''),
        'email'         => clean($_POST['email'] ?? ''),
        'website'       => clean($_POST['website'] ?? ''),
        'visi'          => clean($_POST['visi'] ?? ''),
        'misi'          => clean($_POST['misi'] ?? ''),
        'sejarah'       => clean($_POST['sejarah'] ?? ''),
    ];

    if (!$fields['nama_sekolah']) {
        $error = 'Nama sekolah wajib diisi.';
    } else {
        if ($profil) {
            $set = implode(',', array_map(fn($k) => "$k=?", array_keys($fields)));
            $stmt = $db->prepare("UPDATE profil_sekolah SET $set WHERE id={$profil['id']}");
            $stmt->execute(array_values($fields));
        } else {
            $cols = implode(',', array_keys($fields));
            $vals = implode(',', array_fill(0, count($fields), '?'));
            $stmt = $db->prepare("INSERT INTO profil_sekolah ($cols) VALUES ($vals)");
            $stmt->execute(array_values($fields));
        }
        $sukses = 'Profil sekolah berhasil diperbarui!';
        $profil = $db->query("SELECT * FROM profil_sekolah LIMIT 1")->fetch();
    }
}
?>

<div class="page-actions" style="margin-bottom:24px">
  <div>
    <div class="page-title">Profil Sekolah</div>
    <div class="page-subtitle">Edit informasi utama sekolah yang tampil di seluruh halaman website</div>
  </div>
  <a href="<?= BASE_URL ?>" target="_blank" class="btn btn-outline btn-sm">🌐 Lihat Website</a>
</div>

<?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

<form method="POST">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <!-- Kolom Kiri -->
    <div style="display:flex;flex-direction:column;gap:20px">

      <div class="panel">
        <div class="panel-header"><div class="panel-title">🏫 Identitas Sekolah</div></div>
        <div class="panel-body">
          <div class="form-group">
            <label class="form-label">Nama Sekolah <span class="req">*</span></label>
            <input type="text" name="nama_sekolah" class="form-control" value="<?= clean($profil['nama_sekolah'] ?? '') ?>" required>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
              <label class="form-label">NSS</label>
              <input type="text" name="nss" class="form-control" value="<?= clean($profil['nss'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">NPSN</label>
              <input type="text" name="npsn" class="form-control" value="<?= clean($profil['npsn'] ?? '') ?>">
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
              <label class="form-label">Akreditasi</label>
              <select name="akreditasi" class="form-control">
                <?php foreach (['A'=>'A (Unggul)','B'=>'B (Baik)','C'=>'C (Cukup)'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= ($profil['akreditasi']??'A')===$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Kepala Sekolah</label>
              <input type="text" name="kepala_sekolah" class="form-control" value="<?= clean($profil['kepala_sekolah'] ?? '') ?>">
            </div>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header"><div class="panel-title">📍 Kontak & Lokasi</div></div>
        <div class="panel-body">
          <div class="form-group">
            <label class="form-label">Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" rows="3"><?= clean($profil['alamat'] ?? '') ?></textarea>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
              <label class="form-label">Telepon</label>
              <input type="text" name="telepon" class="form-control" value="<?= clean($profil['telepon'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= clean($profil['email'] ?? '') ?>">
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Website</label>
            <input type="text" name="website" class="form-control" placeholder="www.sekolah.sch.id" value="<?= clean($profil['website'] ?? '') ?>">
          </div>
        </div>
      </div>

    </div>

    <!-- Kolom Kanan -->
    <div style="display:flex;flex-direction:column;gap:20px">

      <div class="panel">
        <div class="panel-header"><div class="panel-title">🎯 Visi Sekolah</div></div>
        <div class="panel-body">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Visi</label>
            <textarea name="visi" class="form-control" rows="4" placeholder="Tulis visi sekolah..."><?= clean($profil['visi'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header"><div class="panel-title">📋 Misi Sekolah</div></div>
        <div class="panel-body">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Misi</label>
            <textarea name="misi" class="form-control" rows="6" placeholder="1. Misi pertama&#10;2. Misi kedua&#10;..."><?= clean($profil['misi'] ?? '') ?></textarea>
            <div class="form-hint">Tulis setiap poin misi di baris baru, contoh: "1. Menyelenggarakan..."</div>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-header"><div class="panel-title">📖 Sejarah Singkat</div></div>
        <div class="panel-body">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label">Sejarah</label>
            <textarea name="sejarah" class="form-control" rows="5" placeholder="Tulis sejarah singkat sekolah..."><?= clean($profil['sejarah'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

    </div>
  </div>

  <div style="margin-top:20px;text-align:right">
    <button type="submit" class="btn btn-primary" style="padding:12px 32px;font-size:0.95rem">
      💾 Simpan Semua Perubahan
    </button>
  </div>
</form>

<style>@media(max-width:900px){form>div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important}}</style>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
