# ✅ Dokumentasi Setup WhatsApp Notification - SELESAI

## 📋 Ringkasan Setup

WhatsApp notification system sudah berhasil diintegrasikan. Berikut adalah status lengkapnya:

---

## ✅ Status Setup

| Item | Status | Detail |
|------|--------|--------|
| **API Integration** | ✅ Done | KirimWA API sudah terhubung |
| **Device Registration** | ✅ Done | Device ID: `laundry-app-1` |
| **Device Connection** | ✅ Connected | Status: Connected, Phone: 6285141094578 |
| **Database** | ✅ Updated | wa_device_id tersimpan di database |
| **Test Pengiriman** | ✅ Success | Pesan berhasil dikirim ke 6281217832907 |
| **Model** | ✅ Updated | Field `wa_device_id` ditambah ke $fillable |
| **Controller Logic** | ✅ Updated | Otomatis kirim WA saat tombol Selesai diklik |

---

## 🚀 Fitur Otomatis

### **1. Saat Karyawan Klik Tombol "Bayar" (Payment Success)**
- ✅ Status order tetap "Process"
- ✅ **WhatsApp terkirim** ke customer: "Pembayaran diterima, sedang diproses"
- 📍 File: `app/Http/Controllers/Karyawan/PelayananController.php` (line 176-189)

### **2. Saat Karyawan Klik Tombol "Selesai" (Order Done)**
- ✅ Status order berubah menjadi "Done"
- ✅ Points customer +1
- ✅ Email notification terkirim (jika diaktifkan)
- ✅ Telegram notification terkirim (jika diaktifkan)
- ✅ **WhatsApp terkirim** ke customer: "Laundry selesai, bisa diambil"
- 📍 File: `app/Http/Controllers/Karyawan/PelayananController.php` (line 198-265)

### **3. Saat Karyawan Klik "Ambil" (Delivery)**
- ✅ Status order berubah menjadi "Delivery"

---

## 🔧 Konfigurasi

### **Database Fields**
```sql
notifications_settings:
- wa_token: Token dari KirimWA API
- wa_order_selesai: Flag (0/1) untuk enable/disable WA notification
- wa_device_id: Device ID yang digunakan (laundry-app-1)
```

### **Model (notifications_setting)**
```php
protected $fillable = [
    'telegram_order_masuk',
    'telegram_order_selesai',
    'email',
    'wa_order_selesai',
    'wa_token',
    'wa_device_id'  // ✅ Baru ditambah
];
```

### **Helper Functions**
- `getTokenWhatsapp()` - Ambil token dari database
- `notificationWhatsapp($token, $phone, $message)` - Kirim pesan WA
- `setNotificationWhatsappOrderSelesai(1)` - Cek apakah WA notification aktif

---

## 📱 Format Pesan WhatsApp

### **1. Pesan Pembayaran Diterima**
```
Halo Kak [NAMA CUSTOMER] 👋
Terima kasih! Pembayaran Anda sudah kami terima.
Laundry Anda sedang kami proses.
Kami akan memberitahu Anda ketika sudah selesai! 😊
```

### **2. Pesan Laundry Selesai**
```
Halo Kak [NAMA_CUSTOMER] 👋
Laundry kamu sudah selesai dan sudah bisa diambil nih :)
Terima kasih telah mempercayai kami! 😊
```

---

## 🛠️ Testing

### **Manual Test (via Tinker)**
```bash
php artisan tinker

# Test pengiriman
$result = notificationWhatsapp(
    getTokenWhatsapp(),
    '6281217832907',
    'Test pesan dari sistem'
);
dd($result);
```

### **Test via Aplikasi**
1. Buka aplikasi Laundry (Dashboard Karyawan)
2. Buat order baru atau pilih order existing
3. Klik tombol "Bayar" → WhatsApp terkirim ke customer (pembayaran)
4. Klik tombol "Selesai" → WhatsApp terkirim ke customer (ready for pickup)
5. Check WhatsApp customer untuk verifikasi

---

## 📝 Error Handling

Jika ada error, cek log di:
```bash
storage/logs/laravel.log
```

### **Common Issues & Solusi**

| Error | Penyebab | Solusi |
|-------|----------|--------|
| "Device not found" | wa_device_id kosong | Cek database notifications_settings |
| "Invalid token" | Token salah/expired | Update token di dashboard KirimWA |
| "Invalid phone format" | Format nomor salah | Gunakan format 62xxxxx atau 0xxx |
| "Pesan tidak masuk" | WhatsApp Web masih aktif | Tutup web.whatsapp.com sebelum scan |

---

## 🔐 Security Notes

1. Token disimpan di database (production: gunakan .env)
2. Pastikan database user punya akses SELECT/UPDATE ke notifications_settings
3. Log errors tanpa menampilkan token lengkap (hanya 10 char pertama)

---

## 📊 Monitoring

Untuk monitor pengiriman WhatsApp:

```bash
# Lihat log terakhir
tail -f storage/logs/laravel.log

# Filter hanya WhatsApp
tail -f storage/logs/laravel.log | grep -i whatsapp
```

---

## 🎯 Fitur yang Tersedia

✅ Otomatis kirim WA saat pembayaran diterima
✅ Otomatis kirim WA saat laundry selesai
✅ Bisa enable/disable dari Settings
✅ Format nomor otomatis (0xx → 62xx)
✅ Error logging dan monitoring
✅ Integration dengan Email & Telegram

---

## 📞 Support

Jika ada kendala:
1. Cek `storage/logs/laravel.log`
2. Pastikan KirimWA device status = "Connected"
3. Pastikan customer punya nomor WhatsApp
4. Test manual via Tinker

---

**Status: ✅ READY FOR PRODUCTION**
**Last Updated: 2026-02-02**
**Version: 1.0**
