# KarirKampus - Portal Lowongan Kerja dan Magang

## 1. Deskripsi Proyek

**KarirKampus** adalah aplikasi berbasis web yang dibuat untuk membantu pencari kerja dan mahasiswa menemukan informasi lowongan pekerjaan maupun magang.

Aplikasi ini memiliki tiga jenis pengguna, yaitu Admin, Perusahaan, dan Pelamar. Setiap pengguna memiliki hak akses dan fitur yang berbeda sesuai dengan perannya.

## 2. Teknologi yang Digunakan

- Laravel 13
- PHP 8.3
- MySQL
- Bootstrap 5
- Bootstrap Icons
- Laravel Sanctum
- Postman
- Git dan GitHub

## 3. Fitur Aplikasi

### Admin
- Login dan Logout
- Dashboard Admin
- Manajemen Pengguna
- Manajemen Bidang Pekerjaan
- Manajemen Lowongan
- Melihat Data Lamaran

### Perusahaan
- Login dan Logout
- Dashboard Perusahaan
- Mengelola Lowongan Pekerjaan
- Melihat Pelamar yang Masuk
- Mengelola Data Lowongan

### Pelamar
- Registrasi, Login, dan Logout
- Dashboard Pelamar
- Melihat Lowongan Pekerjaan
- Mencari Lowongan
- Mengirim Lamaran
- Melihat Riwayat Lamaran
- Mengelola Profil

## 4. Hak Akses Pengguna

| Role | Hak Akses |
|---|---|
| Admin | Mengelola seluruh data aplikasi |
| Perusahaan | Mengelola lowongan dan melihat pelamar |
| Pelamar | Mencari lowongan dan mengirim lamaran |

## 5. REST API

Aplikasi ini menyediakan REST API menggunakan Laravel Sanctum.

Endpoint API:

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/v1/login` | Login API |
| POST | `/api/v1/logout` | Logout API |
| GET | `/api/v1/user` | Mendapatkan data pengguna |
| GET | `/api/v1/lowongan` | Menampilkan daftar lowongan |
| GET | `/api/v1/lowongan/{id}` | Detail lowongan |
| POST | `/api/v1/lowongan` | Menambahkan lowongan |
| PUT | `/api/v1/lowongan/{id}` | Memperbarui lowongan |
| PATCH | `/api/v1/lowongan/{id}` | Memperbarui sebagian data lowongan |
| DELETE | `/api/v1/lowongan/{id}` | Menghapus lowongan |

## 6. Cara Instalasi

1. Clone repository:

```bash
git clone https://github.com/anggayunianto/rekayasa_web.git