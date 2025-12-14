# Checkpoint Progress SmartFlood

## ✅ Checkpoint 1: Setup Awal (COMPLETED)

- [x] Project Laravel baru dengan nama `smartflood` dibuat
- [x] Database MySQL `smartflood` dikonfigurasi
- [x] Migration dasar dijalankan
- [x] Application key di-generate

**File yang dibuat:**
- Project Laravel di `/smartflood`
- Konfigurasi database di `.env`

## ✅ Checkpoint 2: Autentikasi & Role Management (COMPLETED)

- [x] Sistem login dan register dibuat
- [x] Kolom `role` ditambahkan ke tabel users (default: 'user')
- [x] Seeder untuk admin dan user dibuat
- [x] Middleware AdminMiddleware dibuat
- [x] AuthController dengan login, register, logout

**File yang dibuat/dimodifikasi:**
- `database/migrations/2025_12_14_125055_add_role_to_users_table.php`
- `database/seeders/UserSeeder.php`
- `app/Http/Controllers/AuthController.php`
- `app/Http/Middleware/AdminMiddleware.php`
- `app/Models/User.php` (ditambahkan role dan HasApiTokens)
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`

**Akun Default:**
- Admin: admin@smartflood.com / admin123
- User: user@smartflood.com / user123

## ✅ Checkpoint 3: Dashboard (COMPLETED)

- [x] Dashboard berbeda untuk admin dan user
- [x] Statistik untuk admin (total laporan, lokasi, risiko tinggi)
- [x] Statistik untuk user (total laporan sendiri)
- [x] Tabel laporan terbaru

**File yang dibuat:**
- `app/Http/Controllers/DashboardController.php`
- `resources/views/dashboard/admin.blade.php`
- `resources/views/dashboard/user.blade.php`

## ✅ Checkpoint 4: CRUD Lokasi Sensor (COMPLETED)

- [x] Model LokasiSensor dibuat
- [x] Migration untuk tabel lokasi_sensors
- [x] Controller dengan CRUD lengkap
- [x] AJAX implementation (tanpa refresh halaman)
- [x] Hanya admin yang dapat mengakses

**File yang dibuat:**
- `app/Models/LokasiSensor.php`
- `database/migrations/2025_12_14_125059_create_lokasi_sensors_table.php`
- `app/Http/Controllers/LokasiSensorController.php`
- `resources/views/lokasi-sensor/index.blade.php`

**Fitur:**
- Create dengan modal AJAX
- Edit dengan modal AJAX
- Delete dengan AJAX
- Validasi form

## ✅ Checkpoint 5: CRUD Laporan Banjir (COMPLETED)

- [x] Model Laporan dibuat
- [x] Migration untuk tabel laporans
- [x] Controller dengan CRUD lengkap
- [x] Upload file (JPG/PNG/PDF, max 2MB)
- [x] File disimpan di storage/app/public/laporan
- [x] User hanya bisa melihat laporan sendiri
- [x] Admin bisa melihat semua laporan

**File yang dibuat:**
- `app/Models/Laporan.php`
- `database/migrations/2025_12_14_125101_create_laporans_table.php`
- `app/Http/Controllers/LaporanController.php`
- `resources/views/laporan/index.blade.php`
- `resources/views/laporan/create.blade.php`
- `resources/views/laporan/edit.blade.php`
- `resources/views/laporan/show.blade.php`

**Fitur:**
- Upload file bukti dengan validasi
- Tampilkan file di daftar laporan
- Edit dan hapus laporan
- Pembatasan akses berdasarkan role

## ✅ Checkpoint 6: Layout & Navigasi (COMPLETED)

- [x] Layout utama (layouts/main.blade.php)
- [x] Partial navbar (partials/navbar.blade.php)
- [x] CSS styling yang menarik
- [x] Responsive design dengan Bootstrap 5
- [x] Icons dengan Bootstrap Icons

**File yang dibuat:**
- `resources/views/layouts/main.blade.php`
- `resources/views/partials/navbar.blade.php`

**Fitur:**
- Header dengan gradient
- Footer
- Navbar dengan menu dinamis berdasarkan role
- Alert untuk success/error messages
- Styling modern dengan gradient dan shadow

## ✅ Checkpoint 7: RESTful API (COMPLETED)

- [x] API untuk autentikasi (register, login, logout, me)
- [x] API untuk CRUD laporan banjir
- [x] Menggunakan Laravel Sanctum untuk authentication
- [x] Validasi request
- [x] Response JSON yang konsisten

**File yang dibuat:**
- `routes/api.php`
- `app/Http/Controllers/Api/AuthApiController.php`
- `app/Http/Controllers/Api/LaporanApiController.php`

**Endpoints:**
- POST /api/register
- POST /api/login
- POST /api/logout (auth required)
- GET /api/me (auth required)
- GET /api/laporan (auth required)
- POST /api/laporan (auth required)
- GET /api/laporan/{id} (auth required)
- PUT /api/laporan/{id} (auth required)
- DELETE /api/laporan/{id} (auth required)

## ✅ Checkpoint 8: Styling & UI (COMPLETED)

- [x] CSS modern dengan gradient
- [x] Bootstrap 5 untuk responsive design
- [x] Bootstrap Icons untuk icon
- [x] Card design yang menarik
- [x] Table dengan hover effect
- [x] Badge untuk status
- [x] Modal untuk form
- [x] Button dengan icon

**Fitur UI:**
- Gradient background
- Card dengan shadow dan hover effect
- Responsive table
- Modern form design
- Alert messages
- Loading states

## 📋 Routes yang Tersedia

### Web Routes
- GET / - Redirect ke login
- GET /login - Halaman login
- POST /login - Proses login
- GET /register - Halaman register
- POST /register - Proses register
- POST /logout - Logout
- GET /dashboard - Dashboard (auth required)
- GET /lokasi-sensor - List lokasi sensor (admin only)
- POST /lokasi-sensor - Create lokasi sensor (admin only)
- PUT /lokasi-sensor/{id} - Update lokasi sensor (admin only)
- DELETE /lokasi-sensor/{id} - Delete lokasi sensor (admin only)
- GET /laporan - List laporan (auth required)
- GET /laporan/create - Form create laporan (auth required)
- POST /laporan - Create laporan (auth required)
- GET /laporan/{id} - Detail laporan (auth required)
- GET /laporan/{id}/edit - Form edit laporan (auth required)
- PUT /laporan/{id} - Update laporan (auth required)
- DELETE /laporan/{id} - Delete laporan (auth required)

### API Routes
- POST /api/register
- POST /api/login
- POST /api/logout (auth:sanctum)
- GET /api/me (auth:sanctum)
- GET /api/laporan (auth:sanctum)
- POST /api/laporan (auth:sanctum)
- GET /api/laporan/{id} (auth:sanctum)
- PUT /api/laporan/{id} (auth:sanctum)
- DELETE /api/laporan/{id} (auth:sanctum)

## 🚀 Cara Menjalankan

1. Pastikan database sudah dikonfigurasi di `.env`
2. Jalankan migration dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Buat storage link:
   ```bash
   php artisan storage:link
   ```
4. Jalankan server (jika diperlukan):
   ```bash
   php artisan serve
   ```

## 📝 Catatan Penting

- Pastikan folder `storage/app/public` memiliki permission yang tepat
- File upload disimpan di `storage/app/public/laporan`
- API menggunakan Laravel Sanctum untuk authentication
- Semua CRUD lokasi sensor menggunakan AJAX (tanpa refresh)
- Validasi file upload: JPG, PNG, PDF, max 2MB

## ✅ Status: SEMUA CHECKPOINT COMPLETED

Semua fitur yang diminta sudah selesai dikerjakan dan siap untuk testing.

