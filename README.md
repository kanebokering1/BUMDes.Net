# BUMDes.Net - Sistem Manajemen WiFi BUMDes

Aplikasi web berbasis Laravel untuk mengelola layanan WiFi BUMDes (Badan Usaha Milik Desa), termasuk manajemen pelanggan, paket internet, langganan, tagihan, pembayaran, dan laporan keuangan.

## 📋 Fitur Utama

- 🔐 **Authentication** - Sistem login/logout untuk staff BUMDes
- 👥 **Data Pelanggan** - Manajemen data pelanggan dengan verifikasi KTP
- 📦 **Paket Internet** - Kelola paket internet yang tersedia
- 🔗 **Langganan** - Manajemen langganan pelanggan (aktif, suspend, resume)
- 🧾 **Tagihan** - Generate dan kelola tagihan bulanan
- 💳 **Pembayaran** - Input dan verifikasi pembayaran dengan upload bukti transfer
- 📊 **Dashboard** - Statistik lengkap dengan grafik pendapatan
- 👨‍💼 **User Management** - Kelola staff BUMDes dengan role-based access
- 📈 **Laporan** - Laporan keuangan dan pelanggan dengan periode custom

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12.x
- **Frontend**: Tailwind CSS, Alpine.js
- **Database**: MySQL 8.0+
- **PHP**: 8.3+

## 📦 Persyaratan

Sebelum menginstall, pastikan Anda memiliki:

- PHP >= 8.3
- Composer
- Node.js >= 18.x dan NPM
- MySQL >= 8.0 atau MariaDB >= 10.3
- Git

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/kanebokering1/BUMDes.Net.git
cd BUMDes.Net
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Setup Environment

```bash
# Copy file .env.example ke .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bumdes_wifi
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Import Database

Import file `bumdes.sql` ke database MySQL Anda, atau jalankan migrations:

```bash
# Jika menggunakan SQL file
mysql -u root -p bumdes_wifi < bumdes.sql

# Atau jika ingin menggunakan migrations
php artisan migrate
```

**Catatan**: Jika menggunakan file `bumdes.sql`, pastikan untuk mark migrations sebagai sudah dijalankan:

```bash
# Masuk ke MySQL
mysql -u root -p bumdes_wifi

# Insert records ke migrations table
INSERT INTO migrations (migration, batch) VALUES 
('2014_10_12_000000_create_users_table', 1),
('2014_10_12_100000_create_password_reset_tokens_table', 1),
('2019_08_19_000000_create_failed_jobs_table', 1),
('2019_12_14_000001_create_personal_access_tokens_table', 1),
('2025_12_27_181921_update_users_table_add_bumdes_fields', 2),
('2025_12_27_181924_create_pelanggan_table', 2),
('2025_12_27_181926_create_paket_internet_table', 2),
('2025_12_27_181929_create_langganan_table', 2),
('2025_12_27_181931_create_tagihan_table', 2),
('2025_12_27_181933_create_pembayaran_table', 2),
('2025_12_27_181935_create_laporan_table', 2),
('2025_12_27_181937_create_notifikasi_table', 2),
('2025_12_27_181939_create_aktivitas_log_table', 2);
```

### 6. Build Assets

```bash
# Build untuk production (optimized)
npm run build

# Atau untuk development (dengan hot reload)
npm run dev
```

### 7. Setup Storage Link

```bash
php artisan storage:link
```

## ▶️ Menjalankan Aplikasi

### Development Mode

```bash
# Jalankan Laravel development server
php artisan serve

# Aplikasi akan berjalan di: http://localhost:8000
```

**Atau untuk development dengan auto-reload assets:**

```bash
# Terminal 1: Jalankan Laravel server
php artisan serve

# Terminal 2: Jalankan Vite dev server (untuk hot reload CSS/JS)
npm run dev
```

### Production Mode

```bash
# 1. Build assets terlebih dahulu
npm run build

# 2. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Jalankan server
php artisan serve

# Atau gunakan web server (Apache/Nginx) yang sudah dikonfigurasi
```

## 🔑 Kredensial Default

Setelah import database, Anda bisa login dengan:

- **Email**: `admin@bumdeswifi.com`
- **Password**: `password`

Role lainnya:
- `keuangan@bumdeswifi.com` - Password: `password`
- `operasional@bumdeswifi.com` - Password: `password`
- `cs@bumdeswifi.com` - Password: `password`
- `manajer@bumdeswifi.com` - Password: `password`

**⚠️ PENTING**: Ganti password default setelah instalasi pertama!

## 📁 Struktur Direktori

```
BUMDes.Net/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controllers untuk semua fitur
│   │   └── ...
│   └── Models/              # Eloquent Models
├── database/
│   ├── migrations/          # Database migrations
│   └── bumdes.sql          # SQL dump database
├── resources/
│   ├── views/              # Blade templates
│   └── css/
│       └── app.css         # Tailwind CSS
├── routes/
│   └── web.php             # Web routes
├── .env                    # Environment configuration
├── package.json            # Node.js dependencies
├── composer.json           # PHP dependencies
└── README.md              # File ini
```

## 🗄️ Database Schema

Aplikasi menggunakan struktur database dengan tabel-tabel berikut:

- `users` - Staff BUMDes
- `pelanggan` - Data pelanggan WiFi
- `paket_internet` - Paket internet yang tersedia
- `langganan` - Langganan pelanggan
- `tagihan` - Tagihan bulanan
- `pembayaran` - Pembayaran tagihan
- `laporan` - Laporan keuangan dan pelanggan
- `notifikasi` - Notifikasi untuk pelanggan
- `aktivitas_log` - Log aktivitas sistem

## 🔧 Perintah Berguna

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Refresh database (hapus semua data dan migrate ulang)
php artisan migrate:fresh

# Seeding database (jika ada seeder)
php artisan db:seed

# Generate controller baru
php artisan make:controller NamaController

# Generate model baru
php artisan make:model NamaModel

# Lihat semua routes
php artisan route:list
```

## 🐛 Troubleshooting

### Error: "Class 'Hash' not found"
- Pastikan extension PHP `hash` sudah diaktifkan

### Error: "SQLSTATE[HY000] [2002] Connection refused"
- Pastikan MySQL/MariaDB sudah running
- Periksa konfigurasi di file `.env`

### Error: "npm: command not found"
- Install Node.js dari https://nodejs.org/
- Pastikan Node.js sudah ditambahkan ke PATH

### Error: "Storage link tidak bekerja"
- Jalankan: `php artisan storage:link`
- Pastikan folder `storage/app/public` ada dan writable

### CSS/JS tidak muncul setelah build
- Pastikan sudah menjalankan `npm run build`
- Clear cache browser
- Pastikan `APP_URL` di `.env` sudah benar

## 📝 License

Project ini dibuat untuk keperluan Tugas RPL (Rekayasa Perangkat Lunak).

## 👥 Kontributor

- kanebokering1

## 📞 Support

Jika ada pertanyaan atau masalah, silakan buat Issue di repository ini.

---

**Selamat menggunakan BUMDes.Net! 🎉**
