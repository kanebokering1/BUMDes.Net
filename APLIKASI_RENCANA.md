# BUMDes.Net - Rencana Aplikasi Lengkap

## 📋 Daftar Fitur Utama

### 1. **Authentication & Authorization**
- ✅ Login/Logout
- ✅ Middleware untuk role-based access (admin, keuangan, operasional, customer_service, manajer)
- ✅ Remember me functionality
- ✅ Password reset (opsional)

### 2. **Dashboard**
- ✅ Statistik utama (Total Pelanggan, Paket Aktif, Pendapatan Bulan Ini, Tagihan Belum Dibayar)
- ✅ Grafik pendapatan (bulanan/tahunan) - Data sudah ada di controller
- ✅ Daftar tagihan jatuh tempo hari ini
- ✅ Pelanggan baru bulan ini
- ✅ Pembayaran terakhir

### 3. **Data Pelanggan (Customer Management)**
- ✅ CRUD Pelanggan
- Verifikasi pelanggan (pending → verified/rejected)
- Upload foto KTP
- Generate kredensial WiFi (akun & password)
- Riwayat langganan pelanggan
- Riwayat pembayaran pelanggan
- Notifikasi untuk pelanggan

### 4. **Paket Internet (Package Management)**
- ✅ CRUD Paket Internet (Lengkap)
- ✅ Atur harga, kecepatan, kuota
- ✅ Aktif/nonaktif paket
- ✅ View dengan card design modern
- Statistik penggunaan paket

### 5. **Langganan (Subscription Management)**
- ✅ CRUD Langganan (Lengkap)
- ✅ Aktivasi langganan
- ✅ Suspend/Resume langganan
- ✅ Detail langganan (paket, tanggal mulai/berakhir)
- ✅ Riwayat tagihan per langganan
- Expire langganan (auto)
- Perpanjang langganan

### 6. **Tagihan (Invoice Management)**
- ✅ CRUD Tagihan (Lengkap)
- ✅ Generate tagihan manual
- ✅ Lihat daftar tagihan dengan filter (periode, status, pelanggan)
- ✅ Detail tagihan dengan denda
- ✅ Auto-generate periode_label
- ✅ Riwayat pembayaran per tagihan
- Generate tagihan otomatis (bulanan) - TODO
- Export tagihan (PDF/Excel) - TODO

### 7. **Pembayaran (Payment Management)**
- ✅ CRUD Pembayaran (Lengkap)
- ✅ Input pembayaran baru
- ✅ Upload bukti transfer
- ✅ Verifikasi pembayaran (pending → verified/rejected)
- ✅ Metode pembayaran (tunai, transfer, e-wallet, QRIS, virtual account)
- ✅ Auto-generate no_referensi
- ✅ Auto-update status tagihan setelah verifikasi
- ✅ Riwayat pembayaran
- Export laporan pembayaran - TODO

### 8. **User Management (Staff Management)**
- ✅ CRUD Staff BUMDes (Lengkap)
- ✅ Atur jabatan/role (admin, keuangan, operasional, customer_service, manajer)
- ✅ Aktif/nonaktif staff
- ✅ Upload foto profil
- ✅ Lihat last login staff
- ✅ Ubah password (optional)
- ✅ Statistik aktivitas user
- ✅ Prevent delete own account

### 9. **Laporan (Reports)**
- ✅ CRUD Laporan (Lengkap)
- ✅ Laporan Keuangan (bulanan, tahunan, custom periode)
- ✅ Generate laporan keuangan dengan statistik lengkap
- ✅ Laporan Pelanggan dengan statistik
- ✅ Filter berdasarkan periode (harian, mingguan, bulanan, tahunan, custom)
- ✅ Detail laporan dengan statistik lengkap
- Export PDF/Excel - TODO
- Grafik visualisasi data - TODO
- Laporan Pelanggan (aktif, baru, churn)
- Laporan Pembayaran
- Laporan Tagihan
- Laporan Pendapatan
- Export laporan (PDF/Excel)

### 10. **Notifikasi (Notifications)**
- Notifikasi tagihan untuk pelanggan
- Notifikasi pembayaran diterima
- Notifikasi langganan akan berakhir
- Notifikasi sistem

### 11. **Activity Log (Audit Trail)**
- Log semua aktivitas user
- Filter log berdasarkan user, tanggal, aksi
- Export log untuk audit

### 12. **Pengaturan (Settings)**
- Pengaturan aplikasi
- Pengaturan email/SMS (untuk notifikasi)

---

## 🎨 UI/UX Design Plan

