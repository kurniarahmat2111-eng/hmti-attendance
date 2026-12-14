
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kegiatan - HMTI Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Manajemen Kegiatan</h2>
            <p class="text-muted">Kelola kegiatan HMTI FT UNAND</p>
        </div>

        <a href="{{ route('events.create') }}" class="btn btn-danger">
            + Tambah Kegiatan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Kegiatan</th>
                            <th>Lokasi</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($events as $index => $event)
                            <tr>
                                <td>{{ $events->firstItem() + $index }}</td>
                                <td>{{ $event->name }}</td>
                                <td>{{ $event->location ?? '-' }}</td>
                                <td>{{ $event->start_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    {{ $event->end_at ? $event->end_at->format('d-m-Y H:i') : '-' }}
                                </td>
                                <td>
                                    @if($event->status === 'open')
                                        <span class="badge bg-success">Terbuka</span>
                                    @elseif($event->status === 'closed')
                                        <span class="badge bg-secondary">Ditutup</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    
<div class="d-flex flex-wrap gap-1">

    <a href="{{ route('events.attendance.scanner', $event->id) }}"
       class="btn btn-sm btn-primary">
        Scan QR
    </a>

    <a href="{{ route('events.attendance.index', $event->id) }}"
       class="btn btn-sm btn-success">
        Rekap
    </a>

    <a href="{{ route('events.edit', $event->id) }}"
       class="btn btn-sm btn-warning">
        Edit
    </a>

    <form action="{{ route('events.destroy', $event->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-sm btn-danger">
            Hapus
        </button>
    </form>

</div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada kegiatan yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $events->links() }}

        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>
