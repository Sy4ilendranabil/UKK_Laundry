# 🔧 WhatsApp Notification Troubleshooting Guide

## ❌ Masalah: Notifikasi WhatsApp Tidak Masuk Setelah Pembayaran

---

## ✅ Checklist Debugging

### 1. **Verifikasi Token WhatsApp API**

- [ ] Buka **Settings > Notifications > Token WhatsApp API**
- [ ] Pastikan token **TIDAK KOSONG** dan benar
- [ ] Token harus dari https://developer.kirimwa.id/
- [ ] Token tidak boleh ada spasi di awal/akhir
- [ ] Jika belum ada token, daftar di: https://developer.kirimwa.id/#register

```
❌ SALAH: [  Bearer_token_123  ]  (ada spasi)
✅ BENAR: Bearer_token_123
```

---

### 2. **Verifikasi WhatsApp Notification Aktif**

- [ ] Buka **Settings > Notifications**
- [ ] Cek checkbox: **"WhatsApp Order Selesai"** ✓ HARUS DICENTANG
- [ ] Jika tidak dicentang, notifikasi tidak akan dikirim

```php
// Di dalam code:
if (setNotificationWhatsappOrderSelesai(1) == 1) {
  // Baru dikirim jika setting ini AKTIF
}
```

---

### 3. **Verifikasi Nomor Telepon Customer**

- [ ] Buka **Karyawan > Customers > Detail Customer**
- [ ] Periksa field **"No. WhatsApp"** / **"No. Telepon"**
- [ ] Nomor harus **TIDAK KOSONG**
- [ ] Format nomor harus benar:

#### Format Nomor yang VALID:

```
✅ 62851410945782  (dengan 62 di awal)
✅ 081234567890    (dengan 0 di awal) → Akan otomatis dikonversi ke 62812345678
❌ 1234567890      (tanpa 0 atau 62)
❌ +62 123 456     (ada spasi atau +)
```

**SISTEM AKAN OTOMATIS KONVERSI:**

- Jika nomor dimulai dengan `0` → diubah menjadi `62xxx`
- Jika nomor sudah dimulai dengan `62` → tidak diubah
- Nomor tanpa `0` atau `62` → ditambah `62` di awal

---

### 4. **Verifikasi Status Pembayaran**

- [ ] Buka **Karyawan > Data Transaksi > Detail Order**
- [ ] Lihat field **"Jenis Pembayaran"** (Status Pembayaran)
- [ ] Saat klik tombol **"Bayar"**, status harus berubah dari **Pending → Success**
- [ ] Notifikasi WhatsApp akan dikirim HANYA saat status berubah

```
Timeline Pembayaran:
├─ Order Masuk → Status: PENDING (tidak ada notif WA)
├─ Karyawan klik "Bayar" → Status: SUCCESS
│  ↓
│  ✅ WhatsApp dikirim ke customer
│  📝 Pesan: "Terima kasih! Pembayaran sudah kami terima..."
│
└─ Karyawan klik "Selesai" → Status Order: Done
   ↓
   ✅ WhatsApp dikirim ke customer (lagi)
   📝 Pesan: "Laundry kamu sudah selesai..."
```

---

### 5. **Cek Log Error**

Jika masih belum berhasil, periksa log error:

**File:** `storage/logs/laravel.log`

Lihat error terbaru untuk melihat masalah apa:

```
❌ Contoh Error:
[2026-01-31 14:47:44] ERROR: WhatsApp Error: Invalid token
[2026-01-31 14:47:44] ERROR: No phone number found for customer ID: 5
[2026-01-31 14:47:44] ERROR: GuzzleHttp Connection timeout
```

---

## 🔍 Cara Debugging

### Metode 1: Cek Database

```sql
-- Check nomor telepon customer
SELECT id, name, no_telp, auth
FROM users
WHERE auth = 'Customer'
AND no_telp IS NOT NULL;

-- Check setting WhatsApp
SELECT wa_order_selesai, wa_token
FROM notifications_settings
LIMIT 1;
```

### Metode 2: Cek Log Real-time

```bash
# Terminal - lihat log real-time
tail -f storage/logs/laravel.log

# Atau cek file terakhir
cat storage/logs/laravel.log | tail -50
```

### Metode 3: Test Manual (PHP Code)

Buka **Tinker** di terminal:

```bash
php artisan tinker
```

Kemudian jalankan:

```php
// Ambil data transaksi terakhir
$transaksi = \App\Models\transaksi::latest()->first();

// Cek customer & nomor
dd($transaksi->customers->no_telp);
dd($transaksi->customers->name);

// Test kirim WA manual
notificationWhatsapp(
    getTokenWhatsapp(),
    '62851410945782',  // ganti dengan nomor tujuan
    'Test pesan dari sistem'
);
```

---

## 📋 Gejala & Solusi

| Gejala                                       | Penyebab                      | Solusi                                       |
| -------------------------------------------- | ----------------------------- | -------------------------------------------- |
| **WA tidak terkirim sama sekali**            | Setting WhatsApp tidak aktif  | Centang "WhatsApp Order Selesai" di Settings |
| **WA tidak terkirim sama sekali**            | Token kosong                  | Isi Token WhatsApp API di Settings           |
| **WA tidak terkirim sama sekali**            | Nomor telepon customer kosong | Isi nomor WhatsApp di detail customer        |
| **WA tidak terkirim, error "Invalid token"** | Token salah / expired         | Periksa ulang token dari KirimWA             |
| **WA tidak terkirim, error "Invalid phone"** | Format nomor salah            | Gunakan format: 62xxxxx atau 0xxx            |
| **WA terkirim tapi error status**            | Token tidak punya akses API   | Verify akun KirimWA & tambah balance         |
| **Log kosong, tidak ada error**              | File log belum di-generate    | Coba buat pembayaran baru dan cek ulang      |

---

## 🚀 Checklist Sebelum Testing

Sebelum test pengiriman WhatsApp, pastikan:

- [ ] Token WhatsApp sudah valid dan aktif
- [ ] Setting WhatsApp **AKTIF** (centang)
- [ ] Nomor telepon customer **SUDAH DIISI**
- [ ] Status pembayaran akan berubah dari **Pending → Success**
- [ ] **TIDAK ADA ERROR** saat klik tombol "Bayar"
- [ ] Akun KirimWA punya balance / tidak expired

---

## 🔗 Resources

- **KirimWA API Docs:** https://developer.kirimwa.id/
- **Format Nomor WhatsApp:** https://www.whatsapp.com/business/numbers/
- **Laravel Log:** https://laravel.com/docs/logging

---

## 📞 Bantuan Lebih Lanjut

Jika masih belum berhasil:

1. **Cek file:** `storage/logs/laravel.log` → cari error terbaru
2. **Pastikan:** Token KirimWA masih valid (cek di dashboard KirimWA)
3. **Verifikasi:** Nomor WhatsApp customer dengan format yang benar
4. **Test:** Buat order baru dan coba bayar

---

**Update terakhir:** 2026-01-31 14:47:44  
**Status:** ✅ WhatsApp notification dengan auto-format nomor telepon
