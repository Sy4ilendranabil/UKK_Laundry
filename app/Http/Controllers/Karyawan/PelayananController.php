<?php

namespace App\Http\Controllers\Karyawan;

use carbon\carbon;
use ErrorException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\AddOrderRequest;
use Illuminate\Support\Facades\Session;
use App\Models\{transaksi, User, harga, DataBank, Notification};
use App\Jobs\DoneCustomerJob;
use App\Jobs\OrderCustomerJob;
use App\Notifications\{OrderMasuk, OrderSelesai};

class PelayananController extends Controller
{

    // Halaman list order masuk
    public function index()
    {
        $order = transaksi::with('price')->where('user_id', Auth::user()->id)
            ->orderBy('id', 'DESC')->get();
        return view('karyawan.transaksi.order', compact('order'));
    }

    // Proses simpan order
    public function store(AddOrderRequest $request)
    {
        try {
            DB::beginTransaction();
            $order = new transaksi();
            $order->invoice = $request->invoice;
            $order->tgl_transaksi = Carbon::now()->parse($order->tgl_transaksi)->format('d-m-Y');
            $order->status_payment = $request->status_payment;
            $order->harga_id = $request->harga_id;
            $order->customer_id = $request->customer_id;
            $order->user_id = Auth::user()->id;
            $order->customer = namaCustomer($order->customer_id);
            $order->email_customer = email_customer($order->customer_id);
            $order->hari = $request->hari;
            $order->kg = $request->kg;
            $order->harga = $request->harga;
            $order->disc = $request->disc;
            $hitung = $order->kg * $order->harga;
            if ($request->disc != NULL) {
                $disc = ($hitung * $order->disc) / 100;
                $total = $hitung - $disc;
                $order->harga_akhir = $total;
            } else {
                $order->harga_akhir = $hitung;
            }
            $order->jenis_pembayaran = $request->jenis_pembayaran;
            $order->tgl = Carbon::now()->day;
            $order->bulan = Carbon::now()->month;
            $order->tahun = Carbon::now()->year;
            $order->save();

            if ($order) {
                // Notification untuk Admin dan Karyawan
                sendNotificationToAdminAndKaryawan($order->id, 'Order Baru', 'Order Masuk Baru', 'Order baru dari ' . $order->customer . ' sudah masuk sistem!');

                // Notification Telegram
                if (setNotificationTelegramIn(1) == 1) {
                    $order->notify(new OrderMasuk());
                }

                // Notification email
                if (setNotificationEmail(1) == 1) {
                    // Menyiapkan data Email
                    $bank = DataBank::get();
                    $jenisPakaian = harga::where('id', $order->harga_id)->first();
                    $data = array(
                        'email' => $order->email_customer,
                        'invoice' => $order->invoice,
                        'customer' => $order->customer,
                        'tgl_transaksi' => $order->tgl_transaksi,
                        'pakaian' => $jenisPakaian->jenis,
                        'berat' => $order->kg,
                        'harga' => $order->harga,
                        'harga_disc' => ($hitung * $order->disc) / 100,
                        'disc' => $order->disc,
                        'total' => $order->kg * $order->harga,
                        'harga_akhir' => $order->harga_akhir,
                        'laundry_name' => Auth::user()->nama_cabang,
                        'bank' => $bank
                    );

                    // Kirim Email
                    dispatch(new OrderCustomerJob($data));

                }
                DB::commit();
                Session::flash('success', 'Order Berhasil Ditambah !');
                return redirect('pelayanan');
            }
        } catch (ErrorException $e) {
            DB::rollback();
            throw new ErrorException($e->getMessage());
        }
    }

    // Tambah Order
    public function addorders()
    {
        $customer = User::where('karyawan_id', Auth::user()->id)->get();
        $jenisPakaian = harga::where('user_id', Auth::id())->where('status', '1')->get();

        $y = date('Y');
        $number = mt_rand(1000, 9999);
        // Nomor Form otomatis
        $newID = $number . Auth::user()->id . '' . $y;
        $tgl = date('d-m-Y');

        $cek_harga = harga::where('user_id', Auth::user()->id)->where('status', 1)->first();
        $cek_customer = User::select('id', 'karyawan_id')->where('karyawan_id', Auth::id())->count();
        return view('karyawan.transaksi.addorder', compact('customer', 'newID', 'cek_harga', 'cek_customer', 'jenisPakaian'));
    }

