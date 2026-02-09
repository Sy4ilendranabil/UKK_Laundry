# 📖 RINGKASAN DOKUMENTASI APLIKASI LAUNDRY

> **PERHATIAN**: Baca file `DOKUMENTASI_LENGKAP.md` untuk dokumentasi komprehensif!

---

## 🎯 QUICK START

### Struktur File Penting
```
laundry/
├── app/
│   ├── Helpers/Model.php          ← 15+ Helper functions
│   ├── Http/Controllers/          ← Business logic
│   │   ├── Admin/                 ← Admin controllers
│   │   ├── Karyawan/              ← Employee controllers
│   │   └── Auth/                  ← Authentication
│   ├── Models/                    ← Database models
│   ├── Jobs/                      ← Email queue jobs
│   ├── Mail/                      ← Email templates
│   └── Notifications/             ← Notification classes
├── database/
│   ├── migrations/                ← 8 database tables
│   └── seeders/                   ← Initial data
├── routes/
│   └── web.php                    ← All routes (113 lines)
├── resources/views/
│   ├── layouts/backend.blade.php  ← Main layout + notifikasi
│   ├── modul_admin/               ← Admin templates
│   ├── modul_karyawan/            ← Employee templates
│   └── customer/                  ← Customer templates
└── config/
    ├── app.php                    ← App configuration
    ├── mail.php                   ← Email config
    └── services.php               ← API services
```

---

## 📊 8 TABEL DATABASE

| No | Tabel | Fungsi | Relasi |
|----|-------|--------|--------|
| 1 | **users** | Data user (Admin, Karyawan, Customer) | 1-Many: notifications, transaksi |
| 2 | **transaksi** | Data transaksi laundry | Many-1: users, harga |
| 3 | **harga** | Harga layanan laundry | 1-Many: transaksi |
| 4 | **notifications** | Notifikasi untuk user | Many-1: users, transaksi |
| 5 | **data_banks** | Data rekening bank | Many-1: users |
| 6 | **notifications_setting** | Config notifikasi (Email, WA, Telegram) | - |
| 7 | **page_settings** | Setting halaman aplikasi | - |
| 8 | **password_resets** | Reset password | - |

---

## 🎮 ROLE-BASED ACCESS

### Admin
- Dashboard dengan statistik
- CRUD user (Karyawan, Customer)
- CRUD transaksi
- CRUD harga laundry
- Settings (Email, WA, Telegram)
- Laporan keuangan

### Karyawan
- Daftar order masuk
- Tambah order baru
- Update status order
- Laporan laundry
- Data customer

### Customer
- Order laundry
- Tracking order
- Lihat history
- Payment

---

## 💻 CONTROLLERS & METHODS

### Admin Controllers

```
AdminController
├── index()            → Dashboard admin
├── profile()          → Profil admin
└── edit_profile()     → Edit profil

TransaksiController
├── index()            → Daftar transaksi
├── invoice()          → Detail + invoice
└── filtertransaksi()  → Filter by karyawan

FinanceController
├── index()            → Dashboard keuangan
├── dataharga()        → Daftar harga
├── hargastore()       → Tambah harga
├── hargaedit()        → Edit harga
└── hargadelete()      → Hapus harga

SettingsController
├── setting()          → Halaman settings
├── notif()            → Update notifikasi
├── set_theme()        → Toggle dark/light
└── bank()             → Tambah data bank
```

### Karyawan Controllers

```
PelayananController
├── index()            → Daftar order masuk
├── addorders()        → Form tambah order
├── store()            → Simpan order
└── updateStatusLaundry() → Update status ke Done

LaporanController
├── index()            → Daftar laporan
└── export_laporan()   → Export Excel

CustomerController
├── index()            → Daftar customer
└── detail()           → Detail customer
```

---

## 🔌 API INTEGRATIONS

