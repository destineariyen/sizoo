-- Create Database if not exists
CREATE DATABASE IF NOT EXISTS `sizoo_db`;
USE `sizoo_db`;

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `animals`
CREATE TABLE IF NOT EXISTS `animals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `spesies` VARCHAR(100) NOT NULL,
  `umur` INT NOT NULL,
  `deskripsi` TEXT,
  `foto` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default admin and petugas users
-- admin / admin123
-- petugas / petugas123
INSERT INTO `users` (`username`, `password`, `role`)
VALUES 
('admin', '$2y$12$i.FVXwzDMMQ4nEssEnz40e6AGYH.3cv./fD8WpU2hOmVercvrIMeK', 'admin'),
('petugas', '$2y$12$TUpjqgi6LaKQcnBvpbeLzeHfDWe4YMDdEGfQxZvqmTCYE4YHFnN/.', 'user')
ON DUPLICATE KEY UPDATE `username`=`username`;
