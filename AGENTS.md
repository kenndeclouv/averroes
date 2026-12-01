# Panduan Arsitektur & Aturan Pengembangan (AGENTS.MD)

Dokumen ini berisi panduan teknis lengkap, aturan konvensi, arsitektur sistem, skema database, alur bisnis, dan petunjuk langkah-demi-langkah bagi pengembang maupun AI agent yang melanjutkan pengembangan sistem **Averroes Digital Islamic School Management System**.

---

## 1. Ikhtisar Proyek

- **Framework:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL
- **Frontend / UI:** Blade Templates, Sneat Bootstrap 5 Admin Template, FontAwesome 6, SweetAlert2, DataTables.
- **Tujuan Sistem:** Pengelolaan menyeluruh operasional sekolah & pondok pesantren (Santri, Pengajar/Ustadz, Administrasi, PPDB, Penilaian CBT, Presensi/Perizinan, Jurnal Mengajar, Keuangan Kas, Sarpras, dan Manajemen Sistem).

---

## 2. Sistem Role & Hak Akses (Multi-Role Architecture)

Aplikasi Averroes menggunakan relasi **Many-to-Many** antara `users` dan `roles` melalui tabel pivot `role_user`. Satu akun user dapat memiliki banyak peran sekaligus (contoh: akun Super Admin yang merangkap sebagai Ustadz dan Santri).

### A. Konsep Active Role Context (Mode Peran Aktif)
Agar sidebar dan navigasi tidak berantakan saat user memiliki banyak role, sistem menerapkan pola **Active Role Context**:
1. **Penyimpanan Status:** Peran yang sedang aktif disimpan dalam session `session('active_role')`.
2. **Auto-Detect Berdasarkan URL:**
   Di model [app/Models/User.php](app/Models/User.php), accessor `active_role` secara otomatis mendeteksi URL yang sedang diakses:
   - Mengakses `/superadmin/*` ➔ Mode aktif otomatis menjadi `super_admin`.
   - Mengakses `/teacher/*` ➔ Mode aktif otomatis menjadi `teacher`.
   - Mengakses `/administrationadmin/*` ➔ Mode aktif otomatis menjadi `administration_admin`.
   - Mengakses `/student/*` ➔ Mode aktif otomatis menjadi `student`.
   - Mengakses `/treasurer/*` ➔ Mode aktif otomatis menjadi `treasurer`.
   - Mengakses `/parent/*` ➔ Mode aktif otomatis menjadi `parent`.
   - Mengakses `/facilitiesadmin/*` ➔ Mode aktif otomatis menjadi `facilities_admin`.
   - Mengakses `/studentregistrant/*` ➔ Mode aktif otomatis menjadi `student_registrant`.
3. **Fallback:** Jika session kosong dan tidak sedang membuka prefix spesifik, peran aktif mengutamakan `super_admin` (jika user memilikinya), atau role pertama di tabel `roles`.
4. **Tampilan Nama Role di UI:** Di bagian header profil navbar maupun greeting card dashboard/title, selalu gunakan peran yang sedang aktif: `Auth::user()->active_role?->name ?? 'User'` (bukan meng-implode semua role dengan `pluck('name')`), agar tampilan tetap ringkas dan rapi ketika akun memiliki banyak role.

### B. Role Switcher di Navbar
- Terletak di [resources/views/components/nav.blade.php](resources/views/components/nav.blade.php).
- Tampilan Desktop: Dibuat minimalis identik dengan Theme Switcher (`nav-link dropdown-toggle hide-arrow`). Menampilkan ikon peran aktif (`fa-crown`, `fa-chalkboard-user`, `fa-user-tie`, dll).
- Hanya muncul jika akun memiliki lebih dari 1 role (`$user->roles->count() > 1`).
- Mengarahkan ke rute `switch.role` (`/switch-role/{roleCode}`) yang dihandle oleh [app/Http/Controllers/RoleSwitchController.php](app/Http/Controllers/RoleSwitchController.php).

### C. Sidebar Dinamis
- Terletak di [resources/views/components/sidenav.blade.php](resources/views/components/sidenav.blade.php).
- **Hanya menampilkan satu komponen sidebar** sesuai `active_role_code`, yaitu `@include('components.sidebar.' . $activeRoleCode)`.
- Link **Logo** dan menu **Beranda** otomatis mengarah ke home dashboard peran yang aktif (`route(str_replace('_', '', $activeRoleCode) . '.home')`).

### D. Tampilan Mobile & Bottom Navbar
- Pada layar mobile (`< 1200px`), navbar diposisikan di **bawah layar (bottom floating navbar)** agar mudah dijangkau satu tangan (ergonomis).
- **Layout Minimalis & Bersih:**
  - **Sisi Kiri:** Foto Profil (Avatar Akun). Logo Averroes di navbar mobile disembunyikan agar tampilan tidak sesak.
  - **Sisi Kanan:** Tombol toggle pembuka sidebar (`layout-menu-toggle`, ikon grid `fa-grid-2`).
