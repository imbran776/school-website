<?php
require_once 'config.php';
$db = getDB();
$pageTitle = 'Kontak';

$sukses = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = clean($_POST['nama'] ?? '');
    $email   = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $telepon = clean($_POST['telepon'] ?? '');
    $subjek  = clean($_POST['subjek'] ?? '');
    $pesan   = clean($_POST['pesan'] ?? '');

    if (!$nama || !$email || !$pesan) {
        $error = 'Nama, email, dan pesan wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $stmt = $db->prepare("INSERT INTO kontak (nama,email,telepon,subjek,pesan) VALUES (?,?,?,?,?)");
        $stmt->execute([$nama, $email, $telepon, $subjek, $pesan]);
        $sukses = 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="breadcrumb-wrap">
  <div class="container">
    <h1 class="breadcrumb-title">Hubungi Kami</h1>
    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>">Beranda</a>
      <span>Kontak</span>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:48px;align-items:start">

      <!-- Info Kontak -->
      <div class="reveal">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--navy);font-weight:700;margin-bottom:8px">Mari Terhubung</h2>
        <p style="color:var(--gray-500);margin-bottom:32px;line-height:1.7">Kami senang mendengar dari Anda. Kirim pesan atau kunjungi kami langsung.</p>

        <?php $konItems = [
          ['📍','Alamat', clean($profil['alamat'] ?? '-')],
          ['📞','Telepon', clean($profil['telepon'] ?? '-')],
          ['✉','Email',   clean($profil['email'] ?? '-')],
          ['🌐','Website', clean($profil['website'] ?? '-')],
        ]; ?>
        <?php foreach ($konItems as $k): ?>
        <div style="display:flex;gap:16px;align-items:flex-start;margin-bottom:20px">
          <div style="width:44px;height:44px;background:rgba(201,169,75,0.12);border-radius:10px;display:grid;place-items:center;font-size:1.2rem;flex-shrink:0"><?= $k[0] ?></div>
          <div>
            <div style="font-size:0.78rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--gold);margin-bottom:2px"><?= $k[1] ?></div>
            <div style="font-size:0.9rem;color:var(--gray-700)"><?= $k[2] ?></div>
          </div>
        </div>
        <?php endforeach; ?>

        <div style="margin-top:32px;padding:24px;background:var(--navy);border-radius:var(--radius-lg)">
          <div style="font-size:0.78rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:12px">Jam Operasional</div>
          <?php $jam = [
            ['Senin – Jumat', '07.00 – 15.30'],
            ['Sabtu', '07.00 – 12.00'],
            ['Minggu / Libur Nasional', 'Tutup'],
          ]; ?>
          <?php foreach ($jam as $j): ?>
          <div style="display:flex;justify-content:space-between;color:rgba(255,255,255,0.75);font-size:0.85rem;padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.08)">
            <span><?= $j[0] ?></span><span style="color:var(--gold-light);font-weight:600"><?= $j[1] ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Form Kontak -->
      <div class="card reveal" style="padding:36px">
        <h3 style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--navy);font-weight:700;margin-bottom:24px">Kirim Pesan</h3>

        <?php if ($sukses): ?>
          <div class="alert alert-success">✅ <?= $sukses ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-error">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
              <label class="form-label">Nama Lengkap <span style="color:var(--red)">*</span></label>
              <input type="text" name="nama" class="form-control" placeholder="Nama Anda" value="<?= clean($_POST['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email <span style="color:var(--red)">*</span></label>
              <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="<?= clean($_POST['email'] ?? '') ?>" required>
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div class="form-group">
              <label class="form-label">No. Telepon</label>
              <input type="text" name="telepon" class="form-control" placeholder="08xx-xxxx-xxxx" value="<?= clean($_POST['telepon'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Subjek</label>
              <input type="text" name="subjek" class="form-control" placeholder="Perihal pesan" value="<?= clean($_POST['subjek'] ?? '') ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Pesan <span style="color:var(--red)">*</span></label>
            <textarea name="pesan" class="form-control" placeholder="Tulis pesan Anda di sini..." rows="5" required><?= clean($_POST['pesan'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-navy" style="width:100%;justify-content:center">✉ Kirim Pesan</button>
        </form>
      </div>
    </div>
  </div>
</section>

<style>
@media(max-width:768px){
  section .container>div[style*="grid-template-columns:1fr 1.4fr"]{grid-template-columns:1fr!important}
  form div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important}
}
</style>

<?php include 'includes/footer.php'; ?>
