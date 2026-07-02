-- =============================================
-- DATABASE SISTEM ABSENSI MAHASISWA
-- Dibuat: 2024
-- =============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS absensi_mahasiswa
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE absensi_mahasiswa;

-- =============================================
-- TABEL USERS (Untuk Login)
-- =============================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    level ENUM('admin', 'dosen') DEFAULT 'admin',
    foto VARCHAR(255) DEFAULT 'default.png',
    last_login DATETIME,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- TABEL FAKULTAS
-- =============================================
DROP TABLE IF EXISTS fakultas;
CREATE TABLE fakultas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_fakultas VARCHAR(10) NOT NULL UNIQUE,
    nama_fakultas VARCHAR(100) NOT NULL,
    dekan VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- TABEL PROGRAM STUDI
-- =============================================
DROP TABLE IF EXISTS prodi;
CREATE TABLE prodi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fakultas_id INT NOT NULL,
    kode_prodi VARCHAR(10) NOT NULL UNIQUE,
    nama_prodi VARCHAR(100) NOT NULL,
    jenjang ENUM('D3', 'S1', 'S2', 'S3') NOT NULL,
    kaprodi VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fakultas_id) REFERENCES fakultas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- TABEL MAHASISWA
-- =============================================
DROP TABLE IF EXISTS mahasiswa;
CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    alamat TEXT,
    no_telp VARCHAR(20),
    email VARCHAR(100),
    prodi_id INT NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    tahun_masuk YEAR NOT NULL,
    semester INT DEFAULT 1,
    status ENUM('aktif', 'cuti', 'lulus', 'dropout') DEFAULT 'aktif',
    foto VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (prodi_id) REFERENCES prodi(id) ON DELETE CASCADE,
    INDEX idx_nim (nim),
    INDEX idx_nama (nama),
    INDEX idx_kelas (kelas)
) ENGINE=InnoDB;

-- =============================================
-- TABEL MATA KULIAH
-- =============================================
DROP TABLE IF EXISTS mata_kuliah;
CREATE TABLE mata_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_mk VARCHAR(20) NOT NULL UNIQUE,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester INT NOT NULL,
    prodi_id INT NOT NULL,
    dosen_pengampu VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (prodi_id) REFERENCES prodi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- TABEL JADWAL KULIAH
-- =============================================
DROP TABLE IF EXISTS jadwal_kuliah;
CREATE TABLE jadwal_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mata_kuliah_id INT NOT NULL,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    ruang VARCHAR(50),
    kelas VARCHAR(20) NOT NULL,
    tahun_ajaran VARCHAR(20) NOT NULL,
    semester INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- TABEL ABSENSI