- **Dropdown All-in-One Akun (Pop Upward):**
  - Mengklik avatar akun di sisi kiri akan membuka menu ke atas (*pop upward*) yang menyatukan:
    1. Info Identitas & Role aktif pengguna (tanpa badge tumpuk).
    2. Bagian **Beralih Peran** (jika akun memiliki multi-role).
    3. Bagian **Tema Tampilan** (Light, Dark, System) yang terintegrasi dengan TemplateCustomizer.
    4. Navigasi ke **My Profile** & Tombol **Log Out**.
- **Sidebar Slide dari Kanan:** Pada tampilan mobile, sidebar `#layout-menu` muncul meluncur (*slide-in*) dari sisi **kanan ke kiri** (bukan dari kiri seperti desktop).
- Styling dikelola di [public/assets/css/demo.css](public/assets/css/demo.css) dan diinjeksi via inline fallback di [resources/views/layouts/layout_partials/styles.blade.php](resources/views/layouts/layout_partials/styles.blade.php).

### E. Otomatisasi Gate di `AppServiceProvider`
Di [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php):
- Gate otomatis dibuat untuk setiap role di database dengan format: `is` + CamelCase dari `code` role.
  - `super_admin` ➔ `isSuperAdmin`
  - `teacher` ➔ `isTeacher`
  - `administration_admin` ➔ `isAdministrationAdmin`
  - `student` ➔ `isStudent`
  - `treasurer` ➔ `isTreasurer`
  - `facilities_admin` ➔ `isFacilitiesAdmin`
  - `parent` ➔ `isParent`
  - `student_registrant` ➔ `isStudentRegistrant`
- **PENTING:** Jika user memiliki peran `super_admin`, Gate otomatis mengembalikan nilai `true` untuk semua gate!

### F. Katalog 8 Role Aktif Sistem Saat Ini
Berikut adalah daftar seluruh 8 peran yang saat ini aktif di sistem Averroes:

| Role Code (`snake_case`) | Nama Role (ID) | Prefix URL | Route Name Dashboard | Komponen Sidebar | Tanggung Jawab Utama |
|---|---|---|---|---|---|
| `super_admin` | Super Admin | `/superadmin` | `superadmin.home` | `components.sidebar.super_admin` | Kendali penuh sistem, manajemen user, database runner, log viewer, backup/restore, impersonate. |
| `administration_admin` | Admin Administrasi | `/administrationadmin` | `administrationadmin.home` | `components.sidebar.administration_admin` | Tata usaha, master santri & guru, kelas, asrama/kamar, jadwal pelajaran, pengumuman, perizinan santri. |
| `teacher` | Ustadz | `/teacher` | `teacher.home` | `components.sidebar.teacher` | Pengisian jurnal mengajar harian (+ jam badal), materi pelajaran, bank soal & kuis CBT, persetujuan izin santri. |
| `student` | Santri | `/student` | `student.home` | `components.sidebar.student` | Akses materi pelajaran, pengerjaan ujian kuis CBT, pengajuan surat izin keluar/pulang pondok. |
| `student_registrant` | Calon Santri | `/studentregistrant` | `studentregistrant.home` | Layout polos / mandiri | Portal PPDB: pengisian biodata, upload berkas (KK, Akta, Ijazah, KTP), dan pemantauan status seleksi. |
| `parent` | Wali Santri | `/parent` | `parent.home` | `components.sidebar.parent` | Portal wali santri: monitoring perkembangan santri (terhubung via `student_has_parents`). |
| `treasurer` | Bendahara | `/treasurer` | `treasurer.home` | `components.sidebar.treasurer` | Manajemen kas & transaksi keuangan umum (pemasukan/pengeluaran) per kategori. |
| `facilities_admin` | Sarpras | `/facilitiesadmin` | `facilitiesadmin.home` | `components.sidebar.facilities_admin` | Manajemen sarana prasarana: inventaris barang, kondisi aset, dan alokasi ruangan sekolah/pondok. |

---

## 3. Panduan Menambahkan Role Baru (Step-by-Step Lengkap)

Sebagai contoh kasus nyata, asumsikan kita akan menambahkan role baru: **Kepala Sekolah** dengan kode `head_master`.

### Cheatsheet Format Case untuk Role Baru:
| Komponen | Aturan Case | Contoh untuk Kepala Sekolah |
|---|---|---|
| **Role Code di Database** | `snake_case` | `head_master` |
| **Nama Gate Laravel** | `is` + `PascalCase` | `isHeadMaster` |
| **Prefix & Name Route** | `lowercase` (tanpa spasi & underscore) | `prefix('headmaster')`, `name('headmaster.')` |
| **Folder Controller** | `PascalCase` | `app/Http/Controllers/HeadMaster/` |
| **Folder View Role** | `PascalCase` | `resources/views/roles/HeadMaster/` |
| **Folder View Fitur** | `lowercase` / `snake_case` | `resources/views/roles/HeadMaster/evaluation/` |
| **File Komponen Sidebar** | `components.sidebar.{code_snake_case}` | `resources/views/components/sidebar/head_master.blade.php` |
| **File Blade** | `lowercase` | `index.blade.php`, `create.blade.php` |

---

### Langkah 1: Daftarkan di Database (`RoleSeeder.php`)
Buka [database/seeders/RoleSeeder.php](database/seeders/RoleSeeder.php), tambahkan role ke array `$roles`:
```php
[
    'name' => 'Kepala Sekolah',
    'code' => 'head_master', // WAJIB snake_case unik!
],
```
Jalankan:
```bash
php artisan db:seed --class=RoleSeeder
```
*(Atau tambahkan record baru langsung via menu Super Admin ➔ Database ➔ Tabel `roles`).*

