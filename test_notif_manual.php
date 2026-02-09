<?php
/**
 * Test Notifikasi System
 * Jalankan: php artisan tinker < test_notif.php
 * atau: php test_notif_manual.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\{Notification, User};

echo "=== TEST NOTIFIKASI SYSTEM ===\n\n";

// 1. Hitung user admin dan karyawan
$admins = User::where('auth', 'Admin')->count();
$karyawan = User::where('auth', 'Karyawan')->count();

echo "📊 Statistik User:\n";
echo "  - Admin: {$admins}\n";
echo "  - Karyawan: {$karyawan}\n\n";

// 2. Cek dan hapus notifikasi test sebelumnya (optional)
$oldTest = Notification::where('kategori', 'test')->count();
echo "📝 Notifikasi test sebelumnya: {$oldTest}\n";

// 3. Kirim test notifikasi
echo "\n▶️  Mengirim notifikasi test ke admin dan karyawan...\n";

try {
    sendNotificationToAdminAndKaryawan(null, 'test', 'Test Notifikasi Sistem', 'Ini adalah notifikasi test untuk memastikan sistem notifikasi berfungsi dengan baik! 🎉');
    echo "✅ Notifikasi berhasil dikirim!\n\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// 4. Cek notifikasi yang baru dibuat
echo "📬 Notifikasi terbaru:\n";
$notifs = Notification::where('kategori', 'test')->latest()->limit(10)->get();

if($notifs->count() > 0) {
    foreach($notifs as $notif) {
        $user = User::find($notif->user_id);
        $status = $notif->is_read ? '✅ Dibaca' : '🔔 Belum dibaca';
        echo "  - User: {$user->name} ({$user->auth}) | Status: {$status}\n";
    }
} else {
    echo "  Tidak ada notifikasi test yang dikirim\n";
}

// 5. Summary
echo "\n=== SUMMARY ===\n";
$total_notif = Notification::where('is_read', 0)->count();
$total_notif_all = Notification::count();
echo "Total notifikasi belum dibaca: {$total_notif}\n";
echo "Total notifikasi keseluruhan: {$total_notif_all}\n\n";

echo "✨ Test selesai!\n";
echo "💡 Tip: Buka halaman admin atau karyawan dan lihat bell icon untuk notifikasi\n";
