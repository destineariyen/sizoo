<?php
$host = 'localhost';
$dbname = 'sizoo_db';
$username = 'root';
$password = '';

try {
    // Connect to server first without specifying DB
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // Create users table
    $createUsersTable = "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `role` VARCHAR(20) DEFAULT 'admin',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $pdo->exec($createUsersTable);

    // Create animals table
    $createAnimalsTable = "CREATE TABLE IF NOT EXISTS `animals` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nama` VARCHAR(100) NOT NULL,
        `spesies` VARCHAR(100) NOT NULL,
        `kandang` VARCHAR(10) NOT NULL DEFAULT '',
        `umur` INT NOT NULL,
        `deskripsi` TEXT,
        `foto` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $pdo->exec($createAnimalsTable);

    // Migration: if the `animals` table already existed before the kandang
    // (cage code) feature was added, make sure the column is added now.
    $colCheck = $pdo->query("SHOW COLUMNS FROM `animals` LIKE 'kandang'");
    if ($colCheck->rowCount() === 0) {
        $pdo->exec("ALTER TABLE `animals` ADD COLUMN `kandang` VARCHAR(10) NOT NULL DEFAULT '' AFTER `spesies`");
    }

    // Seed default admin user if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmtSeed = $pdo->prepare("INSERT INTO `users` (`username`, `password`, `role`) VALUES ('admin', :password, 'admin')");
        $stmtSeed->execute(['password' => $adminPassword]);
    }

    // Seed default petugas user if not exists
    $stmtPetugas = $pdo->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = 'petugas'");
    $stmtPetugas->execute();
    if ($stmtPetugas->fetchColumn() == 0) {
        $petugasPassword = password_hash('petugas123', PASSWORD_DEFAULT);
        $stmtSeedPetugas = $pdo->prepare("INSERT INTO `users` (`username`, `password`, `role`) VALUES ('petugas', :password, 'user')");
        $stmtSeedPetugas->execute(['password' => $petugasPassword]);
    }

    // Seed default animals if the table is empty
    $stmtAnimCount = $pdo->query("SELECT COUNT(*) FROM `animals`");
    if ($stmtAnimCount->fetchColumn() == 0) {
        $seedAnimals = [
            [
                'nama' => 'Boni',
                'spesies' => 'Gajah Sumatera',
                'kandang' => 'G1',
                'umur' => 12,
                'deskripsi' => 'Boni adalah seekor gajah Sumatera jantan yang sangat ramah dan cerdas. Ia menyukai buah semangka dan pisang segar.',
                'foto' => 'gajah.png'
            ],
            [
                'nama' => 'Rocky',
                'spesies' => 'Singa Afrika',
                'kandang' => 'S1',
                'umur' => 8,
                'deskripsi' => 'Rocky adalah singa jantan perkasa yang bertindak sebagai pemimpin kawanan. Memiliki sifat protektif dan berwibawa.',
                'foto' => 'singa.png'
            ],
            [
                'nama' => 'Kiki',
                'spesies' => 'Jerapah',
                'kandang' => 'J1',
                'umur' => 5,
                'deskripsi' => 'Kiki adalah jerapah betina yang lincah dan berleher jenjang yang sangat disukai pengunjung anak-anak karena suka memakan daun dari tangan.',
                'foto' => 'jerapah.png'
            ]
        ];

        $stmtSeedAnim = $pdo->prepare("INSERT INTO `animals` (`nama`, `spesies`, `kandang`, `umur`, `deskripsi`, `foto`) VALUES (:nama, :spesies, :kandang, :umur, :deskripsi, :foto)");
        foreach ($seedAnimals as $sa) {
            $stmtSeedAnim->execute($sa);
        }
    }
} catch (PDOException $e) {
    die("Database setup / connection failed: " . $e->getMessage());
}
?>