<?php
// Test script untuk debug delete harga

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

use App\Models\harga;
use App\Models\transaksi;

echo "=== TEST DELETE HARGA ===\n\n";

try {
    // Ambil harga terakhir
    $lastHarga = harga::orderBy('id', 'DESC')->first();
    
    if (!$lastHarga) {
        echo "❌ Tidak ada data harga\n";
        exit;
    }
    
    echo "Harga ID: " . $lastHarga->id . "\n";
    echo "Jenis: " . $lastHarga->jenis . "\n";
    echo "Harga: " . $lastHarga->harga . "\n\n";
    
    // Cek apakah ada transaksi yang menggunakan harga ini
    $transaksiCount = transaksi::where('harga_id', $lastHarga->id)->count();
    echo "Jumlah transaksi yang menggunakan harga ini: " . $transaksiCount . "\n\n";
    
    if ($transaksiCount > 0) {
        echo "⚠️ Ada transaksi yang menggunakan harga ini!\n";
        echo "Transaksi yang menggunakan harga ini:\n";
        $transaksiList = transaksi::where('harga_id', $lastHarga->id)->get();
        foreach ($transaksiList as $t) {
            echo "  - Invoice: " . $t->invoice . " (Status: " . $t->status_order . ")\n";
        }
        echo "\n";
    }
    
    // Coba delete
    echo "Mencoba menghapus...\n";
    $result = $lastHarga->delete();
    
    if ($result) {
        echo "✅ Delete berhasil!\n";
    } else {
        echo "❌ Delete gagal (returns false)\n";
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack Trace:\n";
    echo $e->getTraceAsString();
}
?>
