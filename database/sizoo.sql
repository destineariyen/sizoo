-- Create Database if not exists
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
  `kandang` VARCHAR(10) NOT NULL DEFAULT '',
  `umur` INT NOT NULL,
  `deskripsi` TEXT,
  `foto` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Migration helper: run this line only if you already have an older `animals`
-- table (created before the `kandang` / cage-code feature was added).
-- Requires MySQL 8.0.29+ for the IF NOT EXISTS clause.
-- ALTER TABLE `animals` ADD COLUMN IF NOT EXISTS `kandang` VARCHAR(10) NOT NULL DEFAULT '' AFTER `spesies`;

-- admin / admin123
-- petugas / petugas123
INSERT INTO `users` (`username`, `password`, `role`)
VALUES 
('admin', '$2y$12$i.FVXwzDMMQ4nEssEnz40e6AGYH.3cv./fD8WpU2hOmVercvrIMeK', 'admin'),
('petugas', '$2y$12$TUpjqgi6LaKQcnBvpbeLzeHfDWe4YMDdEGfQxZvqmTCYE4YHFnN/.', 'user')
ON DUPLICATE KEY UPDATE `username`=`username`;
