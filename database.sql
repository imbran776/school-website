-- ============================================
-- DATABASE: sekolah_db
-- Web Sekolah Dinamis - Imbran Darwis
-- ============================================

CREATE DATABASE IF NOT EXISTS sekolah_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sekolah_db;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Profil Sekolah
CREATE TABLE IF NOT EXISTS profil_sekolah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sekolah VARCHAR(150) NOT NULL,
    nss VARCHAR(30),
    npsn VARCHAR(20),
    akreditasi VARCHAR(5),
    kepala_sekolah VARCHAR(100),
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    website VARCHAR(100),
    visi TEXT,
    misi TEXT,
    sejarah TEXT,
    logo VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Berita/Artikel
CREATE TABLE IF NOT EXISTS berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    isi LONGTEXT,
    gambar VARCHAR(255),
    kategori ENUM('berita','pengumuman','kegiatan','prestasi') DEFAULT 'berita',
    status ENUM('draft','publish') DEFAULT 'draft',
    views INT DEFAULT 0,
    id_admin INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_admin) REFERENCES admin(id) ON DELETE SET NULL
);

-- Tabel Guru & Staf
CREATE TABLE IF NOT EXISTS guru (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(30),
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100),
    mapel VARCHAR(100),
    pendidikan VARCHAR(50),
    foto VARCHAR(255),
    email VARCHAR(100),
    telepon VARCHAR(20),
    status ENUM('aktif','tidak_aktif') DEFAULT 'aktif',
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Galeri
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150),
    deskripsi TEXT,
    gambar VARCHAR(255) NOT NULL,
    album VARCHAR(100) DEFAULT 'Umum',
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Prestasi
CREATE TABLE IF NOT EXISTS prestasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_prestasi VARCHAR(255) NOT NULL,
    nama_siswa VARCHAR(100),
    tingkat ENUM('sekolah','kecamatan','kabupaten','provinsi','nasional','internasional') DEFAULT 'sekolah',
    tahun YEAR,
    deskripsi TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kontak/Pesan
CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20),
    subjek VARCHAR(150),
    pesan TEXT NOT NULL,
    status ENUM('belum_dibaca','sudah_dibaca') DEFAULT 'belum_dibaca',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Ekstrakurikuler
CREATE TABLE IF NOT EXISTS ekskul (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    pembina VARCHAR(100),
    jadwal VARCHAR(100),
    ikon VARCHAR(10),
    status ENUM('aktif','nonaktif') DEFAULT 'aktif'
);

-- Tabel Statistik Sekolah
CREATE TABLE IF NOT EXISTS statistik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(100),
    nilai VARCHAR(20),
    ikon VARCHAR(10),
    urutan INT DEFAULT 0
);

-- ============================================
-- DATA AWAL (SEED)
-- ============================================

-- Admin default: admin / admin123
INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Profil Sekolah
INSERT INTO profil_sekolah (nama_sekolah, nss, npsn, akreditasi, kepala_sekolah, alamat, telepon, email, website, visi, misi, sejarah) VALUES
(
    'SMA Negeri 1 Contoh',
    '302150101001',
    '69727282',
    'A',
    'Drs. Budi Santoso, M.Pd',
    'Jl. Pendidikan No. 1, Kota Contoh, Provinsi Contoh',
    '(0123) 456789',
    'info@sman1contoh.sch.id',
    'www.sman1contoh.sch.id',
    'Menjadi sekolah unggul yang menghasilkan lulusan berkarakter, berprestasi, dan berwawasan global.',
    '1. Menyelenggarakan pendidikan berkualitas berbasis karakter.\n2. Mengembangkan potensi siswa secara optimal.\n3. Membangun lingkungan belajar yang inovatif.\n4. Menjalin kemitraan dengan berbagai pihak.',
    'SMA Negeri 1 Contoh didirikan pada tahun 1975 dan telah berkontribusi besar dalam dunia pendidikan. Dengan pengalaman lebih dari 40 tahun, sekolah ini terus berinovasi untuk memberikan pendidikan terbaik.'
);

-- Guru Sample
INSERT INTO guru (nip, nama, jabatan, mapel, pendidikan, status, urutan) VALUES
('196801011990031001', 'Drs. Budi Santoso, M.Pd', 'Kepala Sekolah', 'Matematika', 'S2', 'aktif', 1),
('197205152000032002', 'Dra. Sri Wahyuni', 'Wakil Kepala Kurikulum', 'Bahasa Indonesia', 'S1', 'aktif', 2),
('198003202005012003', 'Ahmad Fauzi, S.Pd', 'Wakil Kepala Kesiswaan', 'Fisika', 'S1', 'aktif', 3),
('198507142010012004', 'Siti Rahayu, S.Pd', 'Guru', 'Kimia', 'S1', 'aktif', 4),
('199001052015031005', 'Rizki Pratama, S.Kom', 'Guru', 'Teknologi Informasi', 'S1', 'aktif', 5),
('198812182012012006', 'Dewi Lestari, S.Pd', 'Guru', 'Bahasa Inggris', 'S1', 'aktif', 6);

