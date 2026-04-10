# 📰 Portal Berita Laravel

Aplikasi web portal berita berbasis Laravel dengan fitur publik dan admin management.

## 🎯 Fitur Utama

### 👥 Fitur Publik (Tanpa Login)
- Halaman home dengan daftar berita terbaru dan berita unggulan
- Filter berita per kategori
- Halaman detail artikel dengan konten lengkap
- Informasi penulis dan kategori artikel
- Form komentar di halaman detail artikel
- Tampilan responsif dengan Tailwind CSS

### 🔐 Fitur Admin & Editor (Dengan Login)
- Autentikasi login dengan username dan password
- Role-based access control (Admin & Editor)
- Dashboard dengan statistik:
  - Total artikel (dipublikasikan & draft)
  - Total kategori
  - Total komentar
  - Artikel dan komentar terbaru

#### Admin Features
- CRUD lengkap artikel
- CRUD lengkap kategori
- Moderasi komentar (lihat, setujui, tolak, hapus)
- Lihat semua artikel dari semua penulis

#### Editor Features
- CRUD artikel milik sendiri
- Tidak bisa kelola kategori
- Moderasi komentar (lihat, setujui, tolak, hapus)
- Hanya lihat artikel milik sendiri

## 🛠️ Tech Stack

- **Framework**: Laravel 11
- **Database**: MySQL
- **Frontend**: Blade Templating Engine + Tailwind CSS
- **Authentication**: Laravel Built-in Auth
- **ORM**: Eloquent

## 📋 Database Schema

### Users Table
- id, name, username, password, role (admin/editor), timestamps

### Categories Table
- id, name, slug, timestamps

### Articles Table
- id, title, slug, content, thumbnail, status (draft/published), user_id, category_id, is_featured, timestamps

### Comments Table
- id, article_id, name, email, body, is_approved, timestamps

## 🚀 Cara Menjalankan

### 1. Prerequisites
- PHP 8.1 atau lebih tinggi
- Composer
- MySQL Server
- Node.js (untuk Vite)

### 2. Setup Database

```bash
# Edit file .env dan set konfigurasi database Anda
# DATABASE_DB_HOST=localhost
# DATABASE_DB_USERNAME=root
# DATABASE_DB_PASSWORD=
# DATABASE_DB_DATABASE=berita_ukmpk

# Jalankan migration
php artisan migrate

# Jalankan seeder untuk data dummy
php artisan db:seed
```

### 3. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Generate app key (jika belum ada di .env)
php artisan key:generate
```

### 4. Konfigurasi Filesystem
```bash
# Link storage untuk public files
php artisan storage:link
```

### 5. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 6. Jalankan Server

```bash
# Develop server (di terminal terpisah)
php artisan serve

# Aplikasi akan berjalan di http://localhost:8000
```

## 📱 Default Login Credentials

### Admin
- Username: `admin`
- Password: `admin123`

### Editor
- Username: `editor`
- Password: `editor123`

## 📂 Struktur File

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── ArticleController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── ArticleController.php
│   │   │       ├── CategoryController.php
│   │   │       └── CommentController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── EditorMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── Article.php
│       ├── Category.php
│       └── Comment.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php (publik)
│   │   │   └── admin.blade.php (admin)
│   │   ├── articles/
│   │   ├── admin/
│   │   └── auth/
│   ├── css/
│   │   └── app.css (Tailwind)
│   └── js/
└── routes/
    └── web.php
```

## 🔑 Key Features

### Slug Generation
- Slug untuk artikel dan kategori di-generate otomatis dari nama
- Slug bersifat unik untuk mencegah konflik

### Role-Based Access
- Middleware `admin` dan `editor` melindungi route-specific
- Editor hanya bisa edit artikel miliknya sendiri
- Admin punya akses penuh

### Comment Moderation
- Komentar baru default pending approval
- Admin dan Editor bisa approve/reject komentar
- Hanya approved comments yang tampil di publik

### Responsive Design
- Semua halaman responsive untuk mobile, tablet, desktop
- Menggunakan Tailwind CSS utility classes
- Modern UI dengan icon emoji

## 🔧 Troubleshooting

### Permission Error pada Folder storage
```bash
chmod -R 775 storage bootstrap/cache
```

### Database Connection Error
- Pastikan MySQL running
- Double-check .env DATABASE_* configuration
- Jalankan `php artisan migrate` kembali

### Tailwind CSS Tidak Loaded
```bash
npm run dev
# atau
npm run build
```

### Thumbnail Tidak Tampil
```bash
# Ensure storage symlink exists
php artisan storage:link
```

## 📝 Notes

- Semua file migration dan seeder sudah disiapkan
- Database seeded dengan sample data untuk testing
- Ready untuk production dengan minimal configuration
- Email validation tersedia di form komentar

## 👨‍💻 Dikembangkan Dengan

- Laravel Eloquent untuk database relationships
- Blade templating untuk dynamic content
- Tailwind CSS untuk modern styling
- Laravel Authorization untuk role-based access

---

**Selamat menggunakan Portal Berita! 📰**
