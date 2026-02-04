# API Test - Kampung Inggris

REST API untuk mengelola tugas (tasks) dengan sistem autentikasi berbasis token.

## 📋 Daftar Isi

- [Persyaratan Sistem](#persyaratan-sistem)
- [Cara Install](#cara-install)
- [Cara Run](#cara-run)
- [Autentikasi](#autentikasi)
- [Endpoint API](#endpoint-api)
- [Contoh Request](#contoh-request)

---

## 📦 Persyaratan Sistem

- **PHP** >= 8.2
- **Composer**
- **Node.js** >= 16
- **MySQL** / Database lainnya
- **Git**

---

## 🚀 Cara Install

### 1. Clone Repository
```bash
git clone <repository-url>
cd api-test-kampung-inggris
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Configure Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kampung_inggris
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Seed Database (Optional)
```bash
php artisan migrate:fresh --seed
```

### 8. Install Node Dependencies
```bash
npm install
```

---

## ⚡ Cara Run

### Development Mode (dengan Hot Reload)
```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Vite (untuk assets)
npm run dev
```

### Production Mode
```bash
# Build assets
npm run build

# Run server
php artisan serve
```

### Akses API
```
http://localhost:8000/api
```

---

## 🔐 Autentikasi

API menggunakan **Token-Based Authentication** dengan format Bearer Token.

### Token
```
secret-token-123
```

### Header Format
```
Authorization: Bearer secret-token-123
```

### Aturan Autentikasi
- Endpoint `/api/login` - **Tidak memerlukan token**
- Endpoint lainnya - **Memerlukan token yang valid**
- Token tidak ada → **401 Unauthorized**
- Token tidak valid → **401 Unauthorized**

---

## 📡 Endpoint API

### 1. Login (Tanpa Autentikasi)
```
POST /api/login
```

### 2. Get All Tasks
```
GET /api/tasks
```

### 3. Create Task
```
POST /api/tasks
```

### 4. Get Single Task
```
GET /api/tasks/{id}
```

### 5. Update Task
```
PUT /api/tasks/{id}
```

### 6. Delete Task
```
DELETE /api/tasks/{id}
```

---

## 💬 Contoh Request

### 1. Login - Dapatkan Token

**cURL:**
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123"
  }'
```

**Response (Success 200):**
```json
{
  "access_token": "secret-token-123",
  "token_type": "Bearer",
  "message": "Login successful"
}
```

**Response (Error 401):**
```json
{
  "message": "Invalid credentials"
}
```

---

### 2. Get All Tasks

**cURL:**
```bash
curl -X GET http://localhost:8000/api/tasks \
  -H "Authorization: Bearer secret-token-123" \
  -H "Content-Type: application/json"
```

**Response (Success 200):**
```json
[
  {
    "id": 1,
    "user_id": 1,
    "title": "Complete project",
    "description": "Finish the API development",
    "status": "pending",
    "created_at": "2026-02-04T10:00:00Z",
    "updated_at": "2026-02-04T10:00:00Z"
  },
  {
    "id": 2,
    "user_id": 1,
    "title": "Review code",
    "description": "Review pull requests",
    "status": "in_progress",
    "created_at": "2026-02-04T11:00:00Z",
    "updated_at": "2026-02-04T11:00:00Z"
  }
]
```

**Response (No Token 401):**
```json
{
  "message": "Unauthorized"
}
```

---

### 3. Create Task

**cURL:**
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Authorization: Bearer secret-token-123" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Learn Laravel",
    "description": "Master Laravel framework",
    "status": "pending"
  }'
```

**Response (Success 201):**
```json
{
  "id": 3,
  "user_id": 1,
  "title": "Learn Laravel",
  "description": "Master Laravel framework",
  "status": "pending",
  "created_at": "2026-02-04T12:00:00Z",
  "updated_at": "2026-02-04T12:00:00Z"
}
```

---

### 4. Get Single Task

**cURL:**
```bash
curl -X GET http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer secret-token-123" \
  -H "Content-Type: application/json"
```

**Response (Success 200):**
```json
{
  "id": 1,
  "user_id": 1,
  "title": "Complete project",
  "description": "Finish the API development",
  "status": "pending",
  "created_at": "2026-02-04T10:00:00Z",
  "updated_at": "2026-02-04T10:00:00Z"
}
```

**Response (Not Found 404):**
```json
{
  "message": "Task not found"
}
```

---

### 5. Update Task

**cURL:**
```bash
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer secret-token-123" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Complete project (Updated)",
    "description": "Finish the API development asap",
    "status": "in_progress"
  }'
```

**Response (Success 200):**
```json
{
  "id": 1,
  "user_id": 1,
  "title": "Complete project (Updated)",
  "description": "Finish the API development asap",
  "status": "in_progress",
  "created_at": "2026-02-04T10:00:00Z",
  "updated_at": "2026-02-04T13:00:00Z"
}
```

---

### 6. Delete Task

**cURL:**
```bash
curl -X DELETE http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer secret-token-123" \
  -H "Content-Type: application/json"
```

**Response (Success 200):**
```json
{
  "message": "Task deleted successfully"
}
```

---

## 📮 Contoh Postman

### Import ke Postman

1. Buka Postman
2. Klik **Import**
3. Pilih **Raw Text** dan paste collection JSON di bawah
4. Klik **Import**

### Postman Collection

```json
{
  "info": {
    "name": "API Test - Kampung Inggris",
    "description": "REST API untuk mengelola tasks dengan token authentication",
    "version": "1.0"
  },
  "item": [
    {
      "name": "Login",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"email\": \"user@example.com\",\n  \"password\": \"password123\"\n}"
        },
        "url": {
          "raw": "{{base_url}}/api/login",
          "host": ["{{base_url}}"],
          "path": ["api", "login"]
        }
      }
    },
    {
      "name": "Get All Tasks",
      "request": {
        "method": "GET",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "url": {
          "raw": "{{base_url}}/api/tasks",
          "host": ["{{base_url}}"],
          "path": ["api", "tasks"]
        }
      }
    },
    {
      "name": "Create Task",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"title\": \"New Task\",\n  \"description\": \"Task description\",\n  \"status\": \"pending\"\n}"
        },
        "url": {
          "raw": "{{base_url}}/api/tasks",
          "host": ["{{base_url}}"],
          "path": ["api", "tasks"]
        }
      }
    },
    {
      "name": "Get Task by ID",
      "request": {
        "method": "GET",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "url": {
          "raw": "{{base_url}}/api/tasks/1",
          "host": ["{{base_url}}"],
          "path": ["api", "tasks", "1"]
        }
      }
    },
    {
      "name": "Update Task",
      "request": {
        "method": "PUT",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"title\": \"Updated Task\",\n  \"description\": \"Updated description\",\n  \"status\": \"in_progress\"\n}"
        },
        "url": {
          "raw": "{{base_url}}/api/tasks/1",
          "host": ["{{base_url}}"],
          "path": ["api", "tasks", "1"]
        }
      }
    },
    {
      "name": "Delete Task",
      "request": {
        "method": "DELETE",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "url": {
          "raw": "{{base_url}}/api/tasks/1",
          "host": ["{{base_url}}"],
          "path": ["api", "tasks", "1"]
        }
      }
    }
  ],
  "variable": [
    {
      "key": "base_url",
      "value": "http://localhost:8000",
      "type": "string"
    },
    {
      "key": "token",
      "value": "secret-token-123",
      "type": "string"
    }
  ]
}
```

### Setup Postman Variables

1. Klik **Environment** (icon kiri bawah)
2. Klik **Create** atau **+**
3. Tambahkan variables:
   - `base_url` = `http://localhost:8000`
   - `token` = `secret-token-123`
4. Klik **Save**

---

## 🛠️ Struktur Folder

```
api-test-kampung-inggris/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── auth/
│   │   │       └── AuthenticatedController.php
│   │   │   └── TaskController.php
│   │   └── Middleware/
│   │       └── TokenAuthenticate.php
│   └── Models/
│       ├── User.php
│       └── Task.php
├── routes/
│   ├── api.php
│   └── web.php
├── database/
│   ├── migrations/
│   └── seeders/
├── .env.example
├── composer.json
└── package.json
```

---

## 📝 Notes

- Default token: `secret-token-123`
- Database akan di-seed otomatis saat `migrate:fresh --seed`
- Password minimal 8 karakter
- Email harus valid

---

## 🤝 Bantuan

Jika ada error atau pertanyaan, silakan periksa:
- File `.env` sudah dikonfigurasi dengan benar
- Database sudah dibuat dan terkoneksi
- Port 8000 tidak digunakan aplikasi lain
- Migrations sudah di-run dengan `php artisan migrate`

---

**Happy Coding! 🚀**
