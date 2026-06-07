# SISTEM LOGIN AMAN: IMPLEMENTASI SHA-256 & SALT (METODE WATERFALL)

Proyek ini adalah implementasi sistem registrasi, login, dan dashboard berbasis web menggunakan bahasa pemrograman PHP, basis data MySQL (melalui platform XAMPP), serta pengamanan kriptografi menggunakan kombinasi fungsi hash **SHA-256** dan teknik **Salting**.

---

## 1. PENJELASAN TEKNIS KEAMANAN

### A. Apa itu SHA-256?
**SHA-256 (Secure Hash Algorithm 256-bit)** adalah fungsi hash kriptografi satu arah (*one-way*) yang dikembangkan oleh *National Security Agency (NSA)*. 
- **Satu Arah (One-Way)**: Input yang di-hash tidak dapat didekripsi atau dikembalikan ke bentuk teks aslinya.
- **Ukuran Output Tetap**: Berapapun panjang kata sandi input, SHA-256 selalu menghasilkan nilai heksadesimal sepanjang **64 karakter** (256-bit).
- **Efek Avalanche (Avalanche Effect)**: Perubahan kecil pada input (misalnya mengganti huruf kecil menjadi huruf kapital) akan menghasilkan nilai hash yang sangat berbeda secara radikal.

### B. Apa itu Salt dan Mengapa Diperlukan?
**Salt** adalah data acak unik yang digenerate khusus untuk setiap pengguna saat melakukan registrasi, lalu digabungkan dengan kata sandi sebelum proses hashing dilakukan (`password` + `salt`).
- **Mencegah Rainbow Table Attacks**: Penyerang sering menggunakan tabel yang memuat daftar kecocokan kata sandi populer beserta nilai hash-nya (*Rainbow Tables*). Dengan menambahkan Salt acak, hash hasil penggabungan akan menjadi sangat unik sehingga pencocokan menggunakan tabel siap pakai menjadi tidak berguna.
- **Mencegah Duplikasi Hash**: Jika dua pengguna memiliki kata sandi yang sama (misal: `123456`), tanpa Salt keduanya akan memiliki hash yang sama di database. Salt acak menjamin hasil hash keduanya berbeda, mempersulit penyerang menganalisis kesamaan sandi pengguna.

---

## 2. PENERAPAN METODOLOGI WATERFALL

Pengembangan sistem login ini dirancang secara sistematis mengikuti tahapan **Metode Waterfall** sesuai dengan proposal penelitian:

```mermaid
graph TD
    A[1. Analisis Kebutuhan] --> B[2. Desain Sistem]
    B --> C[3. Implementasi]
    C --> D[4. Pengujian & Integrasi]
    D --> E[5. Operasi & Pemeliharaan]
```

1. **Fase 1: Analisis Kebutuhan (Requirements Analysis)**
   Mengidentifikasi fitur wajib yang dibutuhkan oleh sistem berdasarkan spesifikasi keamanan:
   - Pengguna harus bisa mendaftarkan akun (Registrasi) dan masuk ke akun (Login).
   - Server harus mampu membuat Salt secara acak serta melakukan penggabungan dan hashing SHA-256.
   - Database harus menyimpan data krusial: `id`, `username`, `salt`, dan `password_hash`.
   - Halaman Dashboard harus memiliki fitur session check dan tombol Logout.

2. **Fase 2: Desain Sistem (System Design)**
   Merancang struktur database relasional dan antarmuka pengguna:
   - Skema database dirancang dengan tipe data presisi (contoh: `salt` sepanjang 32 karakter hex dan `password_hash` sepanjang 64 karakter hex).
   - Antarmuka dirancang responsif menggunakan tema modern **Biru dan Putih** dengan konsep *Glassmorphism* untuk meningkatkan estetika visual.

