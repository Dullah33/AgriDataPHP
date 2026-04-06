<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Sidebar Navigation Component
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL DATA MENU (STATE MANAGEMENT) ---
// Fokus  : Menyimpan struktur navigasi.
$menuItems = [
    [
        "judul" => "Ringkasan",
        "url" => "dashboard.php",
        "icon" => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>',
        "is_active" => true // Menandakan halaman yang sedang dibuka
    ],
    [
        "judul" => "Data Petani",
        "url" => "#",
        "icon" => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>',
        "is_active" => false
    ],
    [
        "judul" => "Pemetaan Lahan",
        "url" => "#",
        "icon" => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>',
        "is_active" => false
    ]
];
?>

<aside class="w-64 bg-sidebar text-gray-300 flex flex-col hidden md:flex shadow-xl z-20">
    
    <div class="h-20 flex items-center px-6 border-b border-slate-700/50">
        <svg class="w-8 h-8 text-brandGreen mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
        </svg>
        <span class="text-xl font-bold text-white tracking-widest">AGRIDATA</span>
    </div>
    
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <?php foreach ($menuItems as $item) :

            ?>
            <?php 
                // Logika pemisah style: Jika menu aktif, beri warna gradien ungu-biru.
                // Jika tidak aktif, beri efek hover standar.
                $activeClass = $item['is_active'] 
                    ? "bg-gradient-to-r from-brandPurple to-brandBlue text-white font-medium shadow-lg shadow-brandPurple/30" 
                    : "hover:bg-slate-800 hover:text-white transition";
            ?>

            <a href="<?php echo htmlspecialchars($item['url']); ?>" class="flex items-center px-4 py-3 rounded-xl <?php echo $activeClass; ?>">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <?php echo $item['icon']; ?>
                </svg>
                <?php echo htmlspecialchars($item['judul']); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="p-4 border-t border-slate-700/50">
        <a href="#" id="btn-logout-trigger" class="flex items-center px-4 py-3 text-slate-400 hover:bg-red-500/10 hover:text-red-400 rounded-xl transition border border-transparent hover:border-red-500/30">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            Keluar
        </a>
    </div>

</aside>