### Design System
- **Framework**: Tailwind CSS 3.x (sudah terinstall)
- **Icons**: Heroicons atau Lucide Icons
- **Color Scheme**: 
  - Primary: Blue (#3B82F6)
  - Success: Green (#10B981)
  - Warning: Yellow (#F59E0B)
  - Danger: Red (#EF4444)
  - Dark: Gray (#1F2937)

### Layout Structure
- **Sidebar Navigation** (untuk desktop)
- **Top Navigation** (untuk mobile)
- **Breadcrumb** navigation
- **Card-based** layout untuk konten
- **Table dengan** sorting, filtering, pagination
- **Modal** untuk form popup
- **Toast notifications** untuk feedback

### Components yang akan dibuat:
1. **DataTable** - Table reusable dengan search, filter, pagination
2. **Card** - Card component untuk statistik
3. **FormInput** - Input form reusable
4. **Modal** - Modal component
5. **Alert** - Alert/notification component
6. **Badge** - Badge untuk status
7. **Button** - Button component dengan variants

---

## 📁 Struktur File

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── LoginController.php ✅
│   │   ├── DashboardController.php
│   │   ├── PelangganController.php ✅
│   │   ├── PaketController.php ✅
│   │   ├── LanggananController.php
│   │   ├── TagihanController.php
│   │   ├── PembayaranController.php
│   │   ├── UserController.php
│   │   ├── LaporanController.php
│   │   ├── NotifikasiController.php
│   │   └── ActivityLogController.php
│   ├── Requests/
│   │   ├── StorePelangganRequest.php
│   │   ├── UpdatePelangganRequest.php
│   │   └── ... (Form Requests untuk validasi)
│   └── Middleware/
│       └── RoleMiddleware.php (untuk role-based access)

app/
├── Models/
│   ├── User.php ✅ (perlu update untuk jabatan)
│   ├── Pelanggan.php
│   ├── PaketInternet.php
│   ├── Langganan.php
│   ├── Tagihan.php
│   ├── Pembayaran.php
│   ├── Laporan.php
│   ├── Notifikasi.php
│   └── AktivitasLog.php

resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php ✅ (perlu update)
    │   └── guest.blade.php (untuk login)
    ├── components/ (Blade components)
    │   ├── data-table.blade.php
    │   ├── card.blade.php
    │   ├── modal.blade.php
    │   └── ...
    ├── dashboard/
    │   └── index.blade.php
    ├── pelanggan/
    │   ├── index.blade.php ✅
    │   ├── create.blade.php ✅
    │   ├── edit.blade.php ✅
    │   └── show.blade.php ✅
    ├── paket/
    │   ├── index.blade.php ✅
    │   ├── create.blade.php ✅
    │   ├── edit.blade.php ✅
    │   └── show.blade.php ✅
    ├── langganan/
    ├── tagihan/
    ├── pembayaran/
    ├── users/
    ├── laporan/
    ├── notifikasi/
    └── activity-log/

routes/
└── web.php (perlu update dengan semua routes)
```

---

## 🔐 Role & Permission

| Role | Akses |
|------|-------|
| **admin** | Full access (semua fitur) |
| **manajer** | View & manage semua, tidak bisa delete user |
| **keuangan** | Tagihan, Pembayaran, Laporan Keuangan |
| **operasional** | Pelanggan, Paket, Langganan, Notifikasi |
| **customer_service** | Pelanggan (view/edit), Langganan (view), Notifikasi |

---

## 📊 Database Models & Relationships

1. **User** (Staff)
   - hasMany: Langganan (created_by)
   - hasMany: Pembayaran (verified_by)
   - hasMany: Laporan (dibuat_oleh)
   - hasMany: AktivitasLog

2. **Pelanggan**
   - hasMany: Langganan
   - hasMany: Notifikasi

3. **PaketInternet**
   - hasMany: Langganan

4. **Langganan**
   - belongsTo: Pelanggan
   - belongsTo: PaketInternet
   - belongsTo: User (created_by)
   - hasMany: Tagihan

5. **Tagihan**
   - belongsTo: Langganan
   - hasMany: Pembayaran

6. **Pembayaran**
   - belongsTo: Tagihan
   - belongsTo: User (verified_by)

7. **Laporan**
   - belongsTo: User (dibuat_oleh)

8. **Notifikasi**
   - belongsTo: Pelanggan

9. **AktivitasLog**
   - belongsTo: User (user_id)

---

## 🚀 Implementasi Priority

### Phase 1: Foundation (Sekarang)
1. Update nama aplikasi menjadi BUMDes.Net
2. Setup layout modern dengan Tailwind CSS
3. Update User model untuk support jabatan
4. Buat Models untuk semua tabel

### Phase 2: Core Features
1. Dashboard dengan statistik
2. Data Pelanggan (CRUD)
3. Paket Internet (CRUD)
4. Langganan (CRUD)

### Phase 3: Financial Features
1. Tagihan (generate, list, detail)
2. Pembayaran (input, verifikasi)

### Phase 4: Management Features
1. User Management
2. Laporan
3. Notifikasi

### Phase 5: Advanced Features
1. Activity Log
2. Export (PDF/Excel)
3. Settings