3. **Fase 3: Implementasi (Implementation)**
   Tahap penulisan kode sumber secara terpisah untuk setiap komponen:
   - `db.php` untuk modul koneksi database menggunakan PDO (PHP Data Objects).
   - `register.php` untuk memproses registrasi, generate Salt acak, penggabungan, dan penyimpanan ke database.
   - `login.php` untuk verifikasi kredensial pengguna menggunakan Salt dari database.
   - `dashboard.php` dan `logout.php` sebagai sistem penanganan hak akses halaman.
   - `style.css` untuk sentuhan akhir tata letak dan visualisasi responsif.

4. **Fase 4: Pengujian (Testing & Integration)**
   Mengintegrasikan modul PHP dengan MySQL server di XAMPP dan menguji semua skenario:
   - Melakukan uji registrasi untuk memastikan Salt acak digenerate unik.
   - Melakukan uji masuk dengan kredensial benar dan salah.
   - Memastikan tidak ada pengguna ilegal yang bisa melewati halaman login dengan mengakses dashboard secara langsung.

5. **Fase 5: Operasi & Pemeliharaan (Operation & Maintenance)**
   Penyediaan panduan instalasi (dokumen README.md ini) untuk mempermudah konfigurasi, instalasi sistem pada *environment* lokal (XAMPP), serta penanganan jika terjadi kendala pada koneksi database.

---

## 3. TUTORIAL CARA MENJALANKAN SISTEM (XAMPP)

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi pada komputer lokal menggunakan XAMPP:

### Langkah 1: Persiapan Folder Projek
1. Pastikan aplikasi XAMPP telah terinstal di komputer Anda.
2. Salin (copy) folder `sistem-login` ini dan letakkan di dalam direktori root XAMPP:
   `C:\xampp\htdocs\`
   *(Sehingga struktur jalurnya menjadi `C:\xampp\htdocs\sistem-login\`)*

### Langkah 2: Menyalakan Service XAMPP
1. Buka aplikasi **XAMPP Control Panel**.
2. Klik tombol **Start** pada modul **Apache** dan **MySQL** hingga indikator berubah warna menjadi hijau.

### Langkah 3: Membuat dan Mengimpor Database
1. Buka browser internet Anda (Chrome/Firefox/Edge), lalu akses alamat:
   `http://localhost/phpmyadmin/`
2. Klik tab **Databases** (atau **Basis Data**), masukkan nama database: `db_login_sha256` pada kolom yang disediakan, lalu klik **Create**.
3. Pilih database `db_login_sha256` yang baru saja dibuat di menu sebelah kiri.
4. Klik menu **Import** di bagian atas halaman phpMyAdmin.
5. Klik **Choose File** (Pilih Berkas) dan cari file SQL yang telah disediakan:
   `C:\xampp\htdocs\sistem-login\database.sql`
6. Gulir ke bawah halaman lalu klik tombol **Import** (atau **Kirim**).
7. Database dan tabel `users` sekarang telah berhasil dibuat dan dikonfigurasi.

### Langkah 4: Menjalankan Aplikasi di Browser
1. Buka tab baru di browser Anda, kemudian ketik alamat berikut:
   `http://localhost/sistem-login/login.php`
2. Halaman Login bertema biru-putih modern akan tampil.
3. Anda dapat mengklik link **Daftar di sini** untuk menuju halaman `register.php`, mendaftarkan akun baru, lalu masuk kembali melalui halaman `login.php`.

---

## 4. STRUKTUR BERKAS PROJEK

```text
sistem-login/
├── db.php          - Berkas konfigurasi & koneksi database MySQL menggunakan PDO.
├── database.sql    - Skrip SQL untuk inisialisasi skema database di phpMyAdmin.
├── style.css       - Desain antarmuka responsif bernuansa biru-putih (Glassmorphism).
├── register.php    - Formulir registrasi & logika generator Salt + SHA-256.
├── login.php       - Formulir login & logika verifikasi password kriptografis.
├── dashboard.php   - Halaman dashboard terlindungi yang menampilkan user aktif.
├── logout.php      - Skrip pembersih sesi & penghancur cookie.
└── README.md       - Panduan cara penggunaan dan dokumentasi akademis.
```

---

*Projek ini dibuat untuk memenuhi tugas mata kuliah **Sistem Keamanan Informasi** - Kelompok 10.*
