# Panduan Testing Notifikasi Sistem

## Daftar Perbaikan Notifikasi

✅ **Notifikasi sekarang berfungsi untuk Admin dan Karyawan dengan fitur berikut:**

1. **Notifikasi Order Masuk** - Ketika ada order baru dari customer
2. **Notifikasi Order Selesai** - Ketika order sudah selesai diproses
3. **Notifikasi ke Customer** - Tetap dikirim seperti sebelumnya
4. **Auto-Refresh** - Notifikasi akan otomatis update setiap 10 detik
5. **Read Notifikasi** - Klik notifikasi untuk menandai sebagai sudah dibaca

---

## Cara Testing Notifikasi

### Method 1: Testing dengan URL (Quick Test)
1. Login sebagai **Admin** atau **Karyawan**
2. Buka URL di browser: `http://yourapp.local/test-notif`
3. Anda akan melihat response JSON dan notifikasi akan masuk
4. Refresh halaman untuk melihat notifikasi di bell icon

### Method 2: Testing dengan Add Order (Real Test)
1. Login sebagai **Karyawan**
2. Buka menu: **Data Transaksi > Tambah Order**
3. Isi form dan submit
4. Otomatis notifikasi akan dikirim ke **Admin dan semua Karyawan** lainnya
5. Cek bell icon di navbar

### Method 3: Testing dengan Order Selesai
1. Login sebagai **Karyawan**
2. Buka menu: **Data Transaksi > Order Masuk**
3. Klik button **Selesai** pada salah satu order
4. Notifikasi akan otomatis dikirim ke Admin dan Karyawan
5. Notifikasi juga dikirim ke Customer

---

## Fitur yang Ditambahkan

### Helper Functions (di `app/Helpers/Model.php`)

```php
// Kirim notifikasi ke Admin dan Karyawan
sendNotificationToAdminAndKaryawan($transaksi_id, $kategori, $title, $body);

// Kirim notifikasi ke semua Admin
sendNotificationToAllAdmin($transaksi_id, $kategori, $title, $body);

// Kirim notifikasi ke semua Karyawan
sendNotificationToAllKaryawan($transaksi_id, $kategori, $title, $body);
```

### Frontend JavaScript
- Auto-refresh notifikasi setiap 10 detik
- Smooth fade-out saat notifikasi dibaca
- Badge counter update otomatis
- Hover effect untuk notifikasi

---

## Troubleshooting

### Notifikasi tidak muncul?

1. **Cek Database**
   ```sql
   SELECT * FROM notifications WHERE user_id = YOUR_USER_ID ORDER BY created_at DESC;
   ```

2. **Cek Composer/Autoload**
   ```bash
   composer dump-autoload
   ```

3. **Clear Cache**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

4. **Cek Permissions**
   ```bash
   chmod -R 755 storage bootstrap
   ```

### Badge tidak update?

1. Refresh halaman (F5)
2. Clear browser cache (Ctrl+Shift+Del)
3. Cek browser console untuk error (F12)

### JavaScript Error di Console?

1. Pastikan jQuery sudah loaded
2. Cek Network tab untuk melihat AJAX request
3. Lihat response dari `/read-notifikasi` endpoint

---

## Database Table: notifications

```
id (int, primary key)
transaksi_id (int, nullable) - referensi ke table transactions
user_id (int) - user yang menerima notifikasi
kategori (string) - kategori notifikasi (info, order, payment, dll)
title (string) - judul notifikasi
body (text) - isi notifikasi
is_read (boolean) - status sudah dibaca (default: 0)
created_at (timestamp)
updated_at (timestamp)
```

---

## Notes

- Notifikasi akan tersimpan di database dan dapat diakses kapan saja
- Saat diklik, status `is_read` akan berubah dari 0 menjadi 1
- Notifikasi yang sudah dibaca tidak akan muncul lagi di bell icon
- Untuk reset semua notifikasi (admin only), bisa manual delete di database

---

## Untuk Masa Depan

Bisa ditambahkan:
- [ ] Email notifications
- [ ] SMS notifications
- [ ] WhatsApp notifications
- [ ] Push notifications
- [ ] Real-time WebSocket (Laravel Echo)
- [ ] Notification history page
- [ ] Notification settings (user preferences)
