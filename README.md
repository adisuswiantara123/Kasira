<div align="center">

# 🛒 Kasira POS

**Sistem Point of Sale modern berbasis Laravel & Tailwind CSS**

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-v3-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white)](https://alpinejs.dev)
[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)

*Aplikasi kasir cepat, bersih, dan responsif — cocok untuk toko retail, kantin, dan UMKM.*

</div>

---

## ✨ Fitur Utama

| Modul | Deskripsi |
|---|---|
| 🖥️ **Terminal Kasir** | Antarmuka POS real-time dengan keranjang belanja, filter kategori, dan checkout instan |
| 📦 **Manajemen Produk** | CRUD produk lengkap dengan upload foto, kategori, stok, dan harga |
| 🗂️ **Manajemen Kategori** | Kelola kategori produk dengan mudah |
| 📊 **Dashboard** | Statistik penjualan harian dengan grafik interaktif (Chart.js) |
| 🧾 **Riwayat Transaksi** | Histori lengkap dengan filter tanggal & metode pembayaran |
| 🖨️ **Struk PDF** | Cetak struk transaksi langsung dari browser |
| 🌙 **Dark Mode** | Mode gelap persisten dengan preferensi tersimpan di localStorage |
| 🔔 **Notifikasi Stok** | Peringatan otomatis saat stok produk hampir habis (≤ 10 unit) |

---

## 🧰 Tech Stack

```
Backend   : Laravel 10 (PHP 8.x)
Frontend  : Tailwind CSS v4 + Alpine.js v3
Build     : Vite 5
Database  : SQLite (default) / MySQL
Charts    : Chart.js
PDF       : barryvdh/laravel-dompdf
Icons     : Font Awesome 6
Fonts     : Inter (Google Fonts)
```

---

## 🚀 Instalasi

### Prasyarat

- PHP >= 8.1
- Composer
- Node.js >= 18 + npm
- SQLite atau MySQL

### Langkah Instalasi

```bash
# 1. Clone repositori
git clone https://github.com/username/kasira-pos.git
cd kasira-pos

# 2. Install dependensi PHP
composer install

# 3. Install dependensi Node.js
npm install

# 4. Salin file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Buat database dan jalankan seeder
php artisan migrate --seed

# 7. Build aset frontend
npm run build

# 8. Jalankan server lokal
php artisan serve
```

Akses aplikasi di: **http://127.0.0.1:8000**

---

## 🔐 Akun Default

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@kasira.com` | `password` |
| **Kasir** | `kasir@kasira.com` | `password` |

> ⚠️ Ganti password sebelum deploy ke lingkungan produksi.

---

## 📂 Struktur Direktori

```
kasira-pos/
├── app/
│   ├── Http/Controllers/     # TransactionController, ProductController, dll.
│   └── Models/               # User, Product, Category, Transaction
├── database/
│   ├── migrations/           # Skema tabel database
│   └── seeders/              # Data awal (user, produk, kategori)
├── resources/
│   ├── css/app.css           # Tailwind CSS v4 + custom komponen
│   ├── js/app.js             # Alpine.js entry
│   └── views/
│       ├── layouts/          # Master layout + partials (navbar, sidebar)
│       ├── pos/              # Terminal kasir
│       ├── products/         # CRUD produk
│       ├── categories/       # CRUD kategori
│       ├── transactions/     # Riwayat & struk
│       ├── dashboard.blade.php
│       └── auth/login.blade.php
└── public/build/             # Aset hasil kompilasi Vite
```

---

## 🎨 Design System

- **Warna Utama** — Indigo (`#4f46e5`) & Slate
- **Typography** — Inter (Google Fonts), hierarchy H1–H4
- **Dark Mode** — Class-based via `html.dark`, persisten di `localStorage`
- **Komponen** — Button, Card, Badge, Toast, Modal, Dropdown
- **Animasi** — Slide-in toast, scale hover pada kartu produk, fade-in konten

---

## 📋 Alur Transaksi POS

```
1. Pilih produk dari grid  →  Klik kartu / tombol [+]
2. Review pesanan di sidebar keranjang
3. Pilih metode bayar: Tunai / Kartu / QRIS
4. Masukkan nominal (jika tunai) → kembalian otomatis terhitung
5. Klik "Proses Pembayaran"
6. Modal sukses muncul → Cetak struk atau mulai transaksi baru
```

---

## 🌙 Penggunaan Dark Mode

- Klik ikon **🌙 / ☀️** di navbar kanan atas
- Preferensi tersimpan otomatis dan aktif saat login berikutnya
- Halaman login juga mendukung dark mode via tombol di pojok kanan bawah

---

## 📸 Screenshots

> *Jalankan aplikasi dan navigasikan ke halaman-halaman berikut:*

| Halaman | URL |
|---|---|
| Login | `/login` |
| Dashboard | `/dashboard` |
| Terminal POS | `/pos` |
| Produk | `/products` |
| Transaksi | `/transactions` |

---

## 🔧 Konfigurasi Tambahan

### Menggunakan MySQL

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasira
DB_USERNAME=root
DB_PASSWORD=
```

Kemudian jalankan ulang:

```bash
php artisan migrate:fresh --seed
```

### Mode Produksi

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```


---

<div align="center">

---

**Kasira POS** — Sistem Point of Sale Modern

---

*Dibuat dengan ❤️ oleh*

### **Adi Suswiantara**

*Untuk keperluan portofolio pengembangan web*

[![GitHub](https://img.shields.io/badge/GitHub-@adisuswiantara123-181717?style=flat-square&logo=github)](https://github.com/adisuswiantara123)

---

> 💡 *Proyek ini dibangun sebagai demonstrasi kemampuan pengembangan full-stack menggunakan Laravel, Tailwind CSS, dan Alpine.js dengan standar desain SaaS modern.*

</div>
