<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Login View
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL INISIALISASI SESSION ---
// Memulai session untuk menangkap pesan error jika login gagal dari controller
session_start();

// --- [2] MODUL FLASH MESSAGE (ERROR HANDLING) ---
// Fokus  : Menangkap pesan dari controller lalu menghapusnya agar tidak menetap.
$getErrorMessage = function() {
    if (isset($_SESSION['error_msg'])) {
        $msg = $_SESSION['error_msg'];
        unset($_SESSION['error_msg']); // Hapus setelah diambil
        return $msg;
    }
    return null;
};

$errorNotification = $getErrorMessage();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AgriData</title>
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
<body class="bg-bgLight min-h-screen flex items-center justify-center font-sans px-4">
    
    <div class="bg-white max-w-md w-full rounded-3xl shadow-xl p-8 border-t-8 border-brandPurple">
        
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Welcome Back!</h2>
            <p class="text-gray-500">Silakan masuk ke akun AgriData Anda</p>
        </div>

        <?php if ($errorNotification): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg text-sm" role="alert">
                <p class="font-bold">Login Gagal</p>
                <p><?php echo htmlspecialchars($errorNotification); ?></p>
            </div>
        <?php endif; ?>
        
        <form action="controllers/LoginController.php" method="POST" class="space-y-6">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="email">Email Address</label>
                <input type="email" id="email" name="email" required 
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brandPurple/50 transition bg-gray-50"
                       placeholder="nama@email.com">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brandPurple/50 transition bg-gray-50"
                       placeholder="••••••••">
            </div>
            
            <button type="submit" class="w-full bg-brandBlue text-white font-bold py-3 px-4 rounded-xl hover:bg-blue-600 transition shadow-lg shadow-brandBlue/30 mt-4">
                LOGIN SEKARANG
            </button>
        </form>
        
        <p class="text-center mt-6 text-gray-600 text-sm">
            Belum memiliki akun? <a href="register.php" class="text-brandPurple font-bold hover:underline transition">Daftar di sini</a>
        </p>
    </div>

</body>
</html>