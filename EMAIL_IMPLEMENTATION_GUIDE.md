# 📧 IMPLEMENTASI EMAIL NOTIFIKASI SMTP - PANDUAN FINAL

## ✅ Status Setup

Berikut ini adalah apa yang sudah diterapkan di project Anda:

### File-File yang Sudah Dikonfigurasi:

1. **`.env`** ✓
    - Driver: SMTP
    - Host: smtp.gmail.com
    - Port: 587
    - Username: your_email@gmail.com (silakan ganti)
    - Password: your_app_password (silakan ganti)
    - Encryption: TLS
    - From: E-Laundry

2. **`config/mail.php`** ✓
    - Sudah mengambil config dari .env
    - Support untuk MAIL_FROM_NAME dan MAIL_FROM_ADDRESS

3. **`app/Mail/DoneCustomer.php`** ✓
    - Mailable class untuk email notifikasi
    - Template: resources/views/emails/done.blade.php

4. **`app/Jobs/DoneCustomerJob.php`** ✓
    - Queue job untuk kirim email
    - Non-blocking, berjalan di background

5. **`resources/views/emails/done.blade.php`** ✓
    - Template email yang rapi dan profesional

6. **`app/Helpers/Model.php`** ✓
    - Function `setNotificationEmail()` sudah ada

7. **`app/Http/Controllers/Karyawan/PelayananController.php`** ✓
    - Logic kirim email di method `updateStatusLaundry()` (baris 197-204)

---

## 🚀 LANGKAH-LANGKAH IMPLEMENTASI

### Step 1: Update Credentials di `.env`

File: `.env`

**Untuk Gmail:**

```env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email_anda@gmail.com           # Ganti dengan email Gmail Anda
MAIL_PASSWORD=xxxx xxxx xxxx xxxx             # Ganti dengan App Password (16 karakter)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=email_anda@gmail.com       # Sama dengan MAIL_USERNAME
MAIL_FROM_NAME="E-Laundry"
QUEUE_CONNECTION=sync                         # PENTING: Untuk testing
```

---

### Step 2: Dapatkan Gmail App Password

Jika menggunakan Gmail, Anda HARUS menggunakan App Password:

1. Buka https://myaccount.google.com/security
2. Aktifkan "2-Step Verification"
3. Buka https://myaccount.google.com/apppasswords
4. Pilih:
    - Select the app: **Mail**
    - Select the device: **Windows Computer**
5. Klik **Generate**
6. Copy password 16 karakter yang ditampilkan
7. Paste ke file `.env`:
    ```env
    MAIL_PASSWORD=xxxx xxxx xxxx xxxx
    ```

**⚠️ JANGAN gunakan password Gmail normal, harus App Password!**

---

### Step 3: Aktifkan Email Notifikasi di Admin Panel

1. Login ke Admin Panel
2. Buka **Settings** → **Notifications**
3. Centang/Aktifkan **Email Notifications**
4. Simpan

---

### Step 4: Test Email Connection

Buka PowerShell/Command Prompt dan jalankan:

```bash
cd c:\Nabil_Tampung\Percobaan UKK\latihan_ukk\Pengolahan Laundry\laundry

php artisan tinker
```

Dalam tinker, jalankan:

```php
# Test 1: Basic Email
Mail::raw('Test Email dari Laravel!', function($m) {
    $m->to('email_anda@gmail.com')->subject('Test');
});

# Test 2: Dengan Mailable Class
$data = [
    'email' => 'customer@example.com',
    'invoice' => 'INV-2025-001',
    'customer' => 'Budi',
    'nama_laundry' => 'Laundry Jaya',
    'alamat_laundry' => 'Jl. Merdeka'
];
Mail::to($data['email'])->send(new App\Mail\DoneCustomer($data));

# Test 3: Queue Job
dispatch(new App\Jobs\DoneCustomerJob($data));

# Exit tinker
exit
```

Jika berhasil, email akan masuk ke inbox Anda!

---

### Step 5: Aktifkan di Production

Ketika sudah di production:

