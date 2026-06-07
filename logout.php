<?php
/**
 * SKRIP LOGOUT (logout.php)
 * 
 * Skrip ini digunakan untuk membersihkan seluruh data sesi aktif (session)
 * pengguna dari memori server dan menghancurkan cookie sesi di sisi client (browser),
 * kemudian mengalihkan pengguna kembali ke halaman login.
 */

// 1. Memulai session agar server mengetahui sesi mana yang akan dihapus
session_start();

// 2. Menghapus semua nilai variabel dalam array $_SESSION
$_SESSION = array();

// 3. Menghancurkan cookie session di browser jika diaktifkan (best practice keamanan)
//    Ini memastikan pengidentifikasi sesi lama (Session ID) benar-benar dihapus dari komputer klien.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000, // Mengatur kedaluwarsa waktu ke masa lalu agar otomatis dihapus
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// 4. Menghancurkan file data session di sisi server secara permanen
session_destroy();

// 5. Mengalihkan pengguna kembali ke halaman utama login
header("Location: login.php");
exit();
?>
