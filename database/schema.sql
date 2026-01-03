-- ============================================
-- Database Schema for PresmasEsgul
-- Universitas Esa Unggul - Student Achievement System
-- ============================================

CREATE DATABASE IF NOT EXISTS presmas_esgul;
USE presmas_esgul;

-- Table: users (mahasiswa & admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fakultas VARCHAR(100),
    jurusan VARCHAR(100),
    angkatan INT,
    role ENUM('mahasiswa', 'admin', 'dosen') DEFAULT 'mahasiswa',
    foto_profil VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nim (nim),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: prestasi (student achievements)
CREATE TABLE IF NOT EXISTS prestasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    kategori ENUM('akademik', 'non-akademik') NOT NULL,
    tingkat ENUM('internasional', 'nasional', 'regional', 'kampus') NOT NULL,
    peringkat VARCHAR(50),
    nama_lomba VARCHAR(255) NOT NULL,
    penyelenggara VARCHAR(255),
    tanggal_lomba DATE NOT NULL,
    lokasi VARCHAR(255),
    thumbnail VARCHAR(255),
    sertifikat VARCHAR(255),
    dosen_pembimbing VARCHAR(100),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_kategori (kategori),
    INDEX idx_tingkat (tingkat),
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_lomba)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: publikasi (student publications)
CREATE TABLE IF NOT EXISTS publikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(255) NOT NULL,
    abstrak TEXT,
    penulis TEXT NOT NULL,
    jenis ENUM('jurnal', 'skripsi', 'tesis', 'buku', 'proposal_pkm') NOT NULL,
    penerbit VARCHAR(255),
    tahun_terbit INT NOT NULL,
    isbn_issn VARCHAR(50),
    url_file VARCHAR(255),
    cover VARCHAR(255),
    kategori VARCHAR(100),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    downloads INT DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_jenis (jenis),
    INDEX idx_tahun (tahun_terbit),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: events
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    tanggal DATE NOT NULL,
    waktu_mulai TIME NOT NULL,
    waktu_selesai TIME,
    lokasi VARCHAR(255),
    kategori VARCHAR(100),
    poster VARCHAR(255),
    kuota INT,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tanggal (tanggal),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: event_registrations
CREATE TABLE IF NOT EXISTS event_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('registered', 'attended', 'cancelled') DEFAULT 'registered',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (event_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: support_tickets (help desk)
CREATE TABLE IF NOT EXISTS support_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    nim VARCHAR(20),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    kategori ENUM('akun', 'teknis', 'akademik', 'lainnya') DEFAULT 'lainnya',
    status ENUM('open', 'in_progress', 'resolved', 'closed') DEFAULT 'open',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: sessions
CREATE TABLE IF NOT EXISTS sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) UNIQUE NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
-- Password: admin123 (hashed with bcrypt)
INSERT INTO users (nim, nama, email, password, role, fakultas, jurusan) VALUES
('ADM001', 'Administrator', 'admin@esaunggul.ac.id', '$2y$10$PqF6xrHag2NVXJkxDR1D1O1VX3OyDeojXBUvwTE58MJmP0W4SMcZW', 'admin', 'IT', 'Sistem Informasi');

-- Insert sample students
INSERT INTO users (nim, nama, email, password, fakultas, jurusan, angkatan) VALUES
('20211001', 'Sarah Amalia', 'sarah.amalia@esaunggul.ac.id', '$2y$10$PqF6xrHag2NVXJkxDR1D1O1VX3OyDeojXBUvwTE58MJmP0W4SMcZW', 'Fakultas Ilmu Komputer', 'Teknik Informatika', 2021),
('20211002', 'Budi Santoso', 'budi.santoso@esaunggul.ac.id', '$2y$10$PqF6xrHag2NVXJkxDR1D1O1VX3OyDeojXBUvwTE58MJmP0W4SMcZW', 'Fakultas Teknik', 'Teknik Mesin', 2021),
('20221003', 'Dewi Lestari', 'dewi.lestari@esaunggul.ac.id', '$2y$10$PqF6xrHag2NVXJkxDR1D1O1VX3OyDeojXBUvwTE58MJmP0W4SMcZW', 'Fakultas Ekonomi', 'Manajemen', 2022);

