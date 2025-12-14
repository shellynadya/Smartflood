# SmartFlood - Sistem Monitoring dan Peringatan Dini Banjir

Aplikasi web Laravel untuk sistem monitoring banjir berbasis IoT di Kabupaten Bandung.

## Fitur Utama

1. **Autentikasi & Role Management**
   - Login dan Register
   - Role: Admin dan User
   - Middleware untuk pembatasan akses

2. **CRUD Lokasi Sensor (Admin Only)**
   - Tambah, Edit, Hapus Lokasi Sensor
   - Menggunakan AJAX (tanpa refresh halaman)

3. **CRUD Laporan Banjir**
   - Admin: dapat melihat semua laporan
   - User: hanya dapat melihat dan mengelola laporan sendiri
   - Upload file bukti (JPG/PNG/PDF)

4. **Dashboard**
   - Dashboard berbeda untuk Admin dan User
   - Statistik dan laporan terbaru

5. **RESTful API**
   - API untuk autentikasi (register, login, logout, me)
   - API untuk CRUD laporan banjir
   - Menggunakan Laravel Sanctum

## Instalasi

1. Clone repository atau extract project
2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy file .env:
   ```bash
   cp .env.example .env
   ```

4. Generate application key:
   ```bash
   php artisan key:generate
   ```

5. Konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smartflood
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migration dan seeder:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. Buat storage link:
   ```bash
   php artisan storage:link
   ```

## Akun Default

Setelah menjalankan seeder, akun berikut tersedia:

**Admin:**
- Email: admin@smartflood.com
- Password: admin123

**User:**
- Email: user@smartflood.com
- Password: user123

## Struktur Database

### Tabel Users
- id
- name
- email
- password
- role (default: 'user')
- timestamps

### Tabel lokasi_sensors
- id
- nama_lokasi
- kecamatan
- deskripsi (nullable)
- timestamps

### Tabel laporans
- id
- user_id (foreign key)
- lokasi_sensor_id (foreign key)
- ketinggian_air
- status_risiko
- deskripsi
- foto_bukti (nullable)
- timestamps

## API Endpoints

### Autentikasi
- `POST /api/register` - Register user baru
- `POST /api/login` - Login
- `POST /api/logout` - Logout (requires auth)
- `GET /api/me` - Get user info (requires auth)

### Laporan
- `GET /api/laporan` - List laporan
- `POST /api/laporan` - Buat laporan baru
- `GET /api/laporan/{id}` - Detail laporan
- `PUT /api/laporan/{id}` - Update laporan
- `DELETE /api/laporan/{id}` - Hapus laporan

Semua endpoint laporan memerlukan autentikasi dengan token Bearer.

## Checkpoint Progress

✅ Setup awal project Laravel
✅ Autentikasi & Role Management
✅ Dashboard Admin & User
✅ CRUD Lokasi Sensor dengan AJAX
✅ CRUD Laporan Banjir dengan Upload File
✅ Layout & Navigasi
✅ RESTful API
✅ Styling & UI

## Catatan

- Pastikan folder `storage/app/public` memiliki permission yang tepat
- File upload disimpan di `storage/app/public/laporan`
- Gunakan `php artisan storage:link` untuk membuat symlink ke public storage
