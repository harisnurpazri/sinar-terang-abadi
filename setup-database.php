<?php

/**
 * Script Setup Database - Sinarterang Abadi
 * 
 * Cara penggunaan:
 * php setup-database.php
 */

echo "========================================\n";
echo "Setup Database - Sinarterang Abadi\n";
echo "========================================\n\n";

// Input informasi database
echo "Masukkan informasi MySQL:\n";
$dbUser = readline("Username MySQL (default: root): ");
$dbUser = $dbUser ?: 'root';

$dbPass = readline("Password MySQL (kosongkan jika tidak ada): ");

$dbName = readline("Nama Database (default: sinarterangabadi): ");
$dbName = $dbName ?: 'sinarterangabadi';

$dbHost = readline("Host MySQL (default: 127.0.0.1): ");
$dbHost = $dbHost ?: '127.0.0.1';

$dbPort = readline("Port MySQL (default: 3306): ");
$dbPort = $dbPort ?: '3306';

echo "\nMencoba membuat database $dbName...\n";

try {
    // Koneksi tanpa database (untuk membuat database)
    $dsn = "mysql:host=$dbHost;port=$dbPort;charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buat database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "\n[SUCCESS] Database $dbName berhasil dibuat!\n\n";
    
    // Update .env file
    echo "Mencoba update file .env...\n";
    $envFile = '.env';
    
    if (file_exists($envFile)) {
        $envContent = file_get_contents($envFile);
        
        // Update database configuration
        $envContent = preg_replace('/DB_CONNECTION=.*/', 'DB_CONNECTION=mysql', $envContent);
        $envContent = preg_replace('/DB_HOST=.*/', "DB_HOST=$dbHost", $envContent);
        $envContent = preg_replace('/DB_PORT=.*/', "DB_PORT=$dbPort", $envContent);
        $envContent = preg_replace('/DB_DATABASE=.*/', "DB_DATABASE=$dbName", $envContent);
        $envContent = preg_replace('/DB_USERNAME=.*/', "DB_USERNAME=$dbUser", $envContent);
        $envContent = preg_replace('/DB_PASSWORD=.*/', "DB_PASSWORD=$dbPass", $envContent);
        
        file_put_contents($envFile, $envContent);
        echo "[SUCCESS] File .env berhasil diupdate!\n\n";
    } else {
        echo "[WARNING] File .env tidak ditemukan. Silakan buat manual.\n\n";
    }
    
    echo "Langkah selanjutnya:\n";
    echo "1. Pastikan file .env sudah dikonfigurasi dengan benar\n";
    echo "2. Jalankan: php artisan migrate\n";
    echo "3. Jalankan: php artisan db:seed\n";
    echo "4. Jalankan: php artisan storage:link\n";
    
} catch (PDOException $e) {
    echo "\n[ERROR] Gagal membuat database: " . $e->getMessage() . "\n";
    echo "\nPastikan:\n";
    echo "- MySQL server sedang berjalan\n";
    echo "- Username dan password benar\n";
    echo "- User memiliki permission untuk membuat database\n";
    exit(1);
}

echo "\n";









