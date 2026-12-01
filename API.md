# Averroes REST API Documentation (v1)

Selamat datang di dokumentasi resmi **Averroes REST API**. API ini dirancang untuk memudahkan integrasi antara core aplikasi **Averroes Digital Islamic School Management System** dengan aplikasi eksternal seperti **Landing Page (`averroes-first`)**, aplikasi mobile santri/wali santri, maupun integrasi mesin IoT (seperti pemindai kartu RFID gerbang asrama).

---

## 1. Ikhtisar & Base URL

- **Versi API:** `v1`
- **Format Pertukaran Data:** `JSON`
- **Header Wajib untuk Semua Request:**
  ```http
  Accept: application/json
  Content-Type: application/json
  ```
- **Base URL Pengembangan (Local):**
  ```text
  http://localhost:8000/api/v1
  ```
- **Base URL Produksi:**
  ```text
  https://app.averroes.sch.id/api/v1
  ```

---

## 2. Metode Autentikasi (Dual-Auth)

Averroes mendukung dua metode autentikasi sesuai dengan skenario penggunaan:

```text
               ┌────────────────────────────────────────────────────────┐
               │                  Klien yang Mengakses                  │
               └───────────────────────────┬────────────────────────────┘
                                           │
                    ┌──────────────────────┴──────────────────────┐
                    ▼                                             ▼
       [ Server-to-Server ]                           [ User / Mobile Client ]
   Landing Page (averroes-first),                   Aplikasi Mobile Android / iOS
        Mesin IoT, Webhook                             Wali Santri atau Santri
                    │                                             │
                    ▼                                             ▼
           Gunakan Header:                               Gunakan Header:
      X-API-KEY: avr_live_xxxx                      Authorization: Bearer {token}
```

### A. Metode 1: Server-to-Server API Key (Rekomendasi untuk `averroes-first`)
- **Peruntukan:** Mesin atau server eksternal yang tidak memerlukan login akun user (seperti `averroes-first`).
- **Cara Mendapatkan Kunci:**
  Masuk ke panel **Super Admin ➔ Tools ➔ API Keys** (`/superadmin/apikey`) ➔ Klik **"+ Buat API Key Baru"** ➔ Beri nama & simpan token `avr_live_...`.
- **Header yang Dikirimkan:**
  ```http
  X-API-KEY: avr_live_Oj3nIMWULkO6U7oQ1TYq2pO0kDZpj1HYSjNRJ2rN
  ```

### B. Metode 2: User Bearer Token (Laravel Sanctum)
- **Peruntukan:** Klien di mana ada pengguna manusia spesifik yang melakukan autentikasi login (seperti aplikasi mobile Santri atau Wali Santri).
- **Cara Mendapatkan Token:** Melakukan request ke endpoint `POST /api/v1/auth/login`.
- **Header yang Dikirimkan:**
  ```http
  Authorization: Bearer 1|tzw9WWCt2kIAdaD9NgYvIM1nsRzZ5NRnW9kPDDOj2c4cc316
  ```

---

## 3. Format Respons Standar & Kode Status

Semua respons API Averroes memiliki struktur JSON yang seragam:

### Respons Berhasil (Success)
```json
{
    "success": true,
    "message": "Pesan deskripsi keberhasilan operasi",
    "data": { ... },
    "meta": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 15,
        "total": 12
    }
}
```

### Respons Gagal (Error)
```json
{
    "success": false,
    "message": "Pesan deskripsi kegagalan atau alasan ditolak",
    "data": null
}
```

### Daftar Kode HTTP Status:
| Kode | Makna | Keterangan |
|---|---|---|
| `200 OK` | Sukses | Request berhasil diproses dan mengembalikan data. |
| `201 Created` | Dibuat | Data baru berhasil dibuat di database. |
| `401 Unauthorized` | Belum Login / Kunci Salah | Header `X-API-KEY` tidak valid atau `Bearer Token` hilang/kadaluarsa. |
| `403 Forbidden` | Dilarang | Akun dinonaktifkan atau tidak punya hak akses untuk fitur ini. |
| `404 Not Found` | Tidak Ditemukan | Data yang dicari (berdasarkan ID/NIS/NISN) tidak ada di database. |
| `422 Unprocessable` | Validasi Gagal | Format data atau input form yang dikirim tidak sesuai aturan validasi. |
| `500 Server Error` | Kesalahan Server | Terjadi error internal di server. |

---

## 4. Katalog Endpoint Lengkap

