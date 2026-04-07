/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Java Script / Dashboard Interactive
 * AUTHOR    : 'Abdullah Abil A.Y - Teknik Informatika
 * -------------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // --- [1] MODUL DOM SELECTORS ---
    // Fokus  : Mengumpulkan semua elemen ke dalam satu tempat
    // agar lebih mudah dicari jika ada perubahan ID dari file HTML.
    const UI = {
        triggerBtn: document.getElementById('btn-logout-trigger'),
        modal: {
            wrapper: document.getElementById('logout-modal'),
            content: document.getElementById('logout-modal-content'),
            cancelBtn: document.getElementById('btn-cancel-logout')
        }
    };

    // --- [2] MODUL ANIMASI & LOGIKA MODAL ---
    // Fokus  : Menangani perubahan kelas Tailwind CSS untuk efek transisi.
    // Untuk memisahkan fungsi visual dari event listener agar fungsi ini 
    // bisa dipanggil dari mana saja (misal jika ada tombol logout lain).
    const LogoutModal = {
        open: () => {
            UI.modal.wrapper.classList.remove('hidden');
            UI.modal.wrapper.classList.add('flex');
            
            // Delay mikro: Memberikan waktu bagi browser untuk me-render 
            // display 'flex' sebelum menjalankan animasi transisi scale/opacity.
            setTimeout(() => {
                UI.modal.content.classList.remove('scale-95', 'opacity-0');
                UI.modal.content.classList.add('scale-100', 'opacity-100');
            }, 10);
        },
        
        close: () => {
            UI.modal.content.classList.remove('scale-100', 'opacity-100');
            UI.modal.content.classList.add('scale-95', 'opacity-0');
            
            // Tunggu transisi CSS selesai (300ms) sebelum menyembunyikan wrapper.
            setTimeout(() => {
                UI.modal.wrapper.classList.remove('flex');
                UI.modal.wrapper.classList.add('hidden');
            }, 300);
        }
    };

    // --- [3] MODUL EVENT LISTENERS (DEFENSIVE SETUP) ---
    // Fokus  : Menghubungkan interaksi user (klik) dengan logika modal.
    const setupListeners = () => {
        // Defensive Programming / Early Return:
        // Jika elemen-elemen utama tidak ada di halaman ini, langsung hentikan 
        // fungsi agar tidak muncul error "Cannot read properties of null" di console.
        if (!UI.triggerBtn || !UI.modal.wrapper || !UI.modal.content) return;

        // Event: Tombol Logout Sidebar diklik
        UI.triggerBtn.addEventListener('click', (e) => {
            e.preventDefault(); // Mencegah default action (pindah halaman langsung)
            LogoutModal.open();
        });

        // Event: Tombol Batal diklik
        if (UI.modal.cancelBtn) {
            UI.modal.cancelBtn.addEventListener('click', LogoutModal.close);
        }
        
        // Event Tambahan (Bonus UX): Tutup modal jika user klik area gelap di luar kotak putih
        window.addEventListener('click', (e) => {
            if (e.target === UI.modal.wrapper) {
                LogoutModal.close();
            }
        });
    };

    // --- EKSEKUSI UTAMA ---
    setupListeners();
});