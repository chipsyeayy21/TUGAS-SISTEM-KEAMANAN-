<?php
/**
 * HALAMAN DASHBOARD (dashboard.php)
 * 
 * Halaman utama yang hanya dapat diakses oleh pengguna yang telah login secara sah.
 * Melakukan pemeriksaan session untuk mencegah akses ilegal.
 */

// Memulai session PHP untuk membaca data session yang aktif
session_start();

// Proteksi Halaman: Jika session username tidak ada, berarti pengguna belum login.
// Alihkan langsung ke halaman login untuk mencegah bypassing.
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Mendapatkan username dari session yang aktif
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Secure Login</title>
    <!-- Menghubungkan file styling CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!-- Card khusus dashboard dengan layout terpusat -->
    <div class="card dashboard-card">
        
        <!-- Bagian Lencana Sukses dengan Animasi Centang -->
        <div class="success-badge">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>

        <!-- Judul Informasi Sukses -->
        <h2 class="dashboard-title">Login Berhasil!</h2>
        <p class="dashboard-subtitle">Selamat datang kembali di sistem keamanan kami.</p>

        <!-- Informasi Pengguna Aktif -->
        <div style="margin-bottom: 35px;">
            <span style="font-size: 14px; color: #64748b; display: block; margin-bottom: 5px;">Masuk sebagai:</span>
            <span class="dashboard-user" id="dashboard-username"><?php echo htmlspecialchars($username); ?></span>
        </div>

        <!-- Tombol Logout -->
        <div>
            <a href="logout.php" class="btn-logout" id="btn-logout">
                <!-- Icon Logout SVG -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Keluar Aplikasi
            </a>
        </div>

        <!-- Informasi Edukatif Keamanan -->
        <div class="security-info" style="margin-top: 35px;">
            <h4>
                <!-- Icon Shield SVG -->
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Detail Keamanan Sesi (Session)
            </h4>
            <p>
                Sesi login Anda saat ini dilindungi oleh PHP Session Cookie ID yang unik dan diverifikasi oleh server. 
                Data sensitif Anda disimpan dengan enkripsi searah <strong>SHA-256</strong> dan <strong>Salt 128-bit acak</strong> di sisi database, 
                sehingga sekalipun database disusupi, kata sandi asli Anda tetap tidak dapat direkonstruksi.
            </p>
        </div>

        <!-- Footer Hak Cipta -->
        <div class="footer-text">
            &copy; 2026 Kelompok 10 - Tugas Sistem Keamanan
        </div>

    </div>
</div>

</body>
</html>
