<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Controller / Logout Controller
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL INISIALISASI SESI ---
// Memulai atau mengenali sesi yang sedang aktif saat ini agar 
// sistem tahu jejak data pengguna mana yang harus dihapus.
session_start();

// --- [2] MODUL PEMBERSIHAN DATA ---
// Menghapus/mengosongkan semua variabel yang tersimpan di dalam memori $_SESSION.
session_unset();

// --- [3] MODUL TERMINASI SESI (SERVER) ---
// Menghancurkan file fisik sesi di sisi server secara permanen.
session_destroy();

// --- [4] MODUL REDIRECT & CLEAN EXIT ---
// Mengembalikan pengguna ke halaman login (mundur 1 direktori dengan '../')
header("Location: ../login.php");

// Memastikan eksekusi skrip benar-benar berhenti di titik ini untuk 
// keamanan dan mencegah bug eksekusi kode liar di bawahnya.
exit;
?>