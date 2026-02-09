<?php
// Script untuk reconnect device
require __DIR__ . '/vendor/autoload.php';

$token = 'a0QhrVwwTvz+qiStGhaGHGpFjb7uuvOnax7OpcnZ7BU9yyowPBHGgI3B+poS15ts-syailendra';
$deviceId = 'laundry-app-1';

$client = new \GuzzleHttp\Client();

echo "=== STEP: Reconnect Device & Dapatkan QR Code Baru ===\n\n";

try {
    // Reconnect device
    echo "1. Melakukan reconnect device...\n";
    $reconnectResponse = $client->request('POST', 'https://api.kirimwa.id/v1/reconnect', [
        'headers' => [
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json'
        ],
        'body' => json_encode([
            'device_id' => $deviceId
        ])
    ]);
    
    $reconnectBody = json_decode($reconnectResponse->getBody(), true);
    echo "✅ Reconnect berhasil!\n\n";
    
    // Tunggu sebentar
    sleep(2);
    
    // Dapatkan QR Code baru
    echo "2. Dapatkan QR Code baru...\n\n";
    $response = $client->request('GET', 'https://api.kirimwa.id/v1/qr?device_id=' . $deviceId, [
        'headers' => [
            'Authorization' => 'Bearer ' . $token
        ]
    ]);

    $responseBody = json_decode($response->getBody(), true);
    
    echo "✅ QR CODE BARU READY!\n\n";
    echo "Image URL:\n" . $responseBody['image_url'] . "\n\n";
    
    echo "=== 📱 INSTRUKSI PENTING ===\n";
    echo "JIKA ERROR: 'Tidak dapat menautkan perangkat'\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "✓ LANGKAH 1: Buka HP Anda\n";
    echo "  - Buka WhatsApp\n";
    echo "  - Buka menu Pengaturan (⋮) atau Settings\n";
    echo "  - Pilih 'Perangkat yang Ditautkan' atau 'Linked Devices'\n";
    echo "  - Klik 'Tautan Perangkat Baru' atau 'Link a Device'\n\n";
    
    echo "✓ LANGKAH 2: Scan QR Code\n";
    echo "  - Buka link ini di komputer/browser LAIN:\n";
    echo "    " . $responseBody['image_url'] . "\n";
    echo "  - Scan QR Code dengan kamera HP Anda\n";
    echo "  - Tunggu sampai selesai (10-30 detik)\n\n";
    
    echo "✓ LANGKAH 3: Tunggu Sampai Connected\n";
    echo "  - Jika berhasil, akan muncul 'Perangkat Terhubung'\n";
    echo "  - Device status akan berubah ke 'connected'\n\n";
    
    echo "❌ JIKA MASIH ERROR:\n";
    echo "  1. Tutup WhatsApp Web (web.whatsapp.com) di browser\n";
    echo "  2. Logout semua Linked Devices yang lama\n";
    echo "  3. Coba scan ulang QR Code baru\n";
    echo "  4. Pastikan koneksi internet stabil\n\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>


