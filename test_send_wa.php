<?php
// Test pengiriman pesan langsung
require __DIR__ . '/vendor/autoload.php';

$token = 'a0QhrVwwTvz+qiStGhaGHGpFjb7uuvOnax7OpcnZ7BU9yyowPBHGgI3B+poS15ts-syailendra';
$deviceId = 'laundry-app-1';
$phone = '6281217832907';
$message = 'Test pesan dari sistem Laundry - Sukses!';

$client = new \GuzzleHttp\Client();

echo "=== TEST PENGIRIMAN PESAN WHATSAPP ===\n\n";
echo "Device ID: $deviceId\n";
echo "Nomor tujuan: $phone\n";
echo "Pesan: $message\n\n";

try {
    $response = $client->request('POST', 'https://api.kirimwa.id/v1/messages', [
        'headers' => [
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json'
        ],
        'body' => json_encode([
            'message' => $message,
            'phone_number' => $phone,
            'message_type' => 'text',
            'device_id' => $deviceId
        ])
    ]);

    $statusCode = $response->getStatusCode();
    $responseBody = json_decode($response->getBody(), true);
    
    echo "✅ PESAN BERHASIL DIKIRIM!\n\n";
    echo "Status Code: $statusCode\n";
    echo "Response:\n";
    echo json_encode($responseBody, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";
    
    echo "Message ID: " . $responseBody['id'] . "\n";
    echo "Status: " . $responseBody['status'] . "\n";

} catch (\Exception $e) {
    echo "❌ ERROR PENGIRIMAN:\n";
    echo $e->getMessage() . "\n\n";
    
    // Parse error response
    if (method_exists($e, 'getResponse') && $e->getResponse()) {
        echo "Response Body:\n";
        echo $e->getResponse()->getBody() . "\n";
    }
}
?>
