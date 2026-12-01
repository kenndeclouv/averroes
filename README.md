<p align="center">
  <img src="https://raw.githubusercontent.com/KennDeClouv/averroes/ec9596372e7e7b4c8d0fcf640b9381fc0e9c8cca/public/averroes.svg" width="120" alt="Averroes Logo" />
</p>

<h1 align="center"><b>AVERROES DIGITAL ISLAMIC SCHOOL</b></h1>

<p align="center">
  <b>Sistem Manajemen Terpadu Sekolah Islam & Pondok Pesantren Berbasis Web & REST API</b><br>
  Dibangun dengan <b>Laravel 12</b>, <b>MySQL</b>, dan <b>Sneat Bootstrap 5 Admin Template</b>.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+" />
  <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Auth-Sanctum%20%26%20API%20Key-000000?style=for-the-badge&logo=auth0&logoColor=white" alt="Sanctum & API Key" />
</p>

---

## 📌 Tentang Averroes

**Averroes** adalah aplikasi sistem informasi manajemen sekolah Islam dan pondok pesantren modern (*Digital Islamic School Management System*). Aplikasi ini mengintegrasikan seluruh operasional harian sekolah—mulai dari tata usaha, kesiswaan/santri, kepengajaran ustadz, pendaftaran santri baru (PPDB), ujian berbasis komputer (CBT), perizinan asrama, keuangan kas, sarana prasarana, hingga antarmuka REST API untuk koneksi ke landing page publik ([`averroes-first`](../averroes-first)) maupun aplikasi mobile.

---

## 👥 8 Role Pengguna Aktif (Multi-Role Support)

Sistem menerapkan arsitektur **Multi-Role Dinamis** (Many-to-Many). Satu akun dapat memiliki banyak peran sekaligus (misal: merangkap Super Admin, Ustadz, dan Santri) dengan fitur **Active Role Context** dan **Role Switcher** instan tanpa harus relogin:

| No | Role Code | Nama Role | Dashboard URL | Tanggung Jawab Utama |
|---|---|---|---|---|
| 1 | `super_admin` | **Super Admin** | `/superadmin/home` | Kendali penuh sistem, manajemen user, API Keys, backup total, database runner, log viewer, impersonate. |
| 2 | `administration_admin` | **Admin Administrasi** | `/administrationadmin/home` | Tata usaha, master santri & ustadz, alokasi kelas & asrama, jadwal pelajaran, pengumuman, perizinan. |
| 3 | `teacher` | **Ustadz** | `/teacher/home` | Log jurnal mengajar harian (+ jam badal), materi pelajaran, bank soal & kuis CBT, persetujuan izin santri. |
| 4 | `student` | **Santri** | `/student/home` | Akses materi pelajaran, ujian kuis CBT online, dan pengajuan surat izin keluar/pulang pondok. |
| 5 | `student_registrant` | **Calon Santri** | `/studentregistrant/home` | Portal PPDB online: pengisian biodata, upload berkas (KK, Akta, Ijazah, KTP), dan pemantauan kelulusan. |
| 6 | `parent` | **Wali Santri** | `/parent/home` | Portal orang tua untuk memantau data dan perkembangan santri di pondok. |
| 7 | `treasurer` | **Bendahara** | `/treasurer/home` | Pencatatan transaksi kas masuk dan keluar operasional yayasan/sekolah per kategori. |
| 8 | `facilities_admin` | **Sarpras** | `/facilitiesadmin/home` | Pengelolaan inventaris aset sarana prasarana dan alokasi ruangan sekolah/pondok. |

---

## 🚀 Fitur Unggulan

### 1. Desain Mobile-First & Ergonomis
- **Bottom Floating Navbar (Layar Mobile):** Navbar diletakkan di bawah layar agar mudah dijangkau satu tangan.
- **Menu Akun All-in-One:** Profil, pengalih peran (*role switcher*), dan tema tampilan (Light/Dark/System) menyatu dalam satu menu pop-up.
- **Sidebar Slide dari Kanan:** Memudahkan navigasi jempol tangan kanan pada layar smartphone.

### 2. Modul Akademik & CBT (Computer Based Test)
- **Kuis & Ujian Digital:** Pembuatan soal pilihan ganda, countdown timer otomatis, acak soal, dan auto-scoring nilai santri.
- **Jurnal Mengajar & Jam Badal:** Pencatatan log ajar ustadz per jam pelajaran dengan dukungan jam badal pengganti ustadz lain.
- **Materi Pelajaran:** Distribusi modul dan materi pembelajaran digital per mata pelajaran dan kelas.

### 3. Kesiswaan, Asrama & Perizinan
- **Alokasi Asrama (Kamar / Kobong):** Penempatan santri ke kamar asrama sesuai kapasitas dan jenis kelamin.
- **Surat Izin Santri Digital (`StudentPermit`):** Pengajuan izin keluar pondok secara online dengan verifikasi persetujuan bertingkat dan cetak surat izin.

