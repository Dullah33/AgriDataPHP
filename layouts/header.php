<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Global UI Header & Head Tags
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL DATA SAFEGUARD ---
// Fokus: Mencegah error PHP jika file yang memanggil header ini lupa 
// mendeklarasikan variabel $nama_user.
$display_name = isset($nama_user) ? $nama_user : 'Pengguna AgriData';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AgriData</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { 
            darkMode: 'class',
            theme: { 
                extend: { 
                    colors: { 
                        brandPurple: '#7B61FF',
                        brandBlue: '#007BFF',
                        brandGreen: '#73D659',
                        sidebar: '#1E293B', 
                        bgLight: '#F4F7F6' 
                    } 
                } 
            } 
        }
    </script>
</head>
<body class="bg-bgLight dark:bg-slate-900 flex h-screen font-sans overflow-hidden text-gray-800 dark:text-gray-200 transition-colors duration-300">

    <?php require_once 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto relative z-10">
        
        <header class="h-20 bg-white dark:bg-slate-800 shadow-sm flex items-center justify-between px-8 sticky top-0 z-30 border-b dark:border-slate-700 transition-colors duration-300">
            
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">Dashboard Panel</h2>
            
            <div class="flex items-center gap-6">
                
                <div class="relative hidden lg:block">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Search data petani..." 
                           class="pl-10 pr-4 py-2 border border-gray-200 dark:border-slate-600 rounded-full bg-gray-50 dark:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-brandPurple/50 text-sm w-64 transition-colors">
                </div>

                <div class="flex items-center gap-2 cursor-pointer" id="theme-toggle">
                    <div class="w-10 h-5 bg-gray-200 dark:bg-brandPurple rounded-full relative transition-colors duration-300">
                        <div id="toggle-circle" class="w-4 h-4 bg-white rounded-full absolute top-0.5 left-0.5 shadow-sm transition-transform duration-300"></div>
                    </div>
                    <span id="theme-text" class="text-sm text-gray-600 dark:text-gray-300 font-medium">Mode Gelap</span>
                </div>

                <div class="h-8 w-px bg-gray-200 dark:bg-slate-600"></div>

                <div class="flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 rounded-full bg-purple-50 dark:bg-slate-700 border-2 border-brandPurple flex items-center justify-center text-brandPurple shadow-sm overflow-hidden transition-colors flex-shrink-0">
                        <svg class="w-6 h-6 mt-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">
                        <?php echo htmlspecialchars($display_name); ?>
                    </span>
                </div>
                
            </div>
        </header>