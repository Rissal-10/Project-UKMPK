# 🚀 PANDUAN SETUP LENGKAP - Portal Berita Laravel

## ⚡ Quick Start (5 Menit)

### Langkah 1: Setup Database di .env
Buka file `.env` dan update konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=berita_ukmpk
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 2: Preview Struktur Database
Database akan memiliki 4 tabel utama:
- **users** - Akun admin & editor
- **categories** - Kategori berita
- **articles** - Artikel/berita
- **comments** - Komentar pembaca

### Langkah 3: Instalasi Lengkap
Copy-paste commands di bawah satu per satu ke terminal dari folder project:

```bash
# 1. Install dependencies
composer install
npm install

# 2. Generate app key (jika belum)
php artisan key:generate

# 3. Jalankan migrations
php artisan migrate

# 4. Jalankan seeders (untuk data dummy)
php artisan db:seed

# 5. Link storage untuk upload files
php artisan storage:link

# 6. Build assets (terminal baru)
npm run dev

# 7. Jalankan development server (terminal lain)
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

---

## 📝 Apa yang Sudah Disiapkan

### ✅ Database & Models
- [x] User Model dengan role (admin/editor)
- [x] Article Model dengan relationships
- [x] Category Model
- [x] Comment Model
- [x] Semua migrations siap pakai
- [x] Seeder data dummy

### ✅ Controllers (10 file)
- [x] `AuthController` - Login/Logout
- [x] `ArticleController` - Public articles & comments
- [x] `Admin/DashboardController` - Admin dashboard
- [x] `Admin/ArticleController` - CRUD articles
- [x] `Admin/CategoryController` - CRUD categories
- [x] `Admin/CommentController` - Moderate comments

### ✅ Security & Authentication
- [x] AdminMiddleware - Proteksi route admin
- [x] EditorMiddleware - Proteksi route editor
- [x] Role-based access control
- [x] Password hashing

### ✅ Routes (20+ endpoint)
- [x] Public routes (home, detail, category)
- [x] Auth routes (login, logout)
- [x] Admin routes (protected with middleware)

### ✅ Views (14 Blade templates)
**Public:**
- [x] `articles/index.blade.php` - Halaman home
- [x] `articles/show.blade.php` - Detail artikel
- [x] `articles/category.blade.php` - Artikel per kategori
- [x] `auth/login.blade.php` - Login page

**Admin:**
- [x] `admin/dashboard.blade.php` - Dashboard
- [x] `admin/articles/index.blade.php` - List artikel
- [x] `admin/articles/create.blade.php` - Buat artikel
- [x] `admin/articles/edit.blade.php` - Edit artikel
- [x] `admin/categories/index.blade.php` - List kategori
- [x] `admin/categories/create.blade.php` - Buat kategori
- [x] `admin/categories/edit.blade.php` - Edit kategori
- [x] `admin/comments/index.blade.php` - Moderasi komentar

**Layouts:**
- [x] `layouts/app.blade.php` - Layout publik
- [x] `layouts/admin.blade.php` - Layout admin

### ✅ Styling
- [x] Tailwind CSS (via npm/vite)
- [x] Responsive design (mobile/tablet/desktop)
- [x] Modern UI dengan emoji icons

---

## 🔐 Login Credentials (Ready to Use)

### Admin Account
```
Username: admin
Password: admin123
```
**Akses:** Semua fitur admin (CRUD articles, categories, moderate comments)

### Editor Account
```
Username: editor
Password: editor123
```
**Akses:** CRUD artikel milik sendiri, moderate comments

---

## 📊 Sample Data Included

Seeder otomatis akan membuat:
- ✅ 2 user account (admin + editor)
- ✅ 7 kategori (Politik, Teknologi, Olahraga, Bisnis, Hiburan, Kesehatan, Pendidikan)
- ✅ 6 sample articles dengan berbagai kategori

---

## 🗂️ File Structure Overview

```
project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php ✨
│   │   │   ├── ArticleController.php ✨
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php ✨
│   │   │       ├── ArticleController.php ✨
│   │   │       ├── CategoryController.php ✨
│   │   │       └── CommentController.php ✨
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php ✨
│   │       └── EditorMiddleware.php ✨
│   ├── Models/
│   │   ├── User.php ✨
│   │   ├── Article.php ✨
│   │   ├── Category.php ✨
│   │   └── Comment.php ✨
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   │   ├── *_create_users_table.php ✨
│   │   ├── *_create_categories_table.php ✨
│   │   ├── *_create_articles_table.php ✨
│   │   └── *_create_comments_table.php ✨
│   └── seeders/
│       ├── UserSeeder.php ✨
│       ├── CategorySeeder.php ✨
│       ├── ArticleSeeder.php ✨
│       └── DatabaseSeeder.php ✨
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php ✨
│   │   │   └── admin.blade.php ✨
│   │   ├── articles/
│   │   │   ├── index.blade.php ✨
│   │   │   ├── show.blade.php ✨
│   │   │   └── category.blade.php ✨
│   │   ├── auth/
│   │   │   └── login.blade.php ✨
│   │   └── admin/
│   │       ├── dashboard.blade.php ✨
│   │       ├── articles/ (4 files) ✨
│   │       ├── categories/ (3 files) ✨
│   │       └── comments/ (1 file) ✨
│   ├── css/
│   │   └── app.css (Tailwind ready)
│   └── js/
│       ├── app.js
│       └── bootstrap.js
├── routes/
│   ├── web.php ✨ (Updated dengan semua routes)
│   └── console.php
├── config/
│   ├── app.php
│   ├── auth.php (Ready)
│   ├── database.php
│   └── ... (other configs)
├── bootstrap/
│   └── app.php ✨ (Updated dengan middleware aliases)
├── public/
│   ├── index.php
│   └── storage → symlink
├── storage/
│   ├── app/public/ (untuk upload articles)
│   ├── logs/
│   └── framework/
├── .env.example (Copy ke .env dan update DB config)
├── .gitignore
├── composer.json
├── package.json
├── README.md
├── README_BERITA.md ✨ (Dokumentasi lengkap)
└── vite.config.js

