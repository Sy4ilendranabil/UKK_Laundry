# Setup Email Notifikasi SMTP untuk Laundry Selesai

## 🔧 Konfigurasi yang Sudah Diterapkan

File `.env` sudah dikonfigurasi dengan:

```env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="E-Laundry"
QUEUE_CONNECTION=sync
```

---

## ✅ Checklist Setup

### 1. Update File `.env`

Ganti nilai berikut di file `.env`:

```env
# Untuk Gmail
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS=your_email@gmail.com
```

**Untuk Gmail:**

- `MAIL_USERNAME` = Email Gmail Anda
- `MAIL_PASSWORD` = [App Password Google](https://support.google.com/accounts/answer/185833) (bukan password normal)

**Untuk Provider Lain:**

| Provider     | Host                  | Port | Encryption | Note                                  |
| ------------ | --------------------- | ---- | ---------- | ------------------------------------- |
| **Gmail**    | smtp.gmail.com        | 587  | tls        | Gunakan App Password                  |
| **Outlook**  | smtp-mail.outlook.com | 587  | tls        | Gunakan email & password              |
| **Yahoo**    | smtp.mail.yahoo.com   | 587  | tls        | Gunakan App Password                  |
| **SendGrid** | smtp.sendgrid.net     | 587  | tls        | Username: `apikey`, Password: API Key |

### 2. Test Email Connection

Buka terminal di folder project:

```bash
# Masuk ke mode tinker
php artisan tinker

# Test kirim email
Mail::raw('Test Email', function($message) {
    $message->to('test@example.com');
});
```

### 3. Verifikasi Notifikasi Email di Admin

Login ke admin panel → Settings → Notifications

- ✓ Centang "Email Notifications" / "Email Notif"

### 4. Komponen yang Sudah Siap

✅ **Mail Class**: `app/Mail/DoneCustomer.php` - Template email
✅ **Job Class**: `app/Jobs/DoneCustomerJob.php` - Queue email
✅ **Template**: `resources/views/emails/done.blade.php` - Design email
✅ **Config**: `config/mail.php` - Konfigurasi mail
✅ **Helper**: `app/Helpers/Model.php` - Function `setNotificationEmail()`
✅ **Controller**: `app/Http/Controllers/Karyawan/PelayananController.php` - Logic kirim email (baris 197-204)

---

## 🚀 Cara Kerja

1. **User klik "Selesai"** di halaman order
2. **Controller** menerima request dan update status laundry ke "Done"
3. **Cek setting notifikasi email** → jika aktif, dispatch `DoneCustomerJob`
4. **Job dijalankan** dan kirim email via SMTP
5. **Email masuk** ke inbox customer

---

## 📧 Template Email

File: `resources/views/emails/done.blade.php`

Data yang dikirim:

- `$data['email']` - Email customer
- `$data['invoice']` - Nomor invoice
- `$data['customer']` - Nama customer
- `$data['nama_laundry']` - Nama cabang
- `$data['alamat_laundry']` - Alamat cabang

---

## 🔍 Debug / Troubleshooting

### Email tidak terkirim?

1. **Check Queue Connection di `.env`**:

    ```env
    QUEUE_CONNECTION=sync
    ```

    (Gunakan `sync` untuk testing, agar email langsung terkirim tanpa queue)

2. **Check Notifikasi Setting di Database**:

    ```sql
    SELECT * FROM notifications_settings WHERE id=1;
    ```

    Pastikan kolom `email = 1`

3. **Lihat Log Errors**:

    ```
    storage/logs/laravel.log
    ```

4. **Test SMTP Credentials**:
    ```bash
    php artisan tinker
    config(['mail.host' => 'smtp.gmail.com']);
    Mail::raw('Test', fn($m) => $m->to('test@example.com'));
    ```

### Gmail: Authentication Failed?

Untuk Gmail, Anda HARUS menggunakan **App Password**, bukan password akun biasa:

1. Buka https://myaccount.google.com/apppasswords
2. Pilih "Mail" dan "Windows Computer"
3. Copy password yang ditampilkan
4. Paste ke `MAIL_PASSWORD` di `.env`

### OAuth2 / Gmail Password Issue?

Jika pakai 2FA, tambahkan di `.composer.json`:

```json
{
    "require": {
        "swiftmailer/swiftmailer": "^6.2"
    }
}
```

---

## ✨ Tips

- Gunakan **Mailtrap** untuk testing (free, tidak butuh Gmail App Password)
- Gunakan **Gmail** untuk production (trusted, reliable)
- Monitor log di `storage/logs/laravel.log` untuk troubleshooting

---

**Setup Selesai!** 🎉
