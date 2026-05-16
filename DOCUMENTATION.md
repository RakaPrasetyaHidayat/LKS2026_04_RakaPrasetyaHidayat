# Dokumentasi Proyek: Majalengka Memory Match

Proyek ini adalah permainan memory match modern yang dibangun menggunakan teknologi web murni (Vanilla JavaScript, HTML5, dan CSS3) dengan arsitektur modular berbasis ES6 Modules.

## Struktur Direktori

### Root
- `index.html`: Entry point utama aplikasi. Berisi struktur semantik HTML5, container game, dan modal (Start & Result).

### /css (Gaya Antarmuka)
- `variables.css`: Menyimpan variabel desain (design tokens) seperti palet warna earthy green, tipografi, bayangan (shadow), dan spacing.
- `reset.css`: Melakukan normalisasi gaya browser agar tampilan konsisten di semua platform.
- `layout.css`: Mengatur struktur grid game dan flexbox container utama.
- `components.css`: Berisi gaya untuk kartu, modal, tombol, dan panel statistik. Mengimplementasikan efek glassmorphism.
- `animations.css`: Definisi keyframes untuk animasi flip kartu, pop-in combo, dan shake effect.
- `responsive.css`: Media queries untuk memastikan game berjalan sempurna di perangkat mobile hingga desktop.

### /js (Logika Permainan)
- `app.js`: Script bootstrap yang menginisialisasi aplikasi saat DOM siap.
- `game.js`: Engine utama permainan. Mengelola alur game, pengecekan kecocokan kartu, dan integrasi antar manager.
- `difficultyManager.js`: Mengelola konfigurasi tingkat kesulitan (Easy, Medium, Hard) termasuk ukuran grid dan durasi timer.
- `statsManager.js`: Melacak statistik permainan seperti jumlah langkah (moves), percobaan, dan persentase akurasi.
- `comboManager.js`: Mengelola sistem streak/combo untuk memberikan multiplier skor pada kecocokan beruntun.
- `scoreManager.js`: Menghitung skor akhir dan menentukan performa rating (stars) pemain.
- `timer.js`: Sistem countdown game yang dapat dikontrol secara dinamis.
- `ui.js`: Controller khusus untuk manipulasi DOM, rendering kartu, dan update statistik secara realtime.
- `storage.js`: Mengelola penyimpanan skor tertinggi (high score) ke LocalStorage browser.
- `shuffle.js`: Implementasi algoritma Fisher-Yates untuk pengacakan kartu yang adil.
- `constants.js`: Berisi data statis seperti nama wisata Majalengka dan konfigurasi global lainnya.
- `utils.js`: Fungsi pembantu (helpers) untuk seleksi DOM dan utilitas lainnya.

---

## Fitur Unggulan
1. **Modular Architecture**: Kode dipisah berdasarkan tanggung jawab (Separation of Concerns).
2. **Dynamic Grid**: Ukuran arena bermain berubah sesuai tingkat kesulitan yang dipilih.
3. **Advanced Scoring**: Skor dipengaruhi oleh sisa waktu dan combo multiplier.
4. **Professional UI**: Desain minimalis dengan animasi yang halus dan responsif.
