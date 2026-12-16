# SKOLARA — Sistem Informasi Akademik SMA/SMK

[![Live Demo](https://img.shields.io/badge/Live%20Demo-fp--pbkk.raflyal.my.id-0d6efd?style=flat-square&logo=googlechrome&logoColor=white)](https://fp-pbkk.raflyal.my.id/)
![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)

| Nama | NRP | Kelas |
|---|---|---|
|Rafly Al Fahrezi|5025241131|PBKK-D|


> **Live Demo Aplikasi:** [https://fp-pbkk.raflyal.my.id/](https://fp-pbkk.raflyal.my.id/)

**SKOLARA** adalah aplikasi web **Sistem Informasi Akademik (SIAKAD)** tingkat SMA/SMK berbasis **Laravel 12**, **Bootstrap 5**, dan **MySQL** yang dikembangkan untuk memenuhi tugas **Final Project Web Framework (Project Based Learning)** — Studi Kasus 1.

| Informasi Proyek | Detail |
| :--- | :--- |
| **Nama Aplikasi** | SKOLARA — Sistem Informasi Akademik SMA/SMK |
| **Live Demo** | [https://fp-pbkk.raflyal.my.id/](https://fp-pbkk.raflyal.my.id/) |
| **Penyusun** | Rafly Al Fahrezi |
| **Studi Kasus** | Studi Kasus 1 — Sistem Informasi Akademik |
| **Framework & Stack** | Laravel 12, PHP 8.3, Bootstrap 5, Chart.js, DomPDF, MySQL |

---

## Fitur Utama

### 1. Autentikasi, Autorisasi (RBAC) & Profil
- Login/Logout berbasis sesi Laravel dengan enkripsi password (`bcrypt`).
- Pembatasan hak akses berbasis 3 peran: **Admin (Tata Usaha)**, **Guru / Wali Kelas**, dan **Siswa**.
- Halaman **Profil Saya**: ubah data profil, unggah foto profil (JPG/PNG maks. 2 MB), dan ganti password.

### 2. Dashboard Akademik Interaktif
- **Admin:** Ringkasan total siswa, guru, kelas, mapel, badge Tahun Ajaran aktif, grafik batang rata-rata nilai per kelas & grafik donat kehadiran (**Chart.js**), serta pengumuman terbaru.
- **Guru:** Ringkasan mapel ampuan, kelas perwalian, jadwal mengajar hari ini, pintasan input presensi & nilai, serta pengumuman.
- **Siswa:** Informasi kelas & wali kelas, rata-rata nilai, persentase kehadiran, jadwal pelajaran hari ini, ringkasan nilai, dan pengumuman.

### 3. Manajemen Data Master (CRUD + Search, Filter & Pagination)
- **Tahun Ajaran & Semester Aktif** (aktivasi tunggal otomatis, periode aktif `2026/2027 - Ganjil`).
- **Data Guru** (terintegrasi otomatis dengan akun login role `guru`).
- **Kelas & Jurusan** (Tingkat `X`, `XI`, `XII`, jurusan `RPL`, `TKJ`, `IPA`, `IPS`, kapasitas, dan Wali Kelas).
- **Data Siswa** (terintegrasi otomatis dengan akun login role `siswa` dan kontak orang tua).
- **Mata Pelajaran** (kode mapel, kategori `Wajib / Kejuruan / Muatan Lokal`, KKM, dan guru pengampu).

### 4. Operasional Akademik
- **Jadwal Pelajaran:** Jadwal mingguan Senin–Sabtu lengkap dengan **validasi anti-bentrok** untuk kelas maupun guru.
- **Presensi / Absensi Siswa:** Input presensi massal per kelas & tanggal (`Hadir`, `Izin`, `Sakit`, `Alpa`) beserta rekap persentase kehadiran.
- **Pengelolaan Nilai Akademik:** Perhitungan otomatis di backend (`30% Tugas + 30% UTS + 40% UAS`), penentuan predikat (`A/B/C/D`), deskripsi capaian, dan status ketuntasan terhadap KKM.
- **Penilaian Sikap & Catatan Wali Kelas:** Sikap spiritual, sikap sosial, dan catatan perkembangan untuk rapor.
- **Pengumuman Akademik:** Publikasi pengumuman berbasis target peran (`Semua / Guru / Siswa`) dengan fitur sematkan (*pin*).

### 5. Rapor Digital PDF & Export Laporan
- **Ranking / Peringkat Kelas** dihitung dan diurutkan otomatis berdasarkan rata-rata nilai akhir semester aktif.
- **Cetak Rapor Digital (PDF)** menggunakan `barryvdh/laravel-dompdf` (lengkap dengan kop sekolah, tabel nilai, ranking, rekap absensi, sikap, catatan wali kelas, dan kolom tanda tangan).
- **Export Laporan (PDF & Excel/CSV):** Daftar Siswa, Rekap Nilai Akademik, dan Rekap Kehadiran Siswa.

---

## Matriks Hak Akses (Role)

| Modul | Admin | Guru / Wali Kelas | Siswa |
| :--- | :---: | :---: | :---: |
| Dashboard, Profil, Upload Foto & Ganti Password | Ya | Ya | Ya |
| CRUD Tahun Ajaran, Guru, Kelas, Siswa, Mapel | Ya | - | - |
| Kelola Jadwal Pelajaran (Anti-Bentrok) | CRUD | Lihat Jadwal Mengajar | Lihat Jadwal Kelas |
| Presensi / Absensi Siswa | Kelola | Input & Edit Massal | Lihat Rekap Sendiri |
| Nilai Akademik & Catatan Wali Kelas | Kelola | Input Mapel / Kelas Perwalian | Lihat Nilai Sendiri |
| Pengumuman Akademik | CRUD | Buat & Lihat | Lihat Sesuai Target |
| Ranking Kelas & Cetak Rapor PDF | Semua Siswa | Kelas Perwalian | Rapor Sendiri |
| Export Laporan (PDF & Excel/CSV) | Semua Laporan | Rekap Nilai & Absensi | - |

---

## Struktur Folder Pengumpulan

```text
FP-PBKK/
├── 01_SOURCE_CODE/         # Aplikasi Web Laravel 12 (SKOLARA)
├── 02_DATABASE/            # database.sql & ERD.png (11 tabel relasional)
├── 03_DOKUMENTASI/         # UseCase.png, ActivityDiagram.png, Menu Admin/, Menu Guru/, Menu Siswa/
├── 04_LAPORAN/             # Laporan_Final_Project.docx/.pdf & PRD_Skolara.docx
├── 05_VIDEO_DEMO/          # Video_Demo.mp4 (5–10 menit)
└── README.md               # Dokumentasi utama & panduan instalasi
```

---

## Dokumen Perencanaan (PRD) & Laporan Final Project

Seluruh dokumen perencanaan dan laporan akhir tersimpan pada folder [`04_LAPORAN/`](04_LAPORAN/):

1. **Product Requirements Document (PRD)** — [`04_LAPORAN/PRD_Skolara.docx`](04_LAPORAN/PRD_Skolara.docx)
   - Memuat spesifikasi lengkap produk **SKOLARA**, matriks hak akses (RBAC), 10 kebutuhan fungsional (`FR-01` s/d `FR-10`), kebutuhan non-fungsional, rancangan 11 tabel relasional, **rencana desain antarmuka (UI/UX) beserta wireframe**, sitemap aplikasi, dan tahapan implementasi.
2. **Laporan Final Project (Bab I–VI)** — [`04_LAPORAN/Laporan_Final_Project.docx`](04_LAPORAN/Laporan_Final_Project.docx) *(dan versi ekspor PDF `Laporan_Final_Project.pdf`)*
   - **BAB I — Pendahuluan:** Latar belakang, rumusan masalah, dan tujuan proyek.
   - **BAB II — Analisis Kebutuhan & Landasan Teori:** Kebutuhan fungsional, non-fungsional, serta teori Laravel 12, Bootstrap 5, MySQL, Chart.js, dan DomPDF.
   - **BAB III — Perancangan Sistem:** Use Case Diagram, Activity Diagram, ERD 11 tabel, dan Sitemap.
   - **BAB IV — Implementasi Sistem:** Lingkungan pengembangan, migrasi & seeder, arsitektur MVC, serta **36 tangkapan layar antarmuka** (Admin, Guru, Siswa, dan output PDF).
   - **BAB V — Pengujian Sistem:** 12 skenario **Black-Box Testing** (100% lulus) dan **PHPUnit Automated Feature Testing** (5/5 passed, 40 assertions).
   - **BAB VI — Kesimpulan & Saran:** Ringkasan capaian dan saran pengembangan lanjutan.

---

## Dokumentasi Sistem

### 1. Diagram Perancangan Sistem

| Entity Relationship Diagram (11 Tabel) | Use Case Diagram |
| :---: | :---: |
| ![ERD Skolara](02_DATABASE/ERD.png) | ![Use Case Diagram Skolara](03_DOKUMENTASI/UseCase.png) |

**Activity Diagram (Alur Akademik 4 Swimlane):**

![Activity Diagram Skolara](03_DOKUMENTASI/ActivityDiagram.png)

### 2. Cuplikan Antarmuka Aplikasi

Dokumentasi lengkap seluruh **36 tangkapan layar** tersedia di folder [`03_DOKUMENTASI/Menu Admin/`](03_DOKUMENTASI/Menu%20Admin/), [`03_DOKUMENTASI/Menu Guru/`](03_DOKUMENTASI/Menu%20Guru/), dan [`03_DOKUMENTASI/Menu Siswa/`](03_DOKUMENTASI/Menu%20Siswa/).

| Dashboard Admin (Chart.js) | Pengelolaan Nilai Akademik |
| :---: | :---: |
| ![Dashboard Admin](03_DOKUMENTASI/Menu%20Admin/Screenshot%20%28548%29.png) | ![Nilai Akademik](03_DOKUMENTASI/Menu%20Admin/Screenshot%20%28556%29.png) |

| Rapor Digital & Peringkat Kelas | Hasil Cetak Rapor Digital PDF |
| :---: | :---: |
| ![Rapor dan Ranking](03_DOKUMENTASI/Menu%20Admin/Screenshot%20%28559%29.png) | ![Rapor Digital PDF](03_DOKUMENTASI/Menu%20Admin/Screenshot%20%28562%29.png) |

| Dashboard Guru / Wali Kelas | Dashboard Siswa |
| :---: | :---: |
| ![Dashboard Guru](03_DOKUMENTASI/Menu%20Guru/Screenshot%20%28566%29.png) | ![Dashboard Siswa](03_DOKUMENTASI/Menu%20Siswa/Screenshot%20%28576%29.png) |

---

## Prasyarat Sistem

- **PHP** >= 8.2 (disarankan PHP 8.3 via XAMPP / Laragon) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `zip`, `gd`
- **Composer** >= 2.x
- **MySQL** / **MariaDB** >= 10.4

---

## Petunjuk Instalasi & Menjalankan Aplikasi

1. **Clone repository** ini ke komputer lokal:
   ```bash
   git clone <URL_REPOSITORY_GITHUB_ANDA>
   cd FP-PBKK/01_SOURCE_CODE
   ```
2. **Install dependency PHP** menggunakan Composer:
   ```bash
   composer install
   ```
3. **Salin file konfigurasi `.env`** dan generate application key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. **Buat database MySQL** baru dengan nama `skolara` (melalui phpMyAdmin atau terminal MySQL), lalu sesuaikan file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=skolara
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Migrasi & Seeding Database** (pilih salah satu):
   - **Cara A (Direkomendasikan — Migrasi + Seeder Laravel):**
     ```bash
     php artisan migrate:fresh --seed
     ```
   - **Cara B (Import SQL langsung):**
     Import berkas `02_DATABASE/database.sql` ke database `skolara` melalui phpMyAdmin.
6. **Buat symbolic link storage** (untuk upload foto profil):
   ```bash
   php artisan storage:link
   ```
7. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
8. Buka aplikasi di browser melalui alamat: **http://127.0.0.1:8000**

---

## Akun Demo Pengujian

Password default untuk seluruh akun demo adalah **`password123`** (di halaman login juga tersedia tombol isi otomatis):

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin (Tata Usaha)** | `admin@skolara.sch.id` | `password123` |
| **Guru / Wali Kelas** | `siti@skolara.sch.id` | `password123` |
| **Siswa** | `andi@skolara.sch.id` | `password123` |

---

## Pengujian Otomatis (PHPUnit)

Untuk menjalankan pengujian fitur otomatis (verifikasi login, seluruh rute Admin/Guru/Siswa, proteksi 403 RBAC, cetak Rapor PDF, dan export CSV):

```bash
cd 01_SOURCE_CODE
php artisan test tests/Feature/SkolaraFeatureTest.php
```

Hasil pengujian: **5 passed (40 assertions)**.

---

*Created By Rafly Al Fahrezi*