```env
MAIL_DRIVER=smtp
QUEUE_CONNECTION=redis      # atau database/beanstalkd
APP_DEBUG=false
```

---

## 🔍 TROUBLESHOOTING

### ❌ Error: "Connection refused"

**Solusi:**

- Check `MAIL_HOST` dan `MAIL_PORT` di `.env`
- Pastikan Gmail SMTP: `smtp.gmail.com:587`

### ❌ Error: "Authentication failed"

**Solusi:**

- Gunakan **App Password**, bukan password Gmail normal
- Check di https://myaccount.google.com/apppasswords
- Pastikan 2-Step Verification sudah aktif

### ❌ Error: "SMTP Connect failed"

**Solusi:**

- Check internet connection
- Firewall mungkin blocking port 587
- Coba port 465 dengan encryption SSL

### ❌ Email tidak terkirim tapi tidak ada error

**Solusi:**

- Check `QUEUE_CONNECTION=sync` di `.env` (untuk testing)
- Lihat log: `storage/logs/laravel.log`
- Check notifications_setting di database: `email = 1`

### ✓ Lihat Detail Error

```bash
# Terminal 1: Monitor logs
tail -f storage/logs/laravel.log

# Terminal 2: Test kirim email
php artisan tinker
# jalankan test command
```

---

## 📋 CHECKLIST VERIFIKASI

- [ ] Update `.env` dengan email dan app password
- [ ] Aktifkan 2-Step Verification di Google Account
- [ ] Generate App Password dari myaccount.google.com/apppasswords
- [ ] Paste App Password ke `MAIL_PASSWORD` di `.env`
- [ ] Set `QUEUE_CONNECTION=sync` di `.env` (untuk testing)
- [ ] Aktifkan Email Notifikasi di Admin Panel Settings
- [ ] Test email dengan `php artisan tinker`
- [ ] Buka log: `storage/logs/laravel.log`
- [ ] Trigger laundry menjadi "Selesai" dari halaman order

---

## 🎯 CARA KERJA OTOMATIS

Ketika karyawan klik tombol "Selesai" pada order:

```
1. Frontend (order.blade.php)
   └─ Klik tombol "Selesai"
      └─ $.get('update-status-laundry', {id: xxx})

2. Backend (PelayananController.php)
   └─ updateStatusLaundry($request)
      └─ Update status_order ke 'Done'
         └─ Add point +1
            └─ Check: apakah email notif aktif?
               └─ YA → dispatch(new DoneCustomerJob($data))
                  └─ Queue job berjalan
                     └─ DoneCustomerJob.php
                        └─ Mail::to($email)->send(DoneCustomer)
                           └─ Send via SMTP
                              └─ Email masuk inbox customer ✓

3. Customer
   └─ Terima email dari E-Laundry
      └─ Invoice & status laundry
```

---

## 📁 FILE YANG SUDAH DIBUAT

Dokumentasi dan testing:

- **SETUP_EMAIL.md** - Panduan lengkap setup
- **test_email.sh** - Script testing untuk Linux/Mac
- **test_email.bat** - Script testing untuk Windows
- **tests/Feature/EmailNotificationTest.php** - Unit tests

---

## 💡 TIPS & BEST PRACTICES

✓ **Development:**

```env
QUEUE_CONNECTION=sync
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
APP_DEBUG=true
```

✓ **Production:**

```env
QUEUE_CONNECTION=redis
MAIL_DRIVER=smtp
APP_DEBUG=false
```

✓ **Testing tanpa SMS/Email:**

```env
MAIL_DRIVER=log
QUEUE_CONNECTION=sync
```

Email akan tercatat di `storage/logs/laravel.log`

---

## 🎓 Referensi Berguna

- [Laravel Mail Documentation](https://laravel.com/docs/8.x/mail)
- [Gmail App Passwords](https://support.google.com/accounts/answer/185833)
- [SMTP Providers List](https://en.wikipedia.org/wiki/Comparison_of_webmail_providers)

---

**🎉 SETUP SELESAI! Ready to use!**

Jika ada pertanyaan, check log file di `storage/logs/laravel.log`
