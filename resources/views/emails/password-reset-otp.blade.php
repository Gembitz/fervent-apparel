<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Pemulihan Kata Sandi</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F8FAFC; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1E293B;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #F8FAFC; padding: 40px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 520px; background-color: #FFFFFF; border-radius: 20px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                    
                    {{-- Header Branding --}}
                    <tr>
                        <td align="center" style="background-color: #1B2A4A; padding: 32px 20px;">
                            <h1 style="margin: 0; color: #FFFFFF; font-size: 22px; font-weight: 800; letter-spacing: 0.25em; text-transform: uppercase;">FERVENT</h1>
                            <span style="display: block; color: rgba(255, 255, 255, 0.6); font-size: 9px; letter-spacing: 0.4em; text-transform: uppercase; margin-top: 4px;">APPAREL</span>
                        </td>
                    </tr>

                    {{-- Body Content --}}
                    <tr>
                        <td style="padding: 36px 32px;">
                            <h2 style="margin: 0 0 12px; font-size: 18px; font-weight: 700; color: #0F172A;">Permintaan Pemulihan Kata Sandi</h2>
                            <p style="margin: 0 0 20px; font-size: 14px; line-height: 1.6; color: #475569;">
                                Halo <strong>{{ $userName }}</strong>,<br>
                                Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda. Gunakan kode OTP 6-digit berikut untuk melanjutkan:
                            </p>

                            {{-- OTP Badge Display --}}
                            <div style="background-color: #F1F5F9; border: 2px dashed #CBD5E1; border-radius: 14px; padding: 20px; text-align: center; margin: 24px 0;">
                                <span style="font-family: 'Courier New', Courier, monospace; font-size: 34px; font-weight: 800; letter-spacing: 8px; color: #1B2A4A; display: inline-block;">{{ $otp }}</span>
                                <span style="display: block; font-size: 12px; color: #64748B; margin-top: 8px; font-weight: 500;">Berlaku selama 5 menit</span>
                            </div>

                            <p style="margin: 0 0 16px; font-size: 13px; line-height: 1.6; color: #64748B;">
                                ⚠️ <strong>Penting:</strong> Jangan berikan kode OTP ini kepada siapa pun, termasuk pihak yang mengatasnamakan tim FERVENT APPAREL.
                            </p>

                            <p style="margin: 0; font-size: 12px; line-height: 1.5; color: #94A3B8;">
                                Jika Anda tidak merasa melakukan permintaan ini, silakan abaikan email ini. Akun Anda tetap aman.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #F8FAFC; padding: 20px 32px; border-top: 1px solid #E2E8F0; text-align: center;">
                            <p style="margin: 0; font-size: 11px; color: #94A3B8;">
                                &copy; {{ date('Y') }} FERVENT APPAREL. Hak Cipta Dilindungi.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>

