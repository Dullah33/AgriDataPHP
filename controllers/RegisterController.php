<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Controller / Register Controller
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL INISIALISASI ---
// Memulai sesi untuk fitur Flash Message (pesan sukses/error) dan koneksi DB.
session_start();
require '../koneksi.php'; 

// --- [2] MODUL VALIDASI REQUEST ---
// Memastikan script hanya berjalan jika menerima lemparan data dari form (POST).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Menangkap data dari form input (Frontend)
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // --- [3] MODUL VALIDASI LOGIKA (CLIENT-SIDE RULE) ---
    // Cek apakah password dan konfirmasi password sama.
    if ($password === $password_confirm) {
        
        // --- [4] MODUL KEAMANAN ENKRIPSI ---
        // Mengubah teks password asli menjadi kode hash acak demi keamanan data.
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // --- [5] MODUL DATABASE EXECUTION ---
        $query = "INSERT INTO users (username, email, password) VALUES ('$nama', '$email', '$hashed_password')";
        
        // Mengeksekusi query dan mengecek apakah berhasil masuk ke tabel
        if (mysqli_query($koneksi, $query)) {
            // Skenario 1: Registrasi Sukses
            $_SESSION['pesan_register'] = "<p class='text-green-600 text-center mb-4 font-bold'>Pendaftaran berhasil! Silakan login.</p>";
            header("Location: ../login.php");
            exit;
        } else {
            // Skenario 2: Gagal Query (Biasanya karena email duplicate/sudah ada)
            $_SESSION['pesan_register'] = "<p class='text-red-600 text-center mb-4 font-bold'>Error: Email mungkin sudah terdaftar.</p>";
        }
    } else {
        // Skenario 3: Password tidak cocok
        $_SESSION['pesan_register'] = "<p class='text-red-600 text-center mb-4 font-bold'>Password tidak cocok!</p>";
    }
    
    // --- [6] MODUL REDIRECT ERROR ---
    // Jika eksekusi masuk ke Skenario 2 atau 3, kode akan berlanjut ke sini.
    // Mengembalikan user ke halaman register dengan membawa pesan error di session.
    header("Location: ../register.php");
    exit;
}
?>