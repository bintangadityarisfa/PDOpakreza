-- Database: belajar-laravel
-- Tabel: students

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS `belajar-laravel`;
USE `belajar-laravel`;

-- Buat tabel students
CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data contoh
INSERT INTO `students` (`name`, `email`, `telp`) VALUES
('Ghita', 'gitarizki@email.com', '081234567890'),

('Rizki', 'rizkiharahap@email.com', '085678901234');
