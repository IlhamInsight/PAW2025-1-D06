CREATE DATABASE IF NOT EXISTS `ppdb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ppdb`;

CREATE TABLE `Admin` (
  `id_Admin` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_Admin`),
  UNIQUE KEY `username_UNIQUE` (`username`)
) ENGINE=InnoDB;

CREATE TABLE `User` (
  `id_user` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username_UNIQUE` (`username`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB;


CREATE TABLE `Jurusan` (
  `id_jurusan` INT NOT NULL AUTO_INCREMENT,
  `nama_jurusan` VARCHAR(100) NOT NULL,
  `kuota_jurusan` INT NOT NULL,
  `deskripsi_jurusan` TEXT,
  PRIMARY KEY (`id_jurusan`)
) ENGINE=InnoDB;


CREATE TABLE `Profil_siswa` (
  `id_profil_siswa` INT NOT NULL AUTO_INCREMENT,
  `FK_id_user` INT NOT NULL,
  `nama_lengkap` VARCHAR(255) NOT NULL,
  `tempat_lahir` VARCHAR(100) DEFAULT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `jenis_kelamin` ENUM('laki-laki','perempuan') DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `sekolah_asal` VARCHAR(150) DEFAULT NULL,
  `berkebutuhan_khusus` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`id_profil_siswa`),
  UNIQUE KEY `FK_id_user_UNIQUE` (`FK_id_user`),
  CONSTRAINT `fk_profil_to_user`
    FOREIGN KEY (`FK_id_user`)
    REFERENCES `User` (`id_user`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;


CREATE TABLE `Wali_Siswa` (
  `id_wali` INT NOT NULL AUTO_INCREMENT,
  `FK_id_profil_siswa` INT NOT NULL,
  `nama_wali` VARCHAR(255) NOT NULL,
  `status_wali` VARCHAR(100) DEFAULT NULL,
  `no_telephone` VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (`id_wali`),
  UNIQUE KEY `FK_id_profil_siswa_UNIQUE` (`FK_id_profil_siswa`),
  CONSTRAINT `fk_wali_to_profil`
    FOREIGN KEY (`FK_id_profil_siswa`)
    REFERENCES `Profil_siswa` (`id_profil_siswa`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;


CREATE TABLE `siswa_kebutuhan_khusus` (
  `id_siswa_khusus` INT NOT NULL AUTO_INCREMENT,
  `FK_id_profil_siswa` INT NOT NULL,
  `nama_kebutuhan` VARCHAR(100) NOT NULL,
  `deskripsi_kebutuhan` TEXT,
  PRIMARY KEY (`id_siswa_khusus`),
  KEY `idx_kebutuhan_to_profil` (`FK_id_profil_siswa`),
  CONSTRAINT `fk_kebutuhan_to_profil`
    FOREIGN KEY (`FK_id_profil_siswa`)
    REFERENCES `Profil_siswa` (`id_profil_siswa`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;


CREATE TABLE `Pendaftaran` (
  `id_pendaftaran` INT NOT NULL AUTO_INCREMENT,
  `FK_id_profil_siswa` INT NOT NULL,
  `FK_id_jurusan_satu` INT NOT NULL,
  `FK_id_jurusan_dua` INT NOT NULL,
  `FK_id_admin` INT DEFAULT NULL,  -- <-- KOLOM RELASI KE ADMIN (bisa NULL)
  `tanggal_daftar` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('pending','diverifikasi','ditolak','diterima') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id_pendaftaran`),
  

  KEY `idx_pendaftaran_to_profil` (`FK_id_profil_siswa`),
  KEY `idx_pendaftaran_to_jurusan1` (`FK_id_jurusan_satu`),
  KEY `idx_pendaftaran_to_jurusan2` (`FK_id_jurusan_dua`),
  KEY `idx_pendaftaran_to_admin` (`FK_id_admin`),
  

  CONSTRAINT `fk_pendaftaran_to_profil`
    FOREIGN KEY (`FK_id_profil_siswa`)
    REFERENCES `Profil_siswa` (`id_profil_siswa`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pendaftaran_to_jurusan1`
    FOREIGN KEY (`FK_id_jurusan_satu`)
    REFERENCES `Jurusan` (`id_jurusan`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pendaftaran_to_jurusan2`
    FOREIGN KEY (`FK_id_jurusan_dua`)
    REFERENCES `Jurusan` (`id_jurusan`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pendaftaran_to_admin`  
    FOREIGN KEY (`FK_id_admin`)
    REFERENCES `Admin` (`id_Admin`)
    ON DELETE SET NULL ON UPDATE CASCADE 
) ENGINE=InnoDB;


CREATE TABLE `berkas_pendaftaran` (
  `id_berkas` INT NOT NULL AUTO_INCREMENT,
  `FK_id_pendaftaran` INT NOT NULL,
  `nama_dokumen` VARCHAR(100) NOT NULL,
  `lokasi_file` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_berkas`),
  KEY `idx_berkas_to_pendaftaran` (`FK_id_pendaftaran`),
  CONSTRAINT `fk_berkas_to_pendaftaran`
    FOREIGN KEY (`FK_id_pendaftaran`)
    REFERENCES `Pendaftaran` (`id_pendaftaran`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;