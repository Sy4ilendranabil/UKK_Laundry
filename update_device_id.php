<?php
echo "=== UPDATE wa_device_id via SQL ===\n\n";

$db = new PDO('mysql:host=127.0.0.1;dbname=coba_laundry', 'root', '');

// Update
$stmt = $db->prepare('UPDATE notifications_settings SET wa_device_id = ? WHERE id = 1');
$result = $stmt->execute(['laundry-app-1']);

echo "✅ UPDATE executed\n";
echo "Rows affected: " . $stmt->rowCount() . "\n\n";

// Verify
$verify = $db->query('SELECT id, wa_device_id FROM notifications_settings LIMIT 1');
if ($verify) {
    $row = $verify->fetch(PDO::FETCH_ASSOC);
    echo "Result:\n";
    echo "ID: " . ($row['id'] ?? 'NULL') . "\n";
    echo "wa_device_id: '" . ($row['wa_device_id'] ?? 'NULL') . "'\n\n";

    if (!empty($row['wa_device_id'])) {
        echo "✅ DATABASE UPDATE BERHASIL!\n\n";
        echo "=== SIAP TEST PENGIRIMAN PESAN ===\n";
        echo "Nomor tujuan: 6281217832907\n";
        echo "Jalankan di Tinker:\n";
        echo "php artisan tinker\n\n";
        echo "Kemudian:\n";
        echo "\$result = notificationWhatsapp(getTokenWhatsapp(), '6281217832907', 'Test pesan ke nomor Anda');\n";
        echo "dd(\$result);\n";
    } else {
        echo "❌ wa_device_id masih NULL\n";
    }
} else {
    echo "❌ Query gagal\n";
}
?>
