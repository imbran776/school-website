<?php
require_once 'config.php';
http_response_code(404);
$pageTitle = 'Halaman Tidak Ditemukan';
?>
<?php include 'includes/header.php'; ?>
<section style="min-height:70vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:80px 24px">
  <div>
    <div style="font-size:6rem;line-height:1;margin-bottom:16px">🏫</div>
    <div style="font-family:'Playfair Display',serif;font-size:clamp(4rem,10vw,8rem);font-weight:800;
                color:var(--gold);line-height:1;margin-bottom:8px">404</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(1.4rem,3vw,2rem);
               color:var(--navy);margin-bottom:16px">Halaman Tidak Ditemukan</h1>
    <p style="color:var(--gray-500);max-width:440px;margin:0 auto 36px;line-height:1.7">
      Maaf, halaman yang Anda cari tidak ada atau telah dipindahkan.
      Gunakan navigasi di bawah untuk kembali.
    </p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a href="<?= BASE_URL ?>"       class="btn btn-navy">🏠 Kembali ke Beranda</a>
      <a href="<?= BASE_URL ?>kontak.php" class="btn btn-outline" style="border-color:var(--gray-200);color:var(--navy)">✉ Hubungi Kami</a>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
