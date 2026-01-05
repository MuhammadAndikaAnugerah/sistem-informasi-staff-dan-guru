# Sistem Login dan Role-Based Access Control

Saya telah membuat sistem login lengkap dengan role-based access control untuk aplikasi Anda. Berikut adalah file-file yang telah saya buat:

## File-File yang Dibuat:

### 1. **Model & Database**
- **`app/Models/User.php`** - Updated dengan kolom `role`
- **`database/migrations/2026_01_04_000000_add_role_to_users_table.php`** - Migration untuk menambahkan kolom role

### 2. **Authentication**
- **`app/Http/Controllers/AuthController.php`** - Controller untuk login dan logout
- **`resources/views/auth/login.blade.php`** - Form login yang modern dan responsif

### 3. **Security & Authorization**
- **`app/Http/Middleware/CheckRole.php`** - Middleware untuk check role user
- **`bootstrap/app.php`** - Updated untuk register middleware

### 4. **Routes**
- **`routes/web.php`** - Updated dengan authentication routes dan role protection

### 5. **Database Seeding**
- **`database/seeders/UserSeeder.php`** - Seeder untuk membuat 3 akun test
- **`database/seeders/DatabaseSeeder.php`** - Updated untuk memanggil UserSeeder

## Akun Test yang Tersedia:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Staff | staff@example.com | password |
| Guru | guru@example.com | password |

## Fitur Berdasarkan Role:

### Admin
- ✅ Melihat semua data
- ✅ Menambah data baru
- ✅ Mengedit data
- ✅ Menghapus data

### Staff & Guru
- ✅ Melihat semua data
- ❌ Menambah data
- ❌ Mengedit data
- ❌ Menghapus data

## Cara Setup:

### 1. Jalankan Migration
```bash
php artisan migrate:fresh --seed
```

### 2. Atau jika database sudah ada, jalankan:
```bash
php artisan migrate
php artisan db:seed --class=UserSeeder
```

### 3. Test Login
Buka browser dan akses: `http://localhost:8000/login`

## Fitur-Fitur Keamanan:

1. **Authentication** - User harus login untuk mengakses aplikasi
2. **Session Management** - Session regeneration setelah login
3. **Role-Based Authorization** - Middleware `role:admin` melindungi routes tertentu
4. **Password Hashing** - Password di-hash menggunakan bcrypt
5. **CSRF Protection** - Token CSRF di semua form

## Protected Routes:

### Public Routes (Tidak perlu login):
- `GET /login` - Form login
- `POST /login` - Submit login

### Protected Routes (Perlu login):
- `GET /` - KHS Management (Home)

### Admin Only Routes:
- Create, Edit, Delete untuk:
  - KHS
  - Guru
  - Jabatan
  - Unit Kerja
  - Mata Pelajaran

### Read-Only Routes (Semua role yang login):
- Index & Show untuk semua module

## Struktur Login Flow:

1. User akses `/login` → Tampil form login
2. User submit credentials → AuthController@login validate
3. Jika valid → Redirect ke KHS (Home)
4. Di KHS → Bisa akses features sesuai role
5. Admin → Bisa edit/delete/create
6. Staff & Guru → Hanya bisa view
7. Click logout → Redirect ke login

## Catatan Penting:

- Semua routes (kecuali login) dilindungi dengan middleware `auth`
- Create, Edit, Delete dilindungi dengan middleware `role:admin`
- Ketika staff/guru mencoba akses route admin → Error 403 (Forbidden)
- Session otomatis di-regenerate setelah login untuk keamanan

## Testing Features:

1. **Test Admin**: Login dengan admin@example.com, coba buat/edit/hapus data
2. **Test Staff**: Login dengan staff@example.com, coba akses menu create - seharusnya tidak ada
3. **Test Guru**: Login dengan guru@example.com, coba akses menu delete - seharusnya tidak ada
4. **Test Logout**: Click logout button di navbar

## Customization:

Jika ingin menambah role baru:
1. Update enum di migration: `enum('admin', 'staff', 'guru', 'role_baru')`
2. Jalankan ulang migration
3. Update seeder untuk membuat akun baru
4. Protect routes dengan `->middleware('role:role_baru')`

---

**Status**: ✅ Semua file sudah dibuat dan siap digunakan!
**Catatan**: Jalankan `php artisan migrate:fresh --seed` untuk setup database pertama kali.
