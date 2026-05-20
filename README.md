# 🛍️ Ershop

**Ershop** adalah aplikasi e-commerce sederhana berbasis web yang dibangun menggunakan **Laravel 12**. Aplikasi ini menyediakan halaman landing page untuk pelanggan serta dashboard admin untuk mengelola produk.

---

## ✨ Fitur

- 🏠 **Landing Page** — Halaman utama berisi hero section, about, dan katalog produk
- 🛒 **Halaman Produk** — Menampilkan daftar produk dengan fitur pencarian
- 📊 **Dashboard Admin** — Manajemen produk lengkap (CRUD)
- ➕ **Tambah Produk** — Form input produk beserta upload gambar
- ✏️ **Edit Produk** — Ubah data produk termasuk ganti gambar
- 🗑️ **Hapus Produk** — Hapus produk beserta file gambarnya
- 🔍 **Pencarian** — Cari produk berdasarkan nama/judul

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 12, PHP ^8.2 |
| Frontend | Blade Template, Tailwind CSS v4 |
| Build Tool | Vite |
| Database | MySQL |
| Testing | Pest PHP |

---

## ⚙️ Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL

---

## 🚀 Instalasi

### 1. Clone repository

```bash
git clone https://github.com/mrzcyber/ershop.git
cd ershop
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan migrasi database

```bash
php artisan migrate
```

### 5. Buat symlink storage

```bash
php artisan storage:link
```

### 6. Build assets

```bash
npm run build
```

### 7. Jalankan aplikasi

```bash
composer run dev
```

Atau bisa juga dengan cara cepat menggunakan script setup bawaan:

```bash
composer run setup
```

Aplikasi akan berjalan di `http://localhost:8000`

---

## 📁 Struktur Direktori

```
ershop/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ershop/
│   │           └── produk.php        # Controller utama produk
│   └── Models/
│       └── produk.php                # Model produk
├── database/
│   └── migrations/
│       └── ..._create_produk_table.php
├── resources/
│   └── views/
│       ├── main.blade.php            # Landing page
│       ├── product.blade.php         # Halaman produk publik
│       ├── dashboard.blade.php       # Dashboard admin
│       ├── layout/
│       │   └── app.blade.php
│       └── componen/
│           ├── navbar.blade.php
│           ├── footer.blade.php
│           ├── form.blade.php        # Form tambah produk
│           └── edit.blade.php        # Form edit produk
├── routes/
│   └── web.php
└── public/
    └── image/                        # Aset gambar statis
```

---

## 🗺️ Routes

| Method | URL | Deskripsi |
|--------|-----|-----------|
| GET | `/` | Landing page |
| GET | `/produk` | Halaman daftar produk publik |
| GET | `/dashboard` | Dashboard admin |
| GET | `/dashboard/create` | Form tambah produk |
| POST | `/dashboard/create` | Simpan produk baru |
| GET | `/dashboard/edit/{id}` | Form edit produk |
| PUT | `/dashboard/edit/{id}` | Update produk |
| DELETE | `/dashboard/edit/{id}` | Hapus produk |

---

## 🧪 Testing

```bash
composer run test
```

---

## 📄 Lisensi

Project ini dibuat menggunakan [Laravel](https://laravel.com) yang dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
