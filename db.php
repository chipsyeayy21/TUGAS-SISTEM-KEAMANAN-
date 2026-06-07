<?php
/**
 * Berkas Koneksi Database (db.php)
 * 
 * Menggunakan PDO (PHP Data Objects) untuk koneksi yang aman ke database MySQL.
 * Menggunakan kredensial default XAMPP (host: localhost, user: root, password: "").
 */

$host = 'localhost';
$db   = 'db_login_sha256';
$user = 'root';
$pass = ''; // Default password kosong pada XAMPP
$charset = 'utf8mb4';

// Data Source Name (DSN) menentukan driver, host, nama database, dan charset
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Pengaturan opsi PDO untuk penanganan error dan fetching data yang aman
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Melemparkan exception jika terjadi error SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil fetch berupa array asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Menonaktifkan emulasi prepared statement untuk keamanan ekstra (mencegah SQL injection)
];

try {
    // Membuat instansi PDO untuk koneksi ke database
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Jika koneksi gagal, hentikan eksekusi dan tampilkan pesan kesalahan
    die("Koneksi ke database gagal: " . $e->getMessage());
}
?>
