<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Database Configuration & Connection
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL KONFIGURASI KREDENSIAL ---
// Fokus: Menyimpan parameter akses ke server database.
// Catatan: Untuk tahap pengembangan lokal, menggunakan root.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "agridata_db";

// --- [2] MODUL INISIALISASI KONEKSI ---
// Membuka jalur komunikasi antara aplikasi PHP dan server database MySQL.
$koneksi = mysqli_connect($host, $user, $pass, $db);

// --- [3] MODUL ERROR HANDLING (FAIL-FAST) ---
// Mengecek apakah jalur komunikasi berhasil dibangun.
if (!$koneksi) {
    // Pendekatan Fail-Fast: Matikan eksekusi skrip seketika jika koneksi gagal,
    // lalu cetak detail error untuk memudahkan proses debugging.
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Jika eksekusi melewati blok IF di atas, berarti koneksi sukses 
// dan siap digunakan oleh file lain yang melakukan 'require' ke file ini.
?>