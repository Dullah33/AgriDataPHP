<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Controller / Login Controller
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */
 
// --- [1] MODUL INISIALISASI ---
// Memulai sesi untuk menyimpan status login dan memanggil file koneksi database.
session_start();
require '../koneksi.php';

// --- [2] MODUL VALIDASI REQUEST ---
// Memastikan bahwa kode ini hanya dieksekusi jika ada pengiriman form (POST).
// Mencegah error jika file ini diakses langsung melalui URL browser.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Menangkap data inputan dari form login
    $email = $_POST['email'];
    $password = $_POST['password'];

    // --- [3] MODUL PENGECEKAN DATABASE ---
    // Mencari pengguna di tabel users berdasarkan email yang diinputkan
    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");

    // Cek apakah ditemukan tepat 1 baris (artinya email terdaftar)
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // --- [4] MODUL VERIFIKASI KEAMANAN (PASSWORD) ---
        // Mencocokkan password inputan dengan password hash di database.
        if (password_verify($password, $row['password'])) {
            
            // Set session jika verifikasi berhasil
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username']; // Menyimpan username untuk ditampilkan di dashboard
            
            // Arahkan ke dashboard dan hentikan eksekusi script selanjutnya
            header("Location: ../dashboard.php");
            exit;
        }
    }
    
    // --- [5] MODUL PENANGANAN ERROR (FALLBACK) ---
    // Jika email tidak ada di database ATAU password salah, alur akan otomatis 
    // jatuh ke baris ini (karena jika sukses, sudah dipotong oleh perintah 'exit' di atas).
    $_SESSION['pesan_login'] = "<p class='text-red-600 text-center mb-4 font-bold'>Email atau Password salah!</p>";
    header("Location: ../login.php");
    exit;
}
?>