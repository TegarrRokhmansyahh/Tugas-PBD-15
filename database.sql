CREATE DATABASE IF NOT EXISTS db_tugas15;
USE db_tugas15;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    npm     VARCHAR(20)  NOT NULL UNIQUE,
    nama    VARCHAR(100) NOT NULL,
    kelas   VARCHAR(10)  NOT NULL,
    prodi   VARCHAR(50)  NOT NULL
);

INSERT IGNORE INTO mahasiswa (npm, nama, kelas, prodi) VALUES
('2400000001', 'Andi Saputra', '24.A1', 'Informatika'),
('2400000002', 'Budi Santoso', '24.A2', 'Informatika'),
('2400000003', 'Citra Lestari', '24.A1', 'Sistem Informasi');