### Ringkasan Rute:
| No | Method | Endpoint | Tingkat Akses | Deskripsi Singkat |
|---|---|---|---|---|
| 1 | `POST` | `/api/v1/auth/login` | Publik | Login user untuk mendapatkan Bearer Token Sanctum. |
| 2 | `GET` | `/api/v1/auth/me` | Protected | Mengambil profil user yang sedang login via token. |
| 3 | `POST` | `/api/v1/auth/logout` | Protected | Mencabut/menghapus token sesi aktif. |
| 4 | `GET` | `/api/v1/students/statistics` | Publik | Ringkasan statistik santri untuk widget landing page. |
| 5 | `GET` | `/api/v1/students` | Protected (Key / Token) | Daftar santri dengan pagination, filter, & pencarian. |
| 6 | `GET` | `/api/v1/students/{identifier}` | Protected (Key / Token) | Detail lengkap santri berdasarkan `id`, `nis`, atau `nisn`. |

---

### Endpoint 1: Login User (Generate Bearer Token)

Digunakan oleh aplikasi mobile atau SPA untuk mengautentikasi pengguna dan mendapatkan token akses.

- **Method:** `POST`
- **URL:** `/api/v1/auth/login`
- **Akses:** Publik (tanpa autentikasi)
- **Headers:**
  ```http
  Content-Type: application/json
  Accept: application/json
  ```
- **Request Body:**
  | Field | Tipe | Wajib? | Keterangan |
  |---|---|---|---|
  | `login` | String | **Ya** | Username atau Email pengguna. |
  | `password` | String | **Ya** | Kata sandi akun. |
  | `device_name`| String | Opsional | Nama perangkat klien (default: `averroes-client`). |

- **Contoh Request Body:**
  ```json
  {
      "login": "superadmin",
      "password": "superadmin",
      "device_name": "Mobile Android Wali Santri"
  }
  ```

- **Contoh Respons Sukses (`200 OK`):**
  ```json
  {
      "success": true,
      "message": "Login berhasil",
      "data": {
          "token": "1|tzw9WWCt2kIAdaD9NgYvIM1nsRzZ5NRnW9kPDDOj2c4cc316",
          "token_type": "Bearer",
          "user": {
              "id": 1,
              "name": "Super Admin",
              "username": "superadmin",
              "email": "superadmin@example.com",
              "photo": "https://api.dicebear.com/6.x/initials/svg?seed=Super+Admin",
              "status": "online",
              "active_role": "super_admin",
              "roles": {
                  "super_admin": "Super Admin",
                  "teacher": "Ustadz",
                  "student": "Santri"
              }
          }
      }
  }
  ```

- **Contoh Respons Gagal (`401 Unauthorized`):**
  ```json
  {
      "success": false,
      "message": "Kredensial yang diberikan tidak cocok dengan data kami.",
      "data": null
  }
  ```

---

### Endpoint 2: Profil Pengguna Saat Ini (`Me`)

Mengambil biodata user yang terasosiasi dengan Bearer Token yang dikirimkan.

- **Method:** `GET`
- **URL:** `/api/v1/auth/me`
- **Akses:** Memerlukan `Authorization: Bearer {token}`
- **Contoh Respons Sukses (`200 OK`):**
  ```json
  {
      "success": true,
      "message": "Profil pengguna berhasil diambil",
      "data": {
          "id": 1,
          "name": "Super Admin",
          "username": "superadmin",
          "email": "superadmin@example.com",
          "photo": "https://api.dicebear.com/6.x/initials/svg?seed=Super+Admin",
          "status": "online",
          "active_role": "super_admin",
          "roles": {
              "super_admin": "Super Admin",
              "teacher": "Ustadz"
          },
          "student": null,
          "teacher": {
              "id": 1,
              "full_name": "Super Admin",
              "nip": "19800101001"
          }
      }
  }
  ```

---

### Endpoint 3: Logout User (Revoke Token)

Menghapus token yang sedang digunakan sehingga tidak dapat dipakai lagi.

- **Method:** `POST`
- **URL:** `/api/v1/auth/logout`
- **Akses:** Memerlukan `Authorization: Bearer {token}`
- **Contoh Respons Sukses (`200 OK`):**
  ```json
  {
      "success": true,
      "message": "Berhasil logout dan token dicabut."
  }
  ```

---

### Endpoint 4: Statistik Ringkasan Santri (Publik untuk Landing Page)

Menyajikan angka agregat untuk ditampilkan di section counter / social proof landing page `averroes-first` tanpa perlu membocorkan data pribadi santri.

- **Method:** `GET`
- **URL:** `/api/v1/students/statistics`
- **Akses:** Publik (Bisa diakses langsung oleh browser atau server landing page)
- **Contoh Respons Sukses (`200 OK`):**
  ```json
  {
      "success": true,
      "message": "Statistik santri berhasil diambil",
      "data": {
          "total_students": 12,
          "male_students": 12,
          "female_students": 0,
          "avg_quran_memorization_juz": 15.1
      }
  }
  ```

---

