<?php
use App\Models\{Notification, User, notifications_setting, transaksi};
use PhpParser\Node\Stmt\Return_;

class Rupiah
{
    public static function getRupiah($value)
    {
        $format = "Rp " . number_format($value, 0, ',', '.');
        return $format;
    }
}

// Get Email Customer by id
if (!function_exists('email_customer')) {
    function email_customer($id = 0)
    {
        $model = new User;
        $data = $model::where('id', $id)->first();
        $email_customer = !empty($data) ? $data->email : 'Not Found';
        return $email_customer;
    }
}

// Get Nama Customer by id
if (!function_exists('namaCustomer')) {
    function namaCustomer($id = 0)
    {
        $model = new User;
        $data = $model::where('id', $id)->first();
        $name = !empty($data) ? $data->name : 'Not Found';
        return $name;
    }
}

// Setting Email Notifications
if (!function_exists('setNotificationEmail')) {
    function setNotificationEmail($id = '')
    {
        $model = new notifications_setting;
        $data = $model::where('email', $id)->first();
        $email = $data ? $data->email : 'Email Notification Aktif Tidak';
        return $email;
    }
}

// Setting Telegram Order Masuk Notifications
if (!function_exists('setNotificationTelegramIn')) {
    function setNotificationTelegramIn($id = '')
    {
        $model = new notifications_setting;
        $data = $model::where('telegram_order_masuk', $id)->first();
        $teleIn = $data ? $data->telegram_order_masuk : 'Telegram Notification Order Masuk Tidak Aktif';
        return $teleIn;
    }
}

// Setting Telegram Order Selesai Notifications
if (!function_exists('setNotificationTelegramFinish')) {
    function setNotificationTelegramFinish($id = '')
    {
        $model = new notifications_setting;
        $data = $model::where('telegram_order_selesai', $id)->first();
        $teleFininsh = $data ? $data->telegram_order_selesai : 'Telegram Notification Order Selesai Tidak Aktif';
        return $teleFininsh;
    }
}

// Get Telegram Channel untuk order masuk
if (!function_exists('telegram_channel_masuk')) {
    function telegram_channel_masuk()
    {
        $model = new notifications_setting;
        $data = $model::first();
        $channel_masuk = $data ? $data->telegram_channel_masuk : NULL;
        return $channel_masuk;
    }
}

// Get Telegram Channel untuk order selesai
if (!function_exists('telegram_channel_selesai')) {
    function telegram_channel_selesai()
    {
        $model = new notifications_setting;
        $data = $model::first();
        $channel_selesai = $data ? $data->telegram_channel_selesai : NULL;
        return $channel_selesai;
    }
}

// Setting WhatsApp Notification order selesai
if (!function_exists('setNotificationWhatsappOrderSelesai')) {
    function setNotificationWhatsappOrderSelesai($id = '')
    {
        $model = new notifications_setting;
        $data = $model::where('wa_order_selesai', $id)->first();
        $whatsappFinish = $data ? $data->wa_order_selesai : 'WhatsApp Notification Order Selesai Tidak Aktif';
        return $whatsappFinish;
    }
}

// Get WhatsApp Notifikasi order selesai
if (!function_exists('wa_order_selesai')) {
    function wa_order_selesai()
    {
        $model = new notifications_setting;
        $data = $model::first();
        $channel_selesai = $data ? $data->wa_order_selesai : NULL;
        return $channel_selesai;
    }
}

// Get Token WhatsApp
if (!function_exists('getTokenWhatsapp')) {
    function getTokenWhatsapp()
    {
        $model = new notifications_setting;
        $data = $model::first();
        $channel_selesai = $data ? $data->wa_token : NULL;
        return $channel_selesai;
    }
}

