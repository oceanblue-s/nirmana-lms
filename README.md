# Nirmana Creative Academy — LMS & Corporate Training Platform

Implementasi penuh **System Blueprint Draft 1.0 (Desember 2026) — Tahap 1 Initial Launch**.

## Stack Teknologi
- **Backend**: PHP 8.3 / Laravel 13 (Modular domain services)
- **Frontend**: Blade + Livewire 4 + Alpine.js + Tailwind CSS
- **Database**: SQLite (default lokal siap pakai) / MySQL-ready migrations
- **Identitas Visual**: Navy `#071D40`, Blue `#07539A`, Teal `#009E9C`, Off-white `#F7F9FA`, tipografi **Poppins** & **Inter**

## Fitur Tahap 1 yang Sudah Aktif
1. **Website Publik**: Beranda (`/`), Katalog & filter (`/katalog`), Detail program (`/program/{slug}`), Profil trainer (`/trainer`), Blog (`/blog`), Formulir IHT (`/iht`), Group Booking Corporate (`/corporate`), Verifikasi Sertifikat Publik (`/verifikasi`).
2. **Akun Peserta**: Registrasi email/password, Login, Google OAuth scaffold, Dashboard (`/dashboard`).
3. **LMS & Evaluasi**: Modul & materi video/PDF/teks/live link berurutan, progres tersimpan otomatis, masa akses (`access_expirations`), Kuis (passing score 75/100, maks. 3 percobaan, cooldown 30 menit), Tugas & pengumpulan.
4. **Tiket QR & Kehadiran**: Tiket QR deterministik (`/tiket/{kode}`), Check-in peserta di panel admin (`/admin/check-in`).
5. **Transaksi & B2B**: Checkout B2C (Transfer Manual & Midtrans Sandbox simulation), Invoice printable (`/invoice/{id}`), Group Booking otomatis menerbitkan Quotation / Proforma Invoice (`/quotation/{id}`).
6. **Panel Admin & Finance (`/admin`)**: Dashboard KPI, Program & Jadwal, Verifikasi Pembayaran Manual (auto-aktivasi enrollment + tiket QR), Persetujuan Sertifikat, Pipeline Leads IHT + log follow-up, Check-in Tiket QR, Pengguna & Peran (RBAC), Activity Logs.

## Akun Demo
Password untuk semua akun demo: `password123`
- **Super Admin**: `superadmin@nirmana.id`
- **Admin**: `admin@nirmana.id`
- **Finance**: `finance@nirmana.id`
- **Trainer**: `trainer@nirmana.id`
- **Peserta (Student)**: `peserta@nirmana.id`

Data uji tambahan:
- Nomor Sertifikat Terverifikasi: `NCA-2026-01001`
- Kode Tiket QR Peserta: `NRM-TKT-ALYA01`

## Menjalankan Lokal
```bash
php artisan migrate:fresh --seed
php artisan serve
```
Lalu buka `http://127.0.0.1:8000` di browser.

## Catatan Produksi (MySQL VPS)
Ubah konfigurasi database di `.env` dari `sqlite` ke `mysql`, isi kredensial Midtrans & Google OAuth, lalu jalankan `php artisan migrate --seed`.