### 4. PPDB Online Terintegrasi
- Portal mandiri calon santri untuk registrasi akun dan upload dokumen prasyarat (KK, Akta, Ijazah, KTP Ortu).
- Verifikasi berkas oleh admin dan **konversi 1-klik** menjadi santri aktif resmi dengan nomor induk unik.

### 5. Developer & Ops Tools Terpadu
- **User Impersonation:** Super Admin dapat masuk ke akun user manapun secara instan untuk debugging atau asistensi.
- **Backup & Restore Total (1-Klik):** Menghasilkan arsip `.zip` berisi database dump `.sql` + seluruh storage dokumen/foto, serta fitur restore otomatis.
- **Log Viewer & Database Runner:** Membaca error log Laravel dan menjalankan query SQL langsung dari antarmuka web.
- **System CLI Runner:** Menjalankan perintah artisan langsung dari browser.

### 6. REST API & Manajemen API Key
- **Dual-Authentication:** Mendukung koneksi Server-to-Server via **API Key** (`X-API-KEY`) dan Mobile Token via **Laravel Sanctum** (`Bearer Token`).
- **CRUD UI API Keys:** Super Admin dapat membuat, memberi nama, mengatur masa berlaku, dan mencabut API Key seperti di Google Cloud / OpenAI console.
- **Koneksi Siap Pakai:** Dirancang untuk menyuplai data statistik dan formulir pendaftaran ke landing page publik [`averroes-first`](../averroes-first).

---

## 📚 Dokumentasi Khusus Proyek

Proyek ini dilengkapi dengan dokumentasi mendalam yang wajib dibaca oleh pengembang maupun AI Agent:

| File Dokumentasi | Deskripsi |
|---|---|
| [**`AGENTS.md`**](AGENTS.md) | **Panduan Arsitektur & Aturan Main Sistem:** Menjelaskan relasi database ERD, alur bisnis inti, sistem otorisasi 2 lapis, konvensi penamaan file, dan larangan keras (*critical gotchas*). |
| [**`API.md`**](API.md) | **Dokumentasi Resmi REST API:** Katalog endpoint lengkap (`/api/v1/...`), parameter query, header autentikasi, contoh respons JSON, dan panduan integrasi ke `averroes-first`. |

---

## 🛠️ Cara Instalasi (Local Development)

Ikuti langkah-langkah berikut untuk menjalankan proyek di mesin lokal:

### 1. Clone Repository
```bash
git clone https://github.com/KennDeClouv/averroes.git
cd averroes
```

### 2. Instalasi Dependensi PHP
```bash
composer install
```

### 3. Konfigurasi Environment (`.env`)
Salin file konfigurasi lingkungan:
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database MySQL di dalam file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=averroes
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Kunci Aplikasi
```bash
php artisan key:generate
```

### 5. Migrasi & Seeding Database
Jalankan migrasi seluruh tabel beserta data seeder default:
```bash
php artisan migrate --seed
```

### 6. Tautkan Storage Simbolik
Wajib dijalankan agar berkas upload (foto santri, berkas pendaftaran PPDB) dapat diakses publik:
```bash
php artisan storage:link
```

### 7. Jalankan Server Lokal
```bash
php artisan serve
```
Aplikasi siap diakses melalui browser di: **`http://localhost:8000`**.

---

## 🔑 Akun Bawaan Seeder untuk Pengujian

Setelah menjalankan `php artisan migrate --seed`, akun berikut siap digunakan:

| Username / Email | Password | Role | Catatan |
|---|---|---|---|
| `superadmin` / `superadmin@example.com` | `superadmin` | **Super Admin** | Akses penuh seluruh modul & tools sistem. |
| `admin1` / `admin1@example.com` | `admin` | **Admin Administrasi** | Akses fitur administrasi tata usaha. |
| `admin2` / `admin2@example.com` | `admin` | **Admin Administrasi** | Akses tata usaha dengan izin lengkap. |

---

## 📐 Konvensi Penamaan (Quick Cheatsheet)

| Elemen | Aturan Penulisan | Contoh |
|---|---|---|
| **Role Code di DB** | `snake_case` | `super_admin`, `teacher`, `head_master` |
| **Prefix & Name Route Role** | `lowercase` (tanpa spasi / underscore) | `superadmin`, `superadmin.` |
| **Nama Gate Laravel** | `is` + `PascalCase` | `isSuperAdmin`, `isTeacher` |
| **Folder Controller Role** | `PascalCase` | `app/Http/Controllers/Teacher/` |
| **Folder View Role** | `PascalCase` | `resources/views/roles/Teacher/` |
| **Folder View Fitur** | `lowercase` / `snake_case` | `resources/views/roles/Teacher/journals/` |
| **Sidebar Component** | `components.sidebar.{code_snake_case}` | `resources/views/components/sidebar/teacher.blade.php` |

---

<p align="center">
  Dibuat dengan 💝 oleh <a href="https://github.com/KennDeClouv"><b>Kenn DeClouv</b></a>
</p>
