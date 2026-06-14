# Product Requirements Document (PRD)
# SIMORA — Sistem Informasi Manajemen Rekaman

**Versi:** 1.0.0  
**Tanggal:** 14 Juni 2026  
**Status:** Draft  
**Framework:** Laravel 11 (PHP), Blade Templating, MySQL  

---

## 1. Ringkasan Eksekutif

SIMORA (Sistem Informasi Manajemen Rekaman) adalah aplikasi web berbasis Laravel yang dirancang untuk mengelola siklus hidup rekaman/dokumen internal organisasi. Sistem ini mencakup alur kerja dari pembuatan dokumen oleh Sekretariat, pengumpulan dokumen oleh Petugas, hingga audit dan pencatatan temuan oleh Auditor, dengan pengawasan penuh dari Admin.

---

## 2. Latar Belakang & Tujuan

### 2.1 Masalah yang Diselesaikan
Organisasi sering kali menghadapi kesulitan dalam:
- Melacak status rekaman/dokumen secara real-time
- Mengelola alur persetujuan dan verifikasi dokumen secara manual
- Mencatat temuan audit dengan bukti foto dan catatan
- Memonitor masa retensi dokumen

### 2.2 Tujuan Sistem
- Digitalisasi manajemen rekaman dan alur audit dokumen
- Transparansi alur kerja antar-peran (Admin → Sekretariat → Petugas → Auditor)
- Kemudahan pengunggahan, verifikasi, dan pelacakan status dokumen
- Pencatatan riwayat aktivitas dokumen secara otomatis

---

## 3. Pengguna (User Roles)

Sistem memiliki **4 peran pengguna** dengan hak akses berbeda:

| Peran | Kode Role | Deskripsi |
|---|---|---|
| **Admin** | `admin` | Mengelola seluruh pengguna sistem |
| **Sekretariat** | `sekretaris` | Membuat & mengelola dokumen; melakukan verifikasi dan pengajuan |
| **Petugas** | `user` | Menerima tugas dokumen dan mengunggah berkas |
| **Auditor** | `auditor` | Memeriksa dokumen yang telah terverifikasi; mencatat temuan |

### Relasi Antar-Peran
```
Admin
  └─ Membuat & mengelola semua user

Sekretariat
  ├─ Memiliki banyak Petugas (via tabel sekretariat_petugas)
  └─ Diaudit oleh Auditor (via tabel auditor_sekretariat)

Petugas
  └─ Terhubung ke satu Sekretariat

Auditor
  └─ Ditugaskan ke satu Sekretariat
```

---

## 4. Fitur Utama

### 4.1 Modul Autentikasi

| Fitur | Keterangan |
|---|---|
| Login | Form login dengan username & password |
| Logout | Menghapus sesi pengguna |
| Role-based Redirect | Setiap peran diarahkan ke dashboard masing-masing setelah login |
| Role Middleware | Hak akses halaman dikontrol oleh middleware `CheckRole` |

**Alur:**
1. Pengguna membuka `/login`
2. Memasukkan kredensial
3. Sistem memvalidasi dan mengarahkan ke dashboard sesuai peran:
   - Admin → `/dashboard/admin`
   - Sekretariat → `/dashboard/sekretariat`
   - Petugas → `/dashboard/user`
   - Auditor → `/dashboard/auditor`

---

### 4.2 Modul Admin — Manajemen Pengguna

Admin memiliki kontrol penuh atas seluruh pengguna dalam sistem.

#### Fitur CRUD Pengguna:

| Aksi | Endpoint | Keterangan |
|---|---|---|
| Lihat Semua User | `GET /admin/users` | Tampil daftar lengkap dengan info relasi |
| Buat User Baru | `GET /admin/users/create` | Form pembuatan user |
| Simpan User | `POST /admin/users/store` | Validasi & simpan ke DB |
| Edit User | `GET /admin/users/{id}/edit` | Form edit data user |
| Update User | `PUT /admin/users/{id}` | Simpan perubahan |
| Hapus User | `DELETE /admin/users/{id}` | Hapus user & relasi terkait |

