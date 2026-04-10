# ⚡ QUICK REFERENCE - Portal Berita UKMPK

## 🚀 GET STARTED (Copy-Paste)

```bash
# 1. Setup database di .env
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 2. Install & Setup (jalankan satu-satu)
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link

# 3. Run (dua terminal)
# Terminal 1:
npm run dev

# Terminal 2:
php artisan serve
```

**URL:** http://localhost:8000

---

## 🔑 LOGIN CREDENTIALS

```
Admin:
  Username: admin
  Password: admin123

Editor:
  Username: editor
  Password: editor123
```

---

## 📍 IMPORTANT URLS

| Halaman | URL |
|---------|-----|
| Home | `http://localhost:8000/` |
| Login | `http://localhost:8000/login` |
| Admin Dashboard | `http://localhost:8000/admin/dashboard` |
| Manage Articles | `http://localhost:8000/admin/articles` |
| Manage Categories | `http://localhost:8000/admin/categories` |
| Moderate Comments | `http://localhost:8000/admin/comments` |

---

## 📂 KEY FILES

| File | Purpose |
|------|---------|
| `routes/web.php` | Semua routes |
| `app/Http/Controllers/` | Controllers |
| `app/Models/` | Database models |
| `resources/views/` | All templates |
| `database/migrations/` | Database schema |
| `database/seeders/` | Sample data |
| `app/Http/Middleware/` | Authorization |

---

## 🔐 ROLES & PERMISSIONS

### Admin
- ✅ CRUD Articles (semua)
- ✅ CRUD Categories
- ✅ Moderate Comments
- ✅ Access Dashboard

### Editor
- ✅ CRUD Articles (milik sendiri saja)
- ✅ Moderate Comments
- ✅ Access Dashboard
- ❌ Tidak bisa manage Categories

### Public User
- ✅ Lihat berita
- ✅ Filter per kategori
- ✅ Kirim komentar (pending)
- ❌ Tidak bisa akses admin

---

## 🎯 FEATURES CHECKLIST

### Public Site
- [x] Home page dengan featured & latest news
- [x] Category filtering
- [x] Article detail page
- [x] Comment form
- [x] Responsive mobile design

### Admin Functions
- [x] Login/Logout
- [x] Dashboard
- [x] Create article
- [x] Edit article (own/all)
- [x] Delete article
- [x] Create category
- [x] Edit category
- [x] Delete category
- [x] Manage comments
- [x] Approve/Reject comments

---

## 🛠️ COMMON COMMANDS

```bash
# Development
php artisan serve              # Start server
npm run dev                   # Start Vite watch

# Database
php artisan migrate           # Run migrations
php artisan db:seed          # Seed data
php artisan migrate:refresh   # Reset & seed

# Cache
php artisan cache:clear      # Clear cache
php artisan view:clear       # Clear view cache

# Production
npm run build                # Build assets
php artisan optimize         # Optimize app
```

---

## 📊 SAMPLE DATA INCLUDED

- ✅ 2 Users (admin + editor)
- ✅ 7 Categories
- ✅ 6 Articles
- ✅ Ready for testing

---

## 🐛 IF SOMETHING GOES WRONG

```bash
# Clear everything and start fresh
php artisan cache:clear
php artisan view:clear
php artisan migrate:refresh --seed

# If MySQL connection fails
# - Check .env DB settings
# - Make sure MySQL is running
# - Verify username/password

# If assets not showing
npm run dev
# or
npm run build

# If storage link missing
php artisan storage:link
```

---

## 💡 TIPS

- Admin login untuk test full features
- Editor login untuk test role limitations
- Try comment moderation
- Upload thumbnail saat create/edit article
- Check responsive design di mobile

---

## 📚 DOCUMENTATION FILES

- `SETUP_LENGKAP.md` - Complete setup guide
- `README_BERITA.md` - Feature documentation
- `FILE_CHECKLIST.md` - All files created

---

**Questions? Check the documentation files! ✨**