### 1️⃣ Kirimwa.id (WhatsApp)
```
Endpoint: https://api.kirimwa.id/v1/messages
Method: POST
Auth: Bearer Token

Kegunaan: Kirim notifikasi WA ke customer saat order selesai
Setup: Settings → Notifications → WhatsApp Token + Device ID

Response:
✅ Success: { success: true, status: "sent" }
❌ Error: { success: false, error: "UNAUTHORIZED" }
```

**Fungsi Terkait** (di `app/Helpers/Model.php`):
- `wa_order_selesai()` - Cek WA aktif?
- `getTokenWhatsapp()` - Ambil token
- `notificationWhatsapp($token, $phone, $msg)` - Kirim WA

---

### 2️⃣ SMTP Email
```
Provider: Gmail / Custom SMTP
Port: 587 (TLS) atau 465 (SSL)
Config: .env (MAIL_*)

Kegunaan: Email invoice, notifikasi order, reset password

Setup:
1. MAIL_HOST=smtp.gmail.com
2. MAIL_USERNAME=your@gmail.com
3. MAIL_PASSWORD=app_password (dari Google Account)
4. MAIL_ENCRYPTION=tls

Mailable Classes:
├── OrderCustomer → Email invoice ke customer
└── OrderSelesai → Email konfirmasi order selesai

Queue Jobs:
├── OrderCustomerJob → Async send email
└── Jalankan: php artisan queue:work
```

---

### 3️⃣ Telegram Bot
```
Bot: @BotFather (setup bot)
Endpoint: Telegram Bot API
Auth: Bearer Bot Token

Kegunaan: Notifikasi order masuk & selesai ke admin

Setup:
1. Chat @BotFather
2. /newbot → buat bot baru
3. Copy token
4. Buat channel
5. Input token + channel di Settings

Notification Class:
├── OrderMasuk → Telegram notification order masuk
└── OrderSelesai → Telegram notification order selesai
```

---

## 📬 NOTIFIKASI SYSTEM

### 4 Jenis Notifikasi

| Jenis | Cara | Trigger | Penerima |
|-------|------|---------|----------|
| **In-App** | Bell icon | Order events | All users |
| **Email** | SMTP | Order masuk, Order selesai | Customer, Admin |
| **WhatsApp** | Kirimwa.id | Order selesai | Customer |
| **Telegram** | Bot API | Order masuk/selesai | Admin via channel |

### Notification Flow
```
1. Event terjadi (order masuk/selesai)
   ↓
2. sendNotification() dipanggil
   ↓
3. Data masuk ke tabel notifications
   ↓
4. Frontend fetch & tampilkan (bell icon)
   ↓
5. User klik → mark as read (is_read = 1)
   ↓
6. Notifikasi hilang dari dropdown
```

### Testing Notifikasi
```bash
# Method 1: URL
Login as Admin/Karyawan
Buka: http://app/test-notif

# Method 2: Script
php test_notif_manual.php

# Method 3: Real
- Login as Karyawan
- Tambah Order baru
- Notifikasi otomatis ke Admin & Karyawan
```

---

## 🛣️ ROUTES STRUCTURE

### Public Routes
```
GET  /                     → Homepage
GET  /pencarian-laundry    → Search transaksi
```

### Auth Routes
```
POST /login                → Login
POST /logout               → Logout
```

### Admin Routes (middleware role:Admin)
```
GET    /admin                    → List admin
GET    /karyawan                 → List karyawan
GET    /customer                 → List customer
GET    /transaksi                → List transaksi
GET    /invoice-customer/{inv}   → Invoice detail
GET    /data-harga               → Harga laundry
POST   /harga-store              → Tambah harga
GET    /edit-harga               → Edit harga
POST   /delete-harga             → Hapus harga
GET    /settings                 → Settings page
PUT    /set-notif/{id}           → Update notifikasi
POST   /add-bank                 → Tambah bank
```

### Karyawan Routes (middleware role:Karyawan)
```
GET    /pelayanan                      → List order
GET    /add-order                      → Form tambah order
POST   /pelayanan                      → Store order
GET    /update-status-laundry          → Update status
GET    /customers                      → List customer
```

