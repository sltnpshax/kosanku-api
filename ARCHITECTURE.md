# Arsitektur Backend — REST API Kosanku

## 1. Gambaran Umum & Alur Request
Proyek **Kosanku** menerapkan pola **Layered Architecture** berbasis prinsip **OOP** dan **SOLID** pada PHP 8.5 dan Laravel 13 untuk memisahkan penanganan HTTP, aturan bisnis, dan akses database:

1. **Middleware & Routing (`routes/api.php`)**: Memisahkan akses publik (`GET /kamars`) dengan rute terproteksi token JWT (`auth:api`).
2. **Validation Layer (`app/Http/Requests/`)**: Memvalidasi struktur dan tipe data masukan sebelum mencapai controller (`RegisterRequest`, `LoginRequest`, `StoreKamarRequest`, `UpdateKamarRequest`, `UpdateStatusKamarRequest`, `StorePenghuniRequest`, `UpdatePenghuniRequest`).
3. **Handler / Controller Layer (`app/Http/Controllers/Api/`)**: *Thin Controller* (`AuthController`, `KamarController`, `PenghuniController`) yang meneruskan data valid ke Service dan mengemas output JSON seragam melalui trait `App\Traits\ApiResponse`.
4. **Service Layer (`app/Services/`)**: Mengisolasi logika bisnis inti (`AuthService`, `KamarService`, `PenghuniService`), validasi domain (`DomainException`), dan transaksi atomik `DB::transaction()` untuk sinkronisasi status kamar otomatis.
5. **Repository Layer (`app/Repositories/`)**: Mengabstraksi seluruh query Eloquent melalui kontrak `Contracts\*RepositoryInterface` dan implementasi `Eloquent\*Repository` yang mewarisi `BaseRepository`.

## 2. Penerapan Prinsip SOLID
- **Single Responsibility (SRP)**: Controller khusus HTTP, Service khusus aturan bisnis, Repository khusus query database `db_kosanku`.
- **Open/Closed (OCP)**: Penambahan modul baru cukup mewarisi `BaseRepository` tanpa memodifikasi operasi CRUD inti.
- **Liskov Substitution (LSP)**: Seluruh repository entitas mematuhi kontrak tipe kembalian `BaseRepositoryInterface`.
- **Interface Segregation (ISP)**: Kontrak query dipecah spesifik menjadi `KamarRepositoryInterface` dan `PenghuniRepositoryInterface`.
- **Dependency Inversion (DIP)**: Service bergantung pada abstraksi *interface* yang diikat ke implementasi Eloquent di `App\Providers\AppServiceProvider`.
