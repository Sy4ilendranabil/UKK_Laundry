# Dokumentasi Lengkap Aplikasi Laundry

**Versi:** 3.1  
**Framework:** Laravel 9 (PHP 8.0+)  
**Database:** MySQL  
**Update Terakhir:** Februari 2026

---

## Daftar Isi

1. [Overview Aplikasi](#1-overview-aplikasi)
2. [Struktur Folder](#2-struktur-folder)
3. [Database & Schema](#3-database--schema)
4. [Models](#4-models)
5. [Controllers](#5-controllers)
6. [Routes & Middleware](#6-routes--middleware)
7. [Helper Functions](#7-helper-functions)
8. [API Integrations](#8-api-integrations)
9. [Views & Blade Templates](#9-views--blade-templates)
10. [Konfigurasi & Environment](#10-konfigurasi--environment)
11. [Installation & Setup](#11-installation--setup)
12. [Troubleshooting](#12-troubleshooting)

---

## 1. Overview Aplikasi

### Deskripsi Umum

Aplikasi Laundry adalah sistem manajemen laundry modern yang dibangun dengan Laravel Framework. Aplikasi ini dirancang untuk mengelola operasional laundry dengan fitur multi-toko, tracking order, manajemen harga, laporan finansial, dan notifikasi real-time.

### Fitur Utama

#### Untuk Administrator
- **Dashboard** - Visualisasi data bisnis laundry
- **Manajemen User** - Kelola admin dan karyawan
- **Manajemen Customer** - Kelola data pelanggan
- **Data Transaksi** - Lihat dan kelola semua transaksi
- **Data Finance** - Laporan keuangan dan analisis pendapatan
- **Data Harga** - Kelola pricing berbagai jenis pakaian
- **Target Laundry** - Set target harian, bulanan, tahunan
- **Tema** - Switch antara mode Dark dan White
- **Data Bank** - Kelola bank account untuk transfer
- **Notifikasi** - Setup Email, Telegram, WhatsApp notifications
- **Dokumentasi** - Built-in documentation system

#### Untuk Karyawan
- **Dashboard** - List order masuk
- **Manajemen Order** - Terima dan proses order
- **Manajemen Customer** - Kelola customer personal
- **List Harga** - Lihat harga pakaian yang ditangani
- **Laporan** - Laporan transaksi personal dengan export Excel
- **Invoice** - Generate dan cetak invoice order
- **Profile** - Kelola profile personal
- **Settings** - Konfigurasi user preferences

#### Untuk Customer
- **Frontend** - Browse dan cari laundry
- **Login** - Akses dashboard customer
- **Riwayat Order** - Lihat history order

### Teknologi Stack

| Komponen | Teknologi |
|----------|-----------|
| Backend | Laravel 9 (PHP 8.0+) |
| Database | MySQL |
| Frontend | Blade Template, Bootstrap |
| Authentication | Laravel Auth + Spatie Permission |
| Notification | Mail, Telegram, WhatsApp (Kirimwa.id) |
| Job Queue | Laravel Queue |
| Export | Maatwebsite Excel |
| PDF | DomPDF |
| HTTP Client | Guzzle HTTP |

---

## 2. Struktur Folder

```
laundry/
├── app/
│   ├── Console/          # Artisan commands
│   ├── Exceptions/       # Custom exceptions
│   ├── Exports/          # Excel export classes
│   ├── Helpers/          # Helper functions (Model.php)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/    # Admin controllers
│   │   │   ├── Karyawan/ # Employee controllers
│   │   │   ├── Customer/ # Customer controllers
│   │   │   └── Controller.php
│   │   └── Requests/     # Form validation requests
│   ├── Jobs/             # Queue jobs
│   ├── Mail/             # Mailable classes
│   ├── Models/           # Database models
│   ├── Notifications/    # Notification classes
│   └── Providers/        # Service providers
├── bootstrap/            # Framework bootstrap files
├── config/               # Configuration files
├── database/
│   ├── migrations/       # Database migrations
│   ├── seeders/          # Database seeders
│   └── factories/        # Model factories
├── public/
│   ├── backend/          # Backend assets
│   ├── frontend/         # Frontend assets
│   ├── images/           # Image files
│   ├── js/               # JavaScript files
│   └── storage/          # Symbolic link to storage
├── resources/
│   ├── views/
│   │   ├── auth/         # Authentication views
│   │   ├── emails/       # Email templates
│   │   ├── errors/       # Error pages
│   │   ├── frontend/     # Frontend pages
│   │   ├── karyawan/     # Employee views
│   │   ├── layouts/      # Layout templates
│   │   └── modul_admin/  # Admin module views
│   ├── js/               # Frontend JS
│   ├── lang/             # Language files
│   └── sass/             # SCSS files
├── routes/
│   ├── web.php           # Web routes
│   ├── api.php           # API routes
│   ├── channels.php      # Broadcasting channels
│   └── console.php       # Console routes
├── storage/
│   ├── app/              # File storage
│   ├── framework/        # Framework storage
│   └── logs/             # Application logs
├── tests/                # Unit & feature tests
├── vendor/               # Composer dependencies
├── .env                  # Environment variables
├── composer.json         # Composer configuration
├── package.json          # NPM dependencies
└── webpack.mix.js        # Laravel Mix configuration
```

### Folder-folder Penting

#### `/app/Models`
Berisi semua model Eloquent untuk database.
- `User.php` - Model user (Admin, Karyawan, Customer)
- `transaksi.php` - Model transaksi order
- `harga.php` - Model pricing laundry
- `DataBank.php` - Model data bank account
- `notifications_setting.php` - Model notification settings
- `Notification.php` - Model notifikasi database
- `PageSettings.php` - Model page settings
- `LaundrySetting.php` - Model laundry settings

#### `/app/Http/Controllers`
Berisi semua controller aplikasi.
- **Admin/** - Controllers untuk modul admin
- **Karyawan/** - Controllers untuk modul karyawan
- **Customer/** - Controllers untuk modul customer

#### `/app/Helpers`
- `Model.php` - Semua helper functions (Rupiah, Email, Notification, WhatsApp, etc)

#### `/routes`
- `web.php` - Semua routes dengan middleware auth dan role-based access
- `api.php` - API routes (jika ada)

#### `/database/migrations`
Semua file migrasi untuk membuat database schema.

#### `/resources/views`
Blade template untuk rendering views.

---

## 3. Database & Schema

### Database Tables

#### 1. **users**
Tabel untuk menyimpan data user (Admin, Karyawan, Customer).

```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  karyawan_id VARCHAR(255) NULLABLE,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  email_verified_at TIMESTAMP NULLABLE,
  password VARCHAR(255) NOT NULL,
  auth ENUM('Admin', 'Karyawan', 'Customer') NOT NULL,
  status ENUM('Active', 'Not Active') DEFAULT 'Active',
  nama_cabang VARCHAR(255) NULLABLE,
  alamat_cabang TEXT NULLABLE,
  alamat TEXT NULLABLE,
  no_telp VARCHAR(20) NULLABLE,
  theme VARCHAR(255) NULLABLE,
  foto VARCHAR(255) NULLABLE,
  point INT DEFAULT 0,
  remember_token VARCHAR(100) NULLABLE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Kolom Penting:**
- `auth` - Tipe user: Admin (pengelola), Karyawan (staff), Customer
- `status` - Status aktif/non-aktif
- `nama_cabang` - Nama cabang laundry (untuk multi-store)
- `point` - Loyalty points untuk customer
- `theme` - Theme preference (Dark/White)

#### 2. **transaksis**
Tabel untuk menyimpan data transaksi order laundry.

```sql
CREATE TABLE transaksis (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  invoice VARCHAR(255),
  customer_id VARCHAR(255),
  user_id VARCHAR(255),
  tgl_transaksi VARCHAR(255),
  customer VARCHAR(255),
  email_customer VARCHAR(255),
  status_order ENUM('Process', 'Done', 'Delivery') DEFAULT 'Process',
  status_payment ENUM('Pending', 'Success'),
  harga_id INT,
  kg VARCHAR(255),
  hari VARCHAR(255),
  harga VARCHAR(255),
  disc VARCHAR(255) NULLABLE,
  harga_akhir VARCHAR(255) NULLABLE,
  tgl VARCHAR(255),
  bulan VARCHAR(255),
  tahun VARCHAR(255),
  tgl_ambil VARCHAR(255) NULLABLE,
  jenis_pembayaran VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  
  FOREIGN KEY (harga_id) REFERENCES hargas(id),
  FOREIGN KEY (customer_id) REFERENCES users(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

**Kolom Penting:**
- `invoice` - Nomor invoice unik
- `status_order` - Status: Process (proses), Done (selesai), Delivery (dikirim)
- `status_payment` - Status: Pending (belum bayar), Success (terbayar)
- `harga_id` - Reference ke tabel harga
- `kg` - Berat pakaian dalam KG
- `hari` - Jumlah hari pengerjaan
- `disc` - Diskon dalam persen
- `harga_akhir` - Total harga setelah diskon
- `tgl`, `bulan`, `tahun` - Tanggal, bulan, tahun transaksi (untuk reporting)

#### 3. **hargas**
Tabel untuk menyimpan pricing berbagai jenis pakaian.

```sql
CREATE TABLE hargas (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT UNSIGNED,
  jenis VARCHAR(255),
  kg VARCHAR(255),
  harga VARCHAR(255),
  status VARCHAR(255),
  hari VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  
  FOREIGN KEY (user_id) REFERENCES users(id) 
    ON DELETE CASCADE ON UPDATE CASCADE
);
```

**Kolom Penting:**
- `user_id` - Reference ke karyawan/cabang yang membuat pricing
- `jenis` - Jenis pakaian (Baju, Celana, Jaket, dll)
- `kg` - Satuan gram (disimpan sebagai 1000)
- `harga` - Harga per kg
- `status` - Status aktif (1) atau tidak (0)
- `hari` - Jumlah hari pengerjaan default

#### 4. **notifications_settings**
Tabel untuk menyimpan konfigurasi notifikasi.

```sql
CREATE TABLE notifications_settings (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NULLABLE,
  email BOOLEAN DEFAULT 0,
  telegram_order_masuk BOOLEAN DEFAULT 0,
  telegram_order_selesai BOOLEAN DEFAULT 0,
  telegram_channel_masuk VARCHAR(255) NULLABLE,
  telegram_channel_selesai VARCHAR(255) NULLABLE,
  username_telegram_channel VARCHAR(255) NULLABLE,
  wa_token VARCHAR(255) NULLABLE,
  wa_order_selesai BOOLEAN DEFAULT 0,
  wa_device_id VARCHAR(255) NULLABLE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

**Kolom Penting:**
- `email` - Enable/disable email notification
- `telegram_order_masuk` - Notif order baru via Telegram
- `telegram_order_selesai` - Notif order selesai via Telegram
- `wa_token` - Token API Kirimwa.id
- `wa_device_id` - Device ID WhatsApp device di Kirimwa
- `wa_order_selesai` - Enable/disable WhatsApp order selesai

#### 5. **data_banks**
Tabel untuk menyimpan data rekening bank.

```sql
CREATE TABLE data_banks (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT,
  nama_bank VARCHAR(255),
  no_rekening VARCHAR(255) UNIQUE,
  nama_pemilik VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

#### 6. **page_settings**
Tabel untuk menyimpan setting halaman frontend.

```sql
CREATE TABLE page_settings (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  judul VARCHAR(255),
  tentang TEXT,
  img_hero VARCHAR(255),
  facebook VARCHAR(255),
  instagram VARCHAR(255),
  twitter VARCHAR(255),
  whatsapp VARCHAR(255),
  no_telp VARCHAR(20),
  email VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

#### 7. **laundry_settings**
Tabel untuk menyimpan setting target laundry.

```sql
CREATE TABLE laundry_settings (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  target_day DECIMAL(10,2),
  target_month DECIMAL(10,2),
  target_year DECIMAL(10,2),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

#### 8. **notifications**
Tabel untuk menyimpan riwayat notifikasi.

```sql
CREATE TABLE notifications (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT,
  title VARCHAR(255),
  message TEXT,
  type VARCHAR(255),
  read_at TIMESTAMP NULLABLE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

#### 9. **Permission Tables** (Spatie)
- `permissions` - Daftar permission
- `roles` - Daftar role (Admin, Karyawan)
- `model_has_roles` - Relasi user dengan role
- `model_has_permissions` - Relasi user dengan permission
- `role_has_permissions` - Relasi role dengan permission

### Database Relationships

```
User (1) ──── (M) transaksi
User (1) ──── (M) harga
User (1) ──── (1) DataBank
transaksi (M) ──── (1) harga
transaksi (M) ──── (1) User (karyawan)
transaksi (M) ──── (1) User (customer)
```

---

## 4. Models

### User Model
**File:** [app/Models/User.php](app/Models/User.php)

```php
class User extends Authenticatable {
    use Notifiable, HasRoles; // Gunakan Spatie Role
    
    // Attributes yang bisa di-assign
    protected $fillable = [
        'karyawan_id','name', 'email', 'password','status',
        'auth','nama_cabang','alamat_cabang','alamat','no_telp',
        'theme','foto','point'
    ];
    
    // Relations
    function bank() { return $this->hasOne(DataBank::class); }
    public function transaksi() { return $this->belongsTo(transaksi::class,'id','user_id'); }
    public function transaksiCustomer() { return $this->hasMany(transaksi::class,'customer_id','id'); }
}
```

**Penjelasan:**
- Extends `Authenticatable` untuk authentication
- Uses `HasRoles` dari Spatie untuk role-based access control
- Relationship dengan `DataBank` (1:1) - satu user punya satu bank account
- Relationship dengan `transaksi` untuk tracking order dari karyawan
- Relationship dengan `transaksiCustomer` untuk order dari customer

**Attributes:**
- `auth` - Tipe user: Admin, Karyawan, Customer
- `status` - Active atau Not Active
- `theme` - User theme preference
- `point` - Loyalty points

---

### Transaksi Model
**File:** [app/Models/transaksi.php](app/Models/transaksi.php)

```php
class transaksi extends Model {
    use Notifiable;
    
    protected $fillable = [
        'customer_id','user_id','tgl_transaksi','customer',
        'status_order','status_payment','harga_id','kg','hari',
        'harga','tgl','tgl_ambil','invoice','disc','bulan',
        'tahun','harga_akhir','email_customer','jenis_pembayaran'
    ];
    
    // Relations
    public function price() { return $this->belongsTo(harga::class,'harga_id','id'); }
    public function customers() { 
        return $this->belongsTo(User::class,'customer_id','id')
                    ->where('auth','Customer'); 
    }
    public function user() { return $this->belongsTo(User::class,'user_id','id'); }
}
```

**Penjelasan:**
- Model untuk tabel transaksi order laundry
- Uses `Notifiable` untuk mengirim notifikasi
- `price()` - Relasi ke harga yang digunakan
- `customers()` - Relasi ke customer (filtered by auth='Customer')
- `user()` - Relasi ke karyawan yang handle order

**Attributes:**
- `invoice` - Nomor invoice unik
- `status_order` - Process | Done | Delivery
- `status_payment` - Pending | Success
- `kg` - Berat pakaian
- `harga_akhir` - Total harga final
- `jenis_pembayaran` - Tipe pembayaran: Cash, Transfer, CC, dll

---

### Harga Model
**File:** [app/Models/harga.php](app/Models/harga.php)

```php
class harga extends Model {
    protected $fillable = [
        'user_id','jenis','kg','harga','status','hari'
    ];
    
    public function transaksi() { return $this->hasMany(transaksi::class); }
    public function harga_user() { return $this->belongsTo(User::class,'user_id','id'); }
}
```

**Penjelasan:**
- Model untuk pricing jenis pakaian
- `transaksi()` - Banyak order bisa menggunakan pricing ini
- `harga_user()` - Pricing dibuat oleh karyawan tertentu

**Attributes:**
- `jenis` - Jenis pakaian: Baju, Celana, Jaket, etc
- `harga` - Harga per kg
- `status` - 1 (aktif), 0 (tidak aktif)
- `hari` - Default hari pengerjaan

---

### Notification Model
**File:** [app/Models/Notification.php](app/Models/Notification.php)

Model untuk menyimpan riwayat notifikasi di database.

```php
class Notification extends Model {
    protected $fillable = [
        'user_id', 'title', 'message', 'type', 'read_at'
    ];
}
```

---

### notifications_setting Model
**File:** [app/Models/notifications_setting.php](app/Models/notifications_setting.php)

```php
class notifications_setting extends Model {
    use HasFactory;
    
    protected $fillable = [
        'telegram_order_masuk','telegram_order_selesai','email',
        'wa_order_selesai','wa_token','wa_device_id'
    ];
}
```

**Penjelasan:**
- Model untuk konfigurasi sistem notifikasi
- Menyimpan settings untuk Email, Telegram, dan WhatsApp
- `wa_token` - Token API Kirimwa.id untuk WhatsApp
- `wa_device_id` - Device ID untuk WhatsApp device di Kirimwa

---

### DataBank Model
**File:** [app/Models/DataBank.php](app/Models/DataBank.php)

Model untuk menyimpan data rekening bank untuk transfer payment.

```php
class DataBank extends Model {
    protected $fillable = [
        'user_id', 'nama_bank', 'no_rekening', 'nama_pemilik'
    ];
}
```

---

### PageSettings & LaundrySetting Models
Model untuk menyimpan konfigurasi page dan target laundry.

```php
class PageSettings extends Model { ... }
class LaundrySetting extends Model { ... }
```

---

## 5. Controllers

### Admin Controllers

#### 5.1 AdminController
**File:** [app/Http/Controllers/Admin/AdminController.php](app/Http/Controllers/Admin/AdminController.php)

**Methods:**

| Method | Deskripsi |
|--------|-----------|
| `adm()` | Menampilkan list semua admin user |
| `profile()` | Menampilkan profile admin saat ini |
| `edit_profile(Request $request)` | Update profile admin |
| `notif()` | Menampilkan notifikasi |

**Contoh Code:**
```php
public function edit_profile(Request $request)
{
    $profile = User::find($request->id_profile);
    $profile->update([
        'name'  => $request->name,
        'email'  => $request->email
    ]);
    Session::flash('success','Update Profile Berhasil');
    return $profile;
}
```

---

#### 5.2 TransaksiController
**File:** [app/Http/Controllers/Admin/TransaksiController.php](app/Http/Controllers/Admin/TransaksiController.php)

Mengelola data transaksi laundry yang sudah dibuat oleh karyawan.

**Methods:**

| Method | Deskripsi |
|--------|-----------|
| `index()` | Tampilkan semua transaksi |
| `filtertransaksi(Request $request)` | Filter transaksi by karyawan |
| `invoice(Request $request)` | Tampilkan detail invoice transaksi |

**Contoh Code:**
```php
public function index()
{
    // Ambil transaksi dengan relasi price, ordered by recent
    $transaksi = transaksi::with('price')
        ->orderBy('created_at','desc')->get();
    
    // Ambil list karyawan untuk filter
    $filter = User::select('id','name')
        ->where('auth','Karyawan')->get();
    
    return view('modul_admin.transaksi.index', 
        compact('transaksi','filter'));
}

public function filtertransaksi(Request $request)
{
    if ($request->user_id != 'all') {
        $transaksi = transaksi::with('price')
            ->where('user_id', $request->user_id)
            ->orderBy('created_at','desc')
            ->get();
    } else {
        $transaksi = transaksi::with('price')
            ->orderBy('created_at','desc')
            ->get();
    }
    
    // Return HTML table rows
    $return = "";
    $no = 1;
    foreach($transaksi as $item) {
        $total = $item->kg * $item->harga;
        $return .= "<tr>";
        $return .= "<td>".$no."</td>";
        $return .= "<td>".$item->tgl_transaksi."</td>";
        $return .= "<td>".$item->customer."</td>";
        $return .= "<td>".$item->status_order."</td>";
        $return .= "<td>".$item->status_payment."</td>";
        $return .= "<td>".Rupiah::getRupiah($total)."</td>";
        $return .= "<td><a href='invoice-customer/$item->invoice' 
                    class='btn btn-sm btn-success'>Invoice</a></td>";
        $return .= "</tr>";
        $no++;
    }
    return $return;
}
```

**Penjelasan:**
- `index()` - Menampilkan semua transaksi dengan harga yang di-load via eager loading
- `filtertransaksi()` - AJAX endpoint untuk filter transaksi by karyawan, mengembalikan HTML string
- `invoice()` - Menampilkan detail invoice transaksi berdasarkan nomor invoice

---

#### 5.3 FinanceController
**File:** [app/Http/Controllers/Admin/FinanceController.php](app/Http/Controllers/Admin/FinanceController.php)

Mengelola data finansial dan pricing laundry.

**Methods:**

| Method | Deskripsi |
|--------|-----------|
| `index()` | Dashboard finance dengan chart dan statistik |
| `dataharga()` | Menampilkan list harga |
| `hargastore(HargaRequest $request)` | Simpan harga baru |
| `hargaedit(Request $request)` | Update harga |
| `hargadelete(Request $request)` | Delete harga dengan validasi |

**Contoh Code:**
```php
public function index()
{
    // Get chart data untuk 12 bulan
    $chartMonthSalary = DB::table('transaksis')
        ->select('bulan', DB::raw('sum(harga_akhir) AS jml'))
        ->whereYear('created_at','=',date("Y"))
        ->whereMonth('created_at','=',date("m"))
        ->groupBy('bulan')
        ->get();
    
    // Calculate income statistics
    $incomeAll = transaksi::where('status_payment','Success')
        ->sum('harga_akhir'); // Total semua
    
    $incomeY = transaksi::where('status_payment','Success')
        ->where('tahun',date('Y'))
        ->sum('harga_akhir'); // Income tahun ini
    
    $incomeM = transaksi::where('status_payment','Success')
        ->where('tahun',date('Y'))
        ->where('bulan', ltrim(date('m'),'0'))
        ->sum('harga_akhir'); // Income bulan ini
    
    $incomeD = transaksi::where('status_payment','Success')
        ->where('tahun',date('Y'))
        ->where('bulan', ltrim(date('m'),'0'))
        ->where('tgl',ltrim(date('d'),'0'))
        ->sum('harga_akhir'); // Income hari ini
    
    // Calculate KG statistics
    $kgDay = transaksi::where('tahun',date('Y'))
        ->where('bulan', ltrim(date('m'),'0'))
        ->where('tgl',ltrim(date('d'),'0'))
        ->sum('kg'); // Total KG hari ini
    
    $kgMonth = transaksi::where('tahun',date('Y'))
        ->where('bulan', ltrim(date('m'),'0'))
        ->sum('kg'); // Total KG bulan ini
    
    $kgYear = transaksi::where('tahun',date('Y'))
        ->sum('kg'); // Total KG tahun ini
    
    // Get branches with transactions
    $getCabang = User::whereHas('transaksi', function($a) {
        $a->where('tahun',date('Y'))
          ->where('bulan', ltrim(date('m'),'0'));
    })->get();
    
    $target = LaundrySetting::first();
    
    return view('modul_admin.finance.index', compact(
        'chartMonth','incomeY','incomeM','incomeD',
        'target','incomeAll','getCabang','kgDay','kgMonth','kgYear'
    ));
}

public function hargastore(HargaRequest $request)
{
    $addharga = new harga();
    $addharga->user_id = $request->user_id; // Karyawan yang manage harga
    $addharga->jenis = $request->jenis; // Jenis pakaian
    $addharga->kg = 1000; // Satuan: 1 kg = 1000 gram
    $addharga->harga = preg_replace('/[^A-Za-z0-9\-]/', '', $request->harga);
    $addharga->hari = $request->hari; // Durasi pengerjaan
    $addharga->status = 1; // Aktif
    $addharga->save();
    
    Session::flash('success','Tambah Data Harga Berhasil');
    return redirect('data-harga');
}

public function hargadelete(Request $request)
{
    try {
        $harga = harga::find($request->id);
        if (!$harga) {
            Session::flash('error', 'Data harga tidak ditemukan!');
            return redirect('data-harga');
        }
        
        // Cek apakah ada transaksi yang menggunakan harga ini
        $transaksiCount = transaksi::where('harga_id', $request->id)->count();
        
        if ($transaksiCount > 0) {
            // Jangan boleh delete jika ada transaksi yang gunakan
            Session::flash('error', 'Tidak bisa menghapus harga ini karena masih 
                digunakan oleh ' . $transaksiCount . ' transaksi. 
                Hapus transaksi terlebih dahulu atau ubah status menjadi Tidak Aktif.');
            return redirect('data-harga');
        }
        
        $harga->delete();
        Session::flash('success', 'Harga berhasil dihapus!');
        return redirect('data-harga');
    } catch (Exception $e) {
        Session::flash('error', 'Error: ' . $e->getMessage());
        return redirect('data-harga');
    }
}
```

**Key Features:**
- Chart data untuk 12 bulan menggunakan DB query aggregation
- Income calculation untuk semua, tahun, bulan, dan hari
- KG statistics untuk tracking volume laundry
- Multi-branch tracking dengan `whereHas`
- Validasi delete dengan cek transaksi yang terpakai

---

#### 5.4 SettingsController
**File:** [app/Http/Controllers/Admin/SettingsController.php](app/Http/Controllers/Admin/SettingsController.php)

Mengelola konfigurasi aplikasi.

**Methods:**

| Method | Deskripsi |
|--------|-----------|
| `setting()` | Tampilkan form settings |
| `proses_set_page(Request $request, $id)` | Update page settings dengan upload image |
| `set_theme(Request $request)` | Update theme user (Dark/White) |
| `set_target_laundry(Request $request, $id)` | Set target harian/bulanan/tahunan |
| `bank(Request $request)` | Tambah data bank (max 3) |
| `notif(Request $request, $id)` | Update notification settings |

**Contoh Code:**
```php
public function notif(Request $request, $id)
{
    $notif = notifications_setting::where('user_id', $id)->firstOrFail();
    
    // Update notification settings
    $notif->telegram_order_masuk = $request->telegram_order_masuk ?? 0;
    $notif->telegram_order_selesai = $request->telegram_order_selesai ?? 0;
    $notif->email = $request->email ?? 0;
    $notif->telegram_channel_masuk = $request->telegram_channel_masuk;
    $notif->telegram_channel_selesai = $request->telegram_channel_masuk;
    $notif->wa_order_selesai = $request->wa_order_selesai ?? 0;
    $notif->wa_token = $request->wa_token; // Kirimwa API token
    $notif->save();
    
    Session::flash('success', 'Notifications Berhasil Diupdate !');
    return back();
}
```

---

### Karyawan Controllers

#### 5.5 PelayananController
**File:** [app/Http/Controllers/Karyawan/PelayananController.php](app/Http/Controllers/Karyawan/PelayananController.php)

Mengelola order/pelayanan laundry untuk karyawan.

**Methods:**

| Method | Deskripsi |
|--------|-----------|
| `index()` | Tampilkan list order karyawan |
| `store(AddOrderRequest $request)` | Simpan order baru |
| `addorders()` | Tampilkan form tambah order |
| `updateStatusLaundry()` | Update status order (Process/Done/Delivery) |
| `listharga(Request $request)` | AJAX: Get harga berdasarkan jenis pakaian |
| `listhari(Request $request)` | AJAX: Get hari pengerjaan |

**Contoh Code:**
```php
public function store(AddOrderRequest $request)
{
    try {
        DB::beginTransaction();
        
        $order = new transaksi();
        $order->invoice = $request->invoice; // Nomor invoice unik
        $order->tgl_transaksi = Carbon::now()->format('d-m-Y');
        $order->status_payment = $request->status_payment; // Pending/Success
        $order->harga_id = $request->harga_id;
        $order->customer_id = $request->customer_id;
        $order->user_id = Auth::user()->id; // Karyawan yang buat order
        $order->customer = namaCustomer($order->customer_id);
        $order->email_customer = email_customer($order->customer_id);
        $order->hari = $request->hari; // Durasi pengerjaan
        $order->kg = $request->kg; // Berat pakaian
        $order->harga = $request->harga; // Harga per kg
        $order->disc = $request->disc; // Diskon %
        
        // Hitung total harga
        $hitung = $order->kg * $order->harga;
        if ($request->disc != NULL) {
            $disc = ($hitung * $order->disc) / 100;
            $total = $hitung - $disc;
            $order->harga_akhir = $total;
        } else {
            $order->harga_akhir = $hitung;
        }
        
        // Set tanggal transaksi
        $order->jenis_pembayaran = $request->jenis_pembayaran; // Cash/Transfer/CC
        $order->tgl = Carbon::now()->day;
        $order->bulan = Carbon::now()->month;
        $order->tahun = Carbon::now()->year;
        $order->save();
        
        if ($order) {
            // Kirim notifikasi ke admin dan karyawan lain
            sendNotificationToAdminAndKaryawan(
                $order->id, 
                'Order Baru', 
                'Order Masuk Baru', 
                'Order baru dari ' . $order->customer . ' sudah masuk sistem!'
            );
            
            // Telegram notification
            if (setNotificationTelegramIn(1) == 1) {
                $order->notify(new OrderMasuk());
            }
            
            // Email notification
            if (setNotificationEmail(1) == 1) {
                $bank = DataBank::get();
                $jenisPakaian = harga::where('id', $order->harga_id)->first();
                
                $data = [
                    'email' => $order->email_customer,
                    'invoice' => $order->invoice,
                    'customer' => $order->customer,
                    'tgl_transaksi' => $order->tgl_transaksi,
                    'pakaian' => $jenisPakaian->jenis,
                    'berat' => $order->kg,
                    'harga' => $order->harga,
                    'harga_disc' => ($hitung * $order->disc) / 100,
                    'disc' => $order->disc,
                    'total' => $hitung,
                    'harga_akhir' => $order->harga_akhir,
                    'laundry_name' => Auth::user()->nama_cabang,
                    'bank' => $bank
                ];
                
                // Queue job untuk send email asynchronous
                dispatch(new OrderCustomerJob($data));
            }
            
            DB::commit();
            Session::flash('success', 'Order Berhasil Ditambah !');
            return redirect('pelayanan');
        }
    } catch (ErrorException $e) {
        DB::rollback();
        throw new ErrorException($e->getMessage());
    }
}

public function listharga(Request $request)
{
    // Get harga by jenis pakaian
    $list_harga = harga::select('id', 'harga')
        ->where('user_id', Auth::user()->id)
        ->where('id', $request->id)
        ->get();
    
    // Build HTML select option
    $select = '<div class="form-group">';
    $select .= '<label>Harga</label>';
    $select .= '<select class="form-control" name="harga">';
    
    foreach ($list_harga as $item) {
        $select .= '<option value="' . $item->harga . '">'
                . 'Rp. ' . number_format($item->harga, 0, ",", ".") 
                . '</option>';
    }
    
    $select .= '</select></div>';
    return $select;
}
```

**Key Features:**
- Transaction handling dengan `DB::beginTransaction()`
- Automatic customer name dan email fetch dari helper
- Total price calculation dengan discount
- Notification via Telegram dan Email
- Queue job untuk email (asynchronous)
- Date/month/year auto-set untuk reporting

---

#### 5.6 LaporanController
**File:** [app/Http/Controllers/Karyawan/LaporanController.php](app/Http/Controllers/Karyawan/LaporanController.php)

**Methods:**
- `laporan()` - Tampilkan laporan transaksi karyawan
- `exportExcel()` - Export laporan ke Excel

---

#### 5.7 InvoiceController
**File:** [app/Http/Controllers/Karyawan/InvoiceController.php](app/Http/Controllers/Karyawan/InvoiceController.php)

**Methods:**
- `invoicekar($id)` - Tampilkan invoice order
- `cetakinvoice($id)` - Print/generate PDF invoice

---

### Other Controllers

#### CustomerController (Admin)
Mengelola data customer untuk admin.

#### KaryawanController (Admin)
Mengelola data karyawan/staff.

#### DokumentasiController (Admin)
Menampilkan dokumentasi built-in aplikasi.

---

## 6. Routes & Middleware

**File:** [routes/web.php](routes/web.php)

### Route Structure

```php
// Public routes
Route::get('/', 'FrontController@index'); // Homepage
Route::get('pencarian-laundry', 'FrontController@search'); // Search laundry

// Authentication routes
Auth::routes(['register' => false]); // Login, tanpa register

// Authenticated routes (semua user yang login)
Route::middleware('auth')->group(function () {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('read-notifikasi', 'HomeController@readNotifikasi');
    Route::get('test-notif', 'HomeController@testNotif'); // Testing notif
    
    // Admin Module (hanya role Admin)
    Route::prefix('/')->middleware('role:Admin')->group(function () {
        // Karyawan management
        Route::resource('karyawan', 'Admin\KaryawanController');
        Route::get('update-satatus-karyawan', 'Admin\KaryawanController@updateKaryawan');
        
        // Customer management
        Route::resource('customer', 'Admin\CustomerController');
        
        // Transaksi management
        Route::resource('transaksi', 'Admin\TransaksiController');
        Route::get('filter-transaksi', 'Admin\TransaksiController@filtertransaksi');
        Route::get('invoice-customer/{invoice}', 'Admin\TransaksiController@invoice');
        
        // Harga management
        Route::get('data-harga', 'Admin\FinanceController@dataharga');
        Route::post('harga-store', 'Admin\FinanceController@hargastore');
        Route::get('edit-harga', 'Admin\FinanceController@hargaedit');
        Route::post('delete-harga', 'Admin\FinanceController@hargadelete');
        
        // Finance
        Route::get('finance', 'Admin\FinanceController@index')->name('finance.index');
        
        // Settings
        Route::get('settings', 'Admin\SettingsController@setting');
        Route::put('set-notif/{id}', 'Admin\SettingsController@notif')->name('set-notif.update');
        
        // Dokumentasi
        Route::get('dokumentasi', 'Admin\DokumentasiController@index');
        Route::get('dokumentasi/tentang', 'Admin\DokumentasiController@tentang');
    });
    
    // Karyawan Module (hanya role Karyawan)
    Route::prefix('/')->middleware('role:Karyawan')->group(function () {
        Route::resource('pelayanan', 'Karyawan\PelayananController');
        Route::get('add-order', 'Karyawan\PelayananController@addorders');
        Route::get('update-status-laundry', 'Karyawan\PelayananController@updateStatusLaundry');
        
        // Customer
        Route::get('customers', 'Karyawan\CustomerController@index');
        Route::get('customers/{id}', 'Karyawan\CustomerController@detail');
        Route::get('customers-create', 'Karyawan\CustomerController@create');
        Route::post('customers-store', 'Karyawan\CustomerController@store');
        
        // Reports
        Route::get('laporan', 'Karyawan\LaporanController@laporan');
        Route::get('export-excel', 'Karyawan\LaporanController@exportExcel');
        
        // Invoice
        Route::get('invoice-kar/{id}', 'Karyawan\InvoiceController@invoicekar');
        Route::get('cetak-invoice/{id}/print', 'Karyawan\InvoiceController@cetakinvoice');
    });
});
```

### Middleware

#### Auth Middleware
- Memastikan user sudah login sebelum akses protected routes

#### Role Middleware (`role:Admin` / `role:Karyawan`)
- Dari Spatie/Permission package
- Mengecek apakah user punya role tertentu
- Jika tidak, return 403 Forbidden

### Route Groups

| Route Prefix | Role | Deskripsi |
|---|---|---|
| `/` | Admin | Semua routes untuk admin |
| `/` | Karyawan | Semua routes untuk karyawan |

---

## 7. Helper Functions

**File:** [app/Helpers/Model.php](app/Helpers/Model.php)

Helper adalah function global yang bisa dipanggil dari mana saja di aplikasi.

### 7.1 Rupiah Class

Format harga ke Rupiah:

```php
class Rupiah {
    public static function getRupiah($value)
    {
        $format = "Rp " . number_format($value, 0, ',', '.');
        return $format;
    }
}

// Usage
Rupiah::getRupiah(50000); // Output: Rp 50.000
```

---

### 7.2 Customer Info Functions

#### `email_customer($id)`
Mendapatkan email customer berdasarkan ID.

```php
if (!function_exists('email_customer')) {
    function email_customer($id = 0)
    {
        $model = new User;
        $data = $model::where('id', $id)->first();
        $email_customer = !empty($data) ? $data->email : 'Not Found';
        return $email_customer;
    }
}

// Usage
$email = email_customer(5); // Get email user dengan id 5
```

#### `namaCustomer($id)`
Mendapatkan nama customer berdasarkan ID.

```php
if (!function_exists('namaCustomer')) {
    function namaCustomer($id = 0)
    {
        $model = new User;
        $data = $model::where('id', $id)->first();
        $name = !empty($data) ? $data->name : 'Not Found';
        return $name;
    }
}

// Usage
$name = namaCustomer(5); // Get nama user dengan id 5
```

---

### 7.3 Email Notification Functions

#### `setNotificationEmail($id)`
Check apakah email notification aktif.

```php
if (!function_exists('setNotificationEmail')) {
    function setNotificationEmail($id = '')
    {
        $model = new notifications_setting;
        $data = $model::where('email', $id)->first();
        $email = $data ? $data->email : 'Email Notification Tidak Aktif';
        return $email;
    }
}

// Usage
if (setNotificationEmail(1) == 1) {
    // Send email notification
}
```

---

### 7.4 Telegram Notification Functions

#### `setNotificationTelegramIn($id)`
Check apakah Telegram order masuk aktif.

```php
if (!function_exists('setNotificationTelegramIn')) {
    function setNotificationTelegramIn($id = '')
    {
        $model = new notifications_setting;
        $data = $model::where('telegram_order_masuk', $id)->first();
        $teleIn = $data ? $data->telegram_order_masuk : 0;
        return $teleIn;
    }
}
```

#### `telegram_channel_masuk()`
Ambil Telegram channel ID untuk order masuk.

```php
if (!function_exists('telegram_channel_masuk')) {
    function telegram_channel_masuk()
    {
        $model = new notifications_setting;
        $data = $model::first();
        $channel_masuk = $data ? $data->telegram_channel_masuk : NULL;
        return $channel_masuk;
    }
}
```

#### `telegram_channel_selesai()`
Ambil Telegram channel ID untuk order selesai.

```php
if (!function_exists('telegram_channel_selesai')) {
    function telegram_channel_selesai()
    {
        $model = new notifications_setting;
        $data = $model::first();
        $channel_selesai = $data ? $data->telegram_channel_selesai : NULL;
        return $channel_selesai;
    }
}
```

---

### 7.5 WhatsApp Notification Functions

#### `getTokenWhatsapp()`
Ambil WhatsApp API token dari Kirimwa.id.

```php
if (!function_exists('getTokenWhatsapp')) {
    function getTokenWhatsapp()
    {
        $model = new notifications_setting;
        $data = $model::first();
        $channel_selesai = $data ? $data->wa_token : NULL;
        return $channel_selesai;
    }
}
```

#### `notificationWhatsapp($token, $waphone, $pesan)`
Kirim pesan WhatsApp via Kirimwa.id API.

```php
if (!function_exists('notificationWhatsapp')) {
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
                'message' => 'WhatsApp Error: Device ID tidak ditemukan di database'
            ];
        }

        $apiURL = 'https://api.kirimwa.id/v1/messages';
        try {
            $client = new \GuzzleHttp\Client([
                'timeout' => 10,
                'connect_timeout' => 5
            ]);
            
            $response = $client->request('POST', $apiURL, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json'
                ],
                'body' => json_encode([
                    'message' => $pesan,
                    'phone_number' => $formattedPhone,
                    'message_type' => 'text',
                    'device_id' => $deviceId
                ]),
                'timeout' => 10
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = json_decode($response->getBody(), true);
            
            \Log::info('WhatsApp sent successfully to ' . $formattedPhone);
            
            return [
                'status' => 'success',
                'code' => $statusCode,
                'message' => 'WhatsApp berhasil dikirim ke ' . $formattedPhone,
                'response' => $responseBody
            ];

        } catch (\Exception $e) {
            \Log::error('WhatsApp Error: ' . $e->getMessage(), [
                'phone' => $formattedPhone,
                'error' => $e->getMessage()
            ]);
            
            return [
                'status' => 'error',
                'message' => 'WhatsApp Error: ' . $e->getMessage(),
                'phone' => $formattedPhone
            ];
        }
    }
}

// Usage
$result = notificationWhatsapp(
    'your_token',
    '082123456789',
    'Order sudah selesai! Silakan ambil order Anda'
);

if ($result['status'] === 'success') {
    echo "WhatsApp berhasil dikirim";
} else {
    echo "Error: " . $result['message'];
}
```

**Penjelasan:**
- Format nomor telepon ke format internasional (62...)
- Ambil device_id dari database
- Gunakan Guzzle HTTP client untuk POST request
- Wrap response dalam array dengan status dan message
- Log error untuk debugging

---

### 7.6 Invoice PDF Functions

#### `generateInvoicePDF($transaksi_id)`
Generate invoice sebagai file PDF.

```php
if (!function_exists('generateInvoicePDF')) {
    function generateInvoicePDF($transaksi_id)
    {
        try {
            $invoice = transaksi::with('price')
                ->where('id', $transaksi_id)
                ->get();

            $data = transaksi::with('customers','user')
                ->where('id', $transaksi_id)
                ->first();

            if (!$data) {
                return [
                    'status' => 'error',
                    'message' => 'Transaksi tidak ditemukan'
                ];
            }

            // Generate PDF
            $pdf = \PDF::loadView(
                'karyawan.laporan.cetak',
                compact('invoice','data')
            )->setPaper('a4', 'landscape');

            // Simpan ke temporary storage
            $fileName = 'invoice_' . $data->invoice . '_' . time() . '.pdf';
            $filePath = storage_path('app/temp/' . $fileName);
            
            // Buat folder temp jika belum ada
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            $pdf->save($filePath);

            return [
                'status' => 'success',
                'file_path' => $filePath,
                'file_name' => $fileName
            ];

        } catch (\Exception $e) {
            \Log::error('Error generating invoice PDF: ' . $e->getMessage());
            return [
                'status' => 'error',
                'message' => 'Error generating PDF: ' . $e->getMessage()
            ];
        }
    }
}
```

---

## 8. API Integrations

### 8.1 Kirimwa.id WhatsApp API

**Website:** https://kirimwa.id  
**Purpose:** Mengirim pesan WhatsApp otomatis ke customer  
**Authentication:** Bearer Token  

#### Setup

1. **Register di Kirimwa.id**
   - Buat account di https://kirimwa.id
   - Generate API token

2. **Connect WhatsApp Device**
   - Setup WhatsApp device di dashboard Kirimwa
   - Dapatkan `Device ID`

3. **Konfigurasi di Aplikasi**
   - Admin > Settings > Notifications
   - Isi `WhatsApp Token` (dari Kirimwa dashboard)
   - Isi `WhatsApp Device ID` (dari WhatsApp device yang connected)
   - Enable "WhatsApp Order Selesai" checkbox

#### Implementasi

Mengirim WhatsApp ketika order selesai:

```php
// Di PelayananController atau Job
$waToken = getTokenWhatsapp(); // Ambil dari database
$waPhone = $customer->no_telp; // Nomor customer
$message = 'Order Anda sudah selesai! Invoice: ' . $order->invoice;

$result = notificationWhatsapp($waToken, $waPhone, $message);

if ($result['status'] === 'success') {
    \Log::info('WhatsApp sent to customer');
} else {
    \Log::error('WhatsApp failed: ' . $result['message']);
}
```

#### Response Format

**Success:**
```json
{
    "status": "success",
    "code": 200,
    "message": "WhatsApp berhasil dikirim ke 628123456789",
    "response": {
        "status": "success",
        "data": {
            "id": "msg_123456",
            "status": "sent"
        }
    }
}
```

**Error:**
```json
{
    "status": "error",
    "message": "WhatsApp Error: Device ID tidak ditemukan di database",
    "phone": "628123456789"
}
```

#### Common Issues

| Issue | Solusi |
|-------|--------|
| Device ID tidak ditemukan | Masuk Settings > Notifications, isi Device ID dari Kirimwa dashboard |
| Token invalid | Check token di Kirimwa.id, paste yang benar di Settings |
| Phone format error | Pastikan format: 628123456789 atau 0812345678 (otomatis di-convert) |
| Timeout error | Kirimwa API slow, check device status di dashboard |

---

### 8.2 SMTP Email

**Purpose:** Mengirim email invoice dan notifikasi ke customer

#### Configuration

File: [config/mail.php](config/mail.php) dan [.env](.env)

```php
// .env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com          // atau service lain
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@laundry.com
MAIL_FROM_NAME="Laundry App"
```

#### Implementasi

1. **Buat Mailable Class**

```php
<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->view('emails.order-notification')
                    ->subject('Order Baru: ' . $this->order->invoice);
    }
}
```

2. **Create Email Template**

```blade
{{-- resources/views/emails/order-notification.blade.php --}}
@component('mail::message')
# Order Baru Masuk

Halo,

Order baru telah masuk ke sistem:

**Nomor Invoice:** {{ $order->invoice }}
**Nama Customer:** {{ $order->customer }}
**Jenis Pakaian:** {{ $order->price->jenis }}
**Berat:** {{ $order->kg }} kg
**Total Harga:** Rp {{ number_format($order->harga_akhir, 0, ',', '.') }}

@component('mail::button', ['url' => url('invoice-customer/' . $order->invoice)])
Lihat Invoice
@endcomponent

Terima kasih,
{{ config('app.name') }}
@endcomponent
```

3. **Send Email dari Controller/Job**

```php
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderNotification;

Mail::to($customer->email)->send(new OrderNotification($order));
```

#### Queue Job untuk Email

Agar email tidak memblokir request, gunakan Queue:

```php
// Di PelayananController
if (setNotificationEmail(1) == 1) {
    $data = [ /* email data */ ];
    dispatch(new OrderCustomerJob($data));
}

// app/Jobs/OrderCustomerJob.php
class OrderCustomerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private $data) {}

    public function handle()
    {
        Mail::to($this->data['email'])->send(
            new OrderMail($this->data)
        );
    }
}
```

#### Common Issues

| Issue | Solusi |
|-------|--------|
| "Unable to send email" | Check SMTP credentials di .env |
| "530 authentication failed" | Pastikan password benar, untuk Gmail gunakan App Password |
| Email tidak terkirim | Check `storage/logs/laravel.log` untuk error messages |
| Email masuk spam | Setup SPF, DKIM, DMARC records di domain |

---

### 8.3 Telegram Bot API

**Purpose:** Mengirim notifikasi order ke Telegram channel

#### Setup

1. **Buat Bot Telegram**
   - Chat dengan @BotFather di Telegram
   - Buat bot baru, dapatkan `Bot Token`

2. **Setup Channel**
   - Buat public channel
   - Add bot ke channel sebagai admin
   - Dapatkan channel ID (@channel_name atau -100xxxxx)

3. **Konfigurasi di Aplikasi**
   - Admin > Settings > Notifications
   - Enable "Telegram Order Masuk" dan "Telegram Order Selesai"
   - Isi Telegram Channel ID (format: @channel_name)

#### Implementasi

Di [app/Helpers/Model.php](app/Helpers/Model.php):

```php
// Get telegram settings
function telegram_channel_masuk() {
    $model = new notifications_setting;
    $data = $model::first();
    return $data ? $data->telegram_channel_masuk : NULL;
}

function telegram_channel_selesai() {
    $model = new notifications_setting;
    $data = $model::first();
    return $data ? $data->telegram_channel_selesai : NULL;
}

// Send message ke Telegram
function sendTelegramMessage($channelId, $message, $botToken) {
    $apiURL = 'https://api.telegram.org/bot' . $botToken . '/sendMessage';
    
    try {
        $client = new \GuzzleHttp\Client();
        $response = $client->post($apiURL, [
            'form_params' => [
                'chat_id' => $channelId,
                'text' => $message,
                'parse_mode' => 'HTML'
            ]
        ]);
        
        return json_decode($response->getBody(), true);
    } catch (\Exception $e) {
        \Log::error('Telegram Error: ' . $e->getMessage());
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}
```

Menggunakan Telegram Notification:

```php
// Di Transaksi model
public function routeNotificationForTelegram()
{
    return telegram_channel_masuk();
}

// Di Controller
if (setNotificationTelegramIn(1) == 1) {
    $order->notify(new OrderMasuk());
}

// app/Notifications/OrderMasuk.php
class OrderMasuk extends Notification
{
    public function via($notifiable)
    {
        return ['telegram'];
    }

    public function toTelegram($notifiable)
    {
        $message = "📦 Order Baru!\n";
        $message .= "Invoice: " . $notifiable->invoice . "\n";
        $message .= "Customer: " . $notifiable->customer . "\n";
        $message .= "Total: Rp " . number_format($notifiable->harga_akhir, 0, ',', '.');
        
        return $message;
    }
}
```

#### Common Issues

| Issue | Solusi |
|-------|--------|
| Bot tidak reply | Check bot token di Telegram settings |
| Message tidak terkirim ke channel | Pastikan bot adalah admin di channel |
| "Chat not found" | Check channel ID format (@channel_name atau -100xxxxx) |

---

## 9. Views & Blade Templates

### Template Structure

```
resources/views/
├── layouts/
│   ├── backend.blade.php    # Master layout untuk dashboard
│   └── frontend.blade.php   # Master layout untuk landing page
├── modul_admin/             # Admin views
│   ├── pengguna/            # Karyawan & Admin management
│   ├── transaksi/           # Transaksi management
│   ├── laundri/             # Harga management
│   ├── finance/             # Finance dashboard
│   ├── setting/             # Settings
│   └── dokumentasi/         # Documentation
├── karyawan/                # Employee views
│   ├── transaksi/           # Order management
│   ├── laporan/             # Reports
│   └── pelanggan/           # Customer management
├── auth/                    # Authentication
│   ├── login.blade.php
│   └── register.blade.php
├── emails/                  # Email templates
│   └── order-notification.blade.php
└── errors/                  # Error pages
    ├── 404.blade.php
    └── 500.blade.php
```

### Key Blade Files

#### Backend Master Layout
[resources/views/layouts/backend.blade.php](resources/views/layouts/backend.blade.php)

Master template untuk semua dashboard page dengan:
- Header dengan user info
- Sidebar navigation
- Footer
- CSS/JS assets

#### Admin Dashboard
[resources/views/modul_admin/index.blade.php](resources/views/modul_admin/index.blade.php)

Dashboard utama dengan:
- Statistics cards
- Income chart
- Recent transactions table
- Top metrics

#### Transaksi List
[resources/views/modul_admin/transaksi/index.blade.php](resources/views/modul_admin/transaksi/index.blade.php)

Tabel semua transaksi dengan:
- Filter by karyawan
- Sorting
- View invoice button

#### Finance Dashboard
[resources/views/modul_admin/finance/index.blade.php](resources/views/modul_admin/finance/index.blade.php)

Dashboard finansial dengan:
- Income statistics (hari, bulan, tahun)
- Monthly chart
- KG metrics
- Branch comparison

#### Settings
[resources/views/modul_admin/setting/index.blade.php](resources/views/modul_admin/setting/index.blade.php)

Form untuk:
- Page settings (judul, tentang, social media)
- Theme selection
- Target laundry
- Bank account
- Notification settings (Email, Telegram, WhatsApp)

---

## 10. Konfigurasi & Environment

### File .env

```dotenv
# App
APP_NAME=LaundryApp
APP_ENV=local
APP_KEY=base64:xxxxx
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=

# Mail
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@laundry.com
MAIL_FROM_NAME="Laundry App"

# Cache & Session
CACHE_DRIVER=file
SESSION_DRIVER=file

# Queue
QUEUE_CONNECTION=sync  # 'sync' untuk development, 'redis' untuk production

# Logging
LOG_CHANNEL=stack
```

### Config Files

#### [config/app.php](config/app.php)
- Application name, timezone, locale
- Service providers

#### [config/database.php](config/database.php)
- Database connections
- Default connection

#### [config/mail.php](config/mail.php)
- SMTP settings
- From address

#### [config/permission.php](config/permission.php)
- Spatie permission settings
- Table names

---

## 11. Installation & Setup

### Requirements

- PHP 8.0+
- MySQL 5.7+
- Composer
- Node.js & NPM

### Step-by-Step Installation

#### 1. Clone Repository

```bash
git clone https://github.com/andes2912/laundry.git
cd laundry
```

#### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install NPM packages
npm install

# Compile frontend assets
npm run dev  # Development
npm run production  # Production
```

#### 3. Setup Environment

```bash
# Copy .env.example ke .env
cp .env.example .env

# Generate app key
php artisan key:generate
```

#### 4. Configure Database

Edit `.env`:
```dotenv
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=
```

Buat database:
```bash
mysql -u root -p
> CREATE DATABASE laundry_db;
> EXIT;
```

#### 5. Run Migrations & Seeders

```bash
# Run migrations
php artisan migrate

# Seed default data
php artisan migrate --seed
```

#### 6. Create Storage Link

```bash
php artisan storage:link
```

Ini membuat symbolic link dari `storage/app` ke `public/storage` untuk akses file dari web.

#### 7. Create Admin User

```bash
php artisan create:admin
```

Follow interactive prompts:
- Email
- Password
- Name
- Cabang (branch name)

#### 8. Setup Queue

Untuk menjalankan background jobs (email, notifications):

```bash
# Development
php artisan queue:listen

# Production (menggunakan Supervisor)
# Lihat Supervisor configuration
```

#### 9. Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

#### 10. Start Development Server

```bash
php artisan serve
```

Buka `http://localhost:8000` di browser.

### Production Deployment

#### Deployment Steps

1. **Server Setup**
   ```bash
   # SSH ke server
   # Setup PHP 8.0, MySQL, Nginx
   ```

2. **Clone & Install**
   ```bash
   git clone https://github.com/andes2912/laundry.git /var/www/laundry
   cd /var/www/laundry
   composer install --optimize-autoloader --no-dev
   npm install && npm run production
   ```

3. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   # Edit .env dengan production config
   ```

4. **Database**
   ```bash
   php artisan migrate --force
   php artisan migrate --seed --force
   ```

5. **Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/laundry
   sudo chmod -R 755 /var/www/laundry
   sudo chmod -R 777 /var/www/laundry/storage
   sudo chmod -R 777 /var/www/laundry/bootstrap/cache
   ```

6. **Queue Worker (Supervisor)**

   File: `/etc/supervisor/conf.d/laundry-worker.conf`
   ```ini
   [program:laundry-worker]
   process_name=%(program_name)s_%(process_num)02d
   command=php /var/www/laundry/artisan queue:work redis --sleep=3 --tries=3
   autostart=true
   autorestart=true
   user=www-data
   numprocs=4
   redirect_stderr=true
   stdout_logfile=/var/www/laundry/storage/logs/worker.log
   ```

   ```bash
   sudo supervisorctl reread
   sudo supervisorctl update
   sudo supervisorctl start laundry-worker:*
   ```

7. **Nginx Configuration**

   ```nginx
   server {
       listen 80;
       server_name laundry.example.com;
       root /var/www/laundry/public;

       add_header X-Frame-Options "SAMEORIGIN" always;
       add_header X-Content-Type-Options "nosniff" always;
       add_header X-XSS-Protection "1; mode=block" always;

       index index.php;

       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location = /favicon.ico { access_log off; log_not_found off; }
       location = /robots.txt  { access_log off; log_not_found off; }

       error_page 404 /index.php;

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
               include fastcgi_params;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

8. **SSL (Let's Encrypt)**
   ```bash
   sudo certbot --nginx -d laundry.example.com
   ```

---

## 12. Troubleshooting

### Common Issues & Solutions

#### 1. "Base table or view not found"

**Error:** `Base table or view 'transaksis' not found`

**Solusi:**
```bash
php artisan migrate --fresh --seed
# atau
php artisan migrate
```

---

#### 2. "SQLSTATE[HY000]: General error"

**Error:** Database connection error

**Solusi:**
- Check .env database credentials
- Pastikan MySQL running: `mysql -u root -p`
- Pastikan database ada: `SHOW DATABASES;`

---

#### 3. "500 Internal Server Error"

**Solusi:**
```bash
# Check error log
tail -f storage/logs/laravel.log

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Set proper permissions
chmod -R 777 storage/ bootstrap/cache/
```

---

#### 4. WhatsApp tidak terkirim

**Issues:**
- Device ID tidak ditemukan
- Token invalid
- Phone number format salah

**Solusi:**
1. Pastikan Device ID sudah tersimpan di database
2. Check WhatsApp token di Settings > Notifications
3. Verify nomor telepon format: 628123456789 atau 0812345678
4. Check log: `storage/logs/laravel.log`

**Debug:**
```bash
# Test WhatsApp function
php artisan tinker
> notificationWhatsapp('token', '082123456789', 'Test message');
```

---

#### 5. Email tidak terkirim

**Issues:**
- SMTP credentials salah
- Gmail: perlu App Password bukan password biasa
- Timeout

**Solusi:**
```bash
# Test email config
php artisan tinker
> use Illuminate\Support\Facades\Mail;
> Mail::raw('Test', function($m) { $m->to('test@example.com'); });
```

**Gmail Setup:**
1. Enable 2-factor authentication
2. Generate App Password: https://myaccount.google.com/apppasswords
3. Gunakan App Password di .env, bukan password Gmail biasa

---

#### 6. Queue jobs tidak berjalan

**Issues:**
- Queue driver `sync` (langsung), bukan background
- `queue:listen` tidak running

**Solusi:**
```bash
# Development
php artisan queue:listen

# Check pending jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Flush queue
php artisan queue:flush
```

---

#### 7. "No application encryption key has been specified"

**Error:** Aplikasi tidak bisa enkripsi data

**Solusi:**
```bash
php artisan key:generate
```

---

#### 8. "Class not found"

**Error:** `Class App\Models\User not found`

**Solusi:**
```bash
# Regenerate autoload
composer dump-autoload

# Clear cache
php artisan cache:clear
```

---

#### 9. File upload tidak bekerja

**Issues:**
- Storage link tidak ada
- Permissions salah

**Solusi:**
```bash
# Create storage link
php artisan storage:link

# Fix permissions
chmod -R 775 storage/
```

---

#### 10. "CSRF token mismatch"

**Error:** Form submission gagal

**Solusi:**
- Pastikan form punya `@csrf` token:
  ```blade
  <form method="POST" action="/submit">
      @csrf
      <!-- form fields -->
  </form>
  ```

---

### Performance Optimization

#### 1. Enable Query Caching

```php
// config/database.php
'cache' => [
    'driver' => 'redis',
],
```

#### 2. Use Eager Loading

```php
// Sebelum (N+1 query)
$orders = transaksi::all();
foreach ($orders as $order) {
    echo $order->price->jenis; // Query ke tabel harga
}

// Sesudah (efficient)
$orders = transaksi::with('price')->get();
```

#### 3. Index Database

```sql
-- Add indexes untuk frequently queried columns
ALTER TABLE transaksis ADD INDEX idx_user_id (user_id);
ALTER TABLE transaksis ADD INDEX idx_customer_id (customer_id);
ALTER TABLE transaksis ADD INDEX idx_status_order (status_order);
ALTER TABLE hargas ADD INDEX idx_user_id (user_id);
```

#### 4. Cache Config

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Kesimpulan

Aplikasi Laundry adalah sistem yang komprehensif untuk mengelola operasional laundry dengan:

- **Multi-user support** (Admin, Karyawan, Customer)
- **Real-time notifications** (Email, Telegram, WhatsApp)
- **Financial tracking** dengan reports
- **Dynamic pricing** per branch
- **Queue jobs** untuk background processing
- **Role-based access control** dengan Spatie Permission

Untuk support lebih lanjut:
- Email: andridesmana29@outlook.com
- GitHub: https://github.com/andes2912/laundry

---

**Dokumentasi ini dibuat untuk versi 3.1 dengan Laravel 9.x (PHP 8.0+) pada Februari 2026.**
