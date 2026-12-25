CREATE DATABASE IF NOT EXISTS db_uas_web;
USE db_uas_web;

-- Tabel 1: dosen (7 Field)
CREATE TABLE dosen (
    id_dosen INT AUTO_INCREMENT PRIMARY KEY,
    nidn VARCHAR(20) NOT NULL,
    nama_dosen VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    pendidikan_terakhir VARCHAR(10) NOT NULL,
    bidang_keahlian VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL
);

-- Tabel 2: mahasiswa (7 Field)
CREATE TABLE mahasiswa (
    id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL,
    nama_mahasiswa VARCHAR(100) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    angkatan YEAR NOT NULL,
    alamat TEXT NOT NULL,
    id_dosen INT NOT NULL,
    FOREIGN KEY (id_dosen) REFERENCES dosen(id_dosen) ON DELETE CASCADE
);

-- Data awal contoh agar tabel tidak kosong saat pertama dibuka
INSERT INTO dosen (nidn, nama_dosen, jenis_kelamin, pendidikan_terakhir, bidang_keahlian, no_hp) VALUES
('0012058501', 'Budi Santoso, M.Kom', 'Laki-laki', 'S2', 'Pemrograman Web', '081234567890'),
('0023089002', 'Siti Aminah, M.T', 'Perempuan', 'S2', 'Basis Data', '085298765432');

INSERT INTO mahasiswa (nim, nama_mahasiswa, jurusan, angkatan, alamat, id_dosen) VALUES
('2505102001', 'Andi Pratama', 'Manajemen Informatika', 2025, 'Jl. Dr. Mansyur No. 10, Medan', 1);