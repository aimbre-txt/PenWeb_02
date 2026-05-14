<?php

// Database configuration
$host = '127.0.0.1';
$port = '3306';
$username = 'root';
$password = '';
$database = 'dblaravel';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host;port=$port", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database`");
    echo "Database '$database' created or already exists.\n";
    
    // Select the database
    $pdo->exec("USE `$database`");
    
    // Drop existing table to recreate with new structure
    $pdo->exec("DROP TABLE IF EXISTS `staff`");
    echo "Dropped existing staff table.\n";
    
    // Create staff table with new structure
    $createTableSQL = "
    CREATE TABLE `staff` (
        `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        `nip` char(3) NOT NULL,
        `name` varchar(50) NOT NULL,
        `gender` enum('L','P') NOT NULL,
        `alamat` text NOT NULL,
        `email` varchar(255) NOT NULL,
        `foto` varchar(50) NOT NULL,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `staff_nip_unique` (`nip`),
        UNIQUE KEY `staff_email_unique` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($createTableSQL);
    echo "Staff table created successfully.\n";
    
    // Insert sample data with new column names
    $insertSQL = "
    INSERT INTO `staff` (`nip`, `name`, `gender`, `alamat`, `email`, `foto`, `created_at`, `updated_at`) VALUES
    ('001', 'Ahmad Rizki', 'L', 'Jl. Merdeka No. 123', 'ahmad@example.com', 'ahmad.jpg', NOW(), NOW()),
    ('002', 'Siti Nurhaliza', 'P', 'Jl. Sudirman No. 456', 'siti@example.com', 'siti.jpg', NOW(), NOW()),
    ('003', 'Budi Santoso', 'L', 'Jl. Gatot Subroto No. 789', 'budi@example.com', 'budi.jpg', NOW(), NOW())
    ";
    
    $pdo->exec($insertSQL);
    echo "Sample data inserted successfully.\n";
    
    echo "Migration completed successfully!\n";
    
} catch(PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
?>
