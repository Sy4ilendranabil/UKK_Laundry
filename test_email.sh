#!/bin/bash
# Script untuk test email SMTP

echo "================================"
echo "TEST EMAIL SMTP CONFIGURATION"
echo "================================"

echo ""
echo "1. Masuk ke Tinker Mode..."
echo "Run: php artisan tinker"
echo ""
echo "2. Copy-paste perintah berikut:"
echo ""
echo "=== TEST BASIC MAIL SEND ==="
echo ""
cat << 'EOF'
Mail::raw('Test Email SMTP dari Laravel!', function($message) {
    $message->to('your_email@gmail.com')
            ->subject('Test Email');
});
EOF
echo ""
echo ""

echo "=== TEST DENGAN MAILABLE CLASS ==="
echo ""
cat << 'EOF'
$data = [
    'email' => 'customer@example.com',
    'invoice' => 'INV-2025-001',
    'customer' => 'Budi Santoso',
    'nama_laundry' => 'Laundry Jaya',
    'alamat_laundry' => 'Jl. Merdeka No.123'
];

Mail::to($data['email'])->send(new App\Mail\DoneCustomer($data));
EOF
echo ""
echo ""

echo "=== TEST QUEUE JOB ==="
echo ""
cat << 'EOF'
$data = [
    'email' => 'customer@example.com',
    'invoice' => 'INV-2025-001',
    'customer' => 'Budi Santoso',
    'nama_laundry' => 'Laundry Jaya',
    'alamat_laundry' => 'Jl. Merdeka No.123'
];

dispatch(new App\Jobs\DoneCustomerJob($data));
EOF
echo ""
echo ""

echo "=== CHECK MAIL CONFIG ==="
echo ""
cat << 'EOF'
config('mail')
EOF
echo ""
echo ""

echo "================================"
echo "TROUBLESHOOTING TIPS"
echo "================================"
echo "1. Jika 'Connection refused'"
echo "   → Check MAIL_HOST dan MAIL_PORT di .env"
echo ""
echo "2. Jika 'Authentication failed'"
echo "   → Gunakan App Password untuk Gmail (bukan password normal)"
echo "   → https://myaccount.google.com/apppasswords"
echo ""
echo "3. Lihat error detail di:"
echo "   → storage/logs/laravel.log"
echo ""
echo "4. Enable debug mode:"
echo "   → Ubah APP_DEBUG=true di .env"
echo ""