-- =============================================
DROP TABLE IF EXISTS absensi;
CREATE TABLE absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mahasiswa_id INT NOT NULL,
    mata_kuliah_id INT NOT NULL,
    jadwal_id INT,
    tanggal DATE NOT NULL,
    jam TIME,
    status ENUM('hadir', 'izin', 'sakit', 'alpha') DEFAULT 'hadir',
    keterangan TEXT,
    bukti VARCHAR(255),
    input_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE,
    FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id) ON DELETE CASCADE,
    FOREIGN KEY (jadwal_id) REFERENCES jadwal_kuliah(id) ON DELETE SET NULL,
    FOREIGN KEY (input_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_absensi (mahasiswa_id, mata_kuliah_id, tanggal),
    INDEX idx_tanggal (tanggal),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =============================================
-- TABEL PERTEMUAN (Untuk tracking pertemuan ke)
-- =============================================
DROP TABLE IF EXISTS pertemuan;
CREATE TABLE pertemuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jadwal_id INT NOT NULL,
    pertemuan_ke INT NOT NULL,
    tanggal DATE NOT NULL,
    materi TEXT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jadwal_id) REFERENCES jadwal_kuliah(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- TABEL LOG ACTIVITY
-- =============================================
DROP TABLE IF EXISTS log_activity;
CREATE TABLE log_activity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    activity VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- INSERT DATA DEFAULT
-- =============================================

-- Data Users (Password: password)
INSERT INTO users (username, password, nama_lengkap, email, level) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@univ.ac.id', 'admin'),
('dosen1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Ahmad Fauzi, M.Kom', 'ahmad@univ.ac.id', 'dosen'),
('dosen2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Siti Rahayu, M.T', 'siti@univ.ac.id', 'dosen');

-- Data Fakultas
INSERT INTO fakultas (kode_fakultas, nama_fakultas, dekan) VALUES 
('FTIK', 'Fakultas Teknologi Informasi dan Komputer', 'Prof. Dr. Budi Santoso, M.Sc'),
('FEB', 'Fakultas Ekonomi dan Bisnis', 'Dr. Dewi Kartika, M.Si'),
('FT', 'Fakultas Teknik', 'Dr. Eko Prasetyo, M.T');

-- Data Prodi
INSERT INTO prodi (fakultas_id, kode_prodi, nama_prodi, jenjang, kaprodi) VALUES 
(1, 'IF', 'Teknik Informatika', 'S1', 'Dr. Rudi Hartono, M.Kom'),
(1, 'SI', 'Sistem Informasi', 'S1', 'Dr. Lina Marlina, M.Kom'),
(1, 'TE', 'Teknik Elektro', 'S1', 'Dr. Agus Setiawan, M.T'),
(2, 'MNJ', 'Manajemen', 'S1', 'Dr. Rina Wati, M.M'),
(2, 'AK', 'Akuntansi', 'S1', 'Dr. Hendra Wijaya, M.Ak'),
(3, 'TS', 'Teknik Sipil', 'S1', 'Dr. Bambang Sutrisno, M.T');

-- Data Mahasiswa
INSERT INTO mahasiswa (nim, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telp, email, prodi_id, kelas, tahun_masuk, semester) VALUES 
('20210001', 'Muhammad Rizki', 'Jakarta', '2002-05-15', 'Laki-laki', 'Jl. Merdeka No. 10, Jakarta', '081234567890', 'rizki@email.com', 1, 'IF-4A', 2021, 4),
('20210002', 'Anisa Putri', 'Bandung', '2003-02-20', 'Perempuan', 'Jl. Asia Afrika No. 25, Bandung', '081234567891', 'anisa@email.com', 1, 'IF-4A', 2021, 4),
('20210003', 'Budi Santoso', 'Surabaya', '2002-08-10', 'Laki-laki', 'Jl. Pahlawan No. 5, Surabaya', '081234567892', 'budi@email.com', 1, 'IF-4B', 2021, 4),
('20210004', 'Citra Dewi', 'Yogyakarta', '2003-01-25', 'Perempuan', 'Jl. Malioboro No. 15, Yogyakarta', '081234567893', 'citra@email.com', 2, 'SI-4A', 2021, 4),
('20210005', 'Dian Pratama', 'Semarang', '2002-11-30', 'Laki-laki', 'Jl. Pandanaran No. 8, Semarang', '081234567894', 'dian@email.com', 2, 'SI-4A', 2021, 4),
('20210006', 'Eka Wulandari', 'Medan', '2003-04-18', 'Perempuan', 'Jl. Gatot Subroto No. 12, Medan', '081234567895', 'eka@email.com', 1, 'IF-4A', 2021, 4),
('20210007', 'Fajar Nugroho', 'Malang', '2002-07-22', 'Laki-laki', 'Jl. Ijen No. 20, Malang', '081234567896', 'fajar@email.com', 1, 'IF-4B', 2021, 4),
('20210008', 'Gita Anggraini', 'Solo', '2003-03-14', 'Perempuan', 'Jl. Slamet Riyadi No. 30, Solo', '081234567897', 'gita@email.com', 2, 'SI-4B', 2021, 4),
('20210009', 'Hendra Wijaya', 'Palembang', '2002-10-05', 'Laki-laki', 'Jl. Musi No. 18, Palembang', '081234567898', 'hendra@email.com', 1, 'IF-4A', 2021, 4),
('20210010', 'Indah Permata', 'Makassar', '2003-06-28', 'Perempuan', 'Jl. Sudirman No. 22, Makassar', '081234567899', 'indah@email.com', 1, 'IF-4A', 2021, 4);

-- Data Mata Kuliah
INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, prodi_id, dosen_pengampu) VALUES 
('IF401', 'Pemrograman Web Lanjut', 3, 4, 1, 'Dr. Ahmad Fauzi, M.Kom'),
('IF402', 'Basis Data Lanjut', 3, 4, 1, 'Dr. Siti Rahayu, M.T'),
('IF403', 'Rekayasa Perangkat Lunak', 4, 4, 1, 'Dr. Rudi Hartono, M.Kom'),
('IF404', 'Kecerdasan Buatan', 3, 4, 1, 'Dr. Ahmad Fauzi, M.Kom'),
('IF405', 'Mobile Programming', 3, 4, 1, 'Dr. Siti Rahayu, M.T'),
('SI401', 'Sistem Informasi Manajemen', 3, 4, 2, 'Dr. Lina Marlina, M.Kom'),
('SI402', 'E-Business', 3, 4, 2, 'Dr. Rudi Hartono, M.Kom'),
('SI403', 'Data Mining', 3, 4, 2, 'Dr. Ahmad Fauzi, M.Kom'),
('SI404', 'Keamanan Sistem Informasi', 3, 4, 2, 'Dr. Siti Rahayu, M.T'),
('SI405', 'Enterprise Resource Planning', 3, 4, 2, 'Dr. Lina Marlina, M.Kom');

-- Data Jadwal Kuliah
INSERT INTO jadwal_kuliah (mata_kuliah_id, hari, jam_mulai, jam_selesai, ruang, kelas, tahun_ajaran, semester) VALUES 
(1, 'Senin', '08:00:00', '10:30:00', 'Lab Komputer 1', 'IF-4A', '2023/2024', 4),
(1, 'Senin', '10:45:00', '13:15:00', 'Lab Komputer 2', 'IF-4B', '2023/2024', 4),
(2, 'Selasa', '08:00:00', '10:30:00', 'R.301', 'IF-4A', '2