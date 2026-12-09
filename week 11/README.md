# Sprint 09 — JWT Authentication

Project Laravel 12 dengan implementasi **JWT (JSON Web Token)** untuk autentikasi API **Toko Madura**.

---

## Task yang Dikerjakan

| Task | Deskripsi |
|------|-----------|
| **Task 01** | Implement JWT Login → `POST /api/login` |
| **Task 02** | Protect Program API dengan JWT Middleware |
| **Task 03** | Test JWT Authentication dengan Postman/Insomnia |

---

## 🚀 Cara Setup & Menjalankan

### 1. Masuk ke folder project
```bash
cd sprint-09-jwt
```

### 2. Install dependencies
```bash
composer install
```

### 3. Salin file environment
```bash
cp .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Generate JWT Secret Key
```bash
php artisan jwt:secret
```

### 6. Buat database SQLite
```bash
# Windows PowerShell
New-Item -ItemType File database/database.sqlite

# atau Linux/Mac
touch database/database.sqlite
```

### 7. Jalankan migration + seeder
```bash
php artisan migrate --seed
```

### 8. Jalankan server
```bash
php artisan serve
```

Server berjalan di: **http://127.0.0.1:8000**

---

## 📡 API Endpoints

### Public (Tanpa Token)

| Method | URL | Deskripsi |
|--------|-----|-----------|
| `POST` | `/api/login` | Login dan dapatkan JWT token |

### Protected (Memerlukan Token)

| Method | URL | Deskripsi |
|--------|-----|-----------|
| `GET` | `/api/programs` | Lihat semua program |
| `POST` | `/api/programs` | Buat program baru |
| `PUT` | `/api/programs/{id}` | Update program |
| `DELETE` | `/api/programs/{id}` | Hapus program |
| `GET` | `/api/me` | Info user yang login |
| `POST` | `/api/logout` | Logout |

---

## 🧪 Testing dengan Postman / Insomnia

### Task 01 — Login & Dapatkan Token

**Request:**
```
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "admin@tokomadura.com",
    "password": "password123"
}
```

**Response (200 OK):**
```json
{
    "access_token": "eyJhbGciOiJIUzI1NiIs...",
    "token_type": "bearer",
    "expires_in": 3600
}
```

---

### Task 02 — Akses Protected Endpoint

Salin `access_token` dari response login, lalu gunakan di header:

```
GET http://127.0.0.1:8000/api/programs
Authorization: Bearer eyJhbGciOiJIUzI1NiIs...
```

**Response (200 OK):**
```json
{
    "data": [
        { "id": 1, "name": "Program Sembako Murah", "description": "..." },
        { "id": 2, "name": "Program Loyalitas", "description": "..." }
    ]
}
```

---

### Task 03 — Test Skenario

| Skenario | Header | Expected Response |
|----------|--------|-------------------|
| ✅ Email & password benar | — | `200` + access_token |
| ❌ Password salah | — | `401` Email atau password salah |
| ✅ Token valid | `Authorization: Bearer <token>` | `200` data programs |
| ❌ Tanpa token | Tidak ada Authorization | `401` Unauthorized |
| ❌ Token invalid | `Authorization: Bearer invalidtoken` | `401` Token invalid |

---

## 🔐 Akun Default (dari Seeder)

| Field | Value |
|-------|-------|
| Email | `admin@tokomadura.com` |
| Password | `password123` |

---

## 📁 Struktur File Penting

```
sprint-09-jwt/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      ← Task 01: Login/Logout/Me
│   │   │   └── ProgramController.php   ← Task 02: CRUD Programs
│   │   └── Middleware/
│   │       └── JwtMiddleware.php        ← Task 02: JWT Guard
│   └── Models/
│       ├── User.php                     ← Implements JWTSubject
│       └── Program.php
├── config/
│   ├── auth.php                         ← Guard 'api' pakai JWT driver
│   └── jwt.php                          ← Konfigurasi JWT
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   └── ..._create_programs_table.php
│   └── seeders/
│       └── DatabaseSeeder.php           ← User & Program contoh
├── routes/
│   └── api.php                          ← Semua API routes
└── bootstrap/
    └── app.php                          ← Register jwt.auth middleware alias
```
