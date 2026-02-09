<?php
// Script untuk verifikasi dan update database
require __DIR__ . '/vendor/autoload.php';

$token = 'a0QhrVwwTvz+qiStGhaGHGpFjb7uuvOnax7OpcnZ7BU9yyowPBHGgI3B+poS15ts-syailendra';
$deviceId = 'laundry-app-1';

$client = new \GuzzleHttp\Client();

echo "=== STEP 3: Verifikasi Device Status ===\n\n";

try {
    $response = $client->request('GET', 'https://api.kirimwa.id/v1/devices/' . $deviceId, [
        'headers' => [
            'Authorization' => 'Bearer ' . $token
        ]
    ]);

    $deviceData = json_decode($response->getBody(), true);
    
    echo "Device Status:\n";
    echo "ID: " . $deviceData['id'] . "\n";
    echo "Status: " . $deviceData['status'] . "\n";
    echo "Phone Number: " . ($deviceData['phone_number'] ?? 'Belum ada') . "\n";
    echo "Created: " . $deviceData['created_at'] . "\n\n";
    
    if ($deviceData['status'] === 'connected') {
        echo "✅ DEVICE SUDAH CONNECTED!\n\n";
        echo "=== STEP 4: Update Database ===\n\n";
        
        // Update database
        $db = new PDO('mysql:host=127.0.0.1;dbname=coba_laundry', 'root', '');
        $stmt = $db->prepare('UPDATE notifications_settings SET wa_device_id = ? WHERE id = 1');
        $result = $stmt->execute([$deviceId]);
        
        if ($result) {
            echo "✅ Database berhasil diupdate!\n\n";
            
            // Verify
            $verify = $db->query('SELECT wa_device_id FROM notifications_settings WHERE id = 1')->fetch();
            echo "✓ wa_device_id di database: " . $verify['wa_device_id'] . "\n\n";
            
            echo "=== STEP 5: SIAP TEST PENGIRIMAN PESAN ===\n\n";
            echo "Jalankan command ini di Tinker:\n";
            echo "php artisan tinker\n\n";
            echo "Kemudian copy-paste:\n";
            echo "\$result = notificationWhatsapp(\n";
            echo "    getTokenWhatsapp(),\n";
            echo "    '62895621133056',\n";
            echo "    'Test pesan dari sistem'\n";
            echo ");\n";
            echo "dd(\$result);\n\n";
            
        } else {
            echo "❌ Gagal update database\n";
        }
        
    } else if ($deviceData['status'] === 'disconnected') {
        echo "⏳ Device masih DISCONNECTED\n";
        echo "Tunggu proses sinkronisasi selesai...\n\n";
        echo "Cara cek:\n";
        echo "1. Buka WhatsApp > Settings > Linked Devices\n";
        echo "2. Lihat status device 'laundry-app-1'\n";
        echo "3. Tunggu sampai status berubah ke 'Connected'\n";
        echo "4. Jalankan script ini lagi\n\n";
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
