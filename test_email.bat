@echo off
REM Script untuk test email SMTP di Windows

echo ================================
echo TEST EMAIL SMTP CONFIGURATION
echo ================================
echo.
echo 1. Buka PowerShell / Command Prompt
echo.
echo 2. Navigate ke folder project:
echo    cd c:\Nabil_Tampung\Percobaan UKK\latihan_ukk\Pengolahan Laundry\laundry
echo.
echo 3. Jalankan artisan tinker:
echo    php artisan tinker
echo.
echo ================================
echo TEST COMMANDS (Copy ke Tinker)
echo ================================
echo.
echo === TEST 1: BASIC MAIL SEND ===
echo Mail::raw('Test Email SMTP!', function($m) { $m->to('your_email@gmail.com'); });
echo.
echo === TEST 2: SEND WITH MAILABLE ===
echo $data = ['email' =^> 'test@example.com', 'invoice' =^> 'INV-001', 'customer' =^> 'Nama'];
echo Mail::to($data['email'])-^>send(new App\Mail\DoneCustomer($data));
echo.
echo === TEST 3: CHECK CONFIG ===
echo config('mail')
echo.
echo === TEST 4: CHECK LOG ===
echo tail -f storage\logs\laravel.log
echo.
echo ================================
echo PENTING UNTUK GMAIL
echo ================================
echo.
echo 1. Aktifkan 2-Step Verification di Google Account
echo    https://myaccount.google.com
echo.
echo 2. Generate App Password
echo    https://myaccount.google.com/apppasswords
echo.
echo 3. Pilih "Mail" dan "Windows Computer"
echo.
echo 4. Copy password yang muncul, paste ke .env:
echo    MAIL_PASSWORD=xxxx xxxx xxxx xxxx
echo.
echo 5. JANGAN gunakan password Gmail biasa!
echo.
echo ================================
echo KONFIGURASI SUDAH DITERAPKAN
echo ================================
echo.
echo File yang sudah dikonfigurasi:
echo ✓ .env (SMTP Gmail/Provider)
echo ✓ app/Mail/DoneCustomer.php (Email Template)
echo ✓ app/Jobs/DoneCustomerJob.php (Queue Job)
echo ✓ resources/views/emails/done.blade.php (Email View)
echo ✓ config/mail.php (Mail Config)
echo.
echo SETUP SELESAI! Ready to use.
echo.
pause
