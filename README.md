# Absensi Pratikum - Final Project Laravel

Sistem absensi praktikum berbasis **web (Laravel)** dan **mobile (Ionic)**. Admin mengelola data melalui browser, sementara mahasiswa dan dosen melakukan absensi via scan QR Code menggunakan aplikasi smartphone.

---

## Tampilan Aplikasi

### 1. Admin (Browser)
![Tampilan Admin](screenshoot/1.png)

### 2. Smartphone (Ionic)
![Tampilan Smartphone](screenshoot/2.png)

---

## Fitur

### Admin (Web)
- Login admin
- Manajemen user (mahasiswa & dosen) — tambah, aktifkan/nonaktifkan, reset password
- Manajemen lab — tambah, edit, hapus, download QR Code
- Manajemen mata kuliah — tambah, edit, hapus
- Manajemen jadwal — tambah, edit, hapus, aktifkan/nonaktifkan
- Manajemen lokasi absensi
- Lihat history absen semua user
- Export data absensi ke CSV

### Mobile (Ionic — API)
- Login mahasiswa & dosen
- Profil & ubah password
- Scan QR Code untuk absensi
- History absensi pribadi
- Dosen: lihat history absen mahasiswa per jadwal, export CSV

---

## Teknologi

| Layer | Stack |
|-------|-------|
| Backend | Laravel 8, PHP 7.3 / 8.0 |
| Auth API | JWT (tymon/jwt-auth) |
| Auth Web | Session (middleware admin) |
| Database | MySQL |
| QR Code | simplesoftwareio/simple-qrcode |
| CSV Export | league/csv |
| Mobile | Ionic (konsumsi REST API) |

---

## Instalasi

### Prasyarat
- PHP >= 7.3
- Composer
- MySQL
- Node.js & NPM

### Langkah-langkah

```bash
# 1. Clone repository
git clone <url-repo>
cd FINAL-PROJECT-LARAVEL_FIX

# 2. Install dependensi
composer install
npm install

# 3. Salin file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Generate JWT secret
php artisan jwt:secret

# 6. Konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=

# 7. Jalankan migrasi & seeder
php artisan migrate
php artisan db:seed

# 8. Build assets
npm run dev

# 9. Jalankan server
php artisan serve
```

Akses admin di: `http://localhost:8000`

---

## Struktur API

Base URL: `/api`

### Auth (Publik)
| Method | Endpoint | Keterangan |
|--------|----------|------------|
| POST | `/api/register` | Register user baru |
| POST | `/api/login` | Login mahasiswa/dosen |

### Mahasiswa (JWT required)
| Method | Endpoint | Keterangan |
|--------|----------|------------|
| GET | `/api/mahasiswa/profil` | Lihat profil |
| PUT | `/api/mahasiswa/set-profile` | Update profil |
| POST | `/api/mahasiswa/set-password` | Ganti password |
| GET | `/api/mahasiswa/history-absen` | History absensi |
| GET | `/api/mahasiswa/before-absensi/{id}` | Info sebelum absen |
| POST | `/api/mahasiswa/absensi` | Lakukan absensi |

### Dosen (JWT required)
| Method | Endpoint | Keterangan |
|--------|----------|------------|
| GET | `/api/dosen/profil` | Lihat profil |
| PUT | `/api/dosen/set-profile` | Update profil |
| POST | `/api/dosen/set-password` | Ganti password |
| GET | `/api/dosen/history-absen` | History absensi dosen |
| GET | `/api/dosen/history-absen-mahasiswa/{id}/{day}` | History absen mahasiswa |
| GET | `/api/dosen/before-absensi/{id}` | Info sebelum absen |
| POST | `/api/dosen/absensi` | Lakukan absensi |
| GET | `/api/dosen/history-jadwal` | Daftar jadwal |
| GET | `/api/dosen/csv/{id}` | Export CSV mahasiswa |

---

## Kelompok

**Kelompok 3 IF21E**

---

> Designed by IF21E
