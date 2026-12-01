# Skenario Demo Aplikasi Next Step (LMS)

Dokumen ini berisi urutan langkah demo terstruktur untuk mendemonstrasikan seluruh fitur dan pemisahan hak akses (**Admin**, **Dosen/Pengajar**, dan **Siswa/Mahasiswa**) pada aplikasi **Next Step**.

---

## Persiapan Sebelum Demo

1. Pastikan server database berjalan dan database sudah di-migrate & seed:
   ```bash
   php artisan migrate:fresh --seed
   ```
2. Jalankan server aplikasi dan asset bundler (atau pastikan sudah di-build dengan `npm run build`):
   ```bash
   php artisan serve
   npm run dev
   ```
3. Buka browser dan akses `http://127.0.0.1:8000`.

### Daftar Akun Demo
| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password` |
| **Dosen / Pengajar** | `teacher@example.com` | `password` |
| **Siswa / Mahasiswa** | `student@example.com` | `password` |
| **Siswa 2** | `test@example.com` | `password` |

---

## Skenario 1: Peran Admin (Manajemen Sistem & Edit Absensi)

**Tujuan:** Menunjukkan bahwa Admin mengelola pengguna, kursus, dan dapat mengedit status kehadiran siswa, namun **tidak** menangani kuis, tugas, dan performa.

1. **Login sebagai Admin**
   - Masuk menggunakan `admin@example.com` / `password`.
   - Tunjukkan **Dashboard Administrator** yang menampilkan ringkasan: Total Pengguna, Total Siswa, Total Guru, Total Kursus, dan Total Pendaftaran.
   - Tunjukkan menu navigasi atas khusus Admin: **Dashboard**, **Pengguna**, **Kelola Kursus**, dan **Absensi** (tidak ada menu Kuis, Tugas, atau Performa).
2. **Kelola Pengguna**
   - Buka menu **Pengguna** (`/admin/users`).
   - Demo filter berdasarkan peran (`Admin`, `Guru`, `Siswa`) dan pencarian nama/email.
   - Klik **+ Tambah Pengguna**, buat 1 akun baru (misalnya dosen atau siswa baru), lalu simpan.
   - Klik **Edit** pada pengguna tersebut untuk mengubah nama atau perannya, lalu simpan.
3. **Kelola Kursus**
   - Buka menu **Kelola Kursus** (`/admin/courses`).
   - Tunjukkan daftar seluruh kursus beserta nama pengajar dan statistik materi/peserta/kuis/tugas.
   - Buka salah satu kursus (**Detail**) — tunjukkan bahwa Admin bisa mengelola informasi kursus, peserta, dan absensi, tanpa bagian Kuis/Tugas/Performa.
4. **Edit Status Kehadiran Siswa (Khusus Admin)**
   - Buka menu **Absensi** (`/attendances`), pilih salah satu kursus, lalu klik **Edit Absensi**.
   - Pada bagian **Riwayat & Edit Status Kehadiran Siswa**, ubah status kehadiran siswa (misalnya dari `Alpa` menjadi `Izin`), tambahkan catatan (misalnya *"Surat izin diterima"*), lalu klik **Simpan**.
   - Tunjukkan notifikasi berhasil dan status langsung tersimpan.
5. **Logout** dari akun Admin.

---

## Skenario 2: Peran Dosen / Pengajar (Kursus, Kuis, Tugas, & Performa)

**Tujuan:** Menunjukkan bahwa Dosen hanya melihat kursus, kuis, dan tugas yang dia berikan sendiri, dapat mencatat absensi baru, namun **tidak bisa mengubah** status kehadiran yang sudah tercatat.

1. **Login sebagai Dosen**
   - Masuk menggunakan `teacher@example.com` / `password`.
   - Tunjukkan **Dashboard Pengajar** dengan statistik khusus pengajar (Kursus Diajar, Total Siswa, Total Materi, Total Kuis, Total Tugas).
   - Tunjukkan menu navigasi Dosen: **Dashboard**, **Kursus Saya**, **Kuis**, **Tugas**, **Absensi**, **Performa**.
2. **Kelola Kursus & Materi**
   - Buka **Kursus Saya** (`/my-courses`). Tunjukkan bahwa hanya kursus milik dosen tersebut yang tampil.
   - Klik **+ Buat Kursus** atau buka kursus yang sudah ada (mis. *Pemrograman Framework Laravel*).
   - Tambahkan 1 materi baru (**+ Tambah Materi**) dan tunjukkan materi langsung tampil di daftar pembelajaran.
3. **Kelola Kuis & Soal**
   - Buka menu **Kuis** (`/quizzes`) — tunjukkan hanya kuis dari kursus yang diajar dosen ini yang muncul.
   - Buka salah satu kuis dan tunjukkan bagian **Daftar Soal** serta tombol **+ Tambah Soal** (tanpa tombol *Mulai Kuis* milik siswa).
4. **Kelola Tugas & Penilaian**
   - Buka menu **Tugas** (`/assignments`), pilih tugas, lalu klik **Lihat Pengumpulan**.
   - Tunjukkan daftar pengumpulan tugas siswa dan form pemberian **Nilai** serta **Feedback** (tanpa form pengumpulan milik siswa).
5. **Absensi oleh Dosen (Terkunci Setelah Tercatat)**
   - Buka menu **Absensi** → **Kelola Absensi** pada kursus.
   - Tunjukkan bahwa untuk tanggal yang sudah memiliki data absensi, status siswa berlabel **Tercatat** dan input dalam kondisi **terkunci (disabled)** — dosen tidak dapat mengubah status kehadiran yang sudah ada.
   - Untuk tanggal baru yang belum ada absensinya, dosen dapat memilih status dan klik **Simpan Absensi**.
6. **Performa Kelas**
   - Buka menu **Performa** (`/performance/teacher`), lalu pilih **Lihat Performa Siswa** pada salah satu kursus untuk melihat rata-rata nilai kuis, tugas, dan tingkat kehadiran tiap siswa.
7. **Logout** dari akun Dosen.

---

## Skenario 3: Peran Siswa / Mahasiswa (Belajar, Kuis, Tugas, & Performa)

**Tujuan:** Menunjukkan alur belajar siswa dan memastikan fitur pengajar tidak muncul di akun siswa.

1. **Login sebagai Siswa**
   - Masuk menggunakan `student@example.com` / `password`.
   - Tunjukkan **Dashboard Siswa** (Total Kursus, Kelas Diikuti, Tugas Belum Selesai, Kuis Tersedia) — tidak ada tombol *+ Buat Kursus*.
   - Tunjukkan menu navigasi Siswa: **Dashboard**, **Kursus**, **Kelas Saya**, **Kuis**, **Tugas**, **Absensi**, **Performa**.
2. **Jelajahi & Daftar Kursus**
   - Buka **Kursus** (`/courses`). Tunjukkan status **Terdaftar** atau tombol **Daftar** pada kursus yang belum diikuti.
   - Buka **Kelas Saya** (`/my-enrollments`) dan buka salah satu kursus untuk membaca materi pembelajaran.
3. **Mengerjakan Kuis**
   - Buka menu **Kuis** (`/quizzes`) → pilih kuis → klik **Mulai Kuis**.
   - Pilih jawaban untuk tiap soal dan klik **Kumpulkan Kuis**.
   - Tunjukkan hasil skor dan status kelulusan di halaman **Riwayat Nilai Anda**.
4. **Mengumpulkan Tugas**
   - Buka menu **Tugas** (`/my-assignments`) → buka salah satu tugas.
   - Isi jawaban/tautan atau lampirkan file, lalu klik **Kumpulkan Tugas**.
5. **Melihat Absensi & Performa Pribadi**
   - Buka menu **Absensi** (`/my-attendance`) untuk melihat rekap kehadiran (Hadir, Terlambat, Izin, Alpa).
   - Buka menu **Performa** (`/performance/student`) untuk melihat rata-rata nilai kuis, tugas, dan kehadiran per mata kuliah.

---

## Skenario 4: Pengujian Responsivitas Multi-Perangkat

1. Buka **Chrome DevTools** (`F12` → *Toggle Device Toolbar*).
2. Uji tampilan pada beberapa ukuran layar:
   - **Mobile** (`375px`): Navbar berubah menjadi tombol *hamburger menu*, tabel di panel admin otomatis berubah menjadi tampilan **kartu vertikal**, tombol aksi menyesuaikan lebar penuh.
   - **Foldable** (`480px`–`540px`): Grid statistik dan daftar kursus bertransisi rapi menjadi 2 kolom.
   - **Tablet** (`768px`): Menggunakan *drawer* navigasi sentuh agar menu tidak berdesakan, tabel penuh tampil rapi.
   - **Desktop** (`1280px`) & **Smart Display** (`1920px`): Kontainer melebar hingga `1600px` dengan grid hingga 4–5 kolom dan elemen ber-border radius seragam (`rounded-xl`, `rounded-2xl`, `rounded-full`).
