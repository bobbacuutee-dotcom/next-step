# Next Step — LMS (Learning Management System)

Aplikasi Learning Management System (LMS) berbasis **Laravel**, **Inertia.js**, **Vue 3**, dan **Tailwind CSS** dengan pemisahan hak akses untuk **Admin**, **Dosen/Pengajar**, dan **Siswa/Mahasiswa**, serta tampilan responsif untuk *mobile, foldables, tablets, desktops,* dan *smart displays*.

---

## Fitur Utama Berdasarkan Peran

- **Admin**
  - Dashboard ringkasan sistem (total pengguna, siswa, guru, kursus, pendaftaran).
  - Manajemen Pengguna (tambah, edit, filter peran, hapus pengguna).
  - Manajemen seluruh Kursus.
  - Edit & perbarui status kehadiran siswa pada fitur Absensi.
- **Dosen / Pengajar**
  - Mengelola kursus, materi, kuis, soal, tugas, dan penilaian **khusus untuk kursus yang diajar**.
  - Mencatat absensi baru (status kehadiran yang sudah tercatat hanya dapat diubah oleh Admin).
  - Melihat laporan performa siswa per kursus yang diajar.
- **Siswa / Mahasiswa**
  - Menjelajahi dan mendaftar ke kursus.
  - Mengakses materi pembelajaran, mengerjakan kuis, dan mengumpulkan tugas.
  - Melihat riwayat absensi pribadi dan ringkasan performa belajar.

---

## Prasyarat

- **PHP** >= 8.2
- **Composer**
- **Node.js** & **NPM**
- **MySQL** / **MariaDB** atau **SQLite**

---

## Cara Instalasi & Setup

### 1. Clone Repository
```bash
git clone <url-repository-anda> next-step
cd next-step
```

### 2. Install Dependency
Install dependency PHP (Laravel) dan JavaScript (Vue/Vite/Tailwind):
```bash
composer install
npm install
```

### 3. Setup File `.env`
Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi di dalam file `.env`, termasuk koneksi database dan `INTERNAL_API_URL`:
```env
APP_NAME="Next Step"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Konfigurasi Database (contoh MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=next_step
DB_USERNAME=root
DB_PASSWORD=

# URL API Internal
INTERNAL_API_URL=http://localhost:8000/api
```
*(Jika menggunakan SQLite, set `DB_CONNECTION=sqlite` dan pastikan file `database/database.sqlite` tersedia.)*

### 4. Migrate & Seed Database
Jalankan migrasi tabel beserta seeder data awal (akun demo, kursus, materi, kuis, tugas, absensi), lalu buat *symlink* storage:
```bash
php artisan migrate --seed
php artisan storage:link
```

### 5. Build Asset & Jalankan Aplikasi
Untuk pengembangan (*development*):
```bash
php artisan serve
npm run dev
```
Atau untuk *production build*:
```bash
npm run build
php artisan serve
```

Akses aplikasi di browser melalui `http://127.0.0.1:8000`.

---

## Akun Demo Default

Hasil dari `DatabaseSeeder` menyediakan akun berikut:

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password` |
| **Dosen / Pengajar** | `teacher@example.com` | `password` |
| **Siswa** | `student@example.com` | `password` |
| **Siswa 2** | `test@example.com` | `password` |

---

## Skenario Demo

Untuk panduan urutan langkah demonstrasi aplikasi secara lengkap, lihat **[DEMO.md](DEMO.md)**.

---

## Menjalankan Pengujian

```bash
php artisan test
```
