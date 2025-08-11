-- Buat database
CREATE DATABASE IF NOT EXISTS `file_manager_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `file_manager_db`;

-- Tabel users
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','direktur','kepala_divisi','karyawan') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel files
CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `filepath` varchar(255) NOT NULL,
  `filesize` bigint(20) NOT NULL,
  `filetype` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `files_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel file_actions
CREATE TABLE `file_actions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `file_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `action_type` enum('upload','edit','delete') NOT NULL,
  `action_details` text DEFAULT NULL,
  `action_time` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `file_id` (`file_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `file_actions_ibfk_1` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON DELETE SET NULL,
  CONSTRAINT `file_actions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel file_shares (untuk fitur sharing file)
CREATE TABLE `file_shares` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `file_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shared_by` int(11) NOT NULL,
  `shared_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `file_id` (`file_id`),
  KEY `user_id` (`user_id`),
  KEY `shared_by` (`shared_by`),
  CONSTRAINT `file_shares_ibfk_1` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON DELETE CASCADE,
  CONSTRAINT `file_shares_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `file_shares_ibfk_3` FOREIGN KEY (`shared_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data admin (username: admin, password: 12345)
INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `phone`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@company.com', '081234567890', 'admin');

-- Insert contoh data direktur
INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `phone`, `role`) VALUES
('direktur1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'direktur@company.com', '081234567891', 'direktur');

-- Insert contoh data kepala divisi
INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `phone`, `role`) VALUES
('kadiv1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', 'kadiv@company.com', '081234567892', 'kepala_divisi'),
('kadiv2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Robert Johnson', 'kadiv2@company.com', '081234567893', 'kepala_divisi');

-- Insert contoh data karyawan
INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `phone`, `role`) VALUES
('karyawan1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sarah Williams', 'karyawan1@company.com', '081234567894', 'karyawan'),
('karyawan2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Michael Brown', 'karyawan2@company.com', '081234567895', 'karyawan'),
('karyawan3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Emily Davis', 'karyawan3@company.com', '081234567896', 'karyawan');

-- Insert contoh data file
INSERT INTO `files` (`user_id`, `filename`, `filepath`, `filesize`, `filetype`, `description`, `created_at`) VALUES
(1, 'Laporan Keuangan Q1.pdf', '1620000000_Laporan Keuangan Q1.pdf', 1024000, 'pdf', 'Laporan keuangan triwulan pertama tahun 2023', '2023-05-01 08:00:00'),
(2, 'Proyek Baru.docx', '1620000001_Proyek Baru.docx', 512000, 'docx', 'Dokumen proposal proyek baru', '2023-05-02 09:30:00'),
(3, 'Presentasi Klien.pptx', '1620000002_Presentasi Klien.pptx', 2048000, 'pptx', 'Presentasi untuk meeting dengan klien utama', '2023-05-03 10:15:00'),
(4, 'Data Karyawan.xlsx', '1620000003_Data Karyawan.xlsx', 768000, 'xlsx', 'Database karyawan terbaru', '2023-05-04 11:45:00'),
(5, 'Gambar Produk.jpg', '1620000004_Gambar Produk.jpg', 1536000, 'jpg', 'Foto produk baru untuk katalog', '2023-05-05 13:20:00');

-- Insert contoh data file_actions
INSERT INTO `file_actions` (`file_id`, `user_id`, `action_type`, `action_details`, `action_time`) VALUES
(1, 1, 'upload', 'File Laporan Keuangan Q1.pdf diupload', '2023-05-01 08:00:00'),
(2, 2, 'upload', 'File Proyek Baru.docx diupload', '2023-05-02 09:30:00'),
(2, 2, 'edit', 'Revisi proposal proyek', '2023-05-02 10:45:00'),
(3, 3, 'upload', 'File Presentasi Klien.pptx diupload', '2023-05-03 10:15:00'),
(4, 4, 'upload', 'File Data Karyawan.xlsx diupload', '2023-05-04 11:45:00'),
(5, 5, 'upload', 'File Gambar Produk.jpg diupload', '2023-05-05 13:20:00'),
(1, 1, 'edit', 'Perbaikan data keuangan', '2023-05-06 14:30:00');

-- Insert contoh data file_shares
INSERT INTO `file_shares` (`file_id`, `user_id`, `shared_by`) VALUES
(1, 2, 1),
(1, 3, 1),
(2, 1, 2),
(2, 4, 2),
(3, 2, 3),
(3, 5, 3),
(4, 3, 4),
(5, 4, 5);