---

### Langkah 2: Buat Controller Dashboard Role
Buat folder baru dengan format **PascalCase**: `app/Http/Controllers/HeadMaster/`.  
Lalu buat file [app/Http/Controllers/HeadMaster/HomeController.php](app/Http/Controllers/HeadMaster/HomeController.php):
```php
<?php

namespace App\Http\Controllers\HeadMaster;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('roles.HeadMaster.home.index');
    }
}
```

---

### Langkah 3: Daftarkan Routing di `routes/web.php`
> ⚠️ **ATURAN WAJIB PREFIX & NAME ROUTE:**  
> Prefix dan nama route role **TIDAK BOLEH** mengandung underscore `_`. Hapus karakter underscore dari `code` role!  
> Karena `MainController` mencari route berdasarkan formula: `str_replace('_', '', $roleCode) . '.home'`.

Tambahkan grup rute di [routes/web.php](routes/web.php) dengan middleware `can:isHeadMaster`:
```php
/**
 * **Head Master Routes**
 */
Route::prefix('headmaster')->name('headmaster.')->middleware(['auth', 'can:isHeadMaster'])->group(function () {
    Route::redirect('/', '/headmaster/home', 301);
    Route::get('home', [\App\Http\Controllers\HeadMaster\HomeController::class, 'index'])->name('home');

    // Fitur-fitur lain khusus Kepala Sekolah diletakkan di sini:
    // Route::prefix('report')->name('report.')->group(...);
});
```

---

### Langkah 4: Buat Komponen Sidebar
Nama file komponen sidebar **WAJIB SAMA PERSIS** dengan `code` role di database (menggunakan `snake_case`).  
Buat file [resources/views/components/sidebar/head_master.blade.php](resources/views/components/sidebar/head_master.blade.php):
```blade
<li class="menu-item {{ request()->routeIs('headmaster.home') ? 'active' : '' }}">
    <a href="{{ route('headmaster.home') }}" class="menu-link">
        <i class="menu-icon fa-solid fa-gauge-high fs-6"></i>
        <div class="text-truncate">Dashboard</div>
    </a>
</li>

<li class="menu-item {{ request()->routeIs('headmaster.report.*') ? 'active' : '' }}">
    <a href="{{ route('headmaster.report.index') }}" class="menu-link">
        <i class="menu-icon fa-solid fa-file-signature fs-6"></i>
        <div class="text-truncate">Laporan Evaluasi</div>
    </a>
</li>
```

---

### Langkah 5: Buat View Blade
Buat folder view dengan format **PascalCase**:  
`resources/views/roles/HeadMaster/home/`  
Lalu buat file `index.blade.php`:
```blade
@extends('layouts.app')
@section('title', 'Dashboard ' . (Auth::user()->active_role?->name ?? 'Kepala Sekolah'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">Dashboard Kepala Sekolah</h4>
    <div class="card">
        <div class="card-body">
            Selamat datang di panel Kepala Sekolah!
        </div>
    </div>
</div>
@endsection
```

---

### Langkah 6: Daftarkan Ikon Role di Navbar Switcher
Buka [resources/views/components/nav.blade.php](resources/views/components/nav.blade.php), tambahkan kondisi icon untuk `head_master` di tombol trigger dan list dropdown:
```blade
{{-- Pada icon trigger desktop: --}}
@elseif ($user->active_role_code === 'head_master')
    <i class="fa-solid fa-user-tie fa-xl"></i>

{{-- Pada list item dropdown (desktop & mobile): --}}
@elseif ($r->code === 'head_master')
    <i class="fa-solid fa-user-tie me-2 text-primary"></i>
```

---

### Langkah 7: Sinkronisasi URL Auto-Detect di Model User
Buka [app/Models/User.php](app/Models/User.php) pada method `getActiveRoleAttribute()`, daftarkan prefix URL ke role code pada `$prefixRoleMap`:
```php
'headmaster' => 'head_master',
```
Dengan menambahkan baris ini, ketika pengguna mengakses URL apa pun berawalan `/headmaster/*`, sistem otomatis mengaktifkan mode Kepala Sekolah dan menampilkan sidebar Kepala Sekolah tanpa perlu switch manual!

---

### Langkah 8: Bersihkan Cache Rute
Setelah menambahkan rute dan view baru, jalankan:
```bash
php artisan optimize:clear
```

---

## 4. Konvensi Penamaan (Naming Conventions)

Patuhi konvensi berikut tanpa pengecualian:

