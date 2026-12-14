
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Anggota HMTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body text-center p-4">

            <img src="{{ asset('images/logo-hmti.webp') }}"
                 alt="Logo HMTI"
                 style="width: 100px; height: 100px; object-fit: contain;">

            <h3 class="fw-bold mt-3">Verifikasi Anggota HMTI</h3>

            @if($member->membership_status === 'active')
                <span class="badge bg-success">Anggota Aktif</span>
            @else
                <span class="badge bg-danger">Anggota Tidak Aktif</span>
            @endif

            <hr>

            <h5>{{ $member->name }}</h5>
            <p class="text-muted mb-1">NIM: {{ $member->nim }}</p>
            <p class="text-muted mb-1">
                Nomor Registrasi: {{ $member->registration_number }}
            </p>
            <p class="text-muted mb-1">
                Angkatan: {{ $member->cohort_year }}
            </p>

            <hr>

            <small class="text-muted">
                HMTI Fakultas Teknik Universitas Andalas
            </small>

        </div>
    </div>
</div>

</body>
</html>
