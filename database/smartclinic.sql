CREATE DATABASE IF NOT EXISTS smartclinic;
USE smartclinic;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pasien') DEFAULT 'pasien',
  pasien_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pasien (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_rm VARCHAR(10) UNIQUE NOT NULL,
  nama VARCHAR(100) NOT NULL,
  nik VARCHAR(16) UNIQUE NOT NULL,
  tgl_lahir DATE NOT NULL,
  jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
  gol_darah VARCHAR(5),
  alamat TEXT,
  kota VARCHAR(50),
  provinsi VARCHAR(50),
  kode_pos VARCHAR(10),
  no_hp VARCHAR(15),
  metode_bayar ENUM('BPJS','Asuransi','Umum') DEFAULT 'Umum',
  no_bpjs VARCHAR(20),
  alergi VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dokter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  spesialisasi VARCHAR(100) NOT NULL,
  poli VARCHAR(100) NOT NULL,
  ruangan VARCHAR(50),
  jam_mulai TIME,
  jam_selesai TIME,
  kuota INT DEFAULT 20,
  rating DECIMAL(2,1) DEFAULT 5.0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE konsultasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_konsul VARCHAR(20) UNIQUE NOT NULL,
  pasien_id INT NOT NULL,
  dokter_id INT NOT NULL,
  jenis ENUM('Online','Offline') NOT NULL,
  tgl_konsultasi DATE NOT NULL,
  keluhan TEXT,
  metode_bayar ENUM('BPJS','Transfer BCA','Transfer Mandiri','E-Wallet','Umum') NOT NULL,
  no_bpjs VARCHAR(20),
  nominal DECIMAL(10,2) DEFAULT 0,
  bukti_bayar VARCHAR(255),
  status ENUM('Menunggu','Terverifikasi','Ditolak','Berlangsung','Selesai') DEFAULT 'Menunggu',
  catatan_admin VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
  FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON DELETE CASCADE
);

-- password: password
INSERT INTO users (nama, email, password, role) VALUES
('Admin Klinik', 'admin@smartclinic.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO dokter (nama, spesialisasi, poli, ruangan, jam_mulai, jam_selesai, kuota, rating) VALUES
('dr. Siti Aminah',        'Dokter Umum',              'Poli Umum',            'Ruang 1', '08:00:00', '14:00:00', 20, 4.9),
('dr. Rini Kusuma',        'Dokter Umum',              'Poli Umum',            'Ruang 2', '10:00:00', '16:00:00', 15, 4.8),
('dr. Hendra P.',          'Dokter Umum',              'Poli Umum',            'Ruang 3', '14:00:00', '20:00:00', 10, 4.7),
('dr. Ahmad Fauzi, Sp.PD', 'Spesialis Penyakit Dalam', 'Poli Penyakit Dalam',  'Ruang 4', '09:00:00', '15:00:00', 12, 4.8),
('dr. Rini Kusuma, Sp.A',  'Dokter Anak',              'Poli Anak',            'Ruang 5', '08:00:00', '13:00:00', 15, 4.9);

INSERT INTO pasien (no_rm, nama, nik, tgl_lahir, jenis_kelamin, gol_darah, alamat, kota, provinsi, kode_pos, no_hp, metode_bayar, alergi) VALUES
('001','Budi Santoso',    '1871012501900003','1990-01-25','Laki-laki','O', 'Jl. Raya Kedaton No.12','Bandar Lampung','Lampung','35141','0812-3456-7890','BPJS','Penicillin'),
('002','Siti Rahayu',     '1871010101850001','1985-01-01','Perempuan', 'A+','Jl. Teuku Umar No.5',  'Bandar Lampung','Lampung','35112','0813-2233-4455','BPJS', NULL),
('003','Hendra Kurniawan','1871060606870006','1987-06-06','Laki-laki','B+','Jl. Diponegoro No.22', 'Bandar Lampung','Lampung','35118','0857-8899-0011','BPJS', NULL),
('004','Dewi Lestari',    '1871040404920004','1992-04-04','Perempuan', 'O+','Jl. Ahmad Yani No.8',  'Bandar Lampung','Lampung','35115','0821-5566-7788','Asuransi','Aspirin'),
('005','Bayu Prasetyo',   '1871070707950007','1995-07-07','Laki-laki','AB+','Jl. Sultan Agung No.15','Bandar Lampung','Lampung','35119','0878-1122-3344','Umum', NULL);

INSERT INTO users (nama, email, password, role, pasien_id) VALUES
('Budi Santoso','budi@mail.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pasien',1),
('Siti Rahayu', 'siti@mail.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pasien',2);

INSERT INTO konsultasi (kode_konsul, pasien_id, dokter_id, jenis, tgl_konsultasi, keluhan, metode_bayar, nominal, status) VALUES
('OL-001',1,1,'Online', '2026-03-10','Demam 3 hari disertai batuk kering.','Transfer BCA',55000,'Terverifikasi'),
('OL-002',2,4,'Online', '2026-02-22','Nyeri dada dan sesak napas ringan.','BPJS',0,'Selesai'),
('OL-003',1,2,'Offline','2026-01-05','Kontrol rutin.','BPJS',0,'Selesai');