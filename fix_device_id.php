<?php
echo "=== FIX: Update wa_device_id ===\n\n";

$db = new PDO('mysql:host=127.0.0.1;dbname=coba_laundry', 'root', '');

$stmt = $db->prepare('UPDATE notifications_settings SET wa_device_id = ? WHERE id = 2');
$result = $stmt->execute(['laundry-app-1']);

echo "✅ Update berhasil, rows affected: " . $stmt->rowCount() . "\n\n";

// Verify
$verify = $db->query('SELECT wa_device_id FROM notifications_settings WHERE id = 2')->fetch();
echo "wa_device_id sekarang: '" . $verify['wa_device_id'] . "'\n\n";

echo "✅ DATABASE SUDAH FIXED!\n";
echo "Sekarang coba test lagi di Tinker:\n\n";
echo "\$result = notificationWhatsapp(\n";
echo "    getTokenWhatsapp(),\n";
echo "    '6288801793512',\n";
echo "    'Test pesan after fix'\n";
echo ");\n";
echo "dd(\$result);\n";
?>
