# ✨ Lumina - AI Makeup Assistant

Aplikasi asisten kecantikan cerdas berbasis AI yang siap memberikan saran makeup, skincare, dan gaya personal Anda.

## 🚀 Fitur Utama
*   **Konsultasi AI**: Chat interaktif dengan AI yang berperan sebagai makeup artist profesional.
*   **Antarmuka Elegan**: Desain modern, responsif, dan mudah digunakan (Glassmorphism & Dark Mode).
*   **Kustomisasi**: Simpan API Key Anda sendiri untuk privasi dan kontrol penuh.
*   **Ringan**: Berjalan di localhost dengan server PHP bawaan.

## 🛠️ Persyaratan Sistem
*   **PHP 8.0 atau lebih baru**: Aplikasi ini membutuhkan PHP. (Disarankan menggunakan XAMPP).
*   **Koneksi Internet**: Diperlukan untuk menghubungi layanan AI (OpenRouter).
*   **Web Browser**: Google Chrome, Microsoft Edge, atau Firefox terbaru.

## 📦 Cara Menjalankan Aplikasi

1.  **Persiapkan PHP**:
    *   Jika Anda menggunakan XAMPP, pastikan path PHP Anda benar (Aplikasi ini otomatis mencari di `C:\xampp\php\php.exe`).
    
2.  **Jalankan Program**:
    *   Klik dua kali file `start.bat` di dalam folder ini.
    *   Tunggu sebentar, aplikasi akan otomatis membuka browser di alamat `http://localhost:8000`.
    *   **Penting**: Jangan tutup jendela terminal hitam yang muncul agar aplikasi tetap berjalan.

3.  **Konfigurasi API Key**:
    *   Saat pertama kali dibuka, masuk ke menu **Pengaturan** (ikon gerigi).
    *   Masukkan **API Key OpenRouter** Anda. (Anda bisa mendapatkan key gratis/berbayar di [openrouter.ai](https://openrouter.ai)).
    *   Klik tombol **Simpan Kunci**.

4.  **Mulai Konsultasi**:
    *   Kembali ke menu **Konsultasi**.
    *   Ketik pertanyaan Anda, contoh: *"Rekomendasi makeup untuk wisuda?"* atau *"Bagaimana cara conturing wajah bulat?"*.

## 🔧 Struktur Folder
*   `index.php`: Halaman antarmuka utama (Single Page Application).
*   `api.php`: Backend logic untuk menangani komunikasi dengan API OpenRouter.
*   `router.php`: Router sederhana untuk menangani request di server lokal.
*   `assets/`: Berisi file gaya (`style.css`) dan logika frontend (`app.js`).
*   `start.bat`: Script otomatisasi untuk menjalankan server lokal.
*   `debug.log`: File log otomatis yang mencatat jika terjadi error pada sistem.

## ❓ Troubleshooting (Pemecahan Masalah)

**Q: Aplikasi tidak mau mengirim pesan?**
A: Pastikan API Key sudah benar. Cek juga koneksi internet Anda.

**Q: Muncul pesan error [object Object]?**
A: Refresh halaman. Jika masih berlanjut, cek file `debug.log` untuk detail errornya.

**Q: Bagaimana cara menutup aplikasi?**
A: Cukup tutup tab browser dan tutup jendela terminal `start.bat`.

---
**Lumina AI** - Dibuat dengan Teknologi Web (PHP, JS, CSS).
