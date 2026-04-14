# Sistem Absensi Pratikum - Final Project Laravel

REST API backend untuk sistem absensi pratikum berbasis lokasi dan QR Code, dibangun menggunakan Laravel 8 dengan autentikasi JWT.

---

## Deskripsi

Aplikasi ini merupakan sistem absensi digital untuk kegiatan pratikum di laboratorium. Sistem menggunakan **algoritma Brute Force** untuk validasi lokasi mahasiswa saat melakukan absensi — memastikan mahasiswa berada di dalam area laboratorium sebelum absensi dapat dilakukan.

---

## Fitur Utama

| Fitur | Mahasiswa | Dosen |
|---|:---:|:---:|
| Login & Register | v | v |
| Lihat Profil | v | v |
| Edit Profil | v | v |
| Ganti Password | v | v |
| Absensi berbasis Lokasi GPS | v | v |
| History Absensi Pribadi | v | v |
| History Absensi Mahasiswa | - | v |
| History Jadwal | - | v |
| Export CSV Absensi | - | v |

---

## Tech Stack

- **Framework** : Laravel 8.x
- **PHP** : ^7.3 \| ^8.0
- **Database** : MySQL
- **Autentikasi** : JWT (firebase/php-jwt + tymon/jwt-auth)
- **QR Code** : simplesoftwareio/simple-qrcode
- **Export CSV** : league/csv
- **CORS** : fruitcake/laravel-cors
- **HTTP Client** : guzzlehttp/guzzle

---

## Instalasi

### Prasyarat

- PHP >= 7.3
- Composer
- MySQL
- Node.js & NPM (opsional, untuk assets)

### Langkah-langkah

**1. Clone repository**
```bash
git clone https://github.com/vikhatrivicika/final_project_laravel_absensi_pratikum.git
cd final_project_laravel_absensi_pratikum
```

**2. Install dependensi**
```bash
composer install
```

**3. Salin file environment**
```bash
cp .env.example .env
```

**4. Generate application key**
```bash
php artisan key:generate
```

**5. Konfigurasi database di `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=password_anda
```

**6. Tambahkan JWT Secret Key di `.env`**
```env
JWT_SECRET_KEY=your_secret_key_here
```

**7. Jalankan migrasi database**
```bash
php artisan migrate
```

**8. Jalankan server**
```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

---

## API Endpoints

### Auth (Publik)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `POST` | `/api/register` | Registrasi akun mahasiswa |
| `POST` | `/api/login` | Login semua role |

#### Contoh Request Login
```json
POST /api/login
{
  "email": "mahasiswa@email.com",
  "password": "password123"
}
```

#### Contoh Response Login Berhasil
```json
{
  "data": {
    "msg": "berhasil login",
    "email": "mahasiswa@email.com",
    "level": "MAHASISWA",
    "iat": 1700000000,
    "exp": 1700007200
  },
  "token": "Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

---

### Mahasiswa *(Bearer Token diperlukan)*

Base URL: `/api/mahasiswa`

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `GET` | `/profil` | Lihat profil |
| `PUT` | `/set-profile` | Update profil |
| `POST` | `/set-password` | Ganti password |
| `GET` | `/history-absen` | Riwayat absensi |
| `GET` | `/before-absensi/{id}` | Info jadwal sebelum absen |
| `POST` | `/absensi` | Submit absensi |

---

### Dosen *(Bearer Token diperlukan)*

Base URL: `/api/dosen`

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `GET` | `/profil` | Lihat profil |
| `PUT` | `/set-profile` | Update profil |
| `POST` | `/set-password` | Ganti password |
| `GET` | `/history-absen` | Riwayat absensi dosen |
| `GET` | `/history-absen-mahasiswa/{id}/{day}` | Riwayat absensi mahasiswa |
| `GET` | `/before-absensi/{id}` | Info jadwal sebelum absen |
| `POST` | `/absensi` | Submit absensi |
| `GET` | `/history-jadwal` | Riwayat jadwal |
| `GET` | `/csv/{id}` | Export CSV absensi |

---

## Cara Penggunaan API

Setelah login, sertakan token pada setiap request sebagai header:

```
Authorization: Bearer <token_anda>
```

Token berlaku selama **2 jam** (7200 detik).

---

## Algoritma Validasi Lokasi

Sistem menggunakan **algoritma Brute Force** untuk menentukan apakah titik koordinat GPS mahasiswa berada di dalam area laboratorium. Algoritma ini bekerja dengan cara:

1. Mendefinisikan batas area lab menggunakan sekumpulan titik koordinat (polygon)
2. Membangun persamaan garis dari setiap pasang titik batas
3. Mengecek apakah koordinat mahasiswa memenuhi semua persamaan garis (berada di dalam polygon)

Jika validasi lokasi gagal, absensi akan ditolak oleh sistem.

---

## Struktur Database (Tabel Utama)

| Tabel | Deskripsi |
|-------|-----------|
| `tbl_m_user` | Data pengguna (mahasiswa, dosen, admin) |
| `tbl_m_lab` | Data laboratorium |
| `tbl_m_matakuliah` | Data mata kuliah |
| `tbl_t_jadwal` | Data jadwal pratikum |
| `tbl_t_absensi` | Data absensi |
| `tbl_m_lokasi` | Titik koordinat batas area lab |
| `tbl_t_log` | Log aktivitas pengguna |

---

## Role Pengguna

| Role | Keterangan |
|------|-----------|
| `ADMIN` | Kelola seluruh data sistem |
| `DOSEN` | Absensi, lihat & export rekap absensi mahasiswa |
| `MAHASISWA` | Absensi mandiri berbasis lokasi GPS |

---

## Lisensi

Project ini dibuat sebagai Final Project perkuliahan.

---

**Developer** : Vikha Tri Vicika