#### Aturan Bisnis:
- Saat membuat **Petugas (role: user)**, admin wajib memilih Sekretariat yang menaungi — tersimpan di tabel `sekretariat_petugas`.
- Saat membuat **Auditor (role: auditor)**, admin wajib memilih Sekretariat yang akan diaudit — tersimpan di tabel `auditor_sekretariat`.
- Saat user dihapus, semua relasi pivot (sekretariat_petugas, auditor_sekretariat) ikut dihapus.
- Avatar pengguna dapat diunggah (format: JPEG/PNG/JPG, maks 2MB).
- Password dienkripsi menggunakan Laravel Hash (bcrypt).

#### Validasi:
- `username`: wajib, unik
- `name`: wajib
- `email`: wajib, format email, unik
- `password`: wajib (min 6 karakter) saat buat; opsional saat edit
- `role`: wajib, nilai: `sekretaris | user | auditor`
- `sekretariat_id`: wajib jika role adalah `user` atau `auditor`

---

### 4.3 Modul Sekretariat — Data Internal & Pengajuan

Sekretariat adalah pengelola utama dokumen. Mereka membuat, menugaskan, memverifikasi, dan mengajukan dokumen ke auditor.

#### 4.3.1 Sub-Modul: Data Internal (CRUD Dokumen)

| Aksi | Endpoint | Keterangan |
|---|---|---|
| Lihat Dokumen | `GET /sekretariat/data-internal` | Daftar dokumen milik sekretariat |
| Buat Dokumen | `GET /sekretariat/data-internal/create` | Form buat dokumen baru |
| Simpan Dokumen | `POST /sekretariat/data-internal/store` | Validasi & simpan |
| Detail Dokumen | `GET /sekretariat/data-internal/{id}` | Lihat detail + temuan |
| Edit Dokumen | `GET /sekretariat/data-internal/{id}/edit` | Form edit dokumen |
| Update Dokumen | `PUT /sekretariat/data-internal/{id}` | Simpan perubahan |
| Hapus Dokumen | `DELETE /sekretariat/data-internal/{id}` | Hapus dokumen & file |
| Verifikasi | `POST /sekretariat/data-internal/{id}/verifikasi` | Ubah status ke `terverifikasi` |

**Field Dokumen:**

| Field | Tipe | Keterangan |
|---|---|---|
| `lokasi_gedung` | string | Lokasi penyimpanan fisik dokumen |
| `nama_rekaman` | string | Nama rekaman/dokumen |
| `level_dokumen` | string (nullable) | Level/tingkatan dokumen |
| `no_rekaman` | string (unique) | Nomor unik rekaman |
| `file_dokumen` | file PDF (nullable, maks 5MB) | File utama dokumen |
| `keterangan` | text (nullable) | Keterangan tambahan |
| `status_checklist` | enum: `online \| manual` | Jenis checklist |
| `masa_retensi` | string (nullable) | Contoh: "3 Tahun" |
| `petugas_id` | FK ke users | Petugas yang ditugaskan |

**Logika Status Dokumen:**
```
proses    → (sekretariat/petugas upload file) → uploaded
uploaded  → (sekretariat klik verifikasi)     → terverifikasi
terverifikasi → (sekretariat buat pengajuan) → diajukan
diajukan  → (auditor review & tutup)          → close
(auditor catat temuan)                        → temuan
```

#### 4.3.2 Sub-Modul: Pengajuan

Pengajuan adalah proses formal mengirimkan dokumen ke auditor.

| Aksi | Endpoint | Keterangan |
|---|---|---|
| Daftar Pengajuan | `GET /sekretariat/pengajuan` | Lihat dokumen berstatus `diajukan` |
| Form Pengajuan | `GET /sekretariat/pengajuan/{id}/form` | Form upload file pengajuan |
| Simpan Pengajuan | `POST /sekretariat/pengajuan/{id}/store` | Upload & simpan pengajuan |
| Detail Pengajuan | `GET /sekretariat/pengajuan/{id}/show` | Lihat detail pengajuan |
| Edit Pengajuan | `GET /sekretariat/pengajuan/{id}/edit` | Form upload ulang |
| Update Pengajuan | `PUT /sekretariat/pengajuan/{id}/update` | Upload ulang file |

**Field Pengajuan:**

| Field | Tipe | Keterangan |
|---|---|---|
| `dokumen_id` | FK ke dokumen | Dokumen yang diajukan |
| `sekretariat_id` | FK ke users | Sekretariat yang mengajukan |
| `file_pengajuan` | file PDF (maks 5MB) | File pengajuan formal |
| `keterangan` | text (nullable) | Catatan pengajuan |
| `status` | enum: `pending \| diverifikasi \| ditutup` | Status pengajuan |

