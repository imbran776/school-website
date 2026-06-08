<?php
// ============================================
// config.php - Konfigurasi Aplikasi
// Ganti sesuai server Anda
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Ganti dengan username MySQL Anda
define('DB_PASS', '');             // Ganti dengan password MySQL Anda
define('DB_NAME', 'sekolah_db');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', 'http://localhost/sekolah/');  // Ganti sesuai server Anda
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('UPLOAD_URL', BASE_URL . 'uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// Koneksi Database (PDO)
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:monospace;background:#fee;border:1px solid #c00;padding:20px;margin:20px;border-radius:8px;"><strong>Database Error:</strong><br>' . htmlspecialchars($e->getMessage()) . '</div>');
        }
    }
    return $pdo;
}

// Helper: Sanitize input
function clean($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

// Helper: Generate slug dari judul
function makeSlug($str) {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
    $str = preg_replace('/[\s-]+/', '-', $str);
    return $str;
}

// Helper: Format tanggal Indonesia
function tglIndo($date) {
    $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    $d = date('j', strtotime($date));
    $m = $bulan[(int)date('n', strtotime($date))];
    $y = date('Y', strtotime($date));
    return "$d $m $y";
}

// Helper: Upload gambar
function uploadGambar($file, $folder = 'berita') {
    $allowed = ['jpg','jpeg','png','webp','gif'];
    $maxSize = MAX_UPLOAD_SIZE;
    
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > $maxSize) return ['error' => 'File terlalu besar (maks 5MB)'];
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return ['error' => 'Format tidak diizinkan'];
    
    $newName = uniqid() . '_' . time() . '.' . $ext;
    $uploadDir = UPLOAD_PATH . $folder . '/';
    
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) return false;
    
    return $newName;
}

// Helper: Hapus gambar
function hapusGambar($filename, $folder) {
    if ($filename && file_exists(UPLOAD_PATH . $folder . '/' . $filename)) {
        unlink(UPLOAD_PATH . $folder . '/' . $filename);
    }
}

// Helper: Truncate teks
function truncate($text, $length = 150) {
    $text = strip_tags($text);
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login admin
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Redirect jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'admin/login.php');
        exit;
    }
}

// Profil sekolah (cached)
function getProfilSekolah() {
    static $profil = null;
    if ($profil === null) {
        $db = getDB();
        $profil = $db->query("SELECT * FROM profil_sekolah LIMIT 1")->fetch();
    }
    return $profil;
}