| Elemen | Aturan Format | Contoh | Catatan |
|---|---|---|---|
| **Role Code di DB** | `snake_case` | `super_admin`, `teacher` | Digunakan untuk nama komponen sidebar dan Gate check. |
| **Prefix & Name Route Role** | Huruf kecil tanpa spasi/underscore | `superadmin`, `superadmin.` | `MainController` mencari route berdasarkan `str_replace('_', '', $roleCode) . '.home'`. |
| **Nama Gate (Laravel Gate)** | `is` + `CamelCase` | `isSuperAdmin`, `isTeacher` | Digenerate otomatis oleh `AppServiceProvider`. |
| **Nama Folder Controller Role** | `PascalCase` | `SuperAdmin`, `AdministrationAdmin` | Diletakkan di bawah `app/Http/Controllers/`. |
| **Nama Controller Fitur** | `{Fitur}Controller.php` | `TeachingJournalController.php` | |
| **Nama Folder View Role** | `PascalCase` | `resources/views/roles/SuperAdmin/` | |
| **Nama Folder View Fitur** | `lowercase` atau `snake_case` | `journal/`, `user/`, `database/` | |
| **Nama Komponen Sidebar** | `components.sidebar.{code}` | `components.sidebar.super_admin.blade.php` | Menggunakan kode snake_case role di database. |
| **Relasi Model (Methods)** | `PascalCase` | `$user->Teacher`, `$user->Student` | Sesuai aturan arsitektur di header model. |

---

## 5. Struktur Direktori Utama

```text
averroes/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── SuperAdmin/             # Controller utilitas & manajemen sistem
│   │   │   ├── AdministrationAdmin/    # Controller tata usaha (santri, guru, jadwal, dll)
│   │   │   ├── Teacher/                # Controller ustadz (jurnal, CBT, materi, izin)
│   │   │   ├── Student/                # Controller santri (belajar materi, kuis, izin)
│   │   │   ├── StudentRegistrant/      # Controller alur pendaftaran PPDB online
│   │   │   ├── Treasurer/              # Controller bendahara (kas & transaksi)
│   │   │   ├── FacilitiesAdmin/        # Controller sarpras (inventaris & ruangan)
│   │   │   ├── Parent/                 # Controller portal wali santri
│   │   │   ├── MainController.php      # Redirector login berbasis active role
│   │   │   ├── RoleSwitchController.php# Controller peralihan peran aktif
│   │   │   └── AccountController.php   # Edit profil mandiri user
│   │   └── Middleware/
│   │       └── CheckPermission.php     # Middleware cek hak akses fitur granular
│   ├── Models/                         # Eloquent Models (User, Student, Teacher, Quiz, dll)
│   └── Providers/
│       └── AppServiceProvider.php      # Definisi Gates & Blade directives
├── database/
│   ├── migrations/                     # Riwayat skema tabel MySQL
│   └── seeders/                        # RoleSeeder, UserSeeder, FeatureSeeder, DatabaseSeeder
├── resources/
│   └── views/
│       ├── common/account/             # Halaman edit profil mandiri
│       ├── components/
│       │   ├── nav.blade.php           # Top navbar (desktop & mobile all-in-one)
│       │   ├── sidenav.blade.php       # Layout aside / menu sidebar
│       │   └── sidebar/                # Komponen menu per role (super_admin, teacher, dll)
│       ├── layouts/
│       │   ├── app.blade.php           # Master layout dengan menu & impersonate banner
│       │   └── appwithoutmenu.blade.php# Layout polos tanpa sidebar (PPDB)
│       └── roles/                      # View halaman per role (SuperAdmin, Teacher, dll)
└── routes/
    └── web.php                         # Definisi seluruh rute aplikasi
```

---

## 6. Fitur Developer & Utilitas Sistem yang Sudah Ada

Aplikasi ini sudah dilengkapi berbagai tool utilitas tingkat lanjut di menu **Super Admin**:

### 1. User Impersonation (Login Sebagai User Lain)
- **Rute:** `POST /superadmin/user/impersonate/{user}` & `GET /impersonate/leave`
- **Controller:** [app/Http/Controllers/SuperAdmin/ImpersonateController.php](app/Http/Controllers/SuperAdmin/ImpersonateController.php)
- **Cara Kerja:** Super Admin dapat mengklik ikon detektif 🕵️‍♂️ (`fa-user-secret`) pada tabel Manajemen User (`/superadmin/user`). Sesi super admin disimpan di `session('impersonate_by')` dan admin langsung masuk ke akun user target.
- **Keluar:** Terdapat sticky banner warna kuning di atas layout dengan tombol hitam *"Kembali ke Super Admin"* yang otomatis mengembalikan sesi semula.

### 2. Backup & Restore Total (Database & Storage)
- **Rute:** `/superadmin/backup/*`
- **Controller:** [app/Http/Controllers/SuperAdmin/BackupController.php](app/Http/Controllers/SuperAdmin/BackupController.php)
- **Pilihan Backup:**
  1. *Backup Database:* Menghasilkan file `.sql`.
  2. *Backup Total:* Menghasilkan file `.zip` berisi dump database `.sql` + seluruh folder `storage/app/public` (dokumen, foto, berkas pendaftaran).
- **Restore:** Mendukung restore langsung dari daftar backup di server maupun upload file `.zip` / `.sql` dari komputer lokal.

### 3. Log Viewer Terintegrasi
- **Rute:** `/superadmin/logviewer`
- **Controller:** [app/Http/Controllers/SuperAdmin/SuperAdminLogViewer.php](app/Http/Controllers/SuperAdmin/SuperAdminLogViewer.php)
- Berguna untuk membaca, mendownload, dan menghapus error log `storage/logs/laravel.log` langsung dari browser tanpa perlu membuka terminal / cPanel.

