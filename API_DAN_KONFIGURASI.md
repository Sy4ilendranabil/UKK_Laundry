# 🔌 API & KONFIGURASI DETAIL

---

## 1️⃣ KIRIMWA.ID (WhatsApp API)

### Apa itu Kirimwa.id?
Layanan WhatsApp API official yang memungkinkan aplikasi mengirim pesan WA secara otomatis tanpa bot. Digunakan untuk mengirim notifikasi order selesai ke customer.

### Setup Step-by-Step

#### Step 1: Daftar di Kirimwa.id
1. Buka https://developer.kirimwa.id/
2. Klik "Register"
3. Isi email dan password
4. Verifikasi email
5. Login

#### Step 2: Dapatkan Token & Device ID
1. Di dashboard, pergi ke "Integration"
2. Copy **API Token**
3. Pergi ke "Devices"
4. Scan QR code dengan WhatsApp
5. Copy **Device ID**

#### Step 3: Input ke Aplikasi
1. Login sebagai Admin
2. Settings → Notifications
3. Masukkan:
   - Token WhatsApp API: [paste token]
   - Device ID: [paste device_id]
4. Check "Aktifkan Notifikasi Order Selesai"
5. Save

### File & Code Terkait

**File**: `app/Helpers/Model.php`

```php
// Check if WA notification enabled
function wa_order_selesai()
{
    $data = notifications_setting::first();
    return $data ? $data->wa_order_selesai : NULL;
}

// Get WhatsApp token
function getTokenWhatsapp()
{
    $model = new notifications_setting;
    $data = $model::first();
    return $data ? $data->wa_token : NULL;
}

// Send WhatsApp message via Kirimwa.id API
function notificationWhatsapp($token, $waphone, $pesan)
{
    // Format nomor telepon: hapus 0 di awal, ganti dengan 62
    $formattedPhone = $waphone;
    if (substr($waphone, 0, 1) === '0') {
        $formattedPhone = '62' . substr($waphone, 1);
    } elseif (substr($waphone, 0, 2) !== '62') {
        $formattedPhone = '62' . $waphone;
    }

    // Ambil device_id dari database
    $notifSetting = notifications_setting::first();
    $deviceId = $notifSetting ? $notifSetting->wa_device_id : null;
    
    if (!$deviceId) {
        return [
            'status' => 'error',
            'message' => 'WhatsApp Error: Device ID tidak ditemukan di database',
            'phone' => $formattedPhone,
            'error' => 'Missing device_id'
        ];
    }

    $apiURL = 'https://api.kirimwa.id/v1/messages';
    
    try {
        $client = new \GuzzleHttp\Client();
        $response = $client->post($apiURL, [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'device_id' => $deviceId,
                'phone_number' => $formattedPhone,
                'message' => $pesan,
                'type' => 'text'
            ]
        ]);

        return json_decode($response->getBody(), true);
        
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => 'WhatsApp Error: ' . $e->getMessage(),
            'phone' => $formattedPhone,
        ];
    }
}
```

### Implementation (di Controller)

**File**: `app/Http/Controllers/Karyawan/PelayananController.php`

```php
// Saat order selesai, kirim WA ke customer
if(wa_order_selesai() == 1) {
    $token = getTokenWhatsapp();
    $pesan = "Halo {$transaksi->customer},\n\n" .
             "Pakaian Anda sudah selesai diproses! 🎉\n" .
             "Invoice: {$transaksi->invoice}\n" .
             "Total: Rp " . number_format($transaksi->harga_akhir, 0, ',', '.') . "\n\n" .
             "Silakan datang ke laundry untuk mengambil pakaian Anda.\n" .
             "Terima kasih! 😊";
    
    // Kirim WA
    try {
        $result = notificationWhatsapp($token, $transaksi->phone, $pesan);
        if($result['status'] == 'success') {
            \Log::info('WhatsApp sent to ' . $transaksi->phone);
        } else {
            \Log::error('WhatsApp failed: ' . $result['message']);
        }
    } catch (\Exception $e) {
        \Log::error('WhatsApp exception: ' . $e->getMessage());
    }
}
```

### API Request Format

```json
{
    "device_id": "device_abc123xyz",
    "phone_number": "62812345678",
    "message": "Halo, ini adalah pesan dari laundry Anda",
    "type": "text"
}
```

### API Response

**Success (200)**:
```json
{
    "success": true,
    "message": "Message sent successfully",
    "data": {
        "id": "msg_1234567890",
        "phone": "62812345678",
        "status": "sent",
        "timestamp": "2024-02-07T10:30:00"
    }
}
```

**Error (401)**:
```json
{
    "success": false,
    "message": "Unauthorized",
    "error": "INVALID_TOKEN"
}
```

**Error (400)**:
```json
{
    "success": false,
    "message": "Invalid device_id",
    "error": "DEVICE_NOT_FOUND"
}
```

