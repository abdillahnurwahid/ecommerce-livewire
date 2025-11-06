# E-Commerce Laravel 12 - Filament + Livewire

E-commerce sederhana yang dibangun dengan **Laravel 12**, **Filament 3**, **Livewire 3**, dan **Tailwind CSS CDN**.

## 🚀 Fitur

### Frontend (Customer)
- Halaman produk dengan filter kategori dan pencarian
- Detail produk lengkap
- Keranjang belanja interaktif
- Checkout sederhana
- Autentikasi (Login & Register)

### Backend (Admin via Filament)
- Dashboard dengan statistik penjualan
- CRUD Kategori produk
- CRUD Produk (dengan upload gambar)
- Manajemen pesanan
- Status pesanan (pending, processing, shipped, completed, cancelled)

## 📦 Teknologi

- **Laravel 12** - Framework PHP
- **Filament 3** - Admin Panel
- **Livewire 3** - Komponen interaktif frontend
- **Tailwind CSS** - Styling (via CDN)
- **MySQL** - Database

## 🛠️ Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/ecommerce-laravel.git
cd ecommerce-laravel
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=(isi sesuai db kalian)
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi Database & Seeder

```bash
php artisan migrate:fresh --seed
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Akun Default

### Admin
- **Email**: admin@ecommerce.com
- **Password**: password
- **URL Admin**: `http://localhost:8000/admin`

### Customer
- **Email**: customer@example.com
- **Password**: password

## Struktur Folder Utama

```
ecommerce-laravel/
├── app/
│   ├── Filament/
│   │   ├── Resources/
│   │   │   ├── CategoryResource.php
│   │   │   ├── ProductResource.php
│   │   │   └── OrderResource.php
│   │   └── Widgets/
│   │       └── StatsOverview.php
│   ├── Livewire/
│   │   ├── ProductList.php
│   │   ├── ProductDetail.php
│   │   ├── ShoppingCart.php
│   │   ├── Checkout.php
│   │   └── CartIcon.php
│   └── Models/
│       ├── Category.php
│       ├── Product.php
│       ├── Order.php
│       ├── OrderItem.php
│       └── CartItem.php
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── livewire/
│   │   ├── product-list.blade.php
│   │   ├── product-detail.blade.php
│   │   ├── shopping-cart.blade.php
│   │   ├── checkout.blade.php
│   │   └── cart-icon.blade.php
│   └── order-success.blade.php
└── routes/
    ├── web.php
    └── auth.php
```

## Cara Penggunaan

### Sebagai Customer
1. Register akun baru atau login
2. Browse produk di halaman utama
3. Filter berdasarkan kategori atau cari produk
4. Klik produk untuk melihat detail
5. Tambahkan produk ke keranjang
6. Checkout dan isi data pengiriman
7. Pesanan berhasil dibuat

### Sebagai Admin
1. Login ke `/admin` dengan akun admin
2. Kelola kategori dan produk
3. Lihat dan update status pesanan
4. Monitor statistik penjualan di dashboard

## Catatan Pengembangan

- Belum ada integrasi payment gateway
- Upload gambar produk disimpan di `storage/app/public/products`
- Menggunakan Tailwind CSS via CDN (tanpa build tools)
- Livewire untuk interaksi real-time tanpa refresh halaman

## Kontribusi

Kontribusi selalu diterima! Silakan buat Pull Request atau buka Issue untuk saran dan perbaikan.

## Lisensi

Project ini bersifat open-source dan tersedia di bawah lisensi MIT.

## Kontak

Untuk pertanyaan lebih lanjut, hubungi: **abdillahnurwahed@gmail.com**

---

**Dibuat dengan Hati menggunakan Laravel, Filament, dan Livewire**