<?php
// Debug script - cek wa_device_id
require __DIR__ . '/vendor/autoload.php';

echo "=== DEBUG: Cek wa_device_id Status ===\n\n";

try {
    $db = new PDO('mysql:host=127.0.0.1;dbname=coba_laundry', 'root', '');
    
    // Cek semua record di notifications_settings
    $result = $db->query('SELECT id, wa_device_id, wa_token, wa_order_selesai FROM notifications_settings');
    $rows = $result->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Total records: " . count($rows) . "\n\n";
    
    foreach ($rows as $idx => $row) {
        echo "Record #" . ($idx + 1) . ":\n";
        echo "  ID: " . $row['id'] . "\n";
        echo "  wa_device_id: '" . ($row['wa_device_id'] ?? 'NULL/KOSONG') . "'\n";
        echo "  wa_token: " . (strlen($row['wa_token'] ?? '') > 0 ? "ADA (" . strlen($row['wa_token']) . " chars)" : "KOSONG") . "\n";
        echo "  wa_order_selesai: " . ($row['wa_order_selesai'] ?? 'NULL') . "\n\n";
    }
    
    // Cek KirimWA device status
    echo "=== Cek Device Status di KirimWA ===\n\n";
    
    $token = 'a0QhrVwwTvz+qiStGhaGHGpFjb7uuvOnax7OpcnZ7BU9yyowPBHGgI3B+poS15ts-syailendra';
    $client = new \GuzzleHttp\Client();
    
    $response = $client->request('GET', 'https://api.kirimwa.id/v1/devices/laundry-app-1', [
        'headers' => [
            'Authorization' => 'Bearer ' . $token
        ]
    ]);
    
    $deviceData = json_decode($response->getBody(), true);
    echo "Device ID: " . $deviceData['id'] . "\n";
    echo "Status: " . $deviceData['status'] . "\n";
    echo "Phone: " . ($deviceData['phone_number'] ?? 'N/A') . "\n\n";
    
    if ($deviceData['status'] !== 'connected') {
        echo "⚠️ DEVICE STATUS DISCONNECTED!\n";
        echo "Perlu reconnect device...\n\n";
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
