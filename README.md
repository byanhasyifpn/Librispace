# Librispace - Book Management System

Librispace adalah aplikasi manajemen buku berbasis Laravel dengan autentikasi username/password, CRUD buku, upload cover, dan UI modern menggunakan Tailwind CSS.

## Fitur

- Login, register, logout dengan `username` + `password`
- Dashboard setelah login
- CRUD buku (create, read, update, delete)
- Upload gambar cover buku ke storage Laravel
- Isolasi data: user hanya bisa akses buku miliknya sendiri
- Validasi form + flash message sukses/error
- Responsive UI (mobile & desktop)

## Struktur Folder Project

```txt
librispace/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/AuthenticatedSessionController.php
│   │   ├── Auth/RegisteredUserController.php
│   │   └── BookController.php
│   └── Models/
│       ├── User.php
│       └── Book.php
├── database/migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   └── 2026_04_29_131530_create_books_table.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php
│   │   └── guest.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── books/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   ├── show.blade.php
│   │   └── _form.blade.php
│   ├── dashboard.blade.php
│   └── welcome.blade.php
├── resources/css/app.css
├── resources/js/
│   ├── app.js
│   └── bootstrap.js
├── routes/
│   ├── web.php
│   └── auth.php
└── ...
```

## Setup & Installation (WAJIB)

### 1) Clone / buka project

```bash
cd /Users/byanhasyif/Projects/librispace
```

### 2) Install dependency backend

```bash
composer install
```

### 3) Setup file environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4) Setup database MySQL

Contoh konfigurasi `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=librispace
DB_USERNAME=root
DB_PASSWORD=
```

Lalu buat database di MySQL:

```sql
CREATE DATABASE librispace;
```

### 5) Jalankan migration

```bash
php artisan migrate
```

### 6) Setup storage link (untuk cover)

```bash
php artisan storage:link
```

### 7) Install & build Tailwind/Vite

```bash
npm install
npm run build
```

Saat development:

```bash
npm run dev
```

### 8) Jalankan server Laravel

```bash
php artisan serve
```

Akses aplikasi di:
`http://127.0.0.1:8000`

## Route Halaman Minimal

- `/` -> Landing page (public)
- `/login` -> Login
- `/register` -> Register
- `/dashboard` -> Dashboard (auth)
- `/books` -> List buku
- `/books/create` -> Tambah buku
- `/books/{book}/edit` -> Edit buku
- `/books/{book}` -> Detail buku

## Catatan

- Field buku: `id`, `judul`, `penulis`, `tahun_terbit`, `kategori`, `cover`, `user_id`
- Cover tervalidasi `image|max:2048` (2 MB)
- Semua operasi CRUD redirect dengan flash message