### Endpoint 5: Daftar Data Santri (Paginasi, Filter, & Search)

Mengambil daftar santri terdaftar dengan dukungan pencarian multi-kolom, filter kelas/kamar/status, pengurutan, dan paginasi data.

- **Method:** `GET`
- **URL:** `/api/v1/students`
- **Akses:** Memerlukan `X-API-KEY` **ATAU** `Authorization: Bearer {token}`
- **Query Parameters:**
  | Parameter | Tipe | Contoh Nilai | Deskripsi |
  |---|---|---|---|
  | `search` | String | `Abdullah` atau `122159` | Mencari substring pada nama lengkap, nama panggilan, NIS, atau NISN. |
  | `class_id` | Integer | `1` | Filter santri berdasarkan ID Kelas. |
  | `room_id` | Integer | `2` | Filter santri berdasarkan ID Kamar Asrama. |
  | `gender` | String | `male` atau `female` | Filter berdasarkan jenis kelamin. |
  | `status` | String | `Yatim`, `Piatu`, `Non Yatim Piatu` | Filter status santri. |
  | `per_page` | Integer | `15` (default, maks 100) | Jumlah data per halaman. |
  | `sort_by` | String | `quran_memorization`, `name`, `created_at` | Kolom pengurutan (default: `name`). |
  | `sort_order`| String | `asc` atau `desc` | Arah pengurutan (default: `asc`). |

- **Contoh Request URL:**
  ```http
  GET /api/v1/students?search=Abdullah&per_page=10&sort_by=quran_memorization&sort_order=desc
  ```

- **Contoh Respons Sukses (`200 OK`):**
  ```json
  {
      "success": true,
      "message": "Daftar data santri berhasil diambil",
      "data": [
          {
              "id": 2,
              "nis": "2026001",
              "nisn": "1221595555",
              "name": "Abdullah Faqih Ma'ruf",
              "gender": "male",
              "birth_place": "Jakarta",
              "birth_date": "2010-04-27",
              "phone": "081234567890",
              "address": "Jl. Pesantren No. 12, Bandung",
              "student_status": "Non Yatim Piatu",
              "major": "RPL",
              "quran_memorization": 27,
              "achievements": "Juara 1 MHQ Tingkat Kota",
              "class": {
                  "id": 1,
                  "name": "7A"
              },
              "room": {
                  "id": 2,
                  "name": "Kamar Umar bin Khattab"
              },
              "user": {
                  "username": "abdullahfaqihmaruf",
                  "email": "abdullah@averroes.com",
                  "photo": "https://api.dicebear.com/6.x/initials/svg?seed=Abdullah",
                  "status": "offline"
              },
              "parent": {
                  "father_name": "Ahmad Ma'ruf",
                  "mother_name": "Fatimah Azzahra",
                  "whatsapp": "081298765432"
              },
              "created_at": "2026-11-03T04:46:45.000000Z",
              "updated_at": "2026-11-03T04:46:45.000000Z"
          }
      ],
      "meta": {
          "current_page": 1,
          "last_page": 2,
          "per_page": 10,
          "total": 12
      }
  }
  ```

---

### Endpoint 6: Detail Santri Spesifik

Mengambil satu data santri secara mendalam berdasarkan identifier fleksibel (`ID`, `NIS`, atau `NISN`).

- **Method:** `GET`
- **URL:** `/api/v1/students/{identifier}`
- **Akses:** Memerlukan `X-API-KEY` **ATAU** `Authorization: Bearer {token}`
- **Path Parameter:**
  - `{identifier}`: Dapat berupa `ID database` (contoh: `2`), nomor `NIS` (contoh: `2026001`), atau nomor `NISN` (contoh: `1221595555`).

- **Contoh Request:**
  ```http
  GET /api/v1/students/1221595555
  ```

- **Contoh Respons Sukses (`200 OK`):**
  ```json
  {
      "success": true,
      "message": "Detail santri berhasil diambil",
      "data": {
          "id": 2,
          "nis": "2026001",
          "nisn": "1221595555",
          "name": "Abdullah Faqih Ma'ruf",
          "gender": "male",
          "birth_place": "Jakarta",
          "birth_date": "2010-04-27",
          "phone": "081234567890",
          "address": "Jl. Pesantren No. 12, Bandung",
          "student_status": "Non Yatim Piatu",
          "major": "RPL",
          "quran_memorization": 27,
          "achievements": "Juara 1 MHQ Tingkat Kota",
          "class": {
              "id": 1,
              "name": "7A"
          },
          "room": {
              "id": 2,
              "name": "Kamar Umar bin Khattab"
          },
          "user": {
              "username": "abdullahfaqihmaruf",
              "email": "abdullah@averroes.com",
              "photo": "https://api.dicebear.com/6.x/initials/svg?seed=Abdullah",
              "status": "offline"
          },
          "parent": {
              "father_name": "Ahmad Ma'ruf",
              "mother_name": "Fatimah Azzahra",
              "whatsapp": "081298765432"
          },
          "created_at": "2026-11-03T04:46:45.000000Z",
          "updated_at": "2026-11-03T04:46:45.000000Z"
      }
  }
  ```

