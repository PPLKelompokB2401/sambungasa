<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notification->title }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FAF7F2; font-family: 'Plus Jakarta Sans', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #24181B;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #FAF7F2; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 16px; overflow: hidden; border: 1px solid #E8DFD5; box-shadow: 0 6px 24px rgba(45, 12, 18, 0.08);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #801826; padding: 24px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td>
                                        <span style="display: inline-block; background-color: rgba(255,255,255,0.18); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.35); border-radius: 8px; padding: 4px 10px; font-weight: 800; font-size: 14px; vertical-align: middle;">SA</span>
                                        <span style="color: #FFFFFF; font-size: 20px; font-weight: 800; margin-left: 8px; vertical-align: middle;">Sambung<span style="color: #E5A83B;">Asa</span></span>
                                        <span style="display: inline-block; background-color: #E5A83B; color: #2C1600; border-radius: 999px; padding: 2px 8px; font-size: 10px; font-weight: 800; margin-left: 6px; vertical-align: middle;">3T</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 32px;">
                            <div style="display: inline-block; background-color: #FDF2EE; color: #801826; border: 1px solid rgba(128,24,38,0.18); border-radius: 999px; padding: 4px 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 16px;">
                                {{ $categoryLabel }}
                            </div>

                            <h1 style="margin: 0 0 12px 0; font-size: 22px; line-height: 1.3; color: #24181B; font-weight: 800;">
                                {{ $notification->title }}
                            </h1>

                            <p style="margin: 0 0 16px 0; font-size: 14px; color: #6F6264;">
                                Halo <strong>{{ $recipient->name }}</strong>,
                            </p>

                            <div style="background-color: #FAF7F2; border-left: 4px solid #801826; border-radius: 6px; padding: 16px 18px; margin-bottom: 24px;">
                                <p style="margin: 0; font-size: 15px; line-height: 1.65; color: #24181B;">
                                    {{ $notification->message }}
                                </p>
                            </div>

                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin-bottom: 24px;">
                                <tr>
                                    <td style="background-color: #E5A83B; border-radius: 999px;">
                                        <a href="{{ $actionUrl }}" style="display: inline-block; padding: 12px 26px; font-size: 14px; font-weight: 700; color: #2C1600; text-decoration: none;">
                                            Lihat Detail di SambungAsa →
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #6F6264;">
                                Waktu pencatatan: {{ ($notification->created_at ?? now())->format('d M Y, H:i') }} WIB<br>
                                Jika tombol tidak berfungsi, salin tautan berikut ke browser Anda:<br>
                                <a href="{{ $actionUrl }}" style="color: #801826; word-break: break-all;">{{ $actionUrl }}</a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #2C0A10; padding: 20px 32px; color: rgba(255,255,255,0.75); font-size: 12px; line-height: 1.5;">
                            <strong style="color: #E5A83B;">SambungAsa: Gotong Royong Pendidikan Wilayah 3T Indonesia</strong><br>
                            Email ini dikirimkan secara otomatis oleh sistem notifikasi SambungAsa. Bukan marketplace & tidak memproses transaksi uang.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
