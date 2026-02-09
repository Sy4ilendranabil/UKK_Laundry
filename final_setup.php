<?php
// Final setup - update device_id via model
require __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== FINAL SETUP: Update wa_device_id via Model ===\n\n";

$setting = \App\Models\notifications_setting::where('id', 1)->first();

if (!$setting) {
    echo "❌ Tidak ada record di notifications_settings\n";
    exit;
}

echo "Setting ID: " . $setting->id . "\n";
echo "wa_device_id sebelum: '" . ($setting->wa_device_id ?? 'KOSONG') . "'\n";

// Update
$setting->wa_device_id = 'laundry-app-1';
$setting->save();

// Verify
$setting->refresh();
echo "wa_device_id sesudah: '" . $setting->wa_device_id . "'\n\n";

if ($setting->wa_device_id === 'laundry-app-1') {
    echo "✅ DATABASE UPDATE BERHASIL!\n\n";
    echo "=== STEP 5: TEST PENGIRIMAN PESAN ===\n\n";
    echo "Buka Tinker:\n";
    echo "php artisan tinker\n\n";
    echo "Jalankan:\n";
    echo "\$result = notificationWhatsapp(\n";
    echo "    getTokenWhatsapp(),\n";
    echo "    '62895621133056',\n";
    echo "    'Test pesan dari sistem'\n";
    echo ");\n";
    echo "dd(\$result);\n";
} else {
    echo "❌ Update gagal!\n";
}
?>
