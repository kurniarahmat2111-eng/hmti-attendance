
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - HMTI Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Anggota HMTI</h2>
            <p class="text-muted">
                Manajemen data anggota HMTI FT UNAND
            </p>
        </div>

        <a href="{{ route('members.create') }}" class="btn btn-danger">
            + Tambah Anggota
        </a>
    </div>

    <!-- PESAN SUKSES -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABEL ANGGOTA -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nomor Registrasi</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Angkatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($members as $index => $member)

                            <tr>
                                <td>
                                    {{ $members->firstItem() + $index }}
                                </td>

                                <td>{{ $member->nim }}</td>

                                <td>{{ $member->registration_number }}</td>

                                <td>{{ $member->name }}</td>

                                <td>{{ $member->email ?? '-' }}</td>

                                <td>{{ $member->phone ?? '-' }}</td>

                                <td>{{ $member->cohort_year }}</td>

                                <td>
                                    @if($member->membership_status === 'active')
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $member->membership_status }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <!-- TOMBOL KTA -->
                                        <a href="{{ route('members.kta', $member->id) }}"
                                           class="btn btn-sm btn-primary">
                                            KTA
                                        </a>

                                        <!-- TOMBOL EDIT -->
                                        <a href="{{ route('members.edit', $member->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <!-- TOMBOL HAPUS -->
                                        <form action="{{ route('members.destroy', $member->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9"
                                    class="text-center text-muted py-4">
                                    Belum ada data anggota.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <!-- PAGINATION -->
            <div class="mt-3">
                {{ $members->links() }}
            </div>

        </div>
    </div>

    <!-- KEMBALI KE DASHBOARD -->
    <div class="mt-4">
        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>
