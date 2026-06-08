<?php
// search.php — AJAX endpoint untuk live search
require_once 'config.php';
header('Content-Type: application/json; charset=utf-8');

$q = clean($_GET['q'] ?? '');
if (strlen($q) < 2) { echo '[]'; exit; }

$db   = getDB();
$like = "%$q%";
$stmt = $db->prepare(
    "SELECT id, judul, slug, kategori, created_at
     FROM berita
     WHERE status='publish' AND (judul LIKE ? OR isi LIKE ?)
     ORDER BY created_at DESC
     LIMIT 6"
);
$stmt->execute([$like, $like]);
$rows = $stmt->fetchAll();

$results = array_map(function($r) {
    return [
        'judul'    => clean($r['judul']),
        'url'      => BASE_URL . 'detail_berita.php?slug=' . urlencode($r['slug']),
        'kategori' => ucfirst(clean($r['kategori'])),
        'tanggal'  => tglIndo($r['created_at']),
    ];
}, $rows);

echo json_encode($results, JSON_UNESCAPED_UNICODE);
