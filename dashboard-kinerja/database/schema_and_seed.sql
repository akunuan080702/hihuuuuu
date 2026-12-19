-- ============================================================================
-- Database Schema & Dummy Data: Dashboard Monitoring Anggaran dan Kinerja
-- Satker Referensi: POLITEKNIK KESEHATAN DENPASAR (532101)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `dashboard_kinerja`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `dashboard_kinerja`;

-- 1. Master Satuan Kerja & Users
DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `partisipasi_satker`;
DROP TABLE IF EXISTS `komposisi_akun`;
DROP TABLE IF EXISTS `volume_ro`;
DROP TABLE IF EXISTS `penyerapan_bulanan`;
DROP TABLE IF EXISTS `pagu_realisasi_tahunan`;
DROP TABLE IF EXISTS `ikpa_indikator`;
DROP TABLE IF EXISTS `nilai_ikpa`;
DROP TABLE IF EXISTS `smart_indikator`;
DROP TABLE IF EXISTS `nilai_smart`;
DROP TABLE IF EXISTS `satuan_kerja`;

CREATE TABLE `satuan_kerja` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `kode_satker` VARCHAR(20) NOT NULL UNIQUE,
  `nama_satker` VARCHAR(150) NOT NULL,
  `kementerian` VARCHAR(150) NOT NULL,
  `tahun_aktif` SMALLINT UNSIGNED NOT NULL DEFAULT 2021
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Nilai SMART (Header Skor)
CREATE TABLE `nilai_smart` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `skor_total` DECIMAL(6,2) NOT NULL,
  `predikat` VARCHAR(50) NOT NULL,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Indikator Nilai SMART
CREATE TABLE `smart_indikator` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `nama_indikator` VARCHAR(80) NOT NULL,
  `nilai` DECIMAL(6,2) NOT NULL,
  `warna` VARCHAR(20) NOT NULL DEFAULT '#7cb5ec',
  `urutan` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Nilai IKPA (Header Skor)
CREATE TABLE `nilai_ikpa` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `bulan` VARCHAR(20) NOT NULL,
  `skor_total` DECIMAL(6,2) NOT NULL,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Indikator Nilai IKPA
CREATE TABLE `ikpa_indikator` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `bulan` VARCHAR(20) NOT NULL,
  `nama_indikator` VARCHAR(100) NOT NULL,
  `nilai` DECIMAL(6,2) NOT NULL,
  `urutan` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Pagu dan Realisasi Anggaran Tahunan (2011 - 2021)
CREATE TABLE `pagu_realisasi_tahunan` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `pagu_miliar` DECIMAL(10,3) NOT NULL,
  `realisasi_miliar` DECIMAL(10,3) NOT NULL,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Penyerapan Anggaran Bulanan (dalam Triliun)
CREATE TABLE `penyerapan_bulanan` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `bulan_ke` TINYINT UNSIGNED NOT NULL,
  `nama_bulan` VARCHAR(20) NOT NULL,
  `rencana_awal_triliun` DECIMAL(8,5) NOT NULL,
  `realisasi_triliun` DECIMAL(8,5) NOT NULL,
  `rencana_revisi_triliun` DECIMAL(8,5) NOT NULL,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Persentase Volume RO
CREATE TABLE `volume_ro` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `persentase` DECIMAL(6,2) NOT NULL,
  `keterangan` VARCHAR(120) NOT NULL,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Komposisi Alokasi dan Realisasi Anggaran (Akun 2 Digit)
CREATE TABLE `komposisi_akun` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `kode_akun` VARCHAR(10) NOT NULL,
  `nama_akun` VARCHAR(100) NOT NULL,
  `alokasi` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `realisasi` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `warna` VARCHAR(20) NOT NULL DEFAULT '#7cb5ec',
  `urutan` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Partisipasi Satuan Kerja per Bulan
