<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Sistem Informasi Data Petani
 * MODULE    : Dashboard View Utama
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL INISIALISASI & KEAMANAN ---
require_once 'controllers/AuthController.php';

// --- [2] MODUL EKSTRAKSI DATA (LOGIKA BISNIS) ---
// Fokus  : Mengambil identitas pengguna aktif untuk personalisasi dashboard.
$getNamaUser = function() {
    if (isset($_SESSION['nama'])) return $_SESSION['nama'];
    if (isset($_SESSION['username'])) return $_SESSION['username'];
    
    return 'Pengguna'; // Fallback default jika tidak ada session valid
};

$nama_user = $getNamaUser();

// --- [3] MODUL RENDER UI (HEADER) ---
require_once 'layouts/header.php';
?>

<div class="p-8 max-w-7xl mx-auto w-full flex-1 flex flex-col">

    <div class="flex justify-end gap-4 mb-6">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Periode Data</label>
            <select class="border border-gray-200 dark:border-slate-600 rounded-xl px-4 py-2 text-sm bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brandPurple/50 transition-colors shadow-sm">
                <option>Bulan Ini</option>
                <option>Tahun Ini</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Daerah</label>
            <select class="border border-gray-200 dark:border-slate-600 rounded-xl px-4 py-2 text-sm bg-white dark:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brandPurple/50 transition-colors shadow-sm">
                <option>Semua Daerah</option>
                <option>Kec. Madiun</option>
            </select>
        </div>
    </div>

    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-slate-800 dark:to-slate-800 rounded-3xl p-8 mb-8 border border-purple-100 dark:border-slate-700 shadow-sm relative overflow-hidden flex items-center justify-between transition-colors">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-brandPurple/10 rounded-full blur-3xl"></div>
        <div class="absolute right-20 -bottom-10 w-32 h-32 bg-brandBlue/10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10">
            <h3 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">
                Welcome Back, <?php echo htmlspecialchars($nama_user); ?>!
            </h3>
            <p class="text-gray-600 dark:text-gray-400 max-w-2xl text-base leading-relaxed">
                Ini adalah pusat kendali sistem informasi data petani. Anda memiliki akses penuh untuk mengelola data daerah Anda dengan lebih efektif dan transparan.
            </p>
        </div>
        
        <div class="hidden md:block relative z-10 opacity-90 flex-shrink-0">
            <svg width="120" height="120" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="#7B61FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M4 21V19C4 17.9391 4.42143 16.9217 5.17157 16.1716C5.92172 15.4214 6.93913 15 8 15H16C17.0609 15 18.0783 15.4214 18.8284 16.1716C19.5786 16.9217 20 17.9391 20 19V21" stroke="#7B61FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col justify-between hover:shadow-md transition-all group">
            <div>
                <div class="w-14 h-14 rounded-2xl bg-purple-50 dark:bg-slate-700 flex items-center justify-center text-brandPurple mb-5 transition-colors group-hover:scale-110 duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Total Kelompok Tani</div>
                <div class="text-4xl font-bold text-gray-900 dark:text-white">124</div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-sm transition-colors cursor-pointer group-hover:text-brandPurple">
                <span class="font-medium">Lihat Detail</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col justify-between hover:shadow-md transition-all group">
            <div>
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-slate-700 flex items-center justify-center text-brandBlue mb-5 transition-colors group-hover:scale-110 duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                </div>
                <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Luas Lahan Terdata (Ha)</div>
                <div class="text-4xl font-bold text-gray-900 dark:text-white">3,450</div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-sm transition-colors cursor-pointer group-hover:text-brandBlue">
                <span class="font-medium">Lihat Detail</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col justify-between hover:shadow-md transition-all group">
            <div class="flex justify-between items-start">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-green-50 dark:bg-slate-700 flex items-center justify-center text-brandGreen mb-5 transition-colors group-hover:scale-110 duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Penyaluran Pupuk</div>
                    <div class="text-4xl font-bold text-gray-900 dark:text-white">85%</div>
                </div>
                <div class="relative w-16 h-16 flex-shrink-0 mt-2">
                    <svg class="w-full h-full" viewBox="0 0 36 36">
                        <path class="text-gray-100 dark:text-slate-700" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="text-brandGreen" stroke-dasharray="85, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center text-xs font-bold text-gray-700 dark:text-gray-200">85%</div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 dark:border-slate-700 flex justify-between items-center text-sm transition-colors cursor-pointer group-hover:text-brandGreen">
                <span class="font-medium">Lihat Detail</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
        </div>
    </div>

    <footer class="mt-auto pt-6 border-t border-gray-200 dark:border-slate-700 flex justify-between items-center text-sm text-gray-500 dark:text-gray-400 transition-colors">
        <div>Copyright &copy; 2026 AgriData. All rights reserved.</div>
        <div class="flex gap-4">
            <a href="#" class="hover:text-brandPurple transition">Returns Policy</a>
            <a href="#" class="hover:text-brandPurple transition">Policy</a>
            <a href="#" class="hover:text-brandPurple transition">Privacy Policy</a>
        </div>
    </footer>

</div> 

<?php
// --- [4] MODUL RENDER UI (FOOTER) ---
// Fokus: Menutup struktur dokumen HTML dari header.php
require_once 'layouts/footer.php';
?>