# SKL IDN WEB — Refactored v2

Sistem pengumpulan SKL (Sertifikat Kompetensi Lulus) berbasis Laravel 11 untuk SMK IDN.

---

## Arsitektur

```
Tasks       → dibuat oleh Guru (subject + task_name, unik per subject)
Submissions → dibuat oleh Siswa per Task (boleh berkali-kali, tidak ada batas)
```

### Alur Guru
1. Buat Task → `/teacher/tasks`  (RPL · TKJ · DKV · English · Diniyah)
2. Review Submission → `/teacher/dashboard`
3. Approve (beri nilai) atau Reject (beri komentar)
4. Lihat Rekap → `/teacher/rekap`

### Alur Siswa
1. Dashboard → lihat semua Task sesuai jurusan
2. Klik **Submit** → isi form → kirim
3. Submission baru **selalu dibuat** (tidak menimpa yang lama)
4. Lihat riwayat semua submission per task

---

## Setup

```bash
# 1. Clone / extract project
composer install
npm install && npm run build
cp .env.example .env

# 2. Konfigurasi .env
DB_DATABASE=skl_idn
DB_USERNAME=root
DB_PASSWORD=

# 3. Jalankan
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

---

## Akun Demo

| Role  | Email                        | Password  |
|-------|------------------------------|-----------|
| Admin | admin@sklidn.sch.id          | password  |
| Guru  | guru.rpl@sklidn.sch.id       | password  |
| Siswa | siswa.rpl@sklidn.sch.id      | password  |

---

## Database Schema

### `tasks`
| Field       | Type    | Keterangan                          |
|-------------|---------|-------------------------------------|
| id          | bigint  | PK                                  |
| subject     | string  | RPL / TKJ / DKV / English / Diniyah |
| task_name   | string  | Nama tugas                          |
| description | text    | Nullable                            |
| is_active   | boolean | Tampil di dashboard siswa           |
| created_by  | FK      | Guru pembuat                        |

Unique constraint: `(subject, task_name)`

### `submissions`
| Field              | Type    | Keterangan                     |
|--------------------|---------|--------------------------------|
| id                 | bigint  | PK                             |
| user_id            | FK      | Siswa                          |
| task_id            | FK      | Task terkait                   |
| subject            | string  | Denormalisasi untuk query cepat|
| project_name       | string  | IT / English / Diniyah         |
| link_repo          | string  | RPL / TKJ                      |
| link_project       | string  | IT / DKV                       |
| link_demo_video    | string  | IT                             |
| flyer              | string  | Path file (DKV / RPL)          |
| video_title        | string  | English / Diniyah              |
| link_youtube       | string  | English                        |
| link_shorts        | string  | Diniyah                        |
| link_youtube_diniyah| string | Diniyah                        |
| sosmed_link        | string  | Diniyah                        |
| link_gambar        | string  | Diniyah                        |
| notes              | string  | Catatan bebas siswa            |
| file               | string  | Upload generik                 |
| status             | enum    | pending / approved / rejected  |
| grade              | decimal | 0–100                          |
| comment            | text    | Feedback guru                  |

**Tidak ada unique constraint** → siswa boleh submit berkali-kali.

---

## Routes Summary

```
GET  /student/dashboard                 → student dashboard (read+submit)
GET  /student/task/{task}/submit        → form submit
POST /student/task/{task}/submit        → store submission (ALWAYS new)
GET  /student/task/{task}/history       → riwayat submission

GET  /teacher/dashboard                 → review all submissions (filter)
GET  /teacher/submission/{id}           → review single
POST /teacher/submission/{id}/approve   → approve + grade
POST /teacher/submission/{id}/reject    → reject + comment
GET  /teacher/rekap                     → rekap latest per task per siswa
GET  /teacher/tasks                     → kelola tasks
POST /teacher/tasks                     → buat task baru

GET  /admin/dashboard                   → statistik
GET  /admin/users                       → manajemen user
GET  /admin/tasks                       → lihat semua task
```