### Customer Routes (middleware role:Customer)
```
GET    /me                      → Profile customer
GET    /profile-customer/{id}   → View profile
```

---

## 🔐 MIDDLEWARE

### RoleMiddleware
```php
// File: app/Http/Middleware/RoleMiddleware.php

// Membatasi akses berdasarkan role
middleware('role:Admin')     → Hanya Admin
middleware('role:Karyawan')  → Hanya Karyawan
middleware('role:Customer')  → Hanya Customer

// Jika unauthorized → 403 error
```

---

## 🛠️ 15+ HELPER FUNCTIONS

### Rupiah Formatter
```php
Rupiah::getRupiah(10000)  → "Rp 10.000"
```

### Customer Info
```php
email_customer($id)       → Get customer email
namaCustomer($id)         → Get customer name
```

### Notifikasi
```php
getNotifikasi($user_id)   → Get unread notifikasi

sendNotification($id, $user_id, $kategori, $title, $body)
    → Send ke user tertentu

sendNotificationToAdminAndKaryawan($id, $kategori, $title, $body)
    → Send ke Admin & Karyawan

sendNotificationToAllAdmin($id, $kategori, $title, $body)
    → Send ke semua Admin

sendNotificationToAllKaryawan($id, $kategori, $title, $body)
    → Send ke semua Karyawan
```

### Email
```php
setNotificationEmail($id)  → Cek email notif aktif?
```

### WhatsApp
```php
wa_order_selesai()         → Cek WA aktif?
getTokenWhatsapp()         → Ambil WA token
notificationWhatsapp($token, $phone, $msg)  → Kirim WA
```

### Telegram
```php
telegram_channel_masuk()   → Ambil Telegram channel
setNotificationTelegramIn($id)  → Cek Telegram aktif?
```

---

## 📝 KONFIGURASI PENTING

### .env Configuration
```env
# App
APP_NAME="E-Laundry"
APP_ENV=production
APP_KEY=base64:xxx
APP_DEBUG=false

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=

# Email (SMTP)
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=app_password
MAIL_ENCRYPTION=tls

# WhatsApp (Kirimwa.id)
KIRIMWA_TOKEN=your_token
KIRIMWA_DEVICE_ID=your_device_id

# Telegram
TELEGRAM_BOT_TOKEN=your_bot_token
```

---

## 🚀 QUICK COMMANDS

```bash
# Setup
php artisan migrate              # Run migrations
php artisan db:seed              # Seed data
php artisan storage:link         # Symlink storage

# Development
php artisan serve                # Start server
php artisan tinker               # PHP shell
php artisan queue:work           # Queue worker

# Testing
php test_notif_manual.php        # Test notifikasi
php artisan tinker               # Manual testing

# Deployment
php artisan config:cache         # Cache config
php artisan route:cache          # Cache routes
php artisan view:cache           # Cache views
```

---

## ❓ FAQ

### Q: Bagaimana cara mengirim order?
A: Login as Karyawan → Data Transaksi > Tambah Order → Isi form → Submit

### Q: Order tidak menerima notifikasi?
A: Cek settings (Admin > Settings > Notifications) → Aktifkan Email/WA/Telegram

### Q: Ingin custom notifikasi?
A: Edit `app/Helpers/Model.php` → Modifikasi function `sendNotification()`

### Q: Bagaimana cara reset password?
A: Click "Lupa Password" di login page → Email akan dikirim (jika SMTP aktif)

### Q: Bagaimana cara export laporan?
A: Login as Karyawan → Laporan → Export Excel

---

## 📞 SUPPORT

Untuk file dokumentasi lebih detail, baca:
- **DOKUMENTASI_LENGKAP.md** - Dokumentasi komprehensif
- **NOTIFIKASI_ACTIVE.md** - Notifikasi system
- **WHATSAPP_SETUP_COMPLETE.md** - WhatsApp setup
- **SETUP_EMAIL.md** - Email setup

---

**Version**: 1.0 | **Last Updated**: 7 Februari 2026 | **Status**: ✅ PRODUCTION READY
