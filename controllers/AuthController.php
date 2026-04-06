<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Sistem Informasi Data Petani
 * MODULE    : Controller / Auth Controller
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL INISIALISASI AMAN ---
// Fokus: Memastikan session hanya dimulai jika belum ada session yang aktif,
// untuk mencegah error yang sering terjadi jika file ini di-include berkali-kali.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- [2] MODUL VALIDASI AKSES (GUARD) ---
// Fokus: Mengecek "tiket" masuk user. Dibungkus dalam fungsi agar 
// logikanya terisolasi dan mudah ditambahkan fitur lain (misal: cek Role).
$requireLogin = function() {
    
    // Pengecekan ketat: Memastikan variabel login ada DAN bernilai true
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        
        // (Opsional) Ruang untuk mencatat log aktivitas mencurigakan di sini
        
        // Redirect paksa ke halaman login
        header("Location: ../login.php");
        
        // Clean Exit: WAJIB agar sisa kode di halaman yang diproteksi 
        // benar-benar berhenti dieksekusi oleh server.
        exit; 
    }
};

// --- [3] EKSEKUSI MIDDLEWARE ---
// Jalankan fungsi satpamnya
$requireLogin();

?>