
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Absensi HMTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f4f9;
            font-family: Arial, sans-serif;
        }
        .header {
            background: #142b4a;
            color: white;
            padding: 24px;
        }
        .card {
            border: none;
            border-radius: 14px;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="container">
        <h4 class="fw-bold mb-1">HMTI Attendance</h4>
        <p class="mb-0">Rekap Absensi Kegiatan</p>
    </div>
</div>

<div class="container py-4">

    <div class="card p-4 mb-4">
        <h5 class="fw-bold">Kegiatan: {{ $event->name }}</h5>
        <p class="text-muted mb-3">
            Lokasi: {{ $event->location ?? '-' }}
        </p>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('events.attendance.scanner', $event->id) }}"
               class="btn btn-primary">
                Buka Scanner
            </a>

            <a href="{{ route('events.attendance.export', $event->id) }}"
               class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i>
                Download Excel
            </a>

            <a href="{{ route('events.index') }}"
               class="btn btn-outline-secondary">
                Kembali ke Kegiatan
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card p-4">
                <p class="text-muted mb-1">Total Hadir</p>
                <h2 class="fw-bold text-success">
                    {{ $event->attendances()->count() }}
                </h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4">
                <p class="text-muted mb-1">Total Anggota Terdaftar</p>
                <h2 class="fw-bold">
                    {{ \App\Models\Member::where('membership_status', 'active')->count() }}
                </h2>
            </div>
        </div>
    </div>

    <div class="card p-4">
        <h5 class="fw-bold mb-3">Daftar Anggota Hadir</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Anggota</th>
                        <th>Nomor Registrasi</th>
                        <th>Waktu Kehadiran</th>
                        <th>Metode</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($attendances as $index => $attendance)
                    <tr>
                        <td>{{ $attendances->firstItem() + $index }}</td>
                        <td>{{ $attendance->member->nim }}</td>
                        <td>{{ $attendance->member->name }}</td>
                        <td>{{ $attendance->member->registration_number }}</td>
                        <td>{{ $attendance->attended_at->format('d-m-Y H:i:s') }}</td>
                        <td>{{ strtoupper($attendance->attendance_method) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada anggota yang melakukan absensi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $attendances->links() }}
    </div>

</div>
</body>
</html>
