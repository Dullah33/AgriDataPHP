<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Layout Footer & Core Scripts
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */
?>

        <div id="logout-modal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl max-w-sm w-full p-8 text-center transform transition-all scale-95 opacity-0" id="logout-modal-content">
                
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 dark:bg-red-500/10 mb-5">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Konfirmasi Keluar</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 leading-relaxed">
                    Apakah Anda yakin ingin keluar dari sistem? Anda harus masuk kembali untuk mengakses data pertanian.
                </p>
                
                <div class="flex gap-3 justify-center">
                    <button id="btn-cancel-logout" class="px-5 py-3 bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-slate-600 font-semibold transition w-1/2">
                        Batal
                    </button>
                    <a href="controllers/LogoutController.php" class="px-5 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 font-bold transition w-1/2 flex items-center justify-center shadow-lg shadow-red-500/30">
                        Keluar
                    </a>
                </div>
            </div>
        </div>

        <script src="js/dashboard.js"></script>
        
        <script>
            /**
             * --- SCRIPT: PENGELOLA TEMA (DARK/LIGHT MODE) ---
             * Menggunakan gaya modular agar logika terpisah dari interaksi.
             */

            // --- [1] MODUL DOM SELECTOR ---
            // Membungkus semua elemen HTML dalam satu object agar rapi
            const uiElements = {
                themeToggle: document.getElementById('theme-toggle'),
                toggleCircle: document.getElementById('toggle-circle'),
                themeText: document.getElementById('theme-text'),
                htmlTag: document.documentElement
            };

            // --- [2] MODUL LOGIKA APLIKASI (STATE MANAGEMENT) ---
            // Fokus: Mengubah tampilan UI berdasarkan parameter isDark (boolean)
            const applyTheme = (isDark) => {
                if (isDark) {
                    uiElements.htmlTag.classList.add('dark');
                    uiElements.toggleCircle.classList.add('translate-x-5');
                    uiElements.themeText.textContent = 'Mode Terang';
                    localStorage.setItem('theme', 'dark');
                } else {
                    uiElements.htmlTag.classList.remove('dark');
                    uiElements.toggleCircle.classList.remove('translate-x-5');
                    uiElements.themeText.textContent = 'Mode Gelap';
                    localStorage.setItem('theme', 'light');
                }
            };

            // --- [3] MODUL INISIALISASI AWAL ---
            // Fokus: Mengecek memori browser (localStorage) saat halaman dimuat
            const initializeTheme = () => {
                const savedTheme = localStorage.getItem('theme');
                if (savedTheme === 'dark') {
                    applyTheme(true);
                }
            };

            // --- [4] MODUL EVENT LISTENER (INTERAKSI USER) ---
            const setupListeners = () => {
                // Safety check: Pastikan tombolnya ada sebelum pasang event
                if (!uiElements.themeToggle) return;

                uiElements.themeToggle.addEventListener('click', () => {
                    // Cek status saat ini, lalu balik statusnya (toggle)
                    const isCurrentlyDark = uiElements.htmlTag.classList.contains('dark');
                    applyTheme(!isCurrentlyDark);
                });
            };

            // --- EKSEKUSI UTAMA ---
            initializeTheme();
            setupListeners();
        </script>
    </main>
</body>
</html>