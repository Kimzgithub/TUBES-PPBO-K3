# Social Media Backend RESTful API — Beragam (Kelompok 3)

Proyek Tugas Besar **Pemrograman Berorientasi Objek (PBO) & Praktikum** — Program Studi S1 Sistem Informasi, FMIPA Universitas Tanjungpura.

## 1. Spesifikasi Lingkungan & Tech Stack
- **Framework:** Laravel 13 (`v13.43.0`) & Laravel Sanctum (`v4.5.0`)
- **Bahasa Pemrograman:** PHP `8.5.12` (minimal PHP `8.3.36` / `8.4.27`)
- **Database:** MySQL (`tubes_ppbo_k3`)
- **Authentication & Security:** Laravel Sanctum (`Bearer Token`) + Rate Limiting (`throttle:auth` 5x/menit & `throttle:api` 60x/menit)
- **Pengujian:** Murni backend RESTful API (tanpa tampilan frontend), diuji menggunakan Postman dan PHPUnit (`NotificationTest`).

## 2. Penerapan Prinsip OOP
1. **Inheritance & Abstraction (`app/Domain/Posts/`):** `AbstractPost` diturunkan ke `TextPost`, `MediaPost`, dan `PollPost` melalui `PostTypeFactory`.
2. **Polymorphism & Interface (`app/Domain/Notifications/`):** `NotificationChannelInterface` diimplementasikan oleh `InAppChannel` (MySQL) dan `EmailChannel` (Email/Log) dengan pemanggilan seragam `$channel->send()`.
3. **Encapsulation:** `NotificationMessage` memakai properti `private readonly` dengan getter terkontrol (`getActor()`, `getType()`, `getTitle()`, `getBody()`, `getData()`).
4. **Reusable Trait:** `ApiResponse`, `HandlesFileUpload`, dan `HasReactions`.
5. **Dependency Injection:** 5 `RepositoryInterface` diikat ke `Repository` melalui `RepositoryServiceProvider`.

## 3. Cara Instalasi & Menjalankan di Localhost
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

Uji seluruh endpoint menggunakan **Postman** pada `http://127.0.0.1:8000/api/v1` (dokumentasi publik: `https://maulllllllllll-s-team.docs.buildwithfern.com/`).

## 4. Konfigurasi Produksi Aman
```ini
APP_ENV=production
APP_DEBUG=false
```

Pastikan hasil `composer audit` menunjukkan **No security vulnerability advisories found** dan file `.env` tidak di-commit ke Git.
