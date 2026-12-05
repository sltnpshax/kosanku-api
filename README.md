# Kosanku REST API

Backend REST API manajemen rumah kos berbasis **PHP 8.5**, **Laravel 13**, dan **MySQL 8.4** dengan arsitektur berlapis (*FormRequest -> Thin Controller -> Service -> Repository*) serta autentikasi **JWT**.

## Fitur Utama
- Autentikasi admin menggunakan JSON Web Token (`register`, `login`, `me`, `refresh`, `logout`).
- Manajemen data kamar (`CRUD`, filter kamar tersedia `GET /api/kamars/tersedia`, serta pembaruan status).
- Manajemen data penghuni dengan sinkronisasi otomatis status kamar (`tersedia` / `terisi`) dalam transaksi atomik.

## Instalasi Lokal
1. `git clone https://github.com/sltnpshax/kosanku-api.git`
2. `composer install`
3. `copy .env.example .env` lalu sesuaikan konfigurasi database `db_kosanku`
4. `php artisan key:generate` dan `php artisan jwt:secret`
5. `php artisan migrate`

Dokumentasi lengkap endpoint tersedia pada berkas `API_DOCS.md` dan `ARCHITECTURE.md`.
