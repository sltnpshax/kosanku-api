# Dokumentasi REST API - Kosanku

Layanan REST API untuk pengelolaan data kamar kos dan data penghuni berbasis Laravel dan MySQL.

## Informasi Dasar
* **Base URL:** `http://kosanku.test/api`
* **Format Data:** JSON
* **Header Wajib:**
  * `Accept: application/json`
  * `Content-Type: application/json`

---

## Daftar Endpoint

### Modul Kamar (`/kamars`)
| Method | Endpoint | Deskripsi | Status Sukses |
| :--- | :--- | :--- | :--- |
| `GET` | `/kamars` | Mengambil seluruh daftar kamar beserta relasi penghuni | `200 OK` |
| `GET` | `/kamars/{id}` | Mengambil detail satu kamar berdasarkan ID | `200 OK` |
| `POST` | `/kamars` | Menambahkan data kamar baru | `201 Created` |
| `PUT` | `/kamars/{id}` | Memperbarui seluruh data kamar | `200 OK` |
| `PATCH` | `/kamars/{id}/status` | Memperbarui status ketersediaan kamar | `200 OK` |
| `DELETE` | `/kamars/{id}` | Menghapus data kamar yang berstatus kosong | `204 No Content` |

### Modul Penghuni (`/penghunis`)
| Method | Endpoint | Deskripsi | Status Sukses |
| :--- | :--- | :--- | :--- |
| `GET` | `/penghunis` | Mengambil seluruh daftar penghuni beserta info kamar | `200 OK` |
| `GET` | `/penghunis/{id}` | Mengambil detail satu penghuni berdasarkan ID | `200 OK` |
| `POST` | `/penghunis` | Mendaftarkan penghuni baru dan mengubah status kamar jadi `terisi` | `201 Created` |
| `PUT` | `/penghunis/{id}` | Memperbarui biodata atau memindahkan kamar penghuni | `200 OK` |
| `DELETE` | `/penghunis/{id}` | Menghapus data penghuni dan mengembalikan status kamar jadi `tersedia` | `204 No Content` |

---

## Contoh Request & Response

### 1. Tambah Kamar Baru (`POST /kamars`)
**Request Body:**
```json
{
    "nomor_kamar": "C01",
    "tipe": "vip",
    "harga_bulanan": 1400000,
    "status": "tersedia",
    "fasilitas": "AC, Kamar Mandi Dalam, Kasur Springbed, WiFi"
}
```

**Response (`201 Created`):**
```json
{
    "status": "success",
    "message": "Kamar baru berhasil ditambahkan",
    "data": {
        "id": 5,
        "nomor_kamar": "C01",
        "tipe": "vip",
        "harga_bulanan": 1400000,
        "status": "tersedia",
        "fasilitas": "AC, Kamar Mandi Dalam, Kasur Springbed, WiFi",
        "created_at": "2026-11-23T07:00:00.000000Z",
        "updated_at": "2026-11-23T07:00:00.000000Z"
    }
}
```

### 2. Ubah Status Kamar (`PATCH /kamars/{id}/status`)
**Request Body:**
```json
{
    "status": "perbaikan"
}
```

**Response (`200 OK`):**
```json
{
    "status": "success",
    "message": "Status kamar berhasil diubah",
    "data": {
        "id": 5,
        "nomor_kamar": "C01",
        "tipe": "vip",
        "harga_bulanan": 1400000,
        "status": "perbaikan",
        "fasilitas": "AC, Kamar Mandi Dalam, Kasur Springbed, WiFi",
        "created_at": "2026-11-23T07:00:00.000000Z",
        "updated_at": "2026-11-23T07:05:00.000000Z"
    }
}
```

### 3. Contoh Response Error Validasi (`422 Unprocessable Content`)
```json
{
    "status": "error",
    "message": "Data yang dikirim tidak valid",
    "errors": {
        "nomor_kamar": [
            "Nomor kamar sudah terdaftar."
        ],
        "harga_bulanan": [
            "Harga bulanan minimal Rp 100.000."
        ]
    }
}
```

## Autentikasi JWT

API Kosanku memakai **JSON Web Token** untuk mengamankan endpoint pengelolaan kamar dan data penghuni.

* **Header Wajib Rute Terproteksi:** `Authorization: Bearer <access_token>`

### Modul Autentikasi (`/auth`)

| Method | Endpoint | Akses | Deskripsi | Status Sukses |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/auth/register` | Publik | Mendaftarkan akun admin kos baru | `201 Created` |
| `POST` | `/auth/login` | Publik | Verifikasi kredensial dan mendapatkan `access_token` | `200 OK` |
| `GET` | `/auth/me` | Token JWT | Mengambil data profil admin yang sedang login | `200 OK` |
| `POST` | `/auth/refresh` | Token JWT | Memperbarui token lama dengan token baru | `200 OK` |
| `POST` | `/auth/logout` | Token JWT | Menonaktifkan token yang sedang digunakan | `200 OK` |

### Contoh Login (`POST /auth/login`)

**Request Body:**
```json
{
    "email": "admin@kosanku.test",
    "password": "password123"
}
```

**Response (`200 OK`):**
```json
{
    "status": "success",
    "message": "Login berhasil",
    "data": {
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "token_type": "bearer",
        "expires_in": 3600
    }
}
```

### Contoh Response Error Autentikasi (`401 Unauthorized`)

```json
{
    "status": "error",
    "message": "Unauthenticated. Token tidak valid atau belum disertakan"
}
```
