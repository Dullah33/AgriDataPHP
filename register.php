<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Register View
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL INISIALISASI SESSION ---
session_start();

// --- [2] MODUL FLASH MESSAGE (FEEDBACK HANDLER) ---
// Fokus  : Menangkap pesan sukses atau error dari RegisterController.
$getFlashMessage = function($type) {
    if (isset($_SESSION[$type])) {
        $msg = $_SESSION[$type];
        unset($_SESSION[$type]); // Hapus agar tidak muncul lagi saat di-refresh
        return $msg;
    }
    return null;
};

// Ekstrak pesan ke dalam variabel terpisah
$errorNotification = $getFlashMessage('error_msg');
$successNotification = $getFlashMessage('success_msg');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AgriData</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandPurple: '#7B61FF',
                        brandBlue: '#007BFF',
                        brandGreen: '#73D659',
                        bgLight: '#F4F7F6'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-bgLight min-h-screen flex items-center justify-center font-sans px-4 py-8">
    
    <div class="bg-white max-w-md w-full rounded-3xl shadow-xl p-8 border-t-8 border-brandGreen">
        
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Account</h2>
            <p class="text-gray-500">Daftarkan akun pengelola AgriData baru</p>
        </div>
        
        <?php if ($errorNotification): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg text-sm" role="alert">
                <p class="font-bold">Registrasi Gagal</p>
                <p><?php echo htmlspecialchars($errorNotification); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($successNotification): ?>
            <div class="bg-green-50 border-l-4 border-brandGreen text-green-700 p-4 mb-6 rounded-r-lg text-sm" role="alert">
                <p class="font-bold">Berhasil!</p>
                <p><?php echo htmlspecialchars($successNotification); ?></p>
            </div>
        <?php endif; ?>

        <form action="controllers/RegisterController.php" method="POST" class="space-y-5">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="username">Username</label>
                <input type="text" id="username" name="username" required 
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brandGreen/50 transition bg-gray-50"
                       placeholder="Pilih username Anda">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="email">Email Address</label>
                <input type="email" id="email" name="email" required 
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brandGreen/50 transition bg-gray-50"
                       placeholder="nama@email.com">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brandGreen/50 transition bg-gray-50"
                       placeholder="Minimal 8 karakter">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required 
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brandGreen/50 transition bg-gray-50"
                       placeholder="Ulangi password Anda">
            </div>
            
            <button type="submit" class="w-full bg-brandGreen text-white font-bold py-3 px-4 rounded-xl hover:bg-green-600 transition shadow-lg shadow-brandGreen/30 mt-2">
                REGISTER SEKARANG
            </button>
        </form>
        
        <p class="text-center mt-6 text-gray-600 text-sm">
            Sudah punya akun? <a href="login.php" class="text-brandBlue font-bold hover:underline transition">Masuk di sini</a>
        </p>
    </div>

</body>
</html>