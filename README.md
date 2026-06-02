# AlumniConnect — SMK Labschool Unesa 1 Surabaya

Platform web untuk mengelola ekosistem siswa dan alumni SMK Labschool Unesa 1 Surabaya.

## Stack
- **Laravel 13** (PHP 8.3+)
- **MySQL** (database)
- **Tailwind CSS** via CDN
- **Alpine.js** via CDN

## Cara Menjalankan (dari awal)

### 1. Persiapan
```bash
# Pastikan sudah install:
# - PHP 8.3+
# - Composer
# - MySQL
# - Node.js (opsional, hanya jika mau build assets)
```

### 2. Clone / extract project
```bash
cd /path/to/project
```

### 3. Install dependencies
```bash
composer install
```

### 4. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Konfigurasi database
Edit file `.env`:
```
DB_DATABASE=labschool_alumniconnect
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Buat database di MySQL
```sql
CREATE DATABASE labschool_alumniconnect;
```

### 7. Migrate database
```bash
php artisan migrate
```

### 8. Seed data awal
```bash
php artisan db:seed
```

### 9. Buat storage link (untuk upload foto)
```bash
php artisan storage:link
```

### 10. Jalankan server
```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## Akun Demo (setelah seeding)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@labschool.sch.id | password |
| Guru | guru@labschool.sch.id | password |
| Ketua Kelas | ketua@labschool.sch.id | password |
| Siswa (approved) | siswa@labschool.sch.id | password |
| Alumni (graduated) | alumni@labschool.sch.id | password |
| Siswa (pending) | pending@labschool.sch.id | password |

---

## Struktur Role

| Role | Akses |
|------|-------|
| **Siswa** | Dashboard, Berita, Kuisioner, Lowongan, Forum, Profile |
| **Ketua Kelas** | Semua fitur Siswa + Verifikasi Siswa |
| **Alumni** (siswa graduated) | Semua fitur Siswa + Status Alumni + Career Profile |
| **Guru** | Dashboard, Berita (CRUD milik sendiri), Kuisioner, Kelulusan, Ketua Kelas, Lowongan |
| **Admin** | Kontrol penuh semua fitur + Manajemen User/Jurusan/Angkatan/Kelas |

## Jurusan
1. Desain Komunikasi Visual (DKV)
2. Tata Kecantikan Kulit dan Rambut
3. Bisnis Digital
