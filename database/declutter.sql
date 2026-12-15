-- =====================================================
-- Sistem Decluttering Barang (Barter / Tambah Uang / Beli)
-- XAMPP / MariaDB (InnoDB, utf8mb4)
-- =====================================================
DROP DATABASE IF EXISTS declutter;
CREATE DATABASE declutter CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE declutter;

CREATE TABLE users (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  nim VARCHAR(30) NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  status_akun ENUM('aktif','blokir') NOT NULL DEFAULT 'aktif',
  status_verifikasi ENUM('pending','terverifikasi') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE faktor_kondisi (
  id_kondisi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kondisi VARCHAR(40) NOT NULL UNIQUE,
  bobot DECIMAL(4,2) NOT NULL CHECK (bobot > 0)
) ENGINE=InnoDB;

CREATE TABLE faktor_usia (
  id_usia INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_usia VARCHAR(40) NOT NULL UNIQUE,
  bobot DECIMAL(4,2) NOT NULL CHECK (bobot > 0)
) ENGINE=InnoDB;

CREATE TABLE drop_point (
  id_drop_point INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_lokasi VARCHAR(100) NOT NULL,
  alamat VARCHAR(255) NOT NULL,
  jam_operasional VARCHAR(60) NOT NULL,
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;

CREATE TABLE barang (
  id_barang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_user INT UNSIGNED NOT NULL,
  id_kategori INT UNSIGNED NOT NULL,
  id_kondisi INT UNSIGNED NOT NULL,
  id_usia INT UNSIGNED NOT NULL,
  nama_barang VARCHAR(100) NOT NULL,
  deskripsi TEXT NULL,
  foto VARCHAR(255) NULL,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (harga >= 0),
  estimasi_nilai DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('tersedia','dipesan','terjual','disembunyikan') NOT NULL DEFAULT 'tersedia',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_barang_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_barang_kategori FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_barang_kondisi FOREIGN KEY (id_kondisi) REFERENCES faktor_kondisi(id_kondisi) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_barang_usia FOREIGN KEY (id_usia) REFERENCES faktor_usia(id_usia) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE penawaran (
  id_penawaran INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_barang_diminta INT UNSIGNED NOT NULL,
  id_barang_ditawarkan INT UNSIGNED NULL,
  id_penawar INT UNSIGNED NOT NULL,
  tipe ENUM('barter','barter_tambah_uang','beli') NOT NULL,
  nilai_tambah_uang DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (nilai_tambah_uang >= 0),
  status ENUM('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  catatan VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_penawaran_diminta FOREIGN KEY (id_barang_diminta) REFERENCES barang(id_barang) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_penawaran_ditawarkan FOREIGN KEY (id_barang_ditawarkan) REFERENCES barang(id_barang) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_penawaran_penawar FOREIGN KEY (id_penawar) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE transaksi (
  id_transaksi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_penawaran INT UNSIGNED NOT NULL UNIQUE,
  id_drop_point INT UNSIGNED NULL,
  total_uang DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('proses','selesai','dibatalkan') NOT NULL DEFAULT 'proses',
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_transaksi_penawaran FOREIGN KEY (id_penawaran) REFERENCES penawaran(id_penawaran) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_drop_point FOREIGN KEY (id_drop_point) REFERENCES drop_point(id_drop_point) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id_pembayaran INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT UNSIGNED NOT NULL,
  nominal DECIMAL(12,2) NOT NULL CHECK (nominal >= 0),
  metode ENUM('tunai','transfer') NOT NULL DEFAULT 'transfer',
  status_bayar ENUM('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas',
  CONSTRAINT fk_pembayaran_transaksi FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE laporan_sengketa (
  id_laporan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pelapor INT UNSIGNED NOT NULL,
  id_barang INT UNSIGNED NULL,
  id_transaksi INT UNSIGNED NULL,
  alasan TEXT NOT NULL,
  status ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  keputusan TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_laporan_pelapor FOREIGN KEY (id_pelapor) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_laporan_barang FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_laporan_transaksi FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE audit_log (
  id_log BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_tabel VARCHAR(40) NOT NULL,
  aksi VARCHAR(10) NOT NULL,
  id_record INT UNSIGNED NOT NULL,
  data_lama TEXT NULL,
  data_baru TEXT NULL,
  dilakukan_oleh VARCHAR(100) NOT NULL,
  waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE INDEX idx_audit_user_waktu ON audit_log(dilakukan_oleh, waktu);

-- DATA CONTOH
INSERT INTO users (id_user,username,password_hash,nama_lengkap,nim,role,status_akun,status_verifikasi) VALUES
(1,'admin','$2y$10$r1Z9EbH36PyyX7xe8vXx9uRxl9MTPbWV9LKUueE3.praVJ7mSS/Oe','Admin Platform','-', 'admin','aktif','terverifikasi'),
(2,'budi','$2y$10$r1Z9EbH36PyyX7xe8vXx9uRxl9MTPbWV9LKUueE3.praVJ7mSS/Oe','Budi Santoso','2201001','user','aktif','terverifikasi'),
(3,'sari','$2y$10$r1Z9EbH36PyyX7xe8vXx9uRxl9MTPbWV9LKUueE3.praVJ7mSS/Oe','Sari Putri','2201002','user','aktif','terverifikasi'),
(4,'rina','$2y$10$r1Z9EbH36PyyX7xe8vXx9uRxl9MTPbWV9LKUueE3.praVJ7mSS/Oe','Rina Wati','2201003','user','aktif','pending');

INSERT INTO kategori (id_kategori,nama_kategori) VALUES
(1,'Pakaian'),(2,'Buku'),(3,'Elektronik'),(4,'Perabot'),(5,'Lainnya');

INSERT INTO faktor_kondisi (id_kondisi,nama_kondisi,bobot) VALUES
(1,'Seperti Baru',1.00),(2,'Baik',0.80),(3,'Cukup',0.60),(4,'Layak Pakai',0.40);

INSERT INTO faktor_usia (id_usia,nama_usia,bobot) VALUES
(1,'< 6 bulan',1.00),(2,'6-12 bulan',0.85),(3,'1-2 tahun',0.70),(4,'> 2 tahun',0.50);

INSERT INTO drop_point (id_drop_point,nama_lokasi,alamat,jam_operasional,status) VALUES
(1,'Drop Point Kampus A','Lobby Kampus A','08:00-16:00','aktif'),
(2,'Drop Point Kampus B','Kantin Kampus B','09:00-17:00','aktif');

INSERT INTO barang (id_barang,id_user,id_kategori,id_kondisi,id_usia,nama_barang,deskripsi,foto,harga,estimasi_nilai,status) VALUES
(1,2,2,2,2,'Novel Laskar Pelangi','Bekas baca, masih bagus','demo-buku.svg',50000,34000,'tersedia'),
(2,2,1,1,1,'Jaket Denim','Jarang dipakai','demo-jaket.svg',150000,150000,'tersedia'),
(3,3,3,3,3,'Headphone Bekas','Fungsi normal','demo-headphone.svg',120000,50400,'tersedia'),
(4,3,2,2,1,'Buku Kalkulus','Ada catatan kecil','demo-kalkulus.svg',80000,68000,'tersedia');

INSERT INTO penawaran (id_penawaran,id_barang_diminta,id_barang_ditawarkan,id_penawar,tipe,nilai_tambah_uang,status,catatan) VALUES
(1,1,4,3,'barter',0,'pending','Tukar buku ya'),
(2,2,NULL,3,'beli',150000,'pending','Saya beli langsung');

INSERT INTO transaksi (id_transaksi,id_penawaran,id_drop_point,total_uang,status,tanggal) VALUES
(1,1,1,0,'selesai','2026-12-10 10:00:00');

INSERT INTO pembayaran (id_pembayaran,id_transaksi,nominal,metode,status_bayar) VALUES
(1,1,0,'tunai','lunas');

INSERT INTO laporan_sengketa (id_laporan,id_pelapor,id_barang,id_transaksi,alasan,status,keputusan) VALUES
(1,2,3,NULL,'Deskripsi barang kurang sesuai','baru',NULL);

-- VIEW
CREATE OR REPLACE VIEW v_barang_tersedia AS
SELECT b.id_barang,b.nama_barang,k.nama_kategori,u.nama_lengkap AS pemilik,
       fc.nama_kondisi,fu.nama_usia,b.harga,b.estimasi_nilai,b.foto,b.deskripsi,b.status,b.created_at
FROM barang b
JOIN users u ON u.id_user=b.id_user
JOIN kategori k ON k.id_kategori=b.id_kategori
JOIN faktor_kondisi fc ON fc.id_kondisi=b.id_kondisi
JOIN faktor_usia fu ON fu.id_usia=b.id_usia
WHERE b.status='tersedia' AND u.status_akun='aktif';

CREATE OR REPLACE VIEW v_riwayat_transaksi AS
SELECT t.id_transaksi,t.tanggal,bd.nama_barang AS barang_diminta,u.nama_lengkap AS penawar,
       p.tipe,t.total_uang,t.status,dp.nama_lokasi AS drop_point
FROM transaksi t
JOIN penawaran p ON p.id_penawaran=t.id_penawaran
JOIN barang bd ON bd.id_barang=p.id_barang_diminta
JOIN users u ON u.id_user=p.id_penawar
LEFT JOIN drop_point dp ON dp.id_drop_point=t.id_drop_point;

CREATE OR REPLACE VIEW v_statistik_platform AS
SELECT
 (SELECT COUNT(*) FROM users WHERE role='user') AS total_user,
 (SELECT COUNT(*) FROM barang) AS total_barang,
 (SELECT COUNT(*) FROM transaksi) AS total_transaksi,
 (SELECT COUNT(*) FROM transaksi WHERE status='selesai') AS transaksi_selesai,
 (SELECT COALESCE(SUM(total_uang),0) FROM transaksi WHERE status='selesai') AS total_nilai_uang;

-- TRIGGER
DELIMITER $$
CREATE TRIGGER trg_barang_after_update
AFTER UPDATE ON barang FOR EACH ROW
BEGIN
  INSERT INTO audit_log(nama_tabel,aksi,id_record,data_lama,data_baru,dilakukan_oleh)
  VALUES('barang','UPDATE',OLD.id_barang,
    CONCAT('status=',OLD.status,'; harga=',OLD.harga),
    CONCAT('status=',NEW.status,'; harga=',NEW.harga),
    COALESCE(@app_user, USER()));
END$$

CREATE TRIGGER trg_penawaran_after_update
AFTER UPDATE ON penawaran FOR EACH ROW
BEGIN
  IF OLD.status <> NEW.status THEN
    INSERT INTO audit_log(nama_tabel,aksi,id_record,data_lama,data_baru,dilakukan_oleh)
    VALUES('penawaran','UPDATE',OLD.id_penawaran,
      CONCAT('status=',OLD.status), CONCAT('status=',NEW.status), COALESCE(@app_user, USER()));
  END IF;
END$$

CREATE TRIGGER trg_transaksi_after_insert
AFTER INSERT ON transaksi FOR EACH ROW
BEGIN
  INSERT INTO audit_log(nama_tabel,aksi,id_record,data_lama,data_baru,dilakukan_oleh)
  VALUES('transaksi','INSERT',NEW.id_transaksi,NULL,
    CONCAT('penawaran=',NEW.id_penawaran,'; total_uang=',NEW.total_uang,'; status=',NEW.status),
    COALESCE(@app_user, USER()));
END$$

-- STORED PROCEDURE
CREATE PROCEDURE sp_buat_penawaran(
  IN p_id_barang_diminta INT UNSIGNED,
  IN p_id_barang_ditawarkan INT UNSIGNED,
  IN p_id_penawar INT UNSIGNED,
  IN p_tipe VARCHAR(30),
  IN p_nilai_tambah_uang DECIMAL(12,2),
  IN p_catatan VARCHAR(255)
)
BEGIN
  DECLARE v_status VARCHAR(20);
  DECLARE v_pemilik INT UNSIGNED;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
  START TRANSACTION;
  SELECT status,id_user INTO v_status,v_pemilik FROM barang WHERE id_barang=p_id_barang_diminta FOR UPDATE;
  IF v_status IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Barang diminta tidak ditemukan'; END IF;
  IF v_status <> 'tersedia' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Barang tidak tersedia'; END IF;
  IF v_pemilik = p_id_penawar THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Tidak bisa menawar barang sendiri'; END IF;
  IF p_tipe = 'beli' THEN SET p_id_barang_ditawarkan = NULL; END IF;
  INSERT INTO penawaran(id_barang_diminta,id_barang_ditawarkan,id_penawar,tipe,nilai_tambah_uang,catatan,status)
  VALUES(p_id_barang_diminta,p_id_barang_ditawarkan,p_id_penawar,p_tipe,p_nilai_tambah_uang,p_catatan,'pending');
  COMMIT;
END$$

CREATE PROCEDURE sp_proses_penawaran(
  IN p_id_penawaran INT UNSIGNED,
  IN p_keputusan VARCHAR(10),
  IN p_id_drop_point INT UNSIGNED
)
BEGIN
  DECLARE v_status VARCHAR(20);
  DECLARE v_diminta INT UNSIGNED;
  DECLARE v_ditawarkan INT UNSIGNED;
  DECLARE v_tipe VARCHAR(30);
  DECLARE v_nilai DECIMAL(12,2);
  DECLARE v_id_trans INT UNSIGNED;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
  START TRANSACTION;
  SELECT status,id_barang_diminta,id_barang_ditawarkan,tipe,nilai_tambah_uang
    INTO v_status,v_diminta,v_ditawarkan,v_tipe,v_nilai
    FROM penawaran WHERE id_penawaran=p_id_penawaran FOR UPDATE;
  IF v_status IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Penawaran tidak ditemukan'; END IF;
  IF v_status <> 'pending' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Penawaran sudah diproses'; END IF;

  IF p_keputusan = 'tolak' THEN
    UPDATE penawaran SET status='ditolak' WHERE id_penawaran=p_id_penawaran;
    COMMIT;
  ELSEIF p_keputusan = 'terima' THEN
    UPDATE penawaran SET status='diterima' WHERE id_penawaran=p_id_penawaran;
    UPDATE barang SET status='terjual' WHERE id_barang=v_diminta;
    IF v_ditawarkan IS NOT NULL THEN
      UPDATE barang SET status='terjual' WHERE id_barang=v_ditawarkan;
    END IF;
    INSERT INTO transaksi(id_penawaran,id_drop_point,total_uang,status)
    VALUES(p_id_penawaran,p_id_drop_point,IFNULL(v_nilai,0),'proses');
    SET v_id_trans = LAST_INSERT_ID();
    IF IFNULL(v_nilai,0) > 0 THEN
      INSERT INTO pembayaran(id_transaksi,nominal,metode,status_bayar) VALUES(v_id_trans,v_nilai,'transfer','belum_lunas');
    END IF;
    COMMIT;
  ELSE
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Keputusan tidak valid';
  END IF;
END$$
DELIMITER ;