### 4. Database Inspector & SQL Runner
- **Rute:** `/superadmin/database`
- **Controller:** [app/Http/Controllers/SuperAdmin/SuperAdminDatabase.php](app/Http/Controllers/SuperAdmin/SuperAdminDatabase.php)
- Fitur untuk melihat daftar tabel, isi data tabel, mengedit record secara inline, menghapus data, dan mengeksekusi raw query SQL via web.

### 5. System CLI Runner
- **Rute:** `/superadmin/system`
- **Controller:** [app/Http/Controllers/SuperAdmin/SuperAdminSystem.php](app/Http/Controllers/SuperAdmin/SuperAdminSystem.php)
- Berguna untuk menjalankan perintah artisan (seperti `optimize:clear`, `migrate`, dll) langsung melalui antarmuka web.

---

## 7. Aturan Kritis, Gotchas & Larangan Keras (CRITICAL RULES)

### ⚠️ A. Password Hashing (Jangan Double Hash!)
Model [app/Models/User.php](app/Models/User.php) telah memiliki mutator:
```php
public function setPasswordAttribute($value)
{
    $this->attributes['password'] = Hash::needsRehash($value) ? bcrypt($value) : $value;
}
```
**LARANGAN:** Jangan pernah menjalankan `$userData['password'] = Hash::make($request->password)` di dalam Controller sebelum memanggil `$user->update()` atau `$user->create()`. Hal itu akan menyebabkan password di-hash dua kali (*double hashing*), sehingga user tidak akan pernah bisa login dengan password tersebut! Cukup oper raw string password ke model.

### ⚠️ B. Global Scope `excludeSuperAdmin` pada Teacher & Student
Model [Teacher.php](app/Models/Teacher.php) dan [Student.php](app/Models/Student.php) memiliki global scope `excludeSuperAdmin` yang mengabaikan record dengan `id = 1`.
- **Solusi Aman:** Scope ini sudah disesuaikan agar mengecualikan pemeriksaan jika query mencari `user_id` milik user yang sedang login (`Auth::id()`).
- Di [app/Models/User.php](app/Models/User.php), relasi `$user->Teacher()` dan `$user->Student()` telah ditambahkan `->withoutGlobalScope('excludeSuperAdmin')`.
- Jika membuat query manual yang mencari data santri/guru milik akun super admin, selalu sertakan `withoutGlobalScopes()`.

### ⚠️ C. Auto-Provision Kolom Wajib Child Table saat Assign Role
Tabel `teachers` dan `students` di MySQL memiliki kolom berstatus `NOT NULL` tanpa nilai default:
- Tabel `teachers`: membutuhkan `full_name`, `birth_date`, `birth_place`, `gender`, `type`.
- Tabel `students`: membutuhkan `full_name`, `nis`, `nisn`, `birth_date`, `birth_place`, `gender`, `student_status`.

Setiap kali menambahkan role `teacher` atau `student` ke akun user di [UserController.php](app/Http/Controllers/SuperAdmin/UserController.php), **wajib** mengisi seluruh kolom wajib tersebut dengan nilai default yang aman (termasuk auto-generate NISN unik). Mengabaikan field ini akan memicu error `SQLSTATE[HY000]: General error: 1364 Field '...' doesn't have a default value`.

### ⚠️ D. CSRF Token & Form Method pada AJAX/Modal
Untuk form edit atau update data yang menggunakan metode HTTP `PUT` di dalam modal/script JavaScript:
- Jangan gunakan method `PUT` murni pada headers AJAX jika server LiteSpeed/cPanel menolaknya.
- Gunakan method `POST` dengan parameter `_method: 'PUT'` dan selalu sertakan header:
  `'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')`
  untuk mencegah error `CSRF token mismatch`.

### ⚠️ E. Jam Badal Jurnal Mengajar
Pada fitur Jurnal Mengajar (`TeachingJournalController` di role Teacher dan AdministrationAdmin):
- Field `total_replacement_hours` (Jam Badal) bersifat **opsional / nullable** (default bernilai 0).
- Jangan membuat input ini menjadi `required` di frontend Blade maupun di validasi controller.

### ⚠️ F. Selalu Bersihkan Cache Route di Lingkungan Production
Karena aplikasi menggunakan pencarian nama rute dinamis (`route(str_replace('_', '', $role) . '.home')`), setiap kali menambahkan route baru di server production, **wajib** menjalankan:
```bash
php artisan optimize:clear
```
atau akses menu **Super Admin** ➔ **System** ➔ jalankan command clear cache agar rute baru segera terdeteksi dan tidak melempar `RouteNotFoundException`.

---

## 8. Arsitektur Data & Relasi Model Utama (Core Schema & Relationships)

Averroes menerapkan konsep **User-Centric Profile Extension**. Model `User` bertindak sebagai entitas autentikasi utama, sedangkan atribut spesifik disimpan di tabel anak masing-masing.

