
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi Akun HMTI Attendance</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">

    <div style="max-width: 600px; margin: auto; padding: 24px;">

        <h2 style="color: #172554;">
            HMTI Attendance
        </h2>

        <p>Halo, <strong>{{ $memberName }}</strong>.</p>

        <p>
            Akun HMTI Attendance kamu telah dibuat.
            Berikut informasi yang dapat digunakan untuk login:
        </p>

        <table style="border-collapse: collapse; width: 100%;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">Nama</td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    {{ $memberName }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">NIM</td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    {{ $nim }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    Nomor Registrasi
                </td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    {{ $registrationNumber }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    Email Login
                </td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    {{ $loginEmail }}
                </td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    Password Awal
                </td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    <strong>{{ $initialPassword }}</strong>
                </td>
            </tr>
        </table>

        <p style="margin-top: 24px;">
            <strong>Perhatian:</strong> Demi keamanan akun,
            kamu wajib mengganti password saat pertama kali login.
        </p>

        <p>
            Jaga kerahasiaan informasi login ini dan jangan
            membagikan password kepada orang lain.
        </p>

        <p>
            Salam,<br>
            <strong>Administrator HMTI</strong>
        </p>

        <hr style="border: 0; border-top: 1px solid #ddd;">

        <small style="color: #777;">
            Email ini dikirim secara otomatis oleh sistem HMTI Attendance.
        </small>

    </div>

</body>
</html>