- **Contoh Respons Tidak Ditemukan (`404 Not Found`):**
  ```json
  {
      "success": false,
      "message": "Data santri tidak ditemukan",
      "data": null
  }
  ```

---

## 5. Panduan Integrasi Khusus: `averroes-first` (Landing Page)

Berikut panduan langkah demi langkah menyambungkan proyek landing page `averroes-first` ke API ini:

### Langkah 1: Simpan Kunci di `.env` `averroes-first`
Buka file `.env` di proyek `averroes-first` dan tambahkan variabel berikut:
```env
AVERROES_API_URL=http://localhost:8000/api/v1
AVERROES_API_KEY=avr_live_Oj3nIMWULkO6U7oQ1TYq2pO0kDZpj1HYSjNRJ2rN
```

### Langkah 2: Buat Helper / Service di `averroes-first`
Buat file service di `averroes-first/app/Services/AverroesApi.php`:
```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AverroesApi
{
    protected static function client()
    {
        return Http::withHeaders([
            'X-API-KEY' => env('AVERROES_API_KEY'),
            'Accept' => 'application/json',
        ])->baseUrl(env('AVERROES_API_URL'));
    }

    /**
     * Ambil statistik untuk counter di landing page (total santri, avg hafalan)
     */
    public static function getStudentStatistics()
    {
        return static::client()->get('/students/statistics')->json('data');
    }

    /**
     * Ambil daftar santri (misal untuk direktori angkatan atau prestasi)
     */
    public static function getStudents(array $params = [])
    {
        return static::client()->get('/students', $params)->json('data');
    }

    /**
     * Cari santri berdasarkan NISN
     */
    public static function findStudentByNisn(string $nisn)
    {
        return static::client()->get("/students/{$nisn}")->json('data');
    }
}
```

### Langkah 3: Panggil di Controller / Route Landing Page
Di controller landing page:
```php
use App\Services\AverroesApi;

public function index()
{
    // Mengambil data counter statistik dari backend Averroes
    $stats = AverroesApi::getStudentStatistics();

    return view('landing.index', compact('stats'));
}
```

---

## 6. Contoh Pemanggilan dengan Berbagai Bahasa / Tool

### A. Menggunakan cURL
```bash
# 1. Mengambil data santri dengan API Key:
curl -X GET "http://localhost:8000/api/v1/students?per_page=5" \
     -H "X-API-KEY: avr_live_Oj3nIMWULkO6U7oQ1TYq2pO0kDZpj1HYSjNRJ2rN" \
     -H "Accept: application/json"

# 2. Mengambil statistik publik:
curl -X GET "http://localhost:8000/api/v1/students/statistics" \
     -H "Accept: application/json"
```

### B. Menggunakan JavaScript (Fetch API)
```javascript
const API_URL = "http://localhost:8000/api/v1";
const API_KEY = "avr_live_Oj3nIMWULkO6U7oQ1TYq2pO0kDZpj1HYSjNRJ2rN";

async function fetchStudents() {
    try {
        const response = await fetch(`${API_URL}/students?per_page=5`, {
            method: "GET",
            headers: {
                "X-API-KEY": API_KEY,
                "Accept": "application/json"
            }
        });

        const result = await response.json();
        if (result.success) {
            console.log("Data Santri:", result.data);
        } else {
            console.error("Gagal:", result.message);
        }
    } catch (error) {
        console.error("Network Error:", error);
    }
}
```

---

## 7. Rencana Endpoint Mendatang (Roadmap API)

Endpoint berikut akan ditambahkan secara bertahap untuk melengkapi ekosistem:
- `POST /api/v1/public/registrations` ➔ Submit formulir awal pendaftaran calon santri dari landing page.
- `GET /api/v1/public/check-admission/{reg_no}` ➔ Kotak pencarian hasil seleksi PPDB di landing page.
- `GET /api/v1/parent/memorizations` ➔ Riwayat setoran ziyadah & muraja'ah untuk aplikasi Wali Santri.
- `GET /api/v1/parent/bills` ➔ Daftar tagihan SPP & status pembayaran untuk Wali Santri.
- `POST /api/v1/student/permits` ➔ Pengajuan surat izin pulang/keluar pondok dari aplikasi mobile Santri.
- `POST /api/v1/iot/attendance` ➔ Presensi kartu RFID di gerbang asrama/pondok.

