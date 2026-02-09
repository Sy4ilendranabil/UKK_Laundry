<?php
// Debug script
require __DIR__ . '/vendor/autoload.php';

echo "=== DEBUG: Cek wa_device_id di Database ===\n\n";

try {
    $db = new PDO('mysql:host=127.0.0.1;dbname=coba_laundry', 'root', '');
    
    // Check database
    $result = $db->query('SELECT id, wa_device_id, wa_token FROM notifications_settings LIMIT 1');
    $row = $result->fetch(PDO::FETCH_ASSOC);
    
    echo "Data dari database:\n";
    echo "ID: " . $row['id'] . "\n";
    echo "wa_device_id: '" . ($row['wa_device_id'] ?? 'NULL/KOSONG') . "'\n";
    echo "wa_token ada: " . (strlen($row['wa_token'] ?? '') > 0 ? 'YA' : 'TIDAK') . "\n\n";
    
    if (empty($row['wa_device_id'])) {
        echo "❌ wa_device_id KOSONG! Perlu update manual.\n\n";
        
        echo "UPDATE langsung:\n";
        $stmt = $db->prepare('UPDATE notifications_settings SET wa_device_id = ? WHERE id = 1');
        $stmt->execute(['laundry-app-1']);
        
        // Verify
        $result2 = $db->query('SELECT wa_device_id FROM notifications_settings WHERE id = 1');
        $row2 = $result2->fetch(PDO::FETCH_ASSOC);
        echo "✅ Update successful! wa_device_id sekarang: '" . $row2['wa_device_id'] . "'\n\n";
    } else {
        echo "✅ wa_device_id sudah ada: '" . $row['wa_device_id'] . "'\n\n";
    }
    
    // Test function
    echo "=== TEST: getDeviceIdWhatsapp() Function ===\n";
    
    // Include helpers
    require __DIR__ . '/app/Helpers/Model.php';
    
    $deviceIdFromFunction = getDeviceIdWhatsapp();
    echo "Device ID dari function: '" . ($deviceIdFromFunction ?? 'NULL/KOSONG') . "'\n\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
