<?php
$host = 'localhost';
$db   = 'db_sekolah';
$user = 'root'; // Sesuaikan dengan user database Anda
$pass = '';     // Sesuaikan dengan password database Anda
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}

// Mulai session untuk login admin
session_start();

// Script Otomatis membuat akun admin default jika belum ada (Untuk kemudahan pemula)
$checkAdmin = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if($checkAdmin == 0) {
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->query("INSERT INTO users (username, password) VALUES ('admin', '$hashedPassword')");
}
?>