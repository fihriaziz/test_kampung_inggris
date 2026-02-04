# Token-Based Authentication Setup

## Implementation Overview

This API uses **token-based authentication** with a simple bearer token validation.

### Configuration

- **Token Format**: `Authorization: Bearer secret-token-123`
- **Protected Routes**: All endpoints except `/login` require valid token
- **Invalid/Missing Token**: Returns `401 Unauthorized`

---

## Endpoints

### 1. Login (No Token Required)
**POST** `/api/login`

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response (Success - 200):**
```json
{
  "access_token": "secret-token-123",
  "token_type": "Bearer",
  "message": "Login successful"
}
```

**Response (Error - 401):**
```json
{
  "message": "Invalid credentials"
}
```

---

### 2. Get Current User (Token Required)
**GET** `/api/user`

**Headers:**
```
Authorization: Bearer secret-token-123
```

**Response (Success - 200):**
```json
{
  "id": 1,
  "name": "User Name",
  "email": "user@example.com",
  "created_at": "2026-02-04T10:00:00Z",
  "updated_at": "2026-02-04T10:00:00Z"
}
```

**Response (Missing Token - 401):**
```json
{
  "message": "Unauthorized"
}
```

**Response (Invalid Token - 401):**
```json
{
  "message": "Unauthorized"
}
```

---

## Middleware

The `auth.token` middleware validates bearer tokens on protected routes:
- Located at: `app/Http/Middleware/TokenAuthenticate.php`
- Checks for token presence
- Validates token value
- Returns 401 for missing or invalid tokens

## Adding Protected Routes

In `routes/api.php`, add new protected routes within the middleware group:

```php
Route::middleware('auth.token')->group(function () {
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    // ... more protected routes
});
```
