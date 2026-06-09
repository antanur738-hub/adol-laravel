# ADOL Laravel — Akses Awal Super App Kota Bengkulu

Versi Laravel dari aplikasi ADOL dengan tema **biru**, fitur lengkap, dan panel admin.

---

## ✅ Fitur yang Ada

| Fitur | Keterangan |
|-------|-----------|
| 🎨 Tema Biru | Seluruh warna diubah ke biru (#1565C0) |
| 📱 Play Store + App Store | Dua tombol download di hero & footer |
| 🖼️ Upload Background Hero | Admin bisa ganti background foto/gambar |
| 🏛️ Instansi Resmi (klikable) | Setiap instansi bisa diklik langsung ke website resminya |
| ⚙️ Admin Kelola Instansi | Tambah / edit / hapus instansi dari admin |
| ℹ️ Tentang Kami | Section tentang kami dengan CRUD admin |
| ❓ Bantuan / FAQ | Section FAQ dengan CRUD admin |
| ⭐ Ulasan | Ulasan Play Store dikelola admin |
| 📬 Pesan Kontak | Form kontak & inbox di admin |
| 🗑️ Tanpa API Berita | Fitur berita API dihapus |
| 🗑️ Tanpa Informasi Berita Resmi | Dihapus sesuai permintaan |

---

## 🚀 Cara Install

### 1. Persyaratan Server
- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Node.js (opsional, untuk asset)

### 2. Clone & Install

```bash
# Copy folder project ini ke server
cd adol-laravel

# Install dependencies
composer install

# Copy file .env
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 3. Konfigurasi Database

Edit file `.env`:
```env
DB_DATABASE=adol_laravel
DB_USERNAME=root
DB_PASSWORD=password_kamu
```

### 4. Jalankan Migrasi & Seeder

```bash
# Buat database dulu di MySQL:
# CREATE DATABASE adol_laravel;

# Jalankan migrasi
php artisan migrate

# Isi data awal
php artisan db:seed
```

### 5. Storage Link (untuk upload background)

```bash
php artisan storage:link
```

### 6. Jalankan Server

```bash
php artisan serve
```

Buka browser: `http://localhost:8000`

---

## 🔐 Login Admin

- **URL:** `http://localhost:8000/admin/login`
- **Email:** `admin@adol.bengkulukota.go.id`
- **Password:** `password`

---

## 📋 Menu Admin

| Menu | Fungsi |
|------|--------|
| Dashboard | Statistik & ringkasan |
| Fitur / Layanan | Tambah/edit/hapus fitur + URL instansi |
| Instansi Resmi | Kelola instansi yang tampil di logobar |
| Tentang Kami | Edit konten section tentang |
| Bantuan | Preview FAQ publik |
| FAQ | CRUD tanya jawab |
| Ulasan Play Store | Kelola ulasan yang ditampilkan |
| Data Play Store | Update jumlah unduhan, rating, dll |
| Pesan Masuk | Inbox pesan dari form kontak |
| Settings & Background | Upload foto background + pengaturan umum |

---

## 🌐 Cara Deploy ke Hosting (Shared Hosting)

1. Upload semua file ke `public_html` atau subfolder
2. Pindahkan isi folder `public/` ke `public_html/`
3. Edit `public_html/index.php`, ubah path:
   ```php
   require __DIR__.'/../adol-laravel/bootstrap/autoload.php';
   ```
4. Set `.env` sesuai database hosting
5. Jalankan `php artisan migrate --seed` via SSH atau CLI hosting

---

## 📁 Struktur Direktori Penting

```
adol-laravel/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   ├── HomeController.php       ← Halaman utama
│       │   ├── AdminController.php      ← Semua CRUD admin
│       │   └── Auth/LoginController.php ← Login admin
│       └── Middleware/
│           └── AdminAuth.php            ← Guard admin
├── database/
│   ├── migrations/                      ← Struktur tabel
│   └── seeders/DatabaseSeeder.php       ← Data awal
├── resources/views/
│   ├── home.blade.php                   ← Halaman publik
│   └── admin/
│       ├── layout.blade.php             ← Layout admin
│       ├── login.blade.php
│       ├── dashboard.blade.php
│       ├── fitur.blade.php
│       ├── instansi.blade.php
│       ├── tentang.blade.php
│       ├── bantuan.blade.php
│       ├── faq.blade.php
│       ├── ulasan.blade.php
│       ├── kontak.blade.php
│       ├── playstore.blade.php
│       └── settings.blade.php           ← Upload background
└── routes/web.php                       ← Semua routing
```

---

## 📱 Tentang Play Store & App Store

- Link Play Store dikelola di **Admin > Settings** (`playstore_url`)
- Link App Store dikelola di **Admin > Settings** (`appstore_url`)
- Keduanya tampil sebagai tombol download di Hero dan Footer

---

## 🎨 Ganti Background Hero

1. Login ke Admin
2. Buka **Settings & Background**
3. Upload foto (JPG/PNG/WEBP, max 5MB)
4. Klik **Upload Background**

Untuk menghapus background dan kembali ke warna biru, klik **Hapus Background**.
