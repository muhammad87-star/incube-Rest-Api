# API Documentation - InCube Solution REST API

## Base URL
```
http://localhost:8000/api
```

## Authentication
All API endpoints require authentication using an API Key.

### API Key Header
Include the following header in all requests:
```
X-API-KEY: MY-SECRET-KEY-123
```

## Endpoints

### 1. Get Company Profile

Mengambil data profil perusahaan InCube Solution.

**Endpoint:** `/company-profile`

**Method:** `GET`

**Headers:**
```
X-API-KEY: MY-SECRET-KEY-123
Content-Type: application/json
```

**Request Example:**
```bash
curl -X GET http://localhost:8000/api/company-profile \
  -H "X-API-KEY: MY-SECRET-KEY-123" \
  -H "Content-Type: application/json"
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "PT Incube Digital Solusi",
    "description": "Perusahaan IT konsultan dan pengembangan web terpercaya yang menyediakan solusi digital untuk bisnis Anda.",
    "address": "Jakarta, Indonesia",
    "email": "info@incubesolution.com",
    "phone": "+62 21 1234 5678",
    "created_at": "2026-01-10T13:51:30.000000Z",
    "updated_at": "2026-01-10T13:51:30.000000Z"
  }
}
```

**Error Response - Unauthorized (401):**
```json
{
  "success": false,
  "message": "Unauthorized. Invalid API Key."
}
```

## Error Codes

| Status Code | Description |
|-------------|-------------|
| 200 | Success - Request berhasil |
| 401 | Unauthorized - API Key tidak valid atau tidak ditemukan |
| 404 | Not Found - Endpoint tidak ditemukan |
| 500 | Internal Server Error - Kesalahan server |

## Testing API

### Menggunakan cURL (Command Line)
```bash
# Test dengan API Key yang benar
curl -X GET http://localhost:8000/api/company-profile \
  -H "X-API-KEY: MY-SECRET-KEY-123"

# Test tanpa API Key (akan gagal)
curl -X GET http://localhost:8000/api/company-profile

# Test dengan API Key yang salah (akan gagal)
curl -X GET http://localhost:8000/api/company-profile \
  -H "X-API-KEY: WRONG-KEY"
```

### Menggunakan Postman
1. Buat request baru dengan method `GET`
2. URL: `http://localhost:8000/api/company-profile`
3. Pada tab **Headers**, tambahkan:
   - Key: `X-API-KEY`
   - Value: `MY-SECRET-KEY-123`
4. Klik **Send**

### Menggunakan JavaScript (Fetch API)
```javascript
fetch('http://localhost:8000/api/company-profile', {
  method: 'GET',
  headers: {
    'X-API-KEY': 'MY-SECRET-KEY-123',
    'Content-Type': 'application/json'
  }
})
.then(response => response.json())
.then(data => console.log(data))
.catch(error => console.error('Error:', error));
```

## Database Configuration

API ini terhubung dengan **Microsoft SQL Server Express**.

### Konfigurasi Database (.env)
```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=rest_api
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Menjalankan Migration
```bash
# Jalankan migration untuk membuat tabel
php artisan migrate

# Jalankan seeder untuk mengisi data awal
php artisan db:seed --class=CompanyProfileSeeder
```

## Menjalankan Server

```bash
# Menjalankan development server
php artisan serve

# Server akan berjalan di http://localhost:8000
```

## Notes
- API Key disimpan di file `.env` dengan key `API_KEY`
- Untuk mengubah API Key, edit nilai `API_KEY` di file `.env`
- Endpoint ini digunakan untuk halaman publik (company profile)
- Data company profile disimpan di tabel `company_profiles` di SQL Server
