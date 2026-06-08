<?php
$pageTitle = 'Ubah Password';
require_once __DIR__ . '/includes/admin_header.php';
$db = getDB();
$sukses = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass_lama  = $_POST['pass_lama'] ?? '';
    $pass_baru  = $_POST['pass_baru'] ?? '';
    $pass_ulang = $_POST['pass_ulang'] ?? '';

    $admin = $db->prepare("SELECT * FROM admin WHERE id=?");
    $admin->execute([$_SESSION['admin_id']]);
    $admin = $admin->fetch();

    if (!password_verify($pass_lama, $admin['password'])) {
        $error = 'Password lama tidak sesuai.';
    } elseif (strlen($pass_baru) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } elseif ($pass_baru !== $pass_ulang) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $hash = password_hash($pass_baru, PASSWORD_BCRYPT);
        $db->prepare("UPDATE admin SET password=? WHERE id=?")->execute([$hash, $_SESSION['admin_id']]);
        $sukses = 'Password berhasil diubah!';
    }
}
?>

<div style="max-width:500px;margin:0 auto">
  <div class="page-title" style="margin-bottom:24px">🔐 Ubah Password</div>

  <?php if ($sukses): ?><div class="alert alert-success">✅ <?= $sukses ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error">⚠️ <?= $error ?></div><?php endif; ?>

  <div class="panel">
    <div class="panel-header"><div class="panel-title">Ganti Kata Sandi Admin</div></div>
    <div class="panel-body">
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Password Lama <span class="req">*</span></label>
          <input type="password" name="pass_lama" class="form-control" required>
        </div>
        <hr class="form-divider">
        <div class="form-group">
          <label class="form-label">Password Baru <span class="req">*</span></label>
          <input type="password" name="pass_baru" class="form-control" minlength="6" required>
          <div class="form-hint">Minimal 6 karakter. Gunakan kombinasi huruf dan angka.</div>
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password Baru <span class="req">*</span></label>
          <input type="password" name="pass_ulang" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">🔐 Ubah Password</button>
      </form>
    </div>
  </div>

  <div class="panel" style="margin-top:20px">
    <div class="panel-body">
      <div style="font-size:0.82rem;color:var(--gray-500)">
        <div style="font-weight:600;color:var(--navy);margin-bottom:8px">💡 Tips Keamanan</div>
        <ul style="padding-left:16px;line-height:2">
          <li>Gunakan minimal 8 karakter</li>
          <li>Kombinasikan huruf besar, kecil, angka, dan simbol</li>
          <li>Jangan gunakan tanggal lahir atau nama sebagai password</li>
          <li>Ganti password secara berkala</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
