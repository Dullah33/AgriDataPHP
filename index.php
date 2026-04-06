<?php
/**
 * -------------------------------------------------------------------------
 * PROJECT   : AgriData - Smart Farming Platform
 * MODULE    : Landing Page (index.php)
 * AUTHOR    : 'Abdullah Abil A.Y. - Teknik Informatika
 * -------------------------------------------------------------------------
 */

// --- [1] MODUL DATA KONTEN ---
// Fokus  : Menyimpan teks dan aset untuk bagian "Explore Our Latest Innovations" untuk memudahkan jika suatu saat ingin menambah/mengubah fitur.
$daftarFitur = [
    [
        "judul" => "Platform Overview",
        "deskripsi" => "AgriData is an innovative platform designed to streamline agricultural management through the integration of farmer group data and land mapping.",
        "icon" => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>',
        "link" => "#",
        "is_highlight" => false
    ],
    [
        "judul" => "Smart Features",
        "deskripsi" => "Utilize AgriData to gather crucial data for smart farming, improving decisions with comprehensive analytics and digital transformation effortlessly.",
        "icon" => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>',
        "link" => "#",
        "is_highlight" => false
    ],
    [
        "judul" => "Data Management",
        "deskripsi" => "AgriData offers robust solutions for data management, enabling local governments to access real-time information crucial for effective policy-making.",
        "icon" => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>',
        "link" => "#",
        "is_highlight" => true // Menandakan card ini punya style berbeda (border-top)
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriData - Smart Farming Platform</title>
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
<body class="bg-bgLight font-sans overflow-x-hidden">

    <nav class="bg-brandPurple text-white px-8 py-5 flex justify-between items-center shadow-md">
        <div class="text-2xl font-bold tracking-widest border-r border-white/30 pr-8">
            AGRIDATA
        </div>
        
        <div class="hidden md:flex space-x-8 items-center font-medium text-sm">
            <a href="#" class="border-b-2 border-white pb-1">Home</a>
            <a href="#" class="hover:text-purple-200 transition">Services</a>
            <a href="#" class="hover:text-purple-200 transition">Features</a>
            <a href="#" class="hover:text-purple-200 transition">Team</a>
            <a href="register.php" class="hover:text-purple-200 transition">Register Now!</a>
            <a href="login.php" class="bg-brandBlue px-8 py-2.5 rounded-full font-bold hover:bg-blue-600 transition shadow-lg">LOGIN</a>
        </div>
    </nav>

    <div class="relative w-full h-[500px] flex flex-col justify-center items-center text-center px-4 overflow-hidden rounded-b-[40px] shadow-sm">
        <div class="absolute inset-0 bg-gray-900">
            <img src="https://images.unsplash.com/photo-1586771107445-d3af2e840d4f?q=80&w=2000&auto=format&fit=crop" alt="Background AgriData" class="w-full h-full object-cover opacity-40 mix-blend-overlay">
        </div>
        
        <div class="relative z-10 max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 leading-tight">With AgriData Everything is Easier</h1>
            <p class="text-lg text-gray-200 mb-8 font-light">Platform digital terpadu untuk pemantauan data kelompok tani, lahan, dan distribusi pupuk yang transparan.</p>
            <a href="register.php" class="bg-brandBlue text-white px-8 py-3 rounded-full font-bold text-lg hover:bg-blue-600 transition shadow-lg">Request Demo</a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-8 py-20">
        <h2 class="text-center text-3xl font-bold text-brandPurple mb-16">Explore Our Latest Innovations</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            
            <?php foreach ($daftarFitur as $fitur) : ?>
                <?php 
                    // Logika kecil untuk mengatur styling card khusus (highlight)
                    $cardStyle = $fitur['is_highlight'] 
                        ? "border-brandBlue border-t-4" 
                        : "border-gray-100";
                        
                    $titleStyle = $fitur['is_highlight']
                        ? "text-brandPurple"
                        : "text-gray-800";
                ?>
                
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 flex flex-col items-center text-center pt-16 relative mt-10">
                <div class="absolute -top-12 w-24 h-24 bg-brandGreen rounded-full flex items-center justify-center text-white shadow-lg border-4 border-bgLight">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Data Management</h3>
                <p class="text-gray-500 mb-6 text-sm leading-relaxed">AgriData offers robust solutions for data management, enabling local governments to access real-time information crucial for effective policy-making.</p>
                <a href="#" class="mt-auto bg-brandBlue text-white px-8 py-2 rounded-full font-semibold hover:bg-blue-600 transition">Read More</a>
            </div>
            <?php endforeach; ?>

        </div>
    </div>

</body>
</html>