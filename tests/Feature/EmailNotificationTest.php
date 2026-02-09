<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use App\Mail\DoneCustomer;

class EmailNotificationTest extends TestCase
{
    /**
     * Test kirim email notifikasi laundry selesai
     *
     * @return void
     */
    public function test_send_done_customer_email()
    {
        Mail::fake();

        $data = [
            'email' => 'customer@example.com',
            'invoice' => 'INV-2025-001',
            'customer' => 'Budi Santoso',
            'nama_laundry' => 'Laundry Jaya',
            'alamat_laundry' => 'Jl. Merdeka No.123'
        ];

        Mail::to($data['email'])->send(new DoneCustomer($data));

        Mail::assertSent(DoneCustomer::class, function ($mail) use ($data) {
            return $mail->hasTo($data['email']) &&
                $mail->hasFrom(config('mail.from.address'));
        });
    }

    /**
     * Test SMTP Connection
     *
     * @return void
     */
    public function test_smtp_connection()
    {
        $config = config('mail');

        $this->assertEquals('smtp', $config['driver']);
        $this->assertNotNull($config['host']);
        $this->assertNotNull($config['username']);
        $this->assertNotNull($config['password']);
    }
}
