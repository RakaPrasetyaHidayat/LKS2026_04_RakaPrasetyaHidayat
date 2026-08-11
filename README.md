# Smart UMKM Catalog

Aplikasi fullstack server-side untuk katalog produk UMKM Majalengka, dibangun dengan Laravel 13, Blade, Tailwind CSS, dan REST API yang lengkap.

![Version](https://img.shields.io/badge/version-1.0.0-brightgreen)
![Laravel](https://img.shields.io/badge/Laravel-13-brightgreen)
![PHP](https://img.shields.io/badge/PHP-8.3+-blue)

## 🎯 Fitur Utama

✅ **Admin Dashboard** - Dashboard modern dengan statistik produk & kategori
✅ **CRUD Produk** - Create, Read, Update, Delete dengan soft delete support
✅ **CRUD Kategori** - Manajemen kategori dengan relasi produk
✅ **Upload Gambar** - Upload dan management foto produk
✅ **REST API Lengkap** - API endpoints untuk semua operasi CRUD
✅ **Authentication** - Laravel Sanctum untuk API + Session untuk Web
✅ **Search & Filter** - Pencarian, filter kategori, sorting produk
✅ **Pagination** - Pagination UI yang user-friendly
✅ **Soft Delete** - Soft delete dengan trash management & restore
✅ **Responsive Design** - UI responsive untuk semua device
✅ **Clean Architecture** - Repository Pattern + Service Layer

## 🛠 Teknologi Stack

### Backend
- **Laravel 13** - Framework PHP modern
- **PHP 8.3+** - Runtime environment
- **MySQL** - Database engine
- **Eloquent ORM** - Object-Relational Mapping

### Frontend
- **Blade** - Server-side template engine
- **Tailwind CSS** - Utility-first CSS framework

### Architecture
- **Repository Pattern** - Data layer abstraction
- **Service Layer** - Business logic
- **Form Requests** - Request validation
- **API Resources** - Response standardization
- **Laravel Sanctum** - Token-based API auth

## 📦 Setup Singkat

### Prasyarat
- PHP 8.3+
- MySQL
- Composer
- Node.js & npm

### Install & Jalankan
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Edit file `.env` untuk koneksi database:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_umkm_catalog
DB_USERNAME=root
DB_PASSWORD=Raka@123
```

Lalu jalankan:
```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run dev
php artisan serve --host=0.0.0.0 --port=8000
```

Buka `http://localhost:8000`.

### Default akun admin
```
Email: admin@example.com
Password: password
```

### Docker / Render
Project sudah menyertakan `Dockerfile` dan `.dockerignore`.
Pada Render, gunakan build command default dan pastikan service menjalankan `php artisan serve --host=0.0.0.0 --port=$PORT`.

## 🔧 Catatan singkat
- Pastikan `storage` tersambung dengan `php artisan storage:link`
- Jika ingin ulang seed data, gunakan `php artisan migrate:fresh --seed`
- Route admin pendek: `/admin` akan redirect ke dashboard admin

## 🔐 Admin tambahan untuk testing
```
Email: devadmin@example.com
Password: Raka@123
```

## 📁 Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Web admin controllers
│   │   ├── Api/            # API controllers
│   │   └── Auth/           # Authentication controllers
│   ├── Requests/           # Form request validation
│   ├── Resources/          # API resources
│   └── Middleware/         # Custom middleware
├── Models/                 # Eloquent models
├── Services/               # Service classes (business logic)
├── Repositories/           # Repository classes (data layer)
└── Interfaces/             # Service interfaces

database/
├── migrations/             # Database migrations
├── factories/              # Model factories for testing
└── seeders/                # Database seeders

resources/
├── css/                    # Tailwind CSS
├── js/                     # JavaScript
└── views/
    ├── layouts/            # Layout templates
    ├── admin/              # Admin panel views
    ├── auth/               # Auth views
    └── components/         # Reusable components

routes/
├── web.php                 # Web routes (admin panel)
└── api.php                 # API routes
```

## 🔗 Routes Guide

### Web Routes (Admin Panel)

```
GET  /.                        Home/Login redirect
GET  /login                    Login page
POST /login                    Process login
POST /logout                   Process logout

// Protected Routes (require auth:admin)
GET  /admin/dashboard          Dashboard
GET  /admin/categories         Category list
GET  /admin/categories/create  Category create form
POST /admin/categories         Store category
GET  /admin/categories/{id}/edit    Edit form
PUT  /admin/categories/{id}    Update category
DELETE /admin/categories/{id}  Delete category

GET  /admin/products           Product list
GET  /admin/products/create    Product create form
POST /admin/products           Store product
GET  /admin/products/{id}/edit Edit form
PUT  /admin/products/{id}      Update product
DELETE /admin/products/{id}    Delete product (soft delete)
GET  /admin/products/trash     Trash list
POST /admin/products/{id}/restore   Restore from trash
DELETE /admin/products/{id}/force-delete   Permanent delete
```

### API Routes

#### Authentication (Public)
```http
POST /api/auth/login                      # Login
GET  /api/auth/me (auth:sanctum)          # Get current user
POST /api/auth/logout (auth:sanctum)      # Logout
```

#### Products (Public)
```http
GET  /api/products                        # List products
GET  /api/products/{id}                   # Get product
GET  /api/products/slug/{slug}            # Get product by slug

Query params:
  ?page=1              # Pagination
  ?limit=15            # Items per page
  ?search=keyword      # Search by name/description
  ?category=id         # Filter by category
  ?sort=latest         # Sort: latest, oldest, price_asc, price_desc
  ?active=1            # Filter active products
```

#### Products (Protected - auth:sanctum)
```http
POST   /api/products                      # Create product
PUT    /api/products/{id}                 # Update product
DELETE /api/products/{id}                 # Delete product (soft delete)

GET    /api/products/trash                # Get trashed products
POST   /api/products/{id}/restore         # Restore product
```

#### Categories (Public)
```http
GET  /api/categories                      # List categories
GET  /api/categories/{id}                 # Get category
GET  /api/categories/slug/{slug}          # Get category by slug
```

#### Categories (Protected - auth:sanctum)
```http
POST   /api/categories                    # Create category
PUT    /api/categories/{id}               # Update category
DELETE /api/categories/{id}               # Delete category
```

## 🤖 AI Integration (Gemini)

Sistem ini terintegrasi dengan Google Gemini API untuk fitur pembuatan deskripsi cerdas, optimasi SEO, chatbot, rekomendasi kategori, dan copywriting marketing.

### 🔑 Cara Setup API Key Gemini
1. Buka [Google AI Studio](https://aistudio.google.com/)
2. Login dengan akun Google Anda
3. Klik tombol **Get API key** atau **Create API key**
4. Salin API key yang telah dibuat
5. Buka file `.env` di project ini
6. Tambahkan konfigurasi berikut:
   ```env
   GEMINI_API_KEY=KODE_API_KEY_ANDA_DISINI
   GEMINI_MODEL=gemini-2.0-flash
   ```
7. Pastikan cache konfigurasi di-clear jika sedang dalam mode staging/production:
   ```bash
   php artisan config:clear
   ```

### 🧪 Testing Endpoint AI
Berikut adalah contoh testing via Endpoint AI:

**Generate Description (`POST /api/ai/generate-description`)**
```bash
curl -X POST http://localhost:8000/api/ai/generate-description \
  -H "Content-Type: application/json" \
  -d '{
    "product_name": "Kripik Pisang Manis",
    "category": "Makanan Ringan",
    "keywords": "Keripik, Manis, Renyah"
  }'
```

**Contoh Response Sukses**
```json
{
  "success": true,
  "message": "Deskripsi produk berhasil dibuat",
  "data": {
    "description": "Kripik Pisang Manis khas ini hadir dengan kelezatan renyah yang akan memanjakan lidah Anda. Cocok dinikmati bersama...."
  }
}
```

**Contoh Response Error (API Key Salah/Quota)**
```json
{
  "success": false,
  "message": "Konfigurasi AI tidak valid. Hubungi administrator.",
  "errors": {
    "ai": ["Invalid Gemini API key. Please check your GEMINI_API_KEY configuration."]
  }
}
```

## 📊 Database Schema

### Admins (Auth Table)
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(255) | Admin name |
| email | VARCHAR(255) | Unique email |
| password | VARCHAR(255) | Hashed password |
| remember_token | VARCHAR(100) | Remember me token |
| timestamps | | created_at, updated_at |

### Categories
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(255) | Category name |
| slug | VARCHAR(255) | Unique slug |
| timestamps | | created_at, updated_at |

### Products
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT UNSIGNED | Primary key |
| category_id | BIGINT UNSIGNED | Foreign key to categories |
| name | VARCHAR(255) | Product name |
| slug | VARCHAR(255) | Unique slug |
| description | LONGTEXT | Product description |
| price | DECIMAL(12,2) | Price in Rupiah |
| stock | INT | Quantity in stock |
| image | VARCHAR(255) | Image path |
| is_active | TINYINT(1) | Active status |
| timestamps | | created_at, updated_at |
| deleted_at | TIMESTAMP | Soft delete timestamp |

## 🔄 Model Relationships

```php
// Category -> Products (One to Many)
Category::find(1)->products;

// Product -> Category (Many to One)
Product::find(1)->category;
```

## 📋 Validation Rules

### Category
```
name:  required|string|max:255
slug:  required|string|max:255|unique:categories,slug
```

### Product
```
category_id: required|exists:categories,id
name:        required|string|max:255
slug:        required|string|max:255|unique:products,slug
description: required|string
price:       required|numeric|min:0
stock:       required|integer|min:0
image:       required|image|mimes:jpg,jpeg,png|max:2048 (create)
             nullable|image|mimes:jpg,jpeg,png|max:2048 (update)
is_active:   required|boolean
```

## 📤 File Upload

- **Location**: `storage/app/public/products`
- **Types**: JPG, JPEG, PNG
- **Max Size**: 2MB
- **Naming**: Random 40 character string + extension
- **URL**: `/storage/products/filename.ext`

## 📝 API Response Format

### Success Response
```json
{
  "success": true,
  "message": "Success message",
  "data": [],
  "meta": {
    "total": 50,
    "per_page": 15,
    "current_page": 1,
    "last_page": 4,
    "from": 1,
    "to": 15
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": {
    "field": ["Error detail 1", "Error detail 2"]
  }
}
```

## 🚀 API Testing Examples

### Using cURL

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'

# List Products
curl http://localhost:8000/api/products?limit=10

# Create Product (requires token)
curl -X POST http://localhost:8000/api/products \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "category_id=1" \
  -F "name=Kopi Arabika" \
  -F "slug=kopi-arabika" \
  -F "description=Kopi pilihan berkualitas" \
  -F "price=50000" \
  -F "stock=100" \
  -F "image=@image.jpg" \
  -F "is_active=1"
```

### Using Postman

1. Import collection
2. Set `{{base_url}}` to `http://localhost:8000/api`
3. Use POST /auth/login to get token
4. Add Bearer token to Authorization header
5. Test endpoints

## 🛡️ Security Features

✅ CSRF Protection on forms
✅ SQL Injection Prevention (Eloquent ORM)
✅ Password Hashing (Bcrypt)
✅ Authentication Guards (web, api)
✅ Authorization Middleware
✅ Input Validation (Form Requests)
✅ Image Type/Size Validation
✅ Proper Error Handling

## ⚡ Performance

✅ Query Optimization (Eager loading)
✅ Pagination for large datasets
✅ Asset Minification (Vite)
✅ Caching strategies
✅ Database Indexing
✅ Lazy Loading where appropriate

## 📚 Development Commands

```bash
# Migrate
php artisan migrate
php artisan migrate:fresh
php artisan migrate:fresh --seed

# Seeding
php artisan db:seed
php artisan db:seed --class=CategorySeeder

# Cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Testing
php artisan test

# Code Formatting
php artisan pint

# Generate Models/Migrations
php artisan make:model Category -m
php artisan make:controller Admin/CategoryController
php artisan make:request CategoryRequest
```

## 🐛 Troubleshooting

### Database Connection Error
```bash
# Check .env credentials
# Ensure MySQL is running
# Create database: CREATE DATABASE smart_umkm_catalog;
```

### Storage Permission Issues
```bash
chmod -R 775 storage bootstrap/cache
php artisan storage:link
```

### Composer Issues
```bash
composer update
composer dump-autoload
```

### Cache Issues
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📈 Deployment

### Production Checklist
- [ ] APP_ENV=production
- [ ] APP_DEBUG=false
- [ ] Secure APP_KEY
- [ ] Configure database
- [ ] Run migrations
- [ ] Link storage
- [ ] Set file permissions
- [ ] Enable HTTPS
- [ ] Configure error logging
- [ ] Backup database

## 📞 Support & Documentation

- 📖 [Laravel Docs](https://laravel.com/docs)
- 🔍 [Laravel API Reference](https://laravel.com/api/13.x/)
- 🎓 [Laracasts Tutorials](https://laracasts.com)

## 📄 License

MIT License - See LICENSE file for details

---

**Smart UMKM Catalog** - Solusi katalog modern untuk UMKM Majalengka

Version: 1.0.0 | Updated: May 2026

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