    // Filter List Harga
    public function listharga(Request $request)
    {
        $list_harga = harga::select('id', 'harga')
            ->where('user_id', Auth::user()->id)
            ->where('id', $request->id)
            ->get();
        $select = '';
        $select .= '
                    <div class="form-group has-success">
                    <label for="id" class="control-label">Harga</label>
                    <select id="harga" class="form-control" name="harga" value="harga">
                    ';
        foreach ($list_harga as $studi) {
            $select .= '<option value="' . $studi->harga . '">' . 'Rp. ' . number_format($studi->harga, 0, ",", ".") . '</option>';
        }
        '
                    </select>
                    </div>
                    </div>';
        return $select;
    }

    // Filter List Jumlah Hari
    public function listhari(Request $request)
    {
        $list_jenis = harga::select('id', 'hari')
            ->where('user_id', Auth::user()->id)
            ->where('id', $request->id)
            ->get();
        $select = '';
        $select .= '
                    <div class="form-group has-success">
                    <label for="id" class="control-label">Pilih Hari</label>
                    <select id="hari" class="form-control" name="hari" value="hari">
                    ';
        foreach ($list_jenis as $hari) {
            $select .= '<option value="' . $hari->hari . '">' . $hari->hari . '</option>';
        }
        '
                    </select>
                    </div>
                    </div>';
        return $select;
    }