✨ = File baru atau sudah diupdate
```

---

## ⚙️ Environment Setup

### File .env Requirements
```env
APP_NAME="Berita News"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=berita_ukmpk
DB_USERNAME=root
DB_PASSWORD=

# Optional but recommended
APP_DEBUG=true
LOG_CHANNEL=single
```

---

## 🎯 Testing Checklist

Setelah semua command dijalankan, testing ini untuk pastikan semuanya bekerja:

- [ ] Buka http://localhost:8000 - Halaman home loading dengan berita
- [ ] Klik kategori - Filter berita per kategori bekerja
- [ ] Klik artikel - Detail artikel tampil dengan benar
- [ ] Form komentar - Bisa input komentar (pending approval)
- [ ] Login page - http://localhost:8000/login aktif
- [ ] Login admin - username: `admin`, password: `admin123`
- [ ] Dashboard - Statistik muncul dengan benar
- [ ] Buat artikel - Form bekerja, article simpan ke DB
- [ ] Edit artikel - Update konten artikel bekerja
- [ ] CRUD kategori - Hanya admin bisa (editor tidak bisa akses)
- [ ] Moderasi komentar - Approve/Reject/Delete bekerja
- [ ] Editor mode - Login dengan editor, hanya lihat artikel sendiri
- [ ] Responsive - Cek mobile view (buka dengan Chrome DevTools)

---

## 🐛 Troubleshooting

### Error: "SQLSTATE[HY000]: General error: 1030 Got error"
**Solusi:** Pastikan MySQL sudah running dan database sudah dibuat
```bash
# Manual create database
mysql -u root -p
CREATE DATABASE berita_ukmpk;
exit
# Kemudian jalankan migrate lagi
php artisan migrate
```

### Error: "Class 'App\Models\User' not found"
**Solusi:** Pastikan composer install sudah dijalankan
```bash
composer install
php artisan migrate:refresh --seed
```

### Error: "Target class [AuthController] does not exist"
**Solusi:** Pastikan route di routes/web.php sudah benar dan controller import sudah ada

### Error: "The storage path ... does not exist or is not writable"
**Solusi:** 
```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache

# Windows (run as administrator)
php artisan storage:link
```

### Tailwind CSS tidak loading
**Solusi:**
```bash
npm run dev
# atau untuk production
npm run build
```

### Pagination tidak tampil
**Solusi:** Sudah built-in, akan tampil otomatis saat data > 10 items

---

## 📦 Production Deployment

Sebelum deploy ke production:

1. **Update .env**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Build assets**
   ```bash
   npm run build
   ```

3. **Cache config**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. **Optimize composer**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

---

## 🎓 Learning Resources

File-file penting untuk dipelajari:

1. **Routes:** `routes/web.php` - Definisi semua endpoint
2. **Auth:** `app/Http/Controllers/AuthController.php` - Login logic
3. **Models:** `app/Models/Article.php` - Eloquent relationships
4. **Middleware:** `app/Http/Middleware/AdminMiddleware.php` - Authorization logic
5. **Views:** `resources/views/layouts/app.blade.php` - Layout template

---

## 💡 Tips & Tricks

- **Add new category:** Admin → Kategori → Tambah
- **Publish article:** Edit → Status: "Dipublikasikan" → Simpan
- **Feature article:** Edit → Toggle is_featured (soon feature)
- **Bulk operations:** Extend controllers dengan bulk actions
- **Custom validation:** Update request validation di controllers
- **Email notifications:** Tambahkan mailable untuk artikel & comments

---

## 📞 Support

Jika ada error atau pertanyaan:
1. Read error message carefully
2. Check .env configuration
3. Verify database connection
4. Check routes/controllers import
5. Clear Laravel cache: `php artisan cache:clear`

---

**Ready to Rock! 🎉 Portal Berita Anda siap digunakan!**

Start by running:
```bash
npm run dev &
php artisan serve
```

Then visit: http://localhost:8000 🚀