### Troubleshooting Kirimwa.id

| Masalah | Solusi |
|---------|--------|
| ❌ 401 Unauthorized | Token expired atau invalid. Generate ulang di dashboard. |
| ❌ Device not found | Device ID salah atau device sudah dihapus. Scan QR ulang. |
| ❌ Phone format error | Format nomor harus 62... (tanpa 0 di awal). |
| ❌ Message too long | Pesan > 4000 karakter. Singkat kan pesan. |
| ❌ Rate limit | Terlalu banyak request. Tunggu 1 menit. |

---

## 2️⃣ SMTP EMAIL CONFIGURATION

### Apa itu SMTP?
SMTP (Simple Mail Transfer Protocol) adalah protokol untuk mengirim email. Digunakan untuk mengirim invoice, notifikasi, dan reset password link.

### Setup dengan Gmail

#### Step 1: Aktifkan 2FA di Google Account
1. Buka https://myaccount.google.com/security
2. Aktifkan "2-Step Verification"
3. Verifikasi dengan phone

#### Step 2: Buat App Password
1. Buka https://myaccount.google.com/apppasswords
2. Pilih "Mail" dan "Windows Computer"
3. Google akan generate 16-character password
4. Copy password tersebut

#### Step 3: Setup .env File
```env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=xxxx xxxx xxxx xxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="E-Laundry"
```

#### Step 4: Test di Aplikasi
1. Settings → Notifications
2. Check "Email Notifications"
3. Save
4. Tambah order baru → Email akan dikirim ke customer

### Mailable Classes

**File**: `app/Mail/OrderCustomer.php`

```php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCustomer extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->view('emails.order_customer')
                    ->subject('Pesanan Laundry - ' . $this->data['invoice'])
                    ->with('data', $this->data);
    }
}
```

### Email Template

**File**: `resources/views/emails/order_customer.blade.php`

```blade
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pesanan Laundry</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .header { color: #333; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2 class="header">Pesanan Laundry Anda</h2>

    <p>Halo {{ $data['customer'] }},</p>

    <p>Terima kasih telah memesan layanan laundry kami. Berikut adalah detail pesanan Anda:</p>

    <table>
        <tr>
            <th>Informasi</th>
            <th>Detail</th>
        </tr>
        <tr>
            <td>Invoice</td>
            <td><strong>{{ $data['invoice'] }}</strong></td>
        </tr>
        <tr>
            <td>Tanggal Transaksi</td>
            <td>{{ $data['tgl_transaksi'] }}</td>
        </tr>
        <tr>
            <td>Jenis Pakaian</td>
            <td>{{ $data['pakaian'] }}</td>
        </tr>
        <tr>
            <td>Berat (Kg)</td>
            <td>{{ $data['berat'] }} Kg</td>
        </tr>
        <tr>
            <td>Harga per Kg</td>
            <td>Rp {{ number_format($data['harga'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Diskon</td>
            <td>{{ $data['disc'] }}%</td>
        </tr>
        <tr>
            <td>Total</td>
            <td><strong>Rp {{ number_format($data['harga_akhir'], 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Durasi Pengerjaan</td>
            <td>{{ $data['lama_hari'] }} hari kerja</td>
        </tr>
    </table>

    <p>Pesanan Anda akan diproses dalam {{ $data['lama_hari'] }} hari kerja. Silakan datang ke:</p>

    <p>
        <strong>{{ $data['laundry_name'] }}</strong><br>
        📍 {{ $data['alamat_laundry'] }}<br>
    </p>

    <p>Jika ada pertanyaan, silakan hubungi kami.</p>

    <p>Terima kasih!<br>
    <strong>Tim E-Laundry</strong></p>
</body>
</html>
```

### Queue Job

**File**: `app/Jobs/OrderCustomerJob.php`

```php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\OrderCustomer;
use Illuminate\Support\Facades\Mail;

class OrderCustomerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        try {
            Mail::to($this->data['email'])
                ->send(new OrderCustomer($this->data));
        } catch (\Exception $e) {
            \Log::error('Email failed: ' . $e->getMessage());
        }
    }
}
```

### Implementation (di Controller)

**File**: `app/Http/Controllers/Karyawan/PelayananController.php`

```php
// Kirim email invoice ke customer
if(setNotificationEmail(1) == 1) {
    $data = array(
        'email' => $order->email_customer,
        'invoice' => $order->invoice,
        'customer' => $order->customer,
        'tgl_transaksi' => $order->tgl_transaksi,
        'pakaian' => $order->price->jenis,
        'berat' => $order->kg,
        'harga' => $order->harga,
        'disc' => $order->disc,
        'harga_akhir' => $order->harga_akhir,
        'lama_hari' => $order->price->hari,
        'laundry_name' => Auth::user()->nama_cabang,
        'alamat_laundry' => Auth::user()->alamat_cabang,
    );

    // Dispatch job (async send)
    dispatch(new OrderCustomerJob($data));
}
```

