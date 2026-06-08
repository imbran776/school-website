<?php
require_once dirname(__DIR__) . '/config.php';

if (isLoggedIn()) { header('Location: ' . BASE_URL . 'admin/'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM admin WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama_lengkap'];
            $_SESSION['admin_user'] = $admin['username'];
            header('Location: ' . BASE_URL . 'admin/');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$profil = getProfilSekolah();
$namaSekolah = $profil['nama_sekolah'] ?? 'SMA Negeri 1 Contoh';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — <?= clean($namaSekolah) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
  <style>
    body { background: var(--navy); display:flex; align-items:center; justify-content:center; min-height:100vh; padding:20px; }
    .login-wrap { width:100%; max-width:420px; }
    .login-card { background:var(--white); border-radius:20px; padding:40px; box-shadow:0 24px 64px rgba(0,0,0,0.3); }
    .login-logo { text-align:center; margin-bottom:32px; }
    .login-icon { width:72px; height:72px; background:linear-gradient(135deg,var(--navy),var(--navy-light)); border-radius:18px; display:inline-flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:800; color:var(--gold); margin-bottom:16px; }
    .login-title { font-family:'Playfair Display',serif; font-size:1.4rem; font-weight:700; color:var(--navy); margin-bottom:4px; }
    .login-sub { font-size:0.8rem; color:var(--gray-500); }
    .btn-full { width:100%; justify-content:center; padding:12px; font-size:0.9rem; margin-top:4px; }
    .divider { text-align:center; font-size:0.75rem; color:var(--gray-500); margin:20px 0; position:relative; }
    .divider::before { content:''; position:absolute; top:50%; left:0; right:0; height:1px; background:var(--gray-200); z-index:0; }
    .divider span { background:var(--white); position:relative; z-index:1; padding:0 12px; }
    .hint { background:var(--gray-100); border-radius:10px; padding:14px; font-size:0.8rem; color:var(--gray-500); text-align:center; margin-top:20px; }
    .hint strong { color:var(--navy); }
    input[type="password"].show { -webkit-text-security:none; }
    .pw-wrap { position:relative; }
    .pw-toggle { position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; font-size:1rem; color:var(--gray-500); padding:4px; }
  </style>
</head>
<body>
<div class="login-wrap">
  <!-- Back to website -->
  <div style="text-align:center;margin-bottom:20px">
    <a href="<?= BASE_URL ?>" style="color:rgba(255,255,255,0.5);font-size:0.8rem;text-decoration:none;transition:color 0.3s" onmouseover="this.style.color='rgba(255,255,255,0.9)'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">← Kembali ke Website</a>
  </div>

  <div class="login-card">
    <div class="login-logo">
      <div class="login-icon"><?= mb_substr($namaSekolah,0,2) ?></div>
      <div class="login-title">Panel Admin</div>
      <div class="login-sub"><?= clean($namaSekolah) ?></div>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="<?= clean($_POST['username'] ?? '') ?>" autocomplete="username" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="pw-wrap">
          <input type="password" name="password" class="form-control" id="pwField" placeholder="Masukkan password" autocomplete="current-password" required>
          <button type="button" class="pw-toggle" onclick="togglePw()" title="Tampilkan password">👁</button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full">🔐 Masuk ke Panel Admin</button>
    </form>

    <div class="hint">
      Default login: <strong>admin</strong> / <strong>admin123</strong><br>
      <small style="color:var(--red);font-size:0.72rem">⚠ Segera ganti password setelah login pertama!</small>
    </div>
  </div>
</div>

<script>
function togglePw() {
  const f = document.getElementById('pwField');
  f.type = f.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
