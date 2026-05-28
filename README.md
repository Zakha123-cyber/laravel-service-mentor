# Service Mentor API

REST API untuk manajemen data Mentor, dibangun dengan Laravel 13.

## Persyaratan

- PHP >= 8.3
- Composer
- MySQL
- Laragon (atau server lokal lainnya)

## Setup & Instalasi

### 1. Clone / buka project

```bash
cd d:/laragon/www/service-mentor
```

### 2. Install dependencies

```bash
composer install
```

### 3. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=service_mentor
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat database

Jalankan di MySQL:

```sql
CREATE DATABASE service_mentor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan migration

```bash
php artisan migrate
```

### 6. Jalankan server

```bash
php artisan serve
```

Server berjalan di: `http://127.0.0.1:8000`

---

## API Endpoints

Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/mentors` | Ambil semua mentor |
| GET | `/mentors/{id}` | Ambil detail mentor |
| POST | `/mentors` | Buat mentor baru |
| PUT/PATCH | `/mentors/{id}` | Update mentor |
| DELETE | `/mentors/{id}` | Hapus mentor |

---

## Headers (wajib untuk semua request)

```
Accept: application/json
Content-Type: application/json
```

---

## Request & Response

### GET /api/mentors

**Response 200:**
```json
{
    "success": true,
    "message": "Data mentor berhasil diambil.",
    "data": [
        {
            "id": 1,
            "name": "Budi Santoso",
            "profile": "https://example.com/budi.jpg",
            "email": "budi@example.com",
            "profession": "Software Engineer",
            "created_at": "2026-05-28T10:00:00.000000Z",
            "updated_at": "2026-05-28T10:00:00.000000Z"
        }
    ]
}
```

---

### GET /api/mentors/{id}

**Response 200:**
```json
{
    "success": true,
    "message": "Detail mentor berhasil diambil.",
    "data": {
        "id": 1,
        "name": "Budi Santoso",
        "profile": "https://example.com/budi.jpg",
        "email": "budi@example.com",
        "profession": "Software Engineer",
        "created_at": "2026-05-28T10:00:00.000000Z",
        "updated_at": "2026-05-28T10:00:00.000000Z"
    }
}
```

**Response 404:**
```json
{
    "success": false,
    "message": "Mentor tidak ditemukan.",
    "data": null
}
```

---

### POST /api/mentors

**Request Body:**
```json
{
    "name": "Budi Santoso",
    "profile": "https://example.com/budi.jpg",
    "email": "budi@example.com",
    "profession": "Software Engineer"
}
```

**Aturan Validasi:**

| Field | Aturan |
|-------|--------|
| name | required, string, max 255 karakter |
| profile | required, URL valid, max 2048 karakter |
| email | required, format email valid, unik di tabel mentors |
| profession | required, string, max 255 karakter |

**Response 201:**
```json
{
    "success": true,
    "message": "Mentor berhasil dibuat.",
    "data": {
        "id": 1,
        "name": "Budi Santoso",
        "profile": "https://example.com/budi.jpg",
        "email": "budi@example.com",
        "profession": "Software Engineer",
        "created_at": "2026-05-28T10:00:00.000000Z",
        "updated_at": "2026-05-28T10:00:00.000000Z"
    }
}
```

**Response 422 (Validasi Gagal):**
```json
{
    "message": "The name field is required. (and 3 more errors)",
    "errors": {
        "name": ["The name field is required."],
        "profile": ["The profile field is required."],
        "email": ["The email field is required."],
        "profession": ["The profession field is required."]
    }
}
```

---

### PUT /api/mentors/{id}

**Request Body (semua field opsional, minimal satu):**
```json
{
    "name": "Budi Santoso Updated",
    "profession": "Senior Software Engineer"
}
```

**Response 200:**
```json
{
    "success": true,
    "message": "Mentor berhasil diperbarui.",
    "data": {
        "id": 1,
        "name": "Budi Santoso Updated",
        "profile": "https://example.com/budi.jpg",
        "email": "budi@example.com",
        "profession": "Senior Software Engineer",
        "created_at": "2026-05-28T10:00:00.000000Z",
        "updated_at": "2026-05-28T10:30:00.000000Z"
    }
}
```

**Response 404:**
```json
{
    "success": false,
    "message": "Mentor tidak ditemukan.",
    "data": null
}
```

---

### DELETE /api/mentors/{id}

**Response 200:**
```json
{
    "success": true,
    "message": "Mentor berhasil dihapus.",
    "data": null
}
```

**Response 404:**
```json
{
    "success": false,
    "message": "Mentor tidak ditemukan.",
    "data": null
}
```

---

## Testing dengan Postman

### Setup Postman

1. Buka Postman
2. Buat Collection baru: **"Service Mentor API"**
3. Di tab **Variables** collection, tambahkan:
   - Variable: `base_url` → Value: `http://127.0.0.1:8000/api`
4. Di tab **Headers** collection, tambahkan header default:
   - `Accept: application/json`
   - `Content-Type: application/json`

### Urutan Testing yang Disarankan

#### 1. Create Mentor (POST)
- **Method:** `POST`
- **URL:** `{{base_url}}/mentors`
- **Body** (raw, JSON):
```json
{
    "name": "Budi Santoso",
    "profile": "https://example.com/budi.jpg",
    "email": "budi@example.com",
    "profession": "Software Engineer"
}
```
- **Expected:** Status `201 Created`, response berisi data mentor baru

#### 2. Get All Mentors (GET)
- **Method:** `GET`
- **URL:** `{{base_url}}/mentors`
- **Expected:** Status `200 OK`, response berisi array mentor

#### 3. Get Detail Mentor (GET)
- **Method:** `GET`
- **URL:** `{{base_url}}/mentors/1`
- **Expected:** Status `200 OK`, response berisi detail mentor id=1

#### 4. Update Mentor (PUT)
- **Method:** `PUT`
- **URL:** `{{base_url}}/mentors/1`
- **Body** (raw, JSON):
```json
{
    "profession": "Senior Software Engineer"
}
```
- **Expected:** Status `200 OK`, field `profession` ter-update

#### 5. Delete Mentor (DELETE)
- **Method:** `DELETE`
- **URL:** `{{base_url}}/mentors/1`
- **Expected:** Status `200 OK`, message "Mentor berhasil dihapus."

#### 6. Test Not Found (GET)
- **Method:** `GET`
- **URL:** `{{base_url}}/mentors/999`
- **Expected:** Status `404`, `success: false`

#### 7. Test Validasi Error (POST)
- **Method:** `POST`
- **URL:** `{{base_url}}/mentors`
- **Body:** `{}`
- **Expected:** Status `422`, response berisi `errors` per field

---

## Struktur Project

```
service-mentor/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── MentorController.php   ← CRUD controller
│   └── Models/
│       └── Mentor.php                 ← Eloquent model
├── database/
│   └── migrations/
│       └── xxxx_create_mentors_table.php
├── routes/
│   └── api.php                        ← API routes
├── .env                               ← Konfigurasi database
└── README.md                          ← Dokumentasi ini
```

---