### Jalankan Queue Worker

```bash
# Start queue worker
php artisan queue:work

# Dengan timeout 3600 detik
php artisan queue:work --timeout=3600

# Dengan retry 3x jika gagal
php artisan queue:work --tries=3
```

### Troubleshooting Email

| Masalah | Solusi |
|---------|--------|
| ❌ 535 Authentication failed | Gunakan App Password (16 chars), bukan password Gmail. |
| ❌ 534 Application-specific password | Aktifkan 2FA terlebih dahulu. |
| ❌ Connection timed out | Cek MAIL_PORT (587 untuk TLS, 465 untuk SSL). |
| ❌ Email tidak terkirim | Cek logs: `tail -f storage/logs/laravel.log` |
| ❌ Queue tidak berjalan | Jalankan: `php artisan queue:work` |

---

## 3️⃣ TELEGRAM BOT CONFIGURATION

### Apa itu Telegram Bot?
Telegram Bot adalah bot otomatis yang mengirim pesan ke channel Telegram. Digunakan untuk notifikasi real-time ke admin saat ada order masuk atau selesai.

### Setup Step-by-Step

#### Step 1: Buat Bot di Telegram
1. Buka Telegram app
2. Chat @BotFather
3. Ketik `/newbot`
4. Isi nama bot (mis: "E-Laundry Bot")
5. Isi username bot (mis: "ELaundry_bot") - harus unique
6. BotFather akan memberikan **API Token**
7. Copy token tersebut

#### Step 2: Buat Channel Telegram
1. Buka Telegram
2. Buat channel baru (Private)
3. Nama: "E-Laundry Notifications"
4. Tambahkan bot sebagai admin
5. Copy channel ID atau username (mis: @elaundry_notif)

#### Step 3: Setup di Aplikasi
1. Login sebagai Admin
2. Settings → Notifications → Telegram
3. Input:
   - Bot Token: [paste token dari BotFather]
   - Channel Masuk: @elaundry_notif
   - Channel Selesai: @elaundry_notif
4. Check "Aktifkan Order Masuk" dan "Order Selesai"
5. Save

### File & Code Terkait

**File**: `app/Helpers/Model.php`

```php
// Get Telegram channel untuk order masuk
function telegram_channel_masuk()
{
    $model = new notifications_setting;
    $data = $model::first();
    return $data ? $data->telegram_channel_masuk : NULL;
}

// Get Telegram channel untuk order selesai
function telegram_channel_selesai()
{
    $model = new notifications_setting;
    $data = $model::first();
    return $data ? $data->telegram_channel_selesai : NULL;
}

// Check Telegram notification enabled
function setNotificationTelegramIn($id = '')
{
    $model = new notifications_setting;
    $data = $model::first();
    return $data ? $data->telegram_order_masuk : 0;
}
```

### Notification Class

**File**: `app/Notifications/OrderMasuk.php`

```php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramChannel;
use NotificationChannels\Telegram\TelegramMessage;

class OrderMasuk extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return [TelegramChannel::class];
    }

    public function toTelegram($notifiable)
    {
        return TelegramMessage::create()
            ->to(telegram_channel_masuk())
            ->content(
                "📦 *ORDER MASUK BARU*\n\n" .
                "👤 Customer: {$notifiable->customer}\n" .
                "👕 Jenis: {$notifiable->price->jenis}\n" .
                "⚖️  Berat: {$notifiable->kg} Kg\n" .
                "💰 Harga: Rp " . number_format($notifiable->harga_akhir, 0, ',', '.') . "\n" .
                "📅 Tanggal: {$notifiable->tgl_transaksi}\n" .
                "⏱️  Durasi: {$notifiable->price->hari} hari\n\n" .
                "Invoice: {$notifiable->invoice}"
            )
            ->button('Lihat Detail', url('/transaksi/' . $notifiable->id));
    }
}
```

### Implementation

```php
// Di PelayananController
if (setNotificationTelegramIn(1) == 1) {
    $order->notify(new OrderMasuk());
}
```

---

## 📊 RINGKASAN KONFIGURASI

### .env Checklist

```env
# ✅ BASIC SETUP
APP_NAME="E-Laundry"
APP_ENV=production
APP_KEY=base64:xxxxx
APP_URL=http://localhost

# ✅ DATABASE
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=

# ✅ EMAIL (SMTP)
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=xxxx xxxx xxxx xxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your@gmail.com
MAIL_FROM_NAME="E-Laundry"

# ✅ WHATSAPP (Kirimwa.id)
KIRIMWA_TOKEN=your_token_here
KIRIMWA_DEVICE_ID=device_xxxxx

# ✅ TELEGRAM
TELEGRAM_BOT_TOKEN=123456789:ABCdefGHIjklmnOPqrstuvWXYZabcdef
```

---

**Version**: 1.0 | **Updated**: 7 Februari 2026