-- Insert sample achievements
INSERT INTO prestasi (user_id, judul, deskripsi, kategori, tingkat, peringkat, nama_lomba, penyelenggara, tanggal_lomba, lokasi, dosen_pembimbing, status) VALUES
(2, 'Mahasiswa Esa Unggul Raih Medali Emas di Pekan Ilmiah Mahasiswa Nasional 2023', 'Tim mahasiswa berhasil mengembangkan sistem AI untuk mendeteksi penyakit tanaman secara otomatis menggunakan teknologi deep learning.', 'akademik', 'nasional', 'Juara 1', 'PIMNAS ke-36', 'Kementerian Pendidikan', '2023-10-24', 'Universitas Padjadjaran, Bandung', 'Dr. Budi Santoso, M.Kom', 'approved'),
(3, 'Juara 1 Olimpiade Matematika Nasional 2023', 'Berhasil mengalahkan 50 universitas lain dalam kompetisi matematika tingkat nasional.', 'akademik', 'nasional', 'Juara 1', 'Olimpiade Matematika Nasional', 'Himpunan Mahasiswa Matematika Indonesia', '2023-11-12', 'Jakarta', 'Prof. Dr. Matematika', 'approved'),
(3, 'Medali Emas Kejuaraan Futsal Mahasiswa', 'Tim futsal UEU meraih kemenangan telak di final liga mahasiswa regional Jakarta.', 'non-akademik', 'regional', 'Juara 1', 'Liga Futsal Mahasiswa Jakarta', 'KONI Jakarta', '2023-10-05', 'GOR Soemantri Brojonegoro', '', 'approved');

-- Insert sample publications
INSERT INTO publikasi (user_id, judul, abstrak, penulis, jenis, penerbit, tahun_terbit, kategori, status) VALUES
(2, 'Implementasi Deep Learning untuk Deteksi Penyakit Tanaman Berbasis Citra', 'Penelitian ini mengembangkan sistem deteksi otomatis untuk mengidentifikasi berbagai jenis penyakit tanaman menggunakan teknologi deep learning dan computer vision.', 'Sarah Amalia, Dr. Budi Santoso', 'jurnal', 'Jurnal Sistem Informasi Vol. 5', 2023, 'Teknologi Informasi', 'approved'),
(3, 'Analisis Strategi Pemasaran Digital di Era Pandemi', 'Studi komprehensif tentang bagaimana bisnis beradaptasi dengan strategi pemasaran digital selama periode pandemi COVID-19.', 'Budi Santoso', 'skripsi', 'Universitas Esa Unggul', 2023, 'Ekonomi & Bisnis', 'approved');

-- Insert sample events
INSERT INTO events (judul, deskripsi, tanggal, waktu_mulai, waktu_selesai, lokasi, kategori, status) VALUES
('Seminar Nasional IT', 'Seminar teknologi informasi terkini dengan pembicara dari industri dan akademisi terkemuka.', '2026-01-15', '09:00:00', '12:00:00', 'Aula Kemala', 'Akademik', 'upcoming'),
('Workshop Digital Marketing', 'Pelatihan digital marketing untuk meningkatkan skill mahasiswa dalam pemasaran online.', '2026-01-20', '13:00:00', '16:00:00', 'Zoom Meeting', 'Workshop', 'upcoming'),
('Wisuda Angkatan 45', 'Upacara wisuda untuk lulusan angkatan 45 Universitas Esa Unggul.', '2026-02-05', '08:00:00', NULL, 'Ballroom Jakarta', 'Seremonial', 'upcoming');