    // Update Status Laundry
    public function updateStatusLaundry(Request $request)
    {
        $transaksi = transaksi::find($request->id);
        if ($transaksi->status_payment == 'Pending') {
            $transaksi->update([
                'status_payment' => 'Success'
            ]);

            // ✅ TAMBAHAN: Kirim WhatsApp notifikasi saat pembayaran berhasil
            if (setNotificationWhatsappOrderSelesai(1) == 1 && getTokenWhatsapp() != null) {
                try {
                    $waCustomer = $transaksi->customers->no_telp; // get nomor whatsapp customer
                    $nameCustomer = $transaksi->customers->name; // get name customer

                    if (!$waCustomer) {
                        \Log::warning('No phone number found for customer ID: ' . $transaksi->customer_id);
                    } else {
                        notificationWhatsapp(
                            getTokenWhatsapp(), // Token
                            $waCustomer, // nomor whatsapp
                            'Halo Kak ' . $nameCustomer . ' 👋 Terima kasih! Pembayaran Anda sudah kami terima. Laundry Anda sedang kami proses. Kami akan memberitahu Anda ketika sudah selesai! 😊' // pesan
                        );
                    }
                } catch (\Exception $e) {
                    \Log::error('Error sending WhatsApp payment notification: ' . $e->getMessage());
                }
            }

        } elseif ($transaksi->status_payment == 'Success') {
            if ($transaksi->status_order == 'Process') {
                $transaksi->update([
                    'status_order' => 'Done',
                    'tgl_ambil' => \Carbon\Carbon::now() // ⬅️ INI YANG DITAMBAHKAN
                ]);

                // Tambah point +1
                $points = User::where('id', $transaksi->customer_id)->firstOrFail();
                $points->point = $points->point + 1;
                $points->update();

                // Create Notifikasi
                $id = $transaksi->id;
                $user_id = $transaksi->customer_id;
                $title = 'Pakaian Selesai';
                $body = 'Pakaian Sudah Selesai dan Sudah Bisa Diambil :)';
                $kategori = 'info';
                sendNotification($id, $user_id, $kategori, $title, $body);

                // Notifikasi ke Admin dan Karyawan
                sendNotificationToAdminAndKaryawan($transaksi->id, 'Order Selesai', 'Order dari ' . $transaksi->customer . ' Telah Selesai', 'Pakaian milik ' . $transaksi->customer . ' sudah selesai diproses dan siap diambil!');

                // Cek email notif HANYA jika pembayaran sudah SUCCESS
                if (setNotificationEmail(1) == 1 && $transaksi->status_payment == 'Success') {

                    // Menyiapkan data
                    $data = array(
                        'email' => $transaksi->email_customer,
                        'invoice' => $transaksi->invoice,
                        'customer' => $transaksi->customer,
                        'nama_laundry' => Auth::user()->nama_cabang,
                        'alamat_laundry' => Auth::user()->alamat_cabang,
                        'tgl_transaksi' => $transaksi->tgl_transaksi,
                        'tgl_ambil' => $transaksi->tgl_ambil,
                        'jenis_laundry' => $transaksi->price->jenis ?? 'N/A',
                        'harga_akhir' => $transaksi->harga_akhir,
                        'status_order' => $transaksi->status_order,
                        'status_payment' => $transaksi->status_payment,
                    );

                    // Kirim Email
                    dispatch(new DoneCustomerJob($data));
                }

                // Cek status notif untuk telegram
                if (setNotificationTelegramFinish(1) == 1) {
                    $transaksi->notify(new OrderSelesai());
                }

                // Notifikasi WhatsApp
                if (setNotificationWhatsappOrderSelesai(1) == 1 && getTokenWhatsapp() != null) {
                    try {
                        $customer = $transaksi->customers;
                        if ($customer && !empty($customer->no_telp)) {
                            $waCustomer = $customer->no_telp; // get nomor whatsapp customer
                            $nameCustomer = $customer->name; // get name customer

                            // Format pesan dengan invoice dan detail pesanan
                            $jenis_laundry = $transaksi->price->jenis ?? 'N/A';
                            $pesan = "Halo Kak " . $nameCustomer . " 👋\n\n";
                            $pesan .= "📦 Laundry kamu sudah selesai dan sudah bisa diambil nih :)\n\n";
                            $pesan .= "📋 *DETAIL PESANAN*\n";
                            $pesan .= "Invoice: " . $transaksi->invoice . "\n";
                            $pesan .= "Tanggal Masuk: " . \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d-m-Y') . "\n";
                            $pesan .= "Tanggal Selesai: " . \Carbon\Carbon::parse($transaksi->tgl_ambil)->format('d-m-Y') . "\n\n";
                            $pesan .= "#  Jenis Pakaian\n";
                            $pesan .= "Jenis: " . $jenis_laundry . "\n";
                            $pesan .= "Berat: " . $transaksi->kg . " / kg\n";
                            $pesan .= "Harga: Rp " . number_format($transaksi->harga, 0, ',', '.') . " /kg\n";
                            $pesan .= "Total: Rp " . number_format($transaksi->kg * $transaksi->harga, 0, ',', '.') . "\n\n";
                            $pesan .= "*💳 Metode Pembayaran:*\n";
                            $pesan .= $transaksi->jenis_pembayaran . "\n\n";
                            $pesan .= "*💰 RINCIAN PEMBAYARAN*\n";
                            $pesan .= "Total: Rp " . number_format($transaksi->kg * $transaksi->harga, 0, ',', '.') . "\n";
                            if ($transaksi->disc > 0) {
                                $discount = ($transaksi->kg * $transaksi->harga * $transaksi->disc) / 100;
                                $pesan .= "Disc (" . $transaksi->disc . "%): -Rp " . number_format($discount, 0, ',', '.') . "\n";
                            }
                            $pesan .= "Total Bayar: Rp " . number_format($transaksi->harga_akhir, 0, ',', '.') . "\n\n";
                            $pesan .= "Terima kasih telah mempercayai kami! 😊";

                            // Generate PDF invoice
                            $pdfResult = generateInvoicePDF($transaksi->id);

                            if ($pdfResult['status'] === 'success') {
                                // Kirim dengan file attachment
                                $result = notificationWhatsappWithFile(
                                    getTokenWhatsapp(),
                                    $waCustomer,
                                    $pesan,
                                    $pdfResult['file_path']
                                );
                            } else {
                                // Kirim text saja jika PDF gagal
                                $result = notificationWhatsapp(
                                    getTokenWhatsapp(),
                                    $waCustomer,
                                    $pesan
                                );
                                \Log::warning('PDF generation failed, sending text only', ['transaksi_id' => $transaksi->id]);
                            }

                            // Log hasil pengiriman
                            \Log::info('WhatsApp notification sent for order done', [
                                'transaksi_id' => $transaksi->id,
                                'customer_id' => $customer->id,
                                'phone' => $waCustomer,
                                'status' => $result['status'] ?? 'unknown',
                                'has_pdf' => $pdfResult['status'] === 'success'
                            ]);
                        } else {
                            \Log::warning('Customer tidak ditemukan atau nomor telepon kosong', ['transaksi_id' => $transaksi->id]);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Error sending WhatsApp done notification: ' . $e->getMessage(), [
                            'transaksi_id' => $transaksi->id
                        ]);
                    }
                }

            } elseif ($transaksi->status_order == 'Done') {
                $transaksi->update([
                    'status_order' => 'Delivery'
                ]);
            }
        }

        if ($transaksi->status_payment == 'Success') {
            Session::flash('success', "Status Pembayaran Berhasil Diubah !");
        }
        if ($transaksi->status_order == 'Done' || $transaksi->status_order == 'Delivery') {
            Session::flash('success', "Status Laundry Berhasil Diubah !");
        }
    }
}
