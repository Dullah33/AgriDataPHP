# 🌾 AgriData - Sistem Informasi Data Petani Terpadu

AgriData adalah platform inovatif berbasis web yang dirancang untuk mempermudah manajemen data pertanian, pemetaan lahan, dan pelacakan distribusi pupuk bersubsidi secara akurat dan transparan. Proyek ini dibangun dengan antarmuka yang modern, responsif, dan menerapkan standar arsitektur kode (*best practices*) yang terstruktur.

## 🛠️ Tech Stack
* **Back-end:** PHP 8+ (Native)
* **Front-end:** HTML5, Tailwind CSS (via CDN)
* **Database:** MySQL (XAMPP / MariaDB)
* **Arsitektur:** Modular / Procedural MVC-lite

---

## 📁 Struktur Direktori & Penjelasan Kode

Proyek ini menerapkan prinsip **Modularisasi** dan pemisahan fokus (*Separation of Concerns*) untuk menjaga kode tetap bersih (*clean code*) dan mudah dikembangkan (*scalable*).

### 1. Lapisan Pengendali (`/controllers/`)
Direktori ini berisi seluruh logika pemrosesan data (Back-end) agar tidak bercampur dengan kode visual (HTML/CSS).
* `AuthController.php` : Modul keamanan berlapis untuk mengecek ketersediaan `$_SESSION`. Dipanggil di setiap halaman yang membutuhkan autentikasi (seperti *Dashboard*).
* `LoginController.php` : Menangani proses masuk. Memvalidasi ketersediaan email dan melakukan pencocokan kata sandi menggunakan fungsi `password_verify()`.
* `RegisterController.php` : Menangani proses pendaftaran. Melakukan validasi konfirmasi kata sandi dan mengenkripsi *password* menggunakan `password_hash()` demi keamanan *database*.
* `LogoutController.php` : Menghancurkan `$_SESSION` dan mengarahkan pengguna kembali ke halaman *Login*.

### 2. Lapisan Tata Letak (`/layouts/`)
Menerapkan teknik **Templating/Modularisasi** untuk menghindari penulisan ulang elemen statis pada halaman *Dashboard* (Prinsip DRY).
* `header.php` : Berisi struktur tag `<head>`, pemanggilan konfigurasi Tailwind CSS, serta komponen *Navbar* atas (termasuk fitur pencarian dan *Dark Mode Toggle*). Tag pembungkus konten dibiarkan terbuka di sini.
* `sidebar.php` : Komponen navigasi samping yang dipanggil menggunakan skema *include/require*.
* `footer.php` : Penutup struktur HTML, berisi teks hak cipta, skrip *Dark Mode*, dan komponen *Modal Logout*.

### 3. Lapisan Tampilan (Root Directory)
* `index.php` *(Landing Page)*: Wajah utama aplikasi. Menggunakan **Prinsip DRY (Don't Repeat Yourself)** dengan menyimpan data konten (seperti judul fitur, deskripsi, dan ikon SVG) ke dalam *Array PHP*, kemudian merendernya secara dinamis menggunakan *looping* `foreach`.
* `register.php` & `login.php`: Halaman autentikasi. Dibangun dengan pendekatan UX berbasis *Color Coding* (Hijau untuk *Register*, Ungu/Biru untuk *Login*) guna meminimalisir kesalahan pengguna.
* `dashboard.php`: Pusat kendali aplikasi. Hanya berisi konten spesifik (kartu statistik) yang diapit oleh `require 'layouts/header.php'` dan `layouts/footer.php`. Hal ini melindungi kode dari manipulasi *Auto-Close Tag* bawaan *code editor*.
* `koneksi.php`: Jembatan koneksi sistem ke *database* MySQL menggunakan ekstensi `mysqli`.

---

## 🚀 Cara Menjalankan Proyek Secara Lokal

1.  Pastikan **XAMPP** sudah terinstal di komputermu.
2.  Buka XAMPP Control Panel, lalu jalankan modul **Apache** dan **MySQL**.
3.  Kloning repositori ini ke dalam direktori `C:\xampp\htdocs\`:
    ```bash
    git clone [https://github.com/Dullah33/tugas-agridata-php.git](https://github.com/Dullah33/tugas-agridata-php.git) AGRIDATA
    ```
4.  Buka *browser* pilihanmu dan akses URL berikut:
    ```
    http://localhost/AGRIDATA/
    ```

---
*Dikembangkan untuk memenuhi tugas Praktikum Pemrograman Web - Universitas Sebelas Maret (2026).*