-- Berita Sample
INSERT INTO berita (judul, slug, isi, kategori, status, id_admin) VALUES
('Selamat Datang di Website Sekolah Kami', 'selamat-datang', '<p>Kami dengan bangga mempersembahkan website resmi sekolah yang baru. Website ini hadir sebagai media informasi dan komunikasi antara sekolah, siswa, dan orang tua.</p><p>Melalui website ini, Anda dapat mengakses berbagai informasi terkini tentang kegiatan sekolah, prestasi siswa, dan pengumuman penting.</p>', 'berita', 'publish', 1),
('Penerimaan Peserta Didik Baru Tahun Ajaran 2025/2026', 'ppdb-2025-2026', '<p>Sekolah kami membuka pendaftaran Penerimaan Peserta Didik Baru (PPDB) untuk tahun ajaran 2025/2026. Pendaftaran dibuka mulai 1 Juni hingga 30 Juni 2025.</p><p><strong>Persyaratan:</strong></p><ul><li>Ijazah/SKHUN SMP/MTs</li><li>Akta kelahiran</li><li>Kartu Keluarga</li><li>Pas foto 3x4 (4 lembar)</li></ul>', 'pengumuman', 'publish', 1),
('Siswa Berprestasi Raih Medali Olimpiade Sains Nasional', 'juara-olimpiade-sains', '<p>Kebanggaan besar bagi sekolah kami! Tiga siswa berhasil meraih medali emas, perak, dan perunggu dalam Olimpiade Sains Nasional tingkat Nasional tahun ini.</p><p>Prestasi gemilang ini merupakan buah dari kerja keras siswa dan bimbingan guru-guru berpengalaman kami.</p>', 'prestasi', 'publish', 1),
('Kegiatan Pramuka: Persami Tahun 2025', 'persami-pramuka-2025', '<p>Kegiatan Perkemahan Sabtu Minggu (PERSAMI) telah sukses diselenggarakan di Bumi Perkemahan Cibubur. Sebanyak 200 siswa mengikuti kegiatan ini dengan penuh semangat.</p>', 'kegiatan', 'publish', 1);

-- Galeri Sample
INSERT INTO galeri (judul, deskripsi, gambar, album, status) VALUES
('Upacara Hari Kemerdekaan', 'Upacara peringatan HUT RI ke-79', 'placeholder_upacara.jpg', 'Kegiatan Sekolah', 'aktif'),
('Wisuda Angkatan 2024', 'Prosesi wisuda dan perpisahan kelas XII', 'placeholder_wisuda.jpg', 'Wisuda', 'aktif'),
('Gedung Utama Sekolah', 'Tampak depan gedung utama', 'placeholder_gedung.jpg', 'Fasilitas', 'aktif'),
('Laboratorium Komputer', 'Fasilitas lab komputer modern', 'placeholder_lab.jpg', 'Fasilitas', 'aktif'),
('Kejuaraan Olahraga', 'Turnamen basket antar kelas', 'placeholder_olahraga.jpg', 'Prestasi', 'aktif'),
('Pentas Seni 2024', 'Pagelaran seni tahunan sekolah', 'placeholder_pentas.jpg', 'Kegiatan Sekolah', 'aktif');

-- Prestasi Sample
INSERT INTO prestasi (nama_prestasi, nama_siswa, tingkat, tahun, deskripsi) VALUES
('Juara 1 Olimpiade Matematika', 'Ahmad Rizki', 'nasional', 2024, 'Meraih medali emas OSN bidang Matematika'),
('Juara 2 Lomba Karya Ilmiah Remaja', 'Sari Dewi & Tim', 'provinsi', 2024, 'Bidang teknologi terapan'),
('Juara 1 Turnamen Futsal', 'Tim Futsal Sekolah', 'kabupaten', 2024, 'Piala Bupati Cup 2024'),
('Juara 3 Debat Bahasa Inggris', 'Bima Sakti', 'provinsi', 2023, 'English Debate Competition tingkat provinsi');

-- Ekstrakurikuler
INSERT INTO ekskul (nama, deskripsi, pembina, jadwal, ikon, status) VALUES
('Pramuka', 'Membentuk karakter kepemimpinan dan kemandirian', 'Ahmad Fauzi, S.Pd', 'Jumat, 14.00-16.00', '⚜️', 'aktif'),
('Basket', 'Olahraga basket kompetitif tingkat pelajar', 'Eko Prasetyo', 'Selasa & Kamis, 15.00-17.00', '🏀', 'aktif'),
('Paduan Suara', 'Seni vocal dan koor sekolah', 'Dewi Lestari, S.Pd', 'Rabu, 14.00-16.00', '🎵', 'aktif'),
('KIR (Karya Ilmiah Remaja)', 'Penelitian dan inovasi ilmiah', 'Siti Rahayu, S.Pd', 'Kamis, 14.00-16.00', '🔬', 'aktif'),
('PMR', 'Palang Merah Remaja dan pertolongan pertama', 'Sri Wahyuni', 'Senin, 14.00-16.00', '🩺', 'aktif'),
('Jurnalistik', 'Jurnalisme sekolah dan media cetak/digital', 'Rizki Pratama, S.Kom', 'Rabu, 13.00-15.00', '📰', 'aktif');

-- Statistik
INSERT INTO statistik (label, nilai, ikon, urutan) VALUES
('Siswa Aktif', '1.200+', '👨‍🎓', 1),
('Tenaga Pengajar', '65', '👩‍🏫', 2),
('Tahun Berdiri', '1975', '🏫', 3),
('Prestasi Diraih', '200+', '🏆', 4);