```mermaid
erDiagram
    User ||--o| Teacher : "1 to 1 (user_id)"
    User ||--o| Student : "1 to 1 (user_id)"
    User ||--o| StudentRegistrant : "1 to 1 (user_id)"
    User ||--o| StudentParent : "1 to 1 (user_id)"
    User }|--|{ Role : "via role_user"
    User }|--|{ Feature : "via permissions"

    StudentParent }|--|{ Student : "via student_has_parents"
    Student }|--o| Classes : "class_id"
    Student }|--o| Room : "room_id (kamar asrama)"
    Student ||--o{ StudentPermit : "has many"
    Student ||--o{ QuizAttempt : "has many"

    Teacher ||--o{ TeachingJournal : "teacher_id"
    Teacher ||--o{ Material : "teacher_id"
    Teacher ||--o{ Quiz : "teacher_id"

    Quiz ||--o{ Question : "quiz_id"
    Question ||--o{ QuestionOption : "question_id"
    QuizAttempt ||--o{ QuizAnswer : "quiz_attempt_id"

    Classes ||--o{ ClassSchedule : "class_id"
    Room ||--o{ Inventory : "room_id"
```

### 1. Entitas Profil Anak (Child Entities)
- `Teacher`: Memuat NIP, nama lengkap, tempat/tanggal lahir, jenis kelamin, alamat, nomor telepon.
- `Student`: Memuat NIS, NISN, biodata lengkap, data orang tua (ayah/ibu, pekerjaan, penghasilan, kontak WA), riwayat hafalan Al-Qur'an (`quran_memorization`), motivasi sekolah, dan riwayat kesehatan.
- `StudentParent`: Menyimpan profil wali santri yang dihubungkan ke santri via tabel pivot `student_has_parents`.
- `StudentRegistrant`: Memuat data pendaftaran PPDB calon santri beserta lampiran berkas (KK, Akta, Ijazah, KTP Orang Tua).

### 2. Entitas Akademik & Asrama
- `Classes` (`classes`): Menyimpan data kelas belajar (contoh: 7A, 8B, 10 IPA).
- `Room` (`rooms`): Menyimpan data ruangan / kamar asrama santri (kobong) dan kapasitasnya.
- `TeachingSubject`: Mata pelajaran yang diajarkan (contoh: Matematika, Fiqih, Nahwu, Bahasa Arab).
- `ClassSchedule`: Jadwal pelajaran yang menghubungkan kelas, ustadz pengajar, mata pelajaran, hari, dan jam.
- `Semester`: Periode tahun ajaran dan semester aktif (Ganjil/Genap).

### 3. Entitas CBT (Computer Based Test / Ujian Kuis)
- `Quiz`: Header kuis (judul, durasi menit, passing grade, acak soal, jadwal buka/tutup).
- `Question`: Butir pertanyaan (teks soal, gambar, bobot nilai, tipe pilihan ganda / esai).
- `QuestionOption`: Opsi pilihan jawaban (A, B, C, D, E) dan flag `is_correct`.
- `QuizAttempt`: Sesi pengerjaan santri (waktu mulai, waktu selesai, nilai akhir, status submit).
- `QuizAnswer`: Pilihan jawaban yang dipilih santri per butir soal.

### 4. Entitas Jurnal Mengajar & Perizinan
- `TeachingJournal`: Log harian mengajar ustadz. Menyimpan kelas, mata pelajaran, jam mengajar pokok, **jam badal** (`total_replacement_hours`), materi yang dibahas, dan kendala kelas.
- `StudentPermit`: Surat izin santri keluar pondok atau pulang ke rumah. Memuat alasan, tanggal mulai, tanggal kembali, ustadz pemberi izin, dan status (`pending`, `approved`, `rejected`).

### 5. Entitas Keuangan & Sarpras
- `Transaction`: Pencatatan kas masuk / keluar umum yayasan.
- `TransactionCategory`: Kategori keuangan (contoh: Operasional, Pemasukan Donasi, Belanja Dapur).
- `Inventory`: Aset sarana prasarana yang ditempatkan di ruangan tertentu (`room_id`) beserta jumlah dan kondisinya.

---

## 9. Sistem Otorisasi Dua Lapis (Dual-Layer Authorization)

Averroes menerapkan sistem otorisasi berlapis untuk memastikan keamanan:

```text
Request Masuk
     │
     ▼
[Layer 1: Gate Role] ───( Cek can:isRole via AppServiceProvider )
     │  (Lolos jika memiliki role atau user adalah Super Admin)
     ▼
[Layer 2: Permission Granular] ───( Cek middleware 'permission:feature_code' )
     │  (Dicek oleh CheckPermission.php terhadap tabel 'permissions')
     ▼
Controller Action Dieksekusi
```

1. **Layer 1: Gate Berbasis Role (`can:is...`)**
   - Digunakan untuk melindungi seluruh rute di bawah prefix role (contoh: `can:isTeacher` untuk `/teacher/*`).
   - Dibuat otomatis oleh `AppServiceProvider` berdasarkan kode di tabel `roles`.
   - Akun dengan role `super_admin` selalu otomatis lolos Gate ini.

2. **Layer 2: Permission Granular (`CheckPermission.php`)**
   - Digunakan untuk membatasi fitur spesifik di panel Admin Administrasi, contoh:
     `middleware('permission:show_student')`
     `middleware('permission:create_student')`
     `middleware('permission:delete_student_permit')`
   - Daftar kode izin dikelola di tabel `features` (didaftarkan via `FeatureSeeder.php`).
   - Izin per user dicatat di tabel pivot `permissions` (`user_id`, `feature_id`).
   - Super Admin otomatis memiliki akses ke seluruh `Feature::pluck('code')`.

