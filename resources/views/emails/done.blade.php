<head>
  <title>Invoice Laundry - {{$data['invoice']}}</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<style type="text/css">
  #outlook a { padding: 0; }
  .ReadMsgBody { width: 100%; }
  .ExternalClass { width: 100%; }
  .ExternalClass * { line-height:100%; }
  body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
  table, td { border-collapse:collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
  img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
  p { display: block; margin: 13px 0; }
</style>
<style type="text/css">
  @media only screen and (max-width:480px) {
    @-ms-viewport { width:320px; }
    @viewport { width:320px; }
  }
</style>
    <link href="https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700" rel="stylesheet" type="text/css">
<style type="text/css">
    @import url(https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700);
</style>
  <style type="text/css">
  @media only screen and (min-width:480px) {
    .mj-column-per-100, * [aria-labelledby="mj-column-per-100"] { width:100%!important; }
  }
</style>
</head>
<body style="background: #F9F9F9;">

    <div style="max-width:640px;margin:0 auto;box-shadow:0px 1px 5px rgba(0,0,0,0.1);border-radius:4px;overflow:hidden">
      <!-- Header -->
      <div style="margin:0px auto;max-width:640px;background:#7289DA url(https://cdn.discordapp.com/email_assets/f0a4cc6d7aaa7bdf2a3c15a193c6d224.png) top center / cover no-repeat;">
        <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:0px;width:100%;background:#7289DA url(https://cdn.discordapp.com/email_assets/f0a4cc6d7aaa7bdf2a3c15a193c6d224.png) top center / cover no-repeat;" align="center" border="0" background="https://cdn.discordapp.com/email_assets/f0a4cc6d7aaa7bdf2a3c15a193c6d224.png">
          <tbody>
            <tr>
              <td style="text-align:center;vertical-align:top;direction:ltr;font-size:0px;padding:57px;">
                <div style="cursor:auto;color:white;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:36px;font-weight:600;line-height:36px;text-align:center;">🎉 Laundry Selesai! 🎉</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Content -->
      <div style="margin:0px auto;max-width:640px;background:#ffffff;">
        <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:0px;width:100%;background:#ffffff;" align="center" border="0">
          <tbody>
            <tr>
              <td style="text-align:center;vertical-align:top;direction:ltr;font-size:0px;padding:40px 30px;">
                <div style="vertical-align:top;display:inline-block;direction:ltr;font-size:13px;text-align:left;width:100%;">
                  <table role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                    <tbody>
                      <!-- Greeting -->
                      <tr>
                        <td style="word-break:break-word;font-size:0px;padding:0px 0px 20px;" align="left">
                          <div style="cursor:auto;color:#737F8D;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:16px;line-height:24px;text-align:left;">
                            <h2 style="font-family: Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-weight: 500;font-size: 20px;color: #4F545C;letter-spacing: 0.27px;margin: 0 0 10px 0;">Halo, {{$data['customer']}}! 👋</h2>
                            <p style="margin: 0 0 15px 0;">Kami senang memberitahukan bahwa laundry Anda sudah selesai dan siap untuk diambil! Berikut adalah detail invoice Anda:</p>
                          </div>
                        </td>
                      </tr>

                      <!-- Invoice Box -->
                      <tr>
                        <td style="padding:20px;background:#f5f5f5;border-radius:8px;border:1px solid #e0e0e0;">
                          <table role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                            <tbody>
                              <!-- Invoice Header -->
                              <tr>
                                <td colspan="2" style="padding:0 0 15px 0;border-bottom:2px solid #7289DA;">
                                  <div style="font-weight:bold;font-size:18px;color:#7289DA;">📋 INVOICE</div>
                                </td>
                              </tr>

                              <!-- Invoice Number -->
                              <tr>
                                <td style="padding:10px 0;width:50%;font-weight:bold;color:#333;">Nomor Invoice:</td>
                                <td style="padding:10px 0;width:50%;color:#666;">{{$data['invoice']}}</td>
                              </tr>

                              <!-- Customer Name -->
                              <tr>
                                <td style="padding:10px 0;font-weight:bold;color:#333;">Nama Customer:</td>
                                <td style="padding:10px 0;color:#666;">{{$data['customer']}}</td>
                              </tr>

                              <!-- Service Type -->
                              <tr>
                                <td style="padding:10px 0;font-weight:bold;color:#333;">Jenis Layanan:</td>
                                <td style="padding:10px 0;color:#666;">{{$data['jenis_laundry']}}</td>
                              </tr>

                              <!-- Transaction Date -->
                              <tr>
                                <td style="padding:10px 0;font-weight:bold;color:#333;">Tanggal Transaksi:</td>
                                <td style="padding:10px 0;color:#666;">{{\Carbon\Carbon::parse($data['tgl_transaksi'])->format('d-m-Y H:i')}}</td>
                              </tr>

                              <!-- Completion Date -->
                              <tr>
                                <td style="padding:10px 0;font-weight:bold;color:#333;">Tanggal Selesai:</td>
                                <td style="padding:10px 0;color:#666;">{{\Carbon\Carbon::parse($data['tgl_ambil'])->format('d-m-Y H:i')}}</td>
                              </tr>

                              <!-- Status -->
                              <tr>
                                <td style="padding:10px 0;font-weight:bold;color:#333;">Status Order:</td>
                                <td style="padding:10px 0;color:#27ae60;font-weight:bold;">✓ {{$data['status_order']}}</td>
                              </tr>

                              <!-- Payment Status -->
                              <tr>
                                <td style="padding:10px 0;font-weight:bold;color:#333;">Status Pembayaran:</td>
                                <td style="padding:10px 0;color:#27ae60;font-weight:bold;">✓ {{$data['status_payment']}}</td>
                              </tr>

                              <!-- Total Price -->
                              <tr style="border-top:2px solid #7289DA;">
                                <td style="padding:15px 0;font-weight:bold;font-size:16px;color:#7289DA;">TOTAL:</td>
                                <td style="padding:15px 0;font-weight:bold;font-size:16px;color:#7289DA;">
                                  Rp {{number_format($data['harga_akhir'], 0, ',', '.')}}
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                      </tr>

                      <!-- Notes -->
                      <tr>
                        <td style="word-break:break-word;font-size:0px;padding:20px 0px 10px;" align="left">
                          <div style="cursor:auto;color:#666;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:14px;line-height:20px;text-align:left;">
                            <p style="margin:0;">
                              <strong>⏰ Catatan:</strong><br>
                              Silahkan datang ke {{$data['nama_laundry']}} untuk mengambil pakaian Anda. Jangan lupa membawa bukti pembayaran/invoice ini.
                            </p>
                          </div>
                        </td>
                      </tr>

                      <!-- Contact Info -->
                      <tr>
                        <td style="word-break:break-word;font-size:0px;padding:20px 0px 0px;" align="left">
                          <div style="cursor:auto;color:#737F8D;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:14px;line-height:20px;text-align:left;">
                            <p style="font-size: 14px; margin-top: 6px; margin-bottom: 20px;">
                              Terima Kasih,<br>
                              <strong>{{$data['nama_laundry']}} Team</strong>
                            </p>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer -->
      <div style="margin:0px auto;max-width:640px;background:#f9f9f9;border-top:1px solid #e0e0e0;">
        <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:0px;width:100%;background:#f9f9f9;" align="center" border="0">
          <tbody>
            <tr>
              <td style="text-align:center;vertical-align:top;direction:ltr;font-size:0px;padding:20px;">
                <div style="vertical-align:top;display:inline-block;direction:ltr;font-size:13px;text-align:center;width:100%;">
                  <table role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                    <tbody>
                      <tr>
                        <td style="word-break:break-word;font-size:0px;padding:0px;" align="center">
                          <div style="cursor:auto;color:#99AAB5;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:12px;line-height:24px;text-align:center;">
                            <strong>{{$data['nama_laundry']}}</strong><br>
                            📍 {{$data['alamat_laundry']}}
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td style="word-break:break-word;font-size:0px;padding:10px 0 0 0;" align="center">
                          <div style="cursor:auto;color:#99AAB5;font-family:Whitney, Helvetica Neue, Helvetica, Arial, Lucida Grande, sans-serif;font-size:11px;line-height:20px;text-align:center;">
                            © 2025 {{$data['nama_laundry']}}. All rights reserved.
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

</body>