**Aturan Bisnis:**
- Setiap pengajuan otomatis menetapkan status dokumen menjadi `diajukan`.
- File lama dihapus saat upload ulang pengajuan.
- Riwayat dicatat pada setiap aksi pengajuan.

---

### 4.4 Modul Petugas — Upload Dokumen

Petugas bertugas mengunggah berkas fisik/digital dari dokumen yang ditugaskan oleh Sekretariat.

| Aksi | Endpoint | Keterangan |
|---|---|---|
| Lihat Dokumen Saya | `GET /petugas/dokumen` | Daftar dokumen yang ditugaskan |
| Form Upload | `GET /petugas/dokumen/{id}/upload` | Form upload file dokumen |
| Proses Upload | `POST /petugas/dokumen/{id}/upload` | Upload & ubah status dokumen |
| Detail Dokumen | `GET /petugas/dokumen/{id}` | Lihat detail + PDF viewer |

**Field Upload Petugas:**

| Field | Tipe | Keterangan |
|---|---|---|
| `file_upload_petugas` | file PDF (maks 5MB) | File yang diunggah petugas |
| `keterangan_petugas` | text (nullable) | Catatan dari petugas |

**Aturan Bisnis:**
- Petugas hanya dapat melihat dan mengunggah dokumen yang **ditugaskan kepadanya** (filter `petugas_id = Auth::id()`).
- Setelah upload berhasil, status dokumen otomatis berubah menjadi `uploaded`.
- File lama digantikan saat upload ulang dilakukan.
- Setiap upload dicatat dalam tabel `riwayat`.

---

### 4.5 Modul Auditor — Review & Temuan

Auditor memeriksa dokumen yang telah berstatus `terverifikasi` dan dapat mencatat temuan atau menutup dokumen.

| Aksi | Endpoint | Keterangan |
|---|---|---|
| Daftar Dokumen Audit | `GET /auditor/dokumen-audit` | Dokumen berstatus `terverifikasi` |
| Detail Dokumen | `GET /auditor/dokumen-audit/{id}/show` | Detail + temuan + pengajuan |
| Tutup Dokumen | `POST /auditor/dokumen-audit/{id}/close` | Mengubah status dokumen ke `close` |

**Model Temuan (Findings):**

| Field | Tipe | Keterangan |
|---|---|---|
| `dokumen_id` | FK ke dokumen | Dokumen yang memiliki temuan |
| `sekretariat_id` | FK ke users | Sekretariat terkait |
| `auditor_id` | FK ke users | Auditor yang mencatat temuan |
| `lokasi_temuan` | string (nullable) | Lokasi ditemukannya masalah |
| `catatan_temuan` | text | Deskripsi temuan |
| `foto_temuan` | string (nullable) | Foto bukti temuan |
| `status` | enum: `open \| proses \| closed` | Status penanganan temuan |

---

### 4.6 Modul Riwayat (Audit Trail)

Sistem secara otomatis mencatat setiap aktivitas penting pada dokumen ke tabel `riwayat`.

| Kode Aksi | Deskripsi |
|---|---|
| `buat` | Dokumen baru dibuat |
| `edit` | Dokumen diedit |
| `upload_petugas` | Petugas mengunggah file |
| `pengajuan` | Dokumen diajukan ke auditor |
| `update_pengajuan` | File pengajuan diperbarui |

**Field Riwayat:**

| Field | Tipe | Keterangan |
|---|---|---|
| `dokumen_id` | FK ke dokumen (nullable) | Dokumen terkait |
| `user_id` | FK ke users | User yang melakukan aksi |
| `aksi` | string | Kode aksi (lihat tabel di atas) |
| `keterangan` | text (nullable) | Deskripsi detail aksi |

---

## 5. Arsitektur Teknis

### 5.1 Stack Teknologi

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 11 |
| Bahasa | PHP 8.x |
| Template Engine | Blade |
| Database | MySQL |
| ORM | Eloquent |
| Asset Bundler | Vite |
| Autentikasi | Laravel built-in Auth |
| File Storage | Laravel Storage (disk: `public`) |

### 5.2 Struktur Database