// Notifikasi Whatsapp
if (!function_exists('notificationWhatsapp')) {
    function notificationWhatsapp($token, $waphone, $pesan)
    {
        // Format nomor telepon: hapus 0 di awal, ganti dengan 62
        $formattedPhone = $waphone;
        if (substr($waphone, 0, 1) === '0') {
            $formattedPhone = '62' . substr($waphone, 1);
        } elseif (substr($waphone, 0, 2) !== '62') {
            $formattedPhone = '62' . $waphone;
        }

        // Ambil device_id dari database
        $notifSetting = notifications_setting::first();
        $deviceId = $notifSetting ? $notifSetting->wa_device_id : null;
        
        if (!$deviceId) {
            return [
                'status' => 'error',
                'message' => 'WhatsApp Error: Device ID tidak ditemukan di database. Silakan atur device_id di Settings > Notifications',
                'phone' => $formattedPhone,
                'error' => 'Missing device_id'
            ];
        }

        $apiURL = 'https://api.kirimwa.id/v1/messages';
        try {
            $client = new \GuzzleHttp\Client([
                'timeout' => 10, // Timeout 10 detik
                'connect_timeout' => 5 // Connection timeout 5 detik
            ]);
            $response = $client->request('POST', $apiURL, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json'
                ],
                'body' => json_encode([
                    'message' => $pesan,
                    'phone_number' => $formattedPhone,
                    'message_type' => 'text',
                    'device_id' => $deviceId
                ]),
                'timeout' => 10 // Backup timeout
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = json_decode($response->getBody(), true);

            // Log success
            \Log::info('WhatsApp sent successfully to ' . $formattedPhone);
            
            return [
                'status' => 'success',
                'code' => $statusCode,
                'message' => 'WhatsApp berhasil dikirim ke ' . $formattedPhone,
                'response' => $responseBody
            ];

        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('WhatsApp Error: ' . $e->getMessage(), [
                'phone' => $formattedPhone,
                'token' => substr($token, 0, 10) . '...',
                'device_id' => $deviceId,
                'error' => $e
            ]);
            
            return [
                'status' => 'error',
                'message' => 'WhatsApp Error: ' . $e->getMessage(),
                'phone' => $formattedPhone,
                'error' => $e->getMessage()
            ];
        }
    }
}

// Generate Invoice PDF
if (!function_exists('generateInvoicePDF')) {
    function generateInvoicePDF($transaksi_id)
    {
        try {
            $invoice = transaksi::with('price')
                ->where('id', $transaksi_id)
                ->get();

            $data = transaksi::with('customers','user')
                ->where('id', $transaksi_id)
                ->first();

            if (!$data) {
                return [
                    'status' => 'error',
                    'message' => 'Transaksi tidak ditemukan'
                ];
            }

            $bank = [];
            if ($data->jenis_pembayaran === 'Transfer') {
                $bank = \App\Models\DataBank::get();
            }

            // Generate PDF
            $pdf = \PDF::loadView(
                'karyawan.laporan.cetak',
                compact('invoice','data','bank')
            )->setPaper('a4', 'landscape');

            // Simpan ke temporary storage
            $fileName = 'invoice_' . $data->invoice . '_' . time() . '.pdf';
            $filePath = storage_path('app/temp/' . $fileName);
            
            // Buat folder temp jika belum ada
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            $pdf->save($filePath);

            return [
                'status' => 'success',
                'file_path' => $filePath,
                'file_name' => $fileName
            ];

        } catch (\Exception $e) {
            \Log::error('Error generating invoice PDF: ' . $e->getMessage());
            return [
                'status' => 'error',
                'message' => 'Error generating PDF: ' . $e->getMessage()
            ];
        }
    }
}

