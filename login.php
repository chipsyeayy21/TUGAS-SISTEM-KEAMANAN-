<?php
/**
 * HALAMAN LOGIN (login.php)
 * 
 * Halaman ini digunakan oleh pengguna untuk masuk ke sistem. Proses login memverifikasi
 * password menggunakan Salt yang diambil dari database untuk dicocokkan dengan hash SHA-256.
 */

// Memulai session PHP untuk melacak status login
session_start();

// Jika pengguna sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Menyertakan koneksi database
require_once 'db.php';

// Inisialisasi variabel pesan kesalahan
$error = '';

// Memproses input form jika method-nya POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil dan membersihkan input username
    $username = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    // Validasi input kosong
    if (empty($username) || empty($password_input)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        try {
            // =========================================================================
            // 1. AMBIL SALT DAN HASH DARI DATABASE BERDASARKAN USERNAME
            // =========================================================================
            // - Untuk memverifikasi password, kita memerlukan Salt yang unik untuk user ini.
            // - Mengambil data user berdasarkan username yang dimasukkan.
            $stmt = $pdo->prepare("SELECT salt, password_hash FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user) {
                // Mengambil nilai salt dan password_hash yang tersimpan di database
                $salt = $user['salt'];
                $db_password_hash = $user['password_hash'];

                // =========================================================================
                // 2. GABUNGKAN PASSWORD INPUT + SALT
                // =========================================================================
                // - Password yang dimasukkan oleh pengguna saat login digabungkan dengan Salt
                //   yang didapatkan dari database tadi.
                // - Urutan penggabungan harus sama persis seperti saat registrasi ($password . $salt).
                $input_salted = $password_input . $salt;

                // =========================================================================
                // 3. HASH MENGGUNAKAN SHA-256
                // =========================================================================
                // - Hasil penggabungan di-hash kembali menggunakan SHA-256.
                // - Proses hashing ini harus menghasilkan string 64-karakter heksadesimal yang sama
                //   jika password yang diinput benar.
                $input_hash = hash('sha256', $input_salted);

                // =========================================================================
                // 4. BANDINGKAN HASH DENGAN DATABASE
                // =========================================================================
                // - Bandingkan hasil hash input ($input_hash) dengan hash asli di database ($db_password_hash).
                // - hash_equals() digunakan untuk perbandingan string yang aman dari serangan timing attack.
                if (hash_equals($db_password_hash, $input_hash)) {
                    // Jika cocok, buat session login
                    $_SESSION['username'] = $username;
                    
                    // Redirect (alihkan) ke halaman dashboard
                    header("Location: dashboard.php");
                    exit();
                } else {
                    // Jika hash tidak cocok
                    $error = 'Username atau password salah!';
                }
            } else {
                // Jika username tidak ditemukan di database
                // Untuk keamanan, gunakan pesan yang sama ("Username atau password salah") 
                // agar penyerang tidak mengetahui apakah username tersebut terdaftar atau tidak.
                $error = 'Username atau password salah!';
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Secure Login</title>
    <!-- Menghubungkan file styling CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <!-- Header Card -->
        <div class="card-header">
            <h2>Selamat Datang</h2>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <!-- Menampilkan Alert Error jika login gagal -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-error" id="login-error-alert">
                <!-- Icon Warning SVG -->
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="login.php" method="POST">
            <!-- Input Username -->
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <div class="input-container">
                    <input type="text" name="username" id="username" class="form-input" placeholder="Masukkan username..." required autocomplete="off">
                    <span class="input-icon">
                        <!-- Icon User SVG -->
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </span>
                </div>
            </div>

            <!-- Input Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-container">
                    <input type="password" name="password" id="password" class="form-input" placeholder="Masukkan password..." required>
                    <span class="input-icon">
                        <!-- Icon Lock SVG -->
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                </div>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn-submit" id="btn-login-submit">
                <!-- Icon Login SVG -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                Masuk
            </button>
        </form>

        <!-- Informasi Edukatif Keamanan -->
        <div class="security-info">
            <h4>
                <!-- Icon Shield SVG -->
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Proses Verifikasi Kriptografi
            </h4>
            <p>
                Ketika Anda memasukkan password, sistem mengambil <strong>Salt</strong> Anda dari database. 
                Sistem menggabungkan input tersebut dengan Salt, lalu melakukan hashing menggunakan <strong>SHA-256</strong>. 
                Hasil hash yang dihitung secara real-time ini kemudian dibandingkan dengan <strong>password_hash</strong> 
                yang tersimpan sebelumnya. Karena perbandingan dilakukan pada bentuk hash, password Anda tetap aman.
            </p>
        </div>

        <!-- Footer Card (Navigasi ke Halaman Registrasi) -->
        <div class="card-footer">
            Belum punya akun? <a href="register.php" id="link-register">Daftar di sini</a>
        </div>
    </div>
</div>

</body>
</html>