---

## 10. Alur Bisnis Utama Sistem (Core Workflows)

### Alur 1: Pendaftaran Calon Santri (PPDB Online)
1. Calon santri mendaftar akun di portal registrasi ➔ Mendapatkan role `student_registrant`.
2. Login dan mengisi formulir biodata lengkap serta mengupload berkas wajib (KK, Akta Kelahiran, Ijazah, KTP Ayah & Ibu) di `/studentregistrant/home`.
3. Admin Administrasi (`/administrationadmin/studentregistrant`) meninjau kelengkapan berkas dan status pembayaran formulir.
4. Jika dinyatakan **Lulus / Diterima**:
   - Data calon santri dikonversi menjadi santri aktif di tabel `students`.
   - Diberikan NIS & NISN resmi, dialokasikan ke `classes` dan `rooms` (asrama).
   - Akun user diberikan role `student`.

### Alur 2: Pengajuan & Verifikasi Izin Keluar Santri (`StudentPermit`)
1. Santri mengajukan izin melalui panel Santri (`/student/permit/create`) dengan menyertakan alasan dan rentang tanggal.
2. Status awal izin berstatus `pending`.
3. Ustadz (`/teacher/studentpermit`) atau Admin Administrasi meninjau pengajuan dan memberikan keputusan:
   - **Disetujui (`approved`):** Surat izin digital dapat dicetak oleh santri / pos keamanan pondok.
   - **Ditolak (`rejected`):** Alasan penolakan dicatat.
4. Ketika santri kembali ke pondok, tanggal kepulangan aktual diverifikasi oleh petugas.

### Alur 3: Ujian Kuis CBT (Computer Based Test)
1. Ustadz membuat kuis di `/teacher/quizzes`, menentukan durasi pengerjaan, KKM, dan memasukkan butir soal + kunci jawaban.
2. Kuis dipublikasikan ke kelas tujuan.
3. Santri membuka `/student/quizzes`, mengklik kuis aktif, dan sistem membuat record `QuizAttempt`.
4. Countdown timer berjalan di sisi client & server; jawaban tersimpan otomatis ke `QuizAnswer`.
5. Saat santri mengklik selesai (atau waktu habis), sistem menghitung skor otomatis untuk soal pilihan ganda dan menampilkan hasil/pembahasan jika diizinkan ustadz.

### Alur 4: Jurnal Mengajar Harian Ustadz
1. Setelah menyelesaikan sesi tatap muka di kelas, ustadz membuka `/teacher/journals/create`.
2. Ustadz memilih kelas, mata pelajaran, jam mengajar pokok, jam badal (`total_replacement_hours` jika menggantikan ustadz lain), dan ringkasan materi/kendala.
3. Jurnal tersimpan dan menjadi dasar rekap kehadiran mengajar serta beban kerja ustadz bulanan.

---

## 11. Setup Lingkungan Lokal & Kredensial Pengujian

### Urutan Instalasi Proyek:
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### Akun Bawaan Seeder:
| Email / Username | Password | Role Default | Catatan |
|---|---|---|---|
| `superadmin` / `superadmin@example.com` | `superadmin` | `super_admin` | Memiliki profil terhubung ke `Student` dan `Teacher`. |
| `admin1` / `admin1@example.com` | `admin` | `administration_admin` | Diberikan izin fitur tertentu. |
| `admin2` / `admin2@example.com` | `admin` | `administration_admin` | Diberikan izin hampir seluruh fitur. |

---

## 12. Matriks Kematangan Modul (Maturity Matrix) & Roadmap

Dokumen ini mencatat modul yang sudah siap pakai (*production-ready*) dan modul yang masih berupa fondasi/stub:

| Modul | Status Kematangan | Catatan Pengembang Selanjutnya |
|---|---|---|
| **Manajemen User & Multi-Role** | 🟢 Selesai (Mature) | Active context, URL auto-detect, switcher navbar, auto-provision NOT NULL columns. |
| **Utilitas Super Admin** | 🟢 Selesai (Mature) | Backup total (DB + storage zip), log viewer, database runner, impersonation, system runner. |
| **PPDB Online (Calon Santri)** | 🟢 Selesai (Mature) | Upload dokumen, verifikasi administrasi, konversi calon santri. |
| **CBT Kuis & Soal Ujian** | 🟢 Selesai (Mature) | Timer ujian, pilihan ganda, auto scoring, hasil review santri & ustadz. |
| **Jurnal Mengajar Ustadz** | 🟢 Selesai (Mature) | Jam pokok & jam badal (nullable), rekap pengajaran. |
| **Perizinan Santri (Permit)** | 🟢 Selesai (Mature) | Pengajuan santri, approval ustadz/admin, cetak surat izin. |
| **Portal Sarpras (`FacilitiesAdmin`)**| 🟡 Menengah (Stub) | CRUD inventaris barang & ruangan sudah ada. Perlu alur peminjaman aset. |
| **Portal Keuangan (`Treasurer`)** | 🟡 Menengah (Stub) | Baru kas masuk/keluar umum. Perlu pos tagihan santri (SPP bulanan) & invoice. |
| **Portal Wali Santri (`Parent`)** | 🔴 Tahap Awal (Stub) | Baru halaman sambutan. Perlu dihubungkan ke monitoring nilai, hafalan, dan izin anak. |
| **Modul Tahfidz Al-Qur'an** | ⚪ Direncanakan (Roadmap) | Pencatatan ziyadah & muraja'ah santri (Juz, Surat, Ayat, nilai tajwid). |
| **Presensi Shalat & Yaumiyah** | ⚪ Direncanakan (Roadmap) | Presensi shalat 5 waktu & amalan harian santri di pondok. |
| **Buku Nilai & Cetak Raport PDF**| ⚪ Direncanakan (Roadmap) | Akumulasi nilai tugas, UTS, UAS menjadi file raport resmi. |
| **WhatsApp Gateway** | ⚪ Direncanakan (Roadmap) | Broadcast otomatis tagihan SPP & izin santri langsung ke nomor HP wali santri. |

