# Aplikasi Buku (Tugas UTS)

- **Nama:** Leksa Andana Oktaviansa
- **No. Absen:** 29
- **Kelas:** XII RPL 1

---

## Deskripsi Proyek

Ini adalah dokumentasi untuk backend API service Proyek Aplikasi Buku. API ini menyediakan endpoint untuk otentikasi pengguna (login & registrasi) dan manajemen data buku.
## Dokumentasi API

Base URL untuk semua endpoint adalah: `http://localhost:8080`

---

### Otentikasi (Authentication)

Endpoint yang berhubungan dengan manajemen akun pengguna.

#### `POST /api/auth/login`

Endpoint untuk memvalidasi kredensial dan memberikan token akses saat login berhasil.

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Success Response (200 OK):**
```json
{
    "status": "success",
    "data": {
        "token": "random_auth_key_string_yang_panjang...",
        "user": {
            "id": 1,
            "email": "user@example.com"
        }
    }
}
```

**Failure Response (400 Bad Request):**
```json
{
    "status": 400,
    "error": 400,
    "messages": {
        "error": "Email Tidak Ditemukan atau Password Tidak Valid"
    }
}
```

---

#### `POST /api/auth/registrasi`

Endpoint untuk membuat akun pengguna baru.

**Request Body:**
```json
{
  "nama": "Nama Lengkap",
  "email": "userbaru@example.com",
  "password": "password123"
}
```

**Success Response (201 Created):**
```json
{
    "status": "success",
    "message": "Registrasi berhasil."
}
```

---

### Buku (Books)

Endpoint untuk operasi CRUD pada data buku.

#### `GET /api/books`

Mengambil semua daftar buku yang ada di database.

**Success Response (200 OK):**
```json
[
    {
        "id": 1,
        "title": "Judul Buku Pertama",
        "author": "Penulis A",
        "coverUrl": "https://example.com/cover1.jpg",
        "description": "Deskripsi singkat buku pertama.",
        "rating": 4.5
    },
    {
        "id": 2,
        "title": "Judul Buku Kedua",
        "author": "Penulis B",
        "coverUrl": "https://example.com/cover2.jpg",
        "description": "Deskripsi singkat buku kedua."
    }
]
```

> **Catatan:** Field `rating` bersifat opsional.

---

#### `POST /api/books`

Menambahkan buku baru ke dalam database.

**Request Body:**
```json
{
  "title": "Buku Baru yang Keren",
  "author": "Penulis C",
  "coverUrl": "https://example.com/cover3.jpg",
  "description": "Deskripsi untuk buku baru.",
  "rating": 4.8
}
```

**Success Response (201 Created):**
```json
{
    "status": "success",
    "message": "Buku berhasil ditambahkan."
}
```

---

#### `PUT /api/books/{id}`

Memperbarui data buku yang sudah ada berdasarkan ID.

Contoh URL: `http://localhost:8080/api/books/1`

**Request Body:**
```json
{
  "title": "Judul Buku Setelah Diedit",
  "author": "Nama Penulis yang Diedit",
  "rating": 4.2
}
```

**Success Response (200 OK):**
```json
{
    "status": "success",
    "message": "Buku berhasil diperbarui."
}
```

---

#### `DELETE /api/books/{id}`

Menghapus data buku dari database berdasarkan ID.

Contoh URL: `http://localhost:8080/api/books/1`

**Success Response (200 OK):**
```json
{
    "status": "success",
    "message": "Buku berhasil dihapus."
}