```
users
├── id, username, name, email, password
├── avatar, job_title, departemen
└── role: admin | sekretaris | auditor | user

sekretariat_petugas (pivot)
├── sekretariat_id → users.id
└── petugas_id → users.id

auditor_sekretariat (pivot)
├── auditor_id → users.id
└── sekretariat_id → users.id

dokumen
├── id, lokasi_gedung, nama_rekaman, level_dokumen, no_rekaman
├── file_dokumen, keterangan
├── status: proses | uploaded | diajukan | terverifikasi | temuan | close
├── status_checklist: online | manual
├── masa_retensi
├── pic_id → users.id (sekretariat pembuat)
├── petugas_id → users.id
├── auditor_id → users.id
├── file_upload_petugas, keterangan_petugas
└── file_perbaikan, foto_perbaikan (JSON array)

temuan
├── id, dokumen_id, sekretariat_id, auditor_id
├── lokasi_temuan, catatan_temuan, foto_temuan
└── status: open | proses | closed

pengajuan
├── id, dokumen_id, sekretariat_id
├── file_pengajuan, keterangan
└── status: pending | diverifikasi | ditutup

riwayat
├── id, dokumen_id, user_id
├── aksi
└── keterangan
```

### 5.3 Relasi Antar-Model

```
User (sekretaris)
  ├── hasMany: Dokumen (via pic_id)
  └── belongsToMany: User/Petugas (via sekretariat_petugas)

User (auditor)
  └── belongsToMany: User/Sekretariat (via auditor_sekretariat)

Dokumen
  ├── belongsTo: User (pic)
  ├── belongsTo: User (petugas)
  ├── belongsTo: User (auditor)
  ├── hasMany: Temuan
  ├── hasMany: Riwayat
  └── hasMany: Pengajuan

Temuan
  ├── belongsTo: Dokumen
  ├── belongsTo: User (sekretariat)
  └── belongsTo: User (auditor)

Pengajuan
  ├── belongsTo: Dokumen
  └── belongsTo: User (sekretariat)

Riwayat
  ├── belongsTo: Dokumen
  └── belongsTo: User
```

### 5.4 Struktur Direktori Aplikasi

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/UserController.php
│   │   ├── Auditor/AuditorController.php
│   │   ├── Auth/AuthController.php
│   │   ├── Petugas/DokumenController.php
│   │   └── Sekretariat/DokumenController.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Dokumen.php
│   ├── Temuan.php
│   ├── Pengajuan.php
│   └── Riwayat.php
resources/views/
├── admin/
├── auditor/
├── auth/
├── layouts/
├── petugas/
└── sekretariat/
```

---

## 6. Alur Kerja (Business Flow)

### Alur Utama: Siklus Dokumen

```
[Admin] Buat akun Sekretariat, Petugas, Auditor
    │
    ▼
[Sekretariat] Buat dokumen baru → status: proses
    │
    ├── (Opsional) Upload file PDF oleh Sekretariat → status: uploaded
    │
    ├── atau →
    │
    ▼
[Petugas] Upload file PDF → status: uploaded
    │
    ▼
[Sekretariat] Verifikasi dokumen → status: terverifikasi
    │
    ▼
[Sekretariat] Buat Pengajuan (upload file pengajuan) → status: diajukan
    │
    ▼
[Auditor] Review dokumen terverifikasi
    │
    ├── Catat Temuan → status dokumen: temuan
    │                  status temuan: open → proses → closed
    │
    └── Tutup Dokumen → status: close
