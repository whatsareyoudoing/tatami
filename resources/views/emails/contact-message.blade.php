{{-- Email memakai inline style karena banyak aplikasi email tidak membaca file CSS --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan dari Website</title>
</head>
<body style="margin: 0; padding: 24px 12px; background-color: #f4f6f5; font-family: Arial, Helvetica, sans-serif; color: #212529;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 560px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden;">
        <tr>
            <td style="background-color: #245237; padding: 20px 24px; color: #ffffff; font-size: 20px; font-weight: bold;">
                Pesan dari Website
            </td>
        </tr>
        <tr>
            <td style="padding: 24px;">
                <p style="margin: 0 0 4px; color: #6c757d; font-size: 13px;">Nama</p>
                <p style="margin: 0 0 16px;">{{ $nama }}</p>
                <p style="margin: 0 0 4px; color: #6c757d; font-size: 13px;">Email</p>
                <p style="margin: 0 0 16px;">{{ $email }}</p>
                <p style="margin: 0 0 4px; color: #6c757d; font-size: 13px;">Pesan</p>
                <p style="margin: 0 0 16px;">{!! nl2br(e($pesan)) !!}</p>
                <p style="margin: 0; color: #6c757d; font-size: 13px;">Tekan "Balas" untuk menjawab langsung ke pengirim.</p>
            </td>
        </tr>
    </table>
</body>
</html>