CREATE TABLE `partisipasi_satker` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `satker_id` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `jan` TINYINT(1) NOT NULL DEFAULT 0,
  `feb` TINYINT(1) NOT NULL DEFAULT 0,
  `mar` TINYINT(1) NOT NULL DEFAULT 0,
  `apr` TINYINT(1) NOT NULL DEFAULT 0,
  `mei` TINYINT(1) NOT NULL DEFAULT 0,
  `jun` TINYINT(1) NOT NULL DEFAULT 0,
  `jul` TINYINT(1) NOT NULL DEFAULT 0,
  `ags` TINYINT(1) NOT NULL DEFAULT 0,
  `sep` TINYINT(1) NOT NULL DEFAULT 0,
  `okt` TINYINT(1) NOT NULL DEFAULT 0,
  `nov` TINYINT(1) NOT NULL DEFAULT 0,
  `des` TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (`satker_id`) REFERENCES `satuan_kerja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA DUMMY (Sesuai Gambar Referensi)
-- ============================================================================

CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `role` ENUM('admin', 'viewer') NOT NULL DEFAULT 'viewer',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL,
  `username` VARCHAR(60) NOT NULL,
  `action` VARCHAR(50) NOT NULL,
  `section` VARCHAR(60) NOT NULL,
  `satker_kode` VARCHAR(20) NOT NULL DEFAULT '',
  `tahun` SMALLINT UNSIGNED NULL,
  `detail` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`username`, `password_hash`, `nama_lengkap`, `role`) VALUES
('admin', '$2y$10$KbRQYIGpsaf6X1J7FAteReEXvfeJzuroJUxvesz/b8WqUuTibQTmu', 'Administrator BAPPERIDA', 'admin'),
('pimpinan', '$2y$10$ah8o8x4SK3C.ajCXOwD5SuER.GP8ied9u2FGnqAvlX2OQr01TyVxq', 'Kepala BAPPERIDA', 'viewer');

INSERT INTO `satuan_kerja` (`id`, `kode_satker`, `nama_satker`, `kementerian`, `tahun_aktif`) VALUES
(1, '351701', 'BAPPERIDA KABUPATEN JOMBANG', 'PEMERINTAH KABUPATEN JOMBANG', 2021),
(2, '351702', 'BPKAD KABUPATEN JOMBANG', 'PEMERINTAH KABUPATEN JOMBANG', 2021);

INSERT INTO `nilai_smart` (`satker_id`, `tahun`, `skor_total`, `predikat`) VALUES
(1, 2021, 89.46, 'Baik'),
(2, 2021, 91.24, 'Sangat Baik');

INSERT INTO `smart_indikator` (`satker_id`, `tahun`, `nama_indikator`, `nilai`, `warna`, `urutan`) VALUES
(1, 2021, 'Penyerapan', 82.92, '#7cb5ec', 1),
(1, 2021, 'Konsistensi', 77.00, '#434348', 2),
(1, 2021, 'CRO', 95.57, '#90ed7d', 3),
(1, 2021, 'Efisiensi', 16.15, '#f7a35c', 4),
(1, 2021, 'Nilai Efisiensi', 90.82, '#8085e9', 5),
(2, 2021, 'Penyerapan', 88.40, '#7cb5ec', 1),
(2, 2021, 'Konsistensi', 84.10, '#434348', 2),
(2, 2021, 'CRO', 97.20, '#90ed7d', 3),
(2, 2021, 'Efisiensi', 22.50, '#f7a35c', 4),
(2, 2021, 'Nilai Efisiensi', 92.15, '#8085e9', 5);

INSERT INTO `nilai_ikpa` (`satker_id`, `tahun`, `bulan`, `skor_total`) VALUES
(1, 2021, 'Desember', 89.49),
(1, 2021, 'November', 86.12),
(2, 2021, 'Desember', 92.35);

INSERT INTO `ikpa_indikator` (`satker_id`, `tahun`, `bulan`, `nama_indikator`, `nilai`, `urutan`) VALUES
(1, 2021, 'Desember', 'Dispensasi SPM', 100.00, 1),
(1, 2021, 'Desember', 'UP', 89.00, 2),
(1, 2021, 'Desember', 'Data Kontrak', 80.00, 3),
(1, 2021, 'Desember', 'Kesalahan SPM', 85.00, 4),
(1, 2021, 'Desember', 'Retur', 99.23, 5),
(1, 2021, 'Desember', 'Hal 3 DIPA', 69.18, 6),
(1, 2021, 'Desember', 'Revisi DIPA', 100.00, 7),
(1, 2021, 'Desember', 'Kewajiban Tagihan', 100.00, 8),
(1, 2021, 'Desember', 'Rekon LPJ', 100.00, 9),
(1, 2021, 'Desember', 'Realisasi', 0.00, 10),
(1, 2021, 'Desember', 'Renkas', 0.00, 11),
(1, 2021, 'Desember', 'Pagu Minus', 99.92, 12),
(1, 2021, 'Desember', 'Konfirmasi Capaian Output', 90.64, 13),
(1, 2021, 'November', 'Dispensasi SPM', 100.00, 1),
(1, 2021, 'November', 'UP', 85.00, 2),
(1, 2021, 'November', 'Data Kontrak', 78.00, 3),
(1, 2021, 'November', 'Kesalahan SPM', 82.00, 4),
(1, 2021, 'November', 'Retur', 98.50, 5),
(1, 2021, 'November', 'Hal 3 DIPA', 67.40, 6),
(1, 2021, 'November', 'Revisi DIPA', 100.00, 7),
(1, 2021, 'November', 'Kewajiban Tagihan', 96.00, 8),
(1, 2021, 'November', 'Rekon LPJ', 100.00, 9),
(1, 2021, 'November', 'Realisasi', 0.00, 10),
(1, 2021, 'November', 'Renkas', 0.00, 11),
(1, 2021, 'November', 'Pagu Minus', 99.50, 12),
(1, 2021, 'November', 'Konfirmasi Capaian Output', 84.10, 13),
(2, 2021, 'Desember', 'Dispensasi SPM', 100.00, 1),
(2, 2021, 'Desember', 'UP', 94.00, 2),
(2, 2021, 'Desember', 'Data Kontrak', 88.00, 3),
(2, 2021, 'Desember', 'Kesalahan SPM', 92.00, 4),
(2, 2021, 'Desember', 'Retur', 99.80, 5),
(2, 2021, 'Desember', 'Hal 3 DIPA', 82.40, 6),
(2, 2021, 'Desember', 'Revisi DIPA', 100.00, 7),
(2, 2021, 'Desember', 'Kewajiban Tagihan', 100.00, 8),
(2, 2021, 'Desember', 'Rekon LPJ', 100.00, 9),
(2, 2021, 'Desember', 'Realisasi', 75.00, 10),
(2, 2021, 'Desember', 'Renkas', 80.00, 11),
(2, 2021, 'Desember', 'Pagu Minus', 100.00, 12),
(2, 2021, 'Desember', 'Konfirmasi Capaian Output', 94.20, 13);

INSERT INTO `pagu_realisasi_tahunan` (`satker_id`, `tahun`, `pagu_miliar`, `realisasi_miliar`) VALUES
(1, 2011, 27.800, 25.900),
(1, 2012, 33.200, 29.500),
(1, 2013, 39.100, 33.400),
(1, 2014, 38.200, 36.100),
(1, 2015, 49.000, 45.200),
(1, 2016, 92.600, 68.900),
(1, 2017, 79.100, 66.800),
(1, 2018, 94.200, 76.400),
(1, 2019, 104.600, 90.300),
(1, 2020, 76.500, 57.400),
(1, 2021, 75.599, 62.686),
(2, 2018, 110.200, 98.400),
(2, 2019, 118.500, 104.200),
(2, 2020, 96.400, 82.100),
(2, 2021, 108.500, 97.450);

INSERT INTO `penyerapan_bulanan` (`satker_id`, `tahun`, `bulan_ke`, `nama_bulan`, `rencana_awal_triliun`, `realisasi_triliun`, `rencana_revisi_triliun`) VALUES
(1, 2021, 1, 'Januari', 0.00380, 0.00210, 0.00350),
(1, 2021, 2, 'Februari', 0.00790, 0.00460, 0.00750),
(1, 2021, 3, 'Maret', 0.01280, 0.00820, 0.01190),
(1, 2021, 4, 'April', 0.01760, 0.01310, 0.01650),
(1, 2021, 5, 'Mei', 0.02250, 0.01820, 0.02110),
(1, 2021, 6, 'Juni', 0.02820, 0.02410, 0.02580),
(1, 2021, 7, 'Juli', 0.03550, 0.02810, 0.03190),
(1, 2021, 8, 'Agustus', 0.04450, 0.03180, 0.03690),
(1, 2021, 9, 'September', 0.05650, 0.03710, 0.04280),
(1, 2021, 10, 'Oktober', 0.06280, 0.04020, 0.04920),
(1, 2021, 11, 'November', 0.07250, 0.04680, 0.05850),
(1, 2021, 12, 'Desember', 0.08860, 0.06269, 0.07560),
(2, 2021, 1, 'Januari', 0.00520, 0.00410, 0.00500),
(2, 2021, 2, 'Februari', 0.01120, 0.00890, 0.01080),
(2, 2021, 3, 'Maret', 0.01850, 0.01520, 0.01790),
(2, 2021, 4, 'April', 0.02600, 0.02240, 0.02510),
(2, 2021, 5, 'Mei', 0.03450, 0.02980, 0.03320),
(2, 2021, 6, 'Juni', 0.04400, 0.03890, 0.04210),
(2, 2021, 7, 'Juli', 0.05400, 0.04720, 0.05180),
(2, 2021, 8, 'Agustus', 0.06500, 0.05610, 0.06200),
(2, 2021, 9, 'September', 0.07600, 0.06640, 0.07310),
(2, 2021, 10, 'Oktober', 0.08700, 0.07680, 0.08420),
(2, 2021, 11, 'November', 0.09700, 0.08690, 0.09450),
(2, 2021, 12, 'Desember', 0.10850, 0.09745, 0.10500);

INSERT INTO `volume_ro` (`satker_id`, `tahun`, `persentase`, `keterangan`) VALUES
(1, 2021, 98.39, 'Realisasi Volume RO / Target Volume RO'),
(2, 2021, 104.25, 'Realisasi Volume RO / Target Volume RO');

INSERT INTO `komposisi_akun` (`satker_id`, `tahun`, `kode_akun`, `nama_akun`, `alokasi`, `realisasi`, `warna`, `urutan`) VALUES
(1, 2021, '51', '51 Belanja Pegawai', 34373701000, 33430760245, '#7cb5ec', 1),
(1, 2021, '52', '52 Belanja Barang', 34107998000, 23285822672, '#434348', 2),
(1, 2021, '53', '53 Belanja Modal', 7117596000, 5969624246, '#90ed7d', 3),
(1, 2021, '57', '57 Belanja Bantuan Sosial', 0, 0, '#f7a35c', 4),
(2, 2021, '51', '51 Belanja Pegawai', 48500000000, 46900000000, '#7cb5ec', 1),
(2, 2021, '52', '52 Belanja Barang', 44200000000, 37850000000, '#434348', 2),
(2, 2021, '53', '53 Belanja Modal', 15800000000, 12700000000, '#90ed7d', 3),
(2, 2021, '57', '57 Belanja Bantuan Sosial', 0, 0, '#f7a35c', 4);

INSERT INTO `partisipasi_satker` (`satker_id`, `tahun`, `jan`, `feb`, `mar`, `apr`, `mei`, `jun`, `jul`, `ags`, `sep`, `okt`, `nov`, `des`) VALUES
(1, 2021, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(2, 2021, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0);