```

---

## 7. Keamanan & Otorisasi

| Mekanisme | Implementasi |
|---|---|
| Autentikasi | Laravel Session Auth (`auth` middleware) |
| Otorisasi Peran | Custom middleware `CheckRole` |
| Proteksi CSRF | Laravel CSRF Token (form) |
| Hash Password | `Hash::make()` (bcrypt) |
| Proteksi Data | Filter query berdasarkan `Auth::id()` |

### Pemetaan Middleware per Role:
- `role:admin` → Hanya Admin
- `role:sekretaris` → Hanya Sekretariat
- `role:user` → Hanya Petugas
- `role:auditor` → Hanya Auditor

---

## 8. Pengelolaan File

| Kategori File | Direktori Simpan | Validasi |
|---|---|---|
| Avatar pengguna | `storage/app/public/avatars` | JPEG/PNG/JPG, maks 2MB |
| File dokumen utama | `storage/app/public/dokumen` | PDF, maks 5MB |
| File upload petugas | `storage/app/public/uploads/petugas` | PDF, maks 5MB |
| File pengajuan | `storage/app/public/pengajuan` | PDF, maks 5MB |
| File perbaikan | `storage/app/public/` | — |

**Aturan Umum:**
- File lama dihapus menggunakan `Storage::disk('public')->delete()` sebelum file baru disimpan.
- `foto_perbaikan` disimpan sebagai JSON array untuk mendukung banyak foto.

---

## 9. Validasi Data

### Dokumen (Sekretariat)
```
lokasi_gedung   : required
nama_rekaman    : required
no_rekaman      : required, unique:dokumen
file_dokumen    : nullable, mimes:pdf, max:5120
status_checklist: required, in:online,manual
petugas_id      : required, exists:users,id
```

### Upload (Petugas)
```
file_upload_petugas : required, mimes:pdf, max:5120
keterangan_petugas  : nullable
```

### Pengajuan (Sekretariat)
```
file_pengajuan : required (baru) / nullable (update), mimes:pdf, max:5120
keterangan     : nullable
```

### User (Admin)
```
username       : required, unique
name           : required
email          : required, email, unique
password       : required min:6 (baru) / nullable min:6 (edit)
role           : required, in:sekretaris,user,auditor
sekretariat_id : required_if:role,user,auditor
avatar         : nullable, image, mimes:jpeg,png,jpg, max:2048
```

---

## 10. Non-Functional Requirements

| Kategori | Persyaratan |
|---|---|
| **Keamanan** | Semua halaman terproteksi dengan middleware auth; data difilter per user |
| **Skalabilitas** | Struktur MVC Laravel memudahkan penambahan fitur/peran baru |
| **Maintainability** | Kode terstruktur per modul (Admin, Sekretariat, Petugas, Auditor) |
| **Auditability** | Semua aksi penting tercatat di tabel `riwayat` |
| **Usability** | Redirect otomatis berdasarkan peran setelah login |
| **File Size Limit** | PDF maks 5MB, Avatar maks 2MB |

---

## 11. Fitur yang Belum/Belum Sepenuhnya Diimplementasikan

Berdasarkan analisis kode, beberapa fitur ditemukan dalam model/migrasi namun belum memiliki controller/route yang lengkap:

| Fitur | Status | Catatan |
|---|---|---|
| `closeDokumen` di AuditorController | ⚠️ Route ada, method perlu dicek | Route `auditor.dokumen-audit.close` terdefinisi namun method controller masih kosong |
| `file_perbaikan` & `foto_perbaikan` | 🔶 Parsial | Field ada di DB dan model, belum ada form upload di controller |
| Status dokumen `temuan` | 🔶 Parsial | Enum ada di DB, namun logika perubahan status dari controller belum lengkap |
| Dashboard statistik | ❓ Belum diketahui | View dashboard ada namun data statistik belum teridentifikasi |
| Notifikasi | ❌ Belum ada | Tidak ada implementasi notifikasi (email/push/in-app) |
| Reset Password | ❌ Belum ada | Tabel `password_reset_tokens` ada di migrasi, namun tidak ada route reset password |

---

## 12. Glosarium

| Istilah | Definisi |
|---|---|
| **Rekaman** | Dokumen fisik/digital yang dikelola dalam sistem |
| **PIC** | Person In Charge; Sekretariat pembuat dokumen |
| **Petugas** | Staf yang ditugaskan mengunggah file dokumen |
| **Sekretariat** | Pejabat pengelola rekaman di unit kerja |
| **Auditor** | Pemeriksa yang melakukan audit terhadap rekaman |
| **Temuan** | Ketidaksesuaian/masalah yang ditemukan auditor saat memeriksa dokumen |
| **Pengajuan** | Proses formal pengiriman dokumen dari sekretariat ke auditor |
| **Riwayat** | Log aktivitas pada setiap dokumen (audit trail) |
| **Masa Retensi** | Jangka waktu dokumen harus disimpan (contoh: 3 Tahun) |

---

*Dokumen ini dihasilkan berdasarkan analisis kode sumber SIMORA versi Juni 2026.*
