
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KTA HMTI - {{ $member->name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef1f5;
            font-family: Arial, sans-serif;
        }

        .kta {
            width: 650px;
            max-width: 100%;
            margin: 50px auto;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,.12);
        }

        .kta-header {
            background: #142d50;
            color: white;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom: 6px solid #c62828;
        }

        .kta-header img {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 5px;
        }

        .kta-header h3 {
            margin: 0;
            font-size: 23px;
            font-weight: bold;
        }

        .kta-header p {
            margin: 5px 0 0;
            font-size: 13px;
        }

        .kta-body {
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .kta-info {
            flex: 1;
        }

        .kta-info h4 {
            color: #142d50;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .kta-info p {
            margin-bottom: 12px;
            font-size: 14px;
        }

        .kta-info strong {
            color: #142d50;
        }

        .qr-code {
            width: 190px;
            text-align: center;
        }

        .qr-code svg {
            width: 170px;
            height: 170px;
        }

        .qr-code p {
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
        }

        .kta-footer {
            background: #142d50;
            color: white;
            text-align: center;
            padding: 14px;
            font-size: 11px;
            letter-spacing: 1px;
        }

        @media print {
            body {
                background: white;
            }

            .kta {
                margin: 0 auto;
                box-shadow: none;
                width: 650px;
            }

            .no-print {
                display: none !important;
            }
        }

        @media (max-width: 550px) {
            .kta-body {
                flex-direction: column;
            }

            .kta-info {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="kta">

    <div class="kta-header">
        <img src="{{ asset('images/logo-hmti.webp') }}" alt="Logo HMTI">

        <div>
            <h3>HMTI FT UNAND</h3>
            <p>KARTU TANDA ANGGOTA</p>
            <p>Himpunan Mahasiswa Teknik Industri</p>
        </div>
    </div>

    <div class="kta-body">

        <div class="kta-info">
            <h4>IDENTITAS ANGGOTA</h4>

            <p>
                <strong>Nama Lengkap</strong><br>
                {{ $member->name }}
            </p>

            <p>
                <strong>NIM</strong><br>
                {{ $member->nim }}
            </p>

            <p>
                <strong>Nomor Registrasi</strong><br>
                {{ $member->registration_number }}
            </p>

            <p>
                <strong>Tahun Angkatan</strong><br>
                {{ $member->cohort_year }}
            </p>

            <p>
                <strong>Status Anggota</strong><br>
                {{ strtoupper($member->membership_status) }}
            </p>
        </div>

        <div class="qr-code">
            {!! $qrCode !!}
            <p>QR IDENTITAS ANGGOTA</p>
        </div>

    </div>

    <div class="kta-footer">
        BETTER SYSTEM THROUGH INNOVATIONS
    </div>

</div>

<div class="text-center no-print mb-5">
    <a href="{{ route('members.index') }}" class="btn btn-secondary">
        Kembali
    </a>

    <button onclick="window.print()" class="btn btn-danger">
        Cetak KTA
    </button>
</div>

</body>
</html>
