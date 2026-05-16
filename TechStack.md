# Smart Umkm catalog - Technical Stack & Documentation

## 🚀 Overview
**Smart Umkm catalog** adalah platform katalog digital modern yang dirancang untuk mendigitalisasi produk UMKM dengan dukungan kecerdasan buatan (Gemini AI). Aplikasi ini dibangun dengan standar keamanan tinggi, performa optimal, dan desain minimalist yang premium.

## 🛠 Tech Stack
- **Backend**: Laravel 13 (PHP 8.3)
- **Frontend**: Tailwind CSS, Alpine.js, Blade Templating
- **Database**: MySQL 8.0
- **AI Engine**: Google Gemini 2.0 Flash
- **API Standards**: RESTful API with Sanctum Authentication

---

## 📂 Struktur Folder & Fungsi File

### 1. Business Logic (App/Services)
Layer ini menangani logika bisnis aplikasi agar Controller tetap bersih.
- `AIService.php`: Menangani integrasi dengan Gemini AI (Deskripsi, SEO, Captions, Search).
- `GeminiService.php`: Implementasi provider API Gemini menggunakan Guzzle/Http Client.
- `ProductService.php`: Logika CRUD Produk, termasuk pengelolaan gambar (upload/delete) dan slugging.
- `CategoryService.php`: Manajemen kategori dan relasi produk.

### 2. Data Access (App/Repositories)
Layer abstraksi untuk interaksi dengan database (Eloquent).
- `BaseRepository.php`: Abstraksi dasar CRUD untuk repositori lainnya.
- `ProductRepository.php`: Query spesifik produk (pencarian, filter kategori, sorting).
- `CategoryRepository.php`: Query kategori dan penghitungan jumlah produk.

### 3. API Controllers (App/Http/Controllers/Api)
Endpoint untuk komunikasi data (JSON).
- `AIController.php`: Endpoint untuk fitur pintar AI (Search, Chat, Generator).
- `ProductController.php`: Endpoint CRUD Produk (GET, POST, PUT, PATCH, DELETE).
- `CategoryController.php`: Endpoint CRUD Kategori.
- `AuthController.php`: Endpoint autentikasi admin (Login, Logout, Me).

### 4. Security & Validation (App/Http/Requests)
Memastikan data yang masuk aman dari SQL Injection dan XSS.
- `ProductRequest.php`: Validasi input produk (Slug unik, tipe gambar, sanitasi teks).
- `CategoryRequest.php`: Validasi input kategori.
- `AISearchRequest.php`: Validasi query pencarian cerdas.

### 5. Data Models & Database (App/Models & Database)
- `Product.php`: Model utama dengan relasi ke Category dan fitur Soft Deletes.
- `Category.php`: Model pengelompokan produk.
- `Admin.php`: Model untuk autentikasi pengelola dashboard.
- `Migrations`: File skema database (admins, categories, products, sessions).
- `Seeders`: File pengisian data awal untuk mempermudah testing.

### 6. Views & Frontend (Resources/Views)
- `home.blade.php`: Katalog publik dengan fitur pencarian AI & chatbot.
- `product-detail.blade.php`: Halaman detail produk dengan analisis AI.
- `layouts/app.blade.php`: Layout utama admin dengan branding "Smart Umkm catalog".
- `admin/dashboard.blade.php`: Ringkasan statistik dan manajemen data.
- `admin/products/`: View manajemen produk (create, edit, trash).
- `admin/categories/`: View manajemen kategori.

### 7. Helper & Core (App/Http/Resources & Requests)
- `ProductResource.php`: Transformasi data produk untuk JSON API.
- `CategoryResource.php`: Transformasi data kategori.
- `ProductRequest.php`: Validasi ketat input produk (mendukung partial update PATCH).
- `CategoryRequest.php`: Validasi input kategori.

---

## 📡 API Documentation Standards
Semua API endpoint dirancang untuk bebas error dan mendukung metode HTTP standar:

| Method | Endpoint | Fungsi | Auth |
| :--- | :--- | :--- | :--- |
| **GET** | `/api/products` | Mengambil semua produk aktif | No |
| **GET** | `/api/products/{id}` | Detail produk berdasarkan ID | No |
| **POST** | `/api/products` | Membuat produk baru | Yes |
| **PUT/PATCH** | `/api/products/{id}` | Memperbarui data produk | Yes |
| **DELETE** | `/api/products/{id}` | Menghapus produk (Soft Delete) | Yes |
| **POST** | `/api/ai/search` | Pencarian produk berbasis AI | No |
| **POST** | `/api/ai/chat` | Chatbot asisten UMKM | No |

### Fitur Keamanan API:
- **Rate Limiting**: Maksimal 60 request/menit untuk API umum dan 5 request/menit untuk AI.
- **Sanitization**: Otomatis membersihkan tag HTML berbahaya pada input teks.
- **Error Handling**: Format error JSON yang konsisten untuk memudahkan integrasi frontend.

---

## 🎨 Branding Constraints
- **Nama Aplikasi**: Smart Umkm catalog.
- **Logo**: Desain minimalist berbasis teks (tanpa ikon logo eksternal).
- **Warna**: Putih gading (White Cream) dengan aksen Soft Blue & Dark Blue.
- **Aset**: Semua gambar dan media bersifat lokal (tidak mengambil dari internet).

---
**Last Updated**: 2026-05-16
**Status**: Production Ready & Secure