---

## 13. REST API & Integrasi Eksternal (API Key & Laravel Sanctum)

> 📘 **Dokumentasi Lengkap API:** Untuk spesifikasi detail setiap parameter request, body JSON, panduan integrasi `averroes-first`, dan contoh cURL/JavaScript, lihat file [API.md](file:///d:/Projects/averroes/averroes/API.md).

Sistem Averroes menyediakan antarmuka REST API dengan **Dual-Authentication** (Mendukung API Key dan Sanctum Token) yang ditangani oleh middleware [app/Http/Middleware/ApiAuthenticate.php](app/Http/Middleware/ApiAuthenticate.php):

### A. Metode Autentikasi Fleksibel
1. **Dynamic Database API Key (Server-to-Server, mirip Google / Stripe API Key):**
   - Dikelola melalui UI Super Admin di rute `/superadmin/apikey` (`ApiKeyController`).
   - Fitur: Beri nama kunci, atur masa berlaku (30, 90, 365 hari atau selamanya), toggle aktif/nonaktif, pantau waktu terakhir digunakan (*last used at*), dan cabut/hapus key.
   - Keamanan: Kunci asli (`avr_live_...`) hanya ditampilkan satu kali saat pembuatan. Di database hanya disimpan hash SHA-256 (`api_keys.key`), prefix, dan 4 karakter terakhir (`avr_live_••••••••4b8c`).
   - Klien mengirimkan header HTTP:
     `X-API-KEY: avr_live_xxxxxx`
   - Fallback lokal: Dapat juga membaca static key dari `.env` (`AVERROES_API_KEY`).
2. **User Session Token (Untuk Aplikasi Mobile):**
   - Menggunakan Laravel Sanctum Bearer Token via header:
     `Authorization: Bearer {token}`

### B. Daftar Endpoint API Aktif (`/api/v1/...`)

| Method | Endpoint | Akses | Controller | Fungsi |
|---|---|---|---|---|
| `POST` | `/api/v1/auth/login` | Publik | `AuthController@login` | Autentikasi user & penerbitan Bearer Token Sanctum. |
| `POST` | `/api/v1/auth/logout` | `api.auth` | `AuthController@logout` | Mencabut/menghapus token sesi aktif saat ini. |
| `GET` | `/api/v1/auth/me` | `api.auth` | `AuthController@me` | Mendapatkan biodata akun user, role aktif, & profil santri/guru. |
| `GET` | `/api/v1/students` | `api.auth` (Key / Token) | `StudentController@index` | Mengambil daftar santri terpaginasi dengan filter & pencarian. |
| `GET` | `/api/v1/students/{identifier}` | `api.auth` (Key / Token) | `StudentController@show` | Mengambil detail lengkap santri berdasarkan `id`, `nis`, atau `nisn`. |
| `GET` | `/api/v1/students/statistics` | Publik | `StudentController@statistics` | Mengambil ringkasan statistik (total santri, rasio gender, rata-rata juz hafalan) untuk widget landing page. |

### C. Parameter Query pada `/api/v1/students`
- `search`: Pencarian fleksibel berdasarkan `full_name`, `name`, `nis`, atau `nisn`.
- `class_id`: Filter santri berdasarkan ID kelas.
- `room_id`: Filter santri berdasarkan ID kamar asrama.
- `gender`: Filter jenis kelamin (`male` / `female`).
- `status`: Filter status santri (contoh: `Yatim`, `Piatu`, `Non Yatim Piatu`).
- `per_page`: Jumlah data per halaman (default 15, maks 100).
- `sort_by`: Kolom pengurutan (`name`, `full_name`, `nis`, `nisn`, `quran_memorization`, `created_at`).
- `sort_order`: Arah pengurutan (`asc` atau `desc`).

### D. Format Respons Standar
Semua respons API mengikuti standar JSON konsisten:
```json
{
    "success": true,
    "message": "Pesan deskriptif keberhasilan",
    "data": { ... },
    "meta": { "current_page": 1, "last_page": 1, "per_page": 15, "total": 12 }
}
```
Atau jika terjadi error / tidak ditemukan:
```json
{
    "success": false,
    "message": "Pesan error",
    "data": null
}
```
