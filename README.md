# 🛒 WarungKu Store

**WarungKu Store** adalah aplikasi toko online sederhana yang terdiri dari **frontend Next.js** dan **backend Laravel REST API** dengan **MySQL** sebagai database. **phpMyAdmin** digunakan sebagai antarmuka untuk mengelola database.

Project ini dibuat sebagai aplikasi e-commerce sederhana yang dapat dikembangkan menjadi marketplace yang lebih lengkap.

## 🚀 Tech Stack

### Frontend

* [Next.js](https://nextjs.org/)
* React
* TypeScript
* Tailwind CSS
* Fetch API / Axios
* Next.js App Router

### Backend

* Laravel
* PHP
* REST API
* Laravel Eloquent ORM
* Authentication menggunakan Token

### Database

* MySQL
* phpMyAdmin

## 📁 Struktur Project

```text
store/
├── frontend/
│   ├── app/
│   │   ├── cart/
│   │   ├── dashboard/
│   │   ├── login/
│   │   ├── register/
│   │   ├── products/
│   │   ├── layout.tsx
│   │   └── page.tsx
│   ├── components/
│   ├── public/
│   ├── package.json
│   └── next.config.ts
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   ├── Models/
│   │   └── ...
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   │   └── api.php
│   ├── .env
│   └── artisan
│
└── README.md
```

## ✨ Fitur

### 👤 User

* Register
* Login
* Logout
* Authentication menggunakan token
* Proteksi halaman dashboard
* Menampilkan informasi user

### 🛍️ Produk

* Menampilkan daftar produk
* Detail produk
* Harga produk
* Stok produk
* Gambar produk
* Data produk dari Laravel API

### 🛒 Cart

* Menambahkan produk ke cart
* Mengubah jumlah produk
* Menghapus produk dari cart
* Menghitung subtotal
* Menghitung total harga

### 🔐 Authentication

Frontend menyimpan token authentication setelah login.

Alur authentication:

```text
User
 │
 ▼
Next.js
 │
 │ POST /api/login
 ▼
Laravel API
 │
 ▼
MySQL
 │
 ▼
Token
 │
 ▼
Next.js
 │
 ▼
Dashboard
```

## ⚙️ Requirements

Pastikan sudah menginstall:

* Node.js
* npm
* PHP
* Composer
* Laravel
* MySQL
* phpMyAdmin
* Git

Cek versi:

```bash
node -v
npm -v
php -v
composer -V
```

## 📥 Installation

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/store.git
cd store
```

## 🎨 Setup Frontend

Masuk ke folder frontend:

```bash
cd frontend
```

Install dependency:

```bash
npm install
```

Buat file:

```text
.env.local
```

Contoh:

```env
NEXT_PUBLIC_API_URL=http://127.0.0.1:8000/api
```

Jalankan development server:

```bash
npm run dev
```

Frontend dapat diakses melalui:

```text
http://localhost:3000
```

## 🔥 Setup Backend Laravel

Buka terminal baru kemudian:

```bash
cd store/backend
```

Install dependency:

```bash
composer install
```

Copy file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

## 🗄️ Setup Database

Buat database MySQL, misalnya:

```text
warungku
```

Database dapat dibuat melalui phpMyAdmin.

Kemudian ubah `.env` Laravel:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warungku
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password MySQL dengan konfigurasi komputer.

## 🔄 Migration

Jalankan:

```bash
php artisan migrate
```

Jika tersedia seeder:

```bash
php artisan db:seed
```

Atau:

```bash
php artisan migrate:fresh --seed
```

> `migrate:fresh` akan menghapus tabel database yang sudah ada. Gunakan hanya ketika memang ingin melakukan reset database.

## ▶️ Menjalankan Backend

Jalankan Laravel:

```bash
php artisan serve
```

Backend akan tersedia di:

```text
http://127.0.0.1:8000
```

API:

```text
http://127.0.0.1:8000/api
```

## 🔌 Contoh API

### Register

```http
POST /api/register
```

Contoh request:

```json
{
  "name": "Hildan",
  "email": "hildan@example.com",
  "password": "password"
}
```

### Login

```http
POST /api/login
```

Contoh:

```json
{
  "email": "hildan@example.com",
  "password": "password"
}
```

Response dapat berupa:

```json
{
  "message": "Login berhasil",
  "token": "TOKEN"
}
```

### User

```http
GET /api/user
```

Gunakan token:

```http
Authorization: Bearer TOKEN
```

### Products

```http
GET /api/products
```

### Product Detail

```http
GET /api/products/{id}
```

### Cart

Contoh endpoint:

```http
GET    /api/cart
POST   /api/cart
PUT    /api/cart/{id}
DELETE /api/cart/{id}
```

Endpoint dapat disesuaikan dengan implementasi controller Laravel.

## 🌐 Arsitektur

```text
                    WARUNGKU STORE
                          │
              ┌───────────┴───────────┐
              │                       │
              ▼                       ▼
        Next.js Frontend        Laravel Backend
              │                       │
              │       REST API        │
              └───────────►───────────┘
                                      │
                                      ▼
                                    MySQL
                                      │
                                      ▼
                                  phpMyAdmin
```

## 🔐 Authentication Flow

```text
1. User membuka halaman Login
            │
            ▼
2. User memasukkan email & password
            │
            ▼
3. Next.js mengirim request ke Laravel
            │
            ▼
4. Laravel memvalidasi user
            │
            ▼
5. Laravel memberikan token
            │
            ▼
6. Next.js menyimpan token
            │
            ▼
7. User dapat mengakses halaman yang membutuhkan login
```

Untuk request yang membutuhkan authentication:

```http
Authorization: Bearer YOUR_TOKEN
```

## 🛡️ Backend Security

Beberapa hal yang perlu diperhatikan:

* Jangan commit `.env`
* Jangan menyimpan password dalam bentuk plaintext
* Gunakan hashing password Laravel
* Validasi semua request
* Gunakan authentication middleware
* Gunakan authorization untuk resource tertentu
* Jangan mempercayai data dari frontend
* Gunakan environment variable untuk konfigurasi rahasia

Tambahkan `.env` ke `.gitignore`:

```gitignore
.env
.env.local
```

## 🧪 Testing

Laravel:

```bash
php artisan test
```

Frontend:

```bash
npm run lint
```

## 🛠️ Development

Jalankan backend:

```bash
cd backend
php artisan serve
```

Jalankan frontend:

```bash
cd frontend
npm run dev
```

Kemudian buka:

```text
Frontend
http://localhost:3000

Backend
http://127.0.0.1:8000

API
http://127.0.0.1:8000/api

phpMyAdmin
http://localhost/phpmyadmin
```

## 📦 Build Production

### Frontend

```bash
cd frontend
npm run build
npm start
```

### Backend

Laravel dapat dijalankan menggunakan web server seperti:

* Nginx
* Apache
* Docker

Untuk production, konfigurasi `.env` harus menggunakan environment production.

## 🗺️ Roadmap

* [x] Register
* [x] Login
* [x] Authentication
* [x] Product
* [x] Cart
* [ ] Checkout
* [ ] Order
* [ ] Payment Gateway
* [ ] Upload gambar produk
* [ ] Admin dashboard
* [ ] Manajemen stok
* [ ] Riwayat transaksi
* [ ] User profile
* [ ] Product search
* [ ] Product category
* [ ] Pagination
* [ ] Wishlist
* [ ] Review produk

## 📌 Status Project

Project ini masih dalam tahap **development** dan dapat terus dikembangkan menjadi aplikasi toko online yang lebih lengkap.

## 👨‍💻 Author

**Hildan Rizki B**

Project: **WarungKu Store**

---

## 📄 License

Project ini dibuat untuk keperluan pembelajaran dan pengembangan aplikasi web.