// Send WhatsApp dengan file attachment
if (!function_exists('notificationWhatsappWithFile')) {
    function notificationWhatsappWithFile($token, $waphone, $pesan, $filePath = null)
    {
        // Format nomor telepon
        $formattedPhone = $waphone;
        if (substr($waphone, 0, 1) === '0') {
            $formattedPhone = '62' . substr($waphone, 1);
        } elseif (substr($waphone, 0, 2) !== '62') {
            $formattedPhone = '62' . $waphone;
        }

        // Ambil device_id dari database
        $notifSetting = notifications_setting::first();
        $deviceId = $notifSetting ? $notifSetting->wa_device_id : null;
        
        if (!$deviceId) {
            return [
                'status' => 'error',
                'message' => 'WhatsApp Error: Device ID tidak ditemukan',
            ];
        }

        $apiURL = 'https://api.kirimwa.id/v1/messages';
        try {
            $client = new \GuzzleHttp\Client();
            
            // Jika ada file dan file exist, coba kirim dengan file attachment
            if ($filePath && file_exists($filePath)) {
                try {
                    // Siapkan multipart form data
                    $fileHandle = fopen($filePath, 'r');
                    
                    $multipart = [
                        [
                            'name' => 'phone_number',
                            'contents' => $formattedPhone
                        ],
                        [
                            'name' => 'device_id',
                            'contents' => $deviceId
                        ],
                        [
                            'name' => 'message',
                            'contents' => $pesan
                        ],
                        [
                            'name' => 'file',
                            'contents' => $fileHandle,
                            'filename' => basename($filePath)
                        ]
                    ];

                    $response = $client->request('POST', $apiURL, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $token,
                        ],
                        'multipart' => $multipart,
                        'timeout' => 30
                    ]);

                    $statusCode = $response->getStatusCode();
                    $responseBody = json_decode($response->getBody(), true);

                    \Log::info('WhatsApp with file sent successfully to ' . $formattedPhone, [
                        'file_name' => basename($filePath),
                        'status_code' => $statusCode
                    ]);
                    
                    return [
                        'status' => 'success',
                        'code' => $statusCode,
                        'message' => 'WhatsApp dengan file berhasil dikirim',
                        'response' => $responseBody
                    ];

                } catch (\Exception $fileError) {
                    // Jika file attachment gagal, fallback ke text only
                    \Log::warning('File attachment failed, fallback to text only', [
                        'phone' => $formattedPhone,
                        'file_error' => $fileError->getMessage()
                    ]);

                    // Tambahkan pesan tentang link invoice
                    $pesan .= "\n\n📎 Invoice PDF telah disiapkan dalam sistem kami.";

                    // Kirim text saja
                    $response = $client->request('POST', $apiURL, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $token,
                            'Content-Type' => 'application/json'
                        ],
                        'body' => json_encode([
                            'message' => $pesan,
                            'phone_number' => $formattedPhone,
                            'message_type' => 'text',
                            'device_id' => $deviceId
                        ]),
                        'timeout' => 30
                    ]);

                    $statusCode = $response->getStatusCode();
                    $responseBody = json_decode($response->getBody(), true);

                    \Log::info('WhatsApp text fallback sent to ' . $formattedPhone);

                    return [
                        'status' => 'success',
                        'code' => $statusCode,
                        'message' => 'WhatsApp terkirim (text only, file attachment tidak support)',
                        'response' => $responseBody
                    ];
                }
            } else {
                // Kirim text saja
                $response = $client->request('POST', $apiURL, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json'
                    ],
                    'body' => json_encode([
                        'message' => $pesan,
                        'phone_number' => $formattedPhone,
                        'message_type' => 'text',
                        'device_id' => $deviceId
                    ]),
                    'timeout' => 30
                ]);

                $statusCode = $response->getStatusCode();
                $responseBody = json_decode($response->getBody(), true);

                \Log::info('WhatsApp sent successfully to ' . $formattedPhone);
                
                return [
                    'status' => 'success',
                    'code' => $statusCode,
                    'message' => 'WhatsApp berhasil dikirim',
                    'response' => $responseBody
                ];
            }

        } catch (\Exception $e) {
            \Log::error('WhatsApp Error: ' . $e->getMessage(), [
                'phone' => $formattedPhone,
                'device_id' => $deviceId,
                'error' => $e->getMessage(),
                'file' => basename($filePath ?? 'N/A')
            ]);
            
            return [
                'status' => 'error',
                'message' => 'WhatsApp Error: ' . $e->getMessage(),
                'phone' => $formattedPhone,
            ];
        } finally {
            // Hapus file temporary setelah dikirim
            if ($filePath && file_exists($filePath)) {
                @unlink($filePath);
            }
        }
    }
}

// Get Notifikasi
function getNotifikasi($user_id)
{
    $model = new Notification;
    $data = $model::where('user_id', $user_id)->where('is_read', 0)->orderBy('created_at', 'desc')->get();
    return $data;
}

// Send Notif
function sendNotification($id = null, $user_id = null, $kategori = null, $title = null, $body = null)
{
    $notif = new Notification;
    $notif->transaksi_id = $id ?? null;
    $notif->user_id = $user_id ?? null;
    $notif->kategori = $kategori;
    $notif->title = $title;
    $notif->body = $body;
    $notif->save();

    return $notif;
}

// Send Notif to Admin and Karyawan
function sendNotificationToAdminAndKaryawan($transaksi_id = null, $kategori = null, $title = null, $body = null)
{
    $adminUsers = User::where('auth', 'Admin')->get();
    $karyawanUsers = User::where('auth', 'Karyawan')->get();
    
    $allUsers = $adminUsers->merge($karyawanUsers);
    
    foreach($allUsers as $user) {
        sendNotification($transaksi_id, $user->id, $kategori, $title, $body);
    }
    
    return true;
}

// Send Notif to All Admin
function sendNotificationToAllAdmin($transaksi_id = null, $kategori = null, $title = null, $body = null)
{
    $adminUsers = User::where('auth', 'Admin')->get();
    
    foreach($adminUsers as $user) {
        sendNotification($transaksi_id, $user->id, $kategori, $title, $body);
    }
    
    return true;
}

// Send Notif to All Karyawan
function sendNotificationToAllKaryawan($transaksi_id = null, $kategori = null, $title = null, $body = null)
{
    $karyawanUsers = User::where('auth', 'Karyawan')->get();
    
    foreach($karyawanUsers as $user) {
        sendNotification($transaksi_id, $user->id, $kategori, $title, $body);
    }
    
    return true;
}
