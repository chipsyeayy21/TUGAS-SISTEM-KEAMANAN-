<?php
/**
 * HALAMAN REGISTRASI (register.php)
 * 
 * Halaman ini digunakan untuk mendaftarkan pengguna baru dengan menerapkan
 * sistem keamanan hashing SHA-256 didukung oleh Salt acak unik per pengguna.
 */

// Memulai session PHP
session_start();

// Jika pengguna sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Menyertakan koneksi database
require_once 'db.php';

// Inisialisasi variabel pesan
$error = '';
$success = '';

// Memproses input form jika method-nya POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil dan membersihkan input username (menghapus spasi di awal/akhir)
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi input kosong
    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        try {
            // Cek apakah username sudah ada di database untuk mencegah duplikasi
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            
            if ($stmt->fetch()) {
                $error = 'Username sudah digunakan, silakan pilih username lain.';
            } else {
                // =========================================================================
                // 1. GENERATE SALT SECARA ACAK (RANDOM) UNTUK SETIAP USER
                // =========================================================================
                // - Apa itu Salt? Salt adalah data acak yang ditambahkan ke password sebelum di-hash.
                // - Mengapa harus acak? Jika dua user menggunakan password yang sama, hash mereka akan sama
                //   tanpa adanya Salt. Salt unik mencegah penyerang mencocokkan hash dengan Rainbow Tables.
                // - random_bytes(16) menghasilkan 16 bytes acak yang aman secara kriptografis.
                // - bin2hex() mengonversi bytes acak tersebut menjadi string heksadesimal sepanjang 32 karakter.
                $salt = bin2hex(random_bytes(16));

                // =========================================================================
                // 2. MENGGABUNGKAN PASSWORD DENGAN SALT
                // =========================================================================
                // - Sesuai spesifikasi, password input digabungkan langsung dengan Salt.
                // - Penyatuan string ini memastikan input untuk fungsi hash bersifat unik dan panjang.
                $salted_password = $password . $salt;

                // =========================================================================
                // 3. HASHING MENGGUNAKAN SHA-256
                // =========================================================================
                // - SHA-256 (Secure Hash Algorithm 256-bit) adalah fungsi hash kriptografi satu arah.
                // - Fungsi satu arah berarti nilai hash tidak dapat dikembalikan/didekripsi ke password asli.
                // - hash('sha256', ...) menghasilkan string heksadesimal sepanjang 64 karakter.
                $password_hash = hash('sha256', $salted_password);

                // =========================================================================
                // 4. SIMPAN KE DATABASE
                // =========================================================================
                // - Menyimpan username, salt (yang nanti akan digunakan saat verifikasi login), 
                //   dan password_hash yang aman ke dalam database.
                // - id digenerate otomatis secara AUTO_INCREMENT oleh database MySQL.
                $stmt = $pdo->prepare("INSERT INTO users (username, salt, password_hash) VALUES (?, ?, ?)");
                $stmt->execute([$username, $salt, $password_hash]);

                $success = 'Registrasi berhasil! Silakan masuk di halaman <a href="login.php">Login</a>.';
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan database: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun - Secure Login</title>
    <!-- Menghubungkan file styling CSS eksternal -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <!-- Header Card -->
        <div class="card-header">
            <h2>Daftar Akun Baru</h2>
            <p>Buat akun aman dengan fitur SHA-256 + Salt</p>
        </div>

        <!-- Menampilkan Alert Sukses jika registrasi berhasil -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success" id="register-success-alert">
                <!-- Icon Check -->
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>

        <!-- Menampilkan Alert Error jika terjadi kesalahan -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-error" id="register-error-alert">
                <!-- Icon Warning -->
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <!-- Form Registrasi -->
        <form action="register.php" method="POST">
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
            <button type="submit" class="btn-submit" id="btn-register-submit">
                <!-- Icon Register SVG -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                Daftar Sekarang
            </button>
        </form>

        <!-- Informasi Edukatif Keamanan -->
        <div class="security-info">
            <h4>
                <!-- Icon Shield SVG -->
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Bagaimana SHA-256 & Salt Melindungi Anda?
            </h4>
            <p>
                Sistem menghasilkan <strong>Salt acak</strong> (32 karakter heksadesimal) khusus untuk akun Anda. 
                Password Anda digabungkan dengan Salt ini lalu di-hash menggunakan algoritma <strong>SHA-256</strong>. 
                Hasilnya adalah <strong>password_hash</strong> sepanjang 64 karakter heksadesimal yang disimpan di database. 
                Sistem tidak pernah menyimpan password asli Anda, menjamin keamanan tingkat tinggi dari kebocoran data.
            </p>
        </div>

        <!-- Footer Card (Navigasi ke Halaman Login) -->
        <div class="card-footer">
            Sudah punya akun? <a href="login.php" id="link-login">Masuk di sini</a>
        </div>
    </div>
</div>

</body>
</html>
