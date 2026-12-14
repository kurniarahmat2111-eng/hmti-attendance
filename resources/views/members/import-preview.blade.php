
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Preview Impor Anggota - HMTI Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container-fluid px-4 py-5">

    {{-- HEADER --}}

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Preview Impor Anggota</h2>

            <p class="text-muted mb-0">
                Pemeriksaan data GEN 30 dan GEN 31 sebelum impor ke database.
            </p>
        </div>

        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">
            Kembali ke Data Anggota
        </a>
    </div>


    {{-- PESAN HASIL PROSES --}}

    @if(session('success'))
        <div class="alert alert-success">
            <strong>Berhasil!</strong>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <strong>Gagal!</strong>
            {{ session('error') }}
        </div>
    @endif


    {{-- KESALAHAN PEMBACAAN FILE --}}

    @if(count($fileErrors))
        <div class="alert alert-danger">
            <strong>Kesalahan pembacaan file:</strong>

            <ul class="mb-0 mt-2">
                @foreach($fileErrors as $fileError)
                    <li>{{ $fileError }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- RINGKASAN DATA --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Data Terbaca</p>
                    <h2 class="fw-bold">{{ $total }}</h2>
                    <small class="text-muted">Seluruh data Excel</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Siap Diproses</p>
                    <h2 class="fw-bold text-success">{{ $ready }}</h2>
                    <small class="text-muted">Data lolos validasi</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Perlu Diperiksa</p>
                    <h2 class="fw-bold text-danger">{{ $invalid }}</h2>
                    <small class="text-muted">Data ditunda</small>
                </div>
            </div>
        </div>

    </div>


    {{-- INFORMASI --}}

    <div class="alert alert-info">
        <strong>Informasi:</strong>

        Halaman ini menampilkan hasil pemeriksaan file Excel dan database.
        Belum ada anggota atau akun yang dibuat maupun diubah.
    </div>


    {{-- TOMBOL IMPOR --}}

    @if(
        $ready > 0 &&
        ($ready + $invalid) === $total &&
        count($fileErrors) === 0
    )

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <h5 class="fw-bold mb-3">Impor Data Anggota</h5>

                <p class="text-muted">
                    Sebanyak <strong>{{ $ready }} anggota</strong>
                    lolos validasi dan siap diimpor.
                </p>

                @if($invalid > 0)
                    <div class="alert alert-warning">
                        <strong>{{ $invalid }} anggota tidak akan diimpor.</strong>

                        Data tersebut memiliki masalah validasi, seperti
                        format email yang tidak sesuai. Anggota tersebut
                        dapat diproses kembali setelah data diperbaiki.
                    </div>
                @endif

                <div class="alert alert-warning">
                    <strong>Perhatian:</strong>

                    Pastikan backup database sudah tersedia.
                    Proses ini akan membuat akun anggota, menghubungkan
                    data anggota yang sudah ada, serta memasukkan email
                    kredensial ke antrean pengiriman.
                </div>

                <form
                    action="{{ route('members.import') }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin mengimpor {{ $ready }} anggota yang lolos validasi? Sebanyak {{ $invalid }} anggota akan dilewati.');"
                >
                    @csrf

                    <button type="submit" class="btn btn-primary">
                        Impor {{ $ready }} Anggota
                    </button>
                </form>

            </div>
        </div>

    @else

        <div class="alert alert-warning">
            <strong>Impor belum tersedia.</strong>

            Pastikan file Excel berhasil dibaca dan terdapat data
            yang lolos validasi.
        </div>

    @endif


    {{-- TABEL DATA ANGGOTA --}}

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">
                    Rincian Data Anggota
                </h5>

                <span class="text-muted small">
                    GEN 30.xlsx dan GEN 31.xlsx
                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Nama Lengkap</th>
                            <th>NIM</th>
                            <th>Email</th>
                            <th>Angkatan</th>
                            <th>Data Database</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($records as $index => $record)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>{{ $record['name'] }}</td>

                                <td>{{ $record['nim'] }}</td>

                                <td>{{ $record['email'] }}</td>

                                <td>{{ $record['cohort_year'] }}</td>

                                <td>
                                    @if($record['existing_member_id'])
                                        <span class="badge bg-info text-dark">
                                            Member ID {{ $record['existing_member_id'] }}
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            Anggota baru
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($record['status'] === 'Siap diimpor')
                                        <span class="badge bg-success">
                                            Siap
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Perlu diperiksa
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if(count($record['errors']))

                                        <ul class="mb-0 ps-3">

                                            @foreach($record['errors'] as $error)
                                                <li class="text-danger small">
                                                    {{ $error }}
                                                </li>
                                            @endforeach

                                        </ul>

                                    @else

                                        <span class="text-success small">
                                            Tidak ada masalah
                                        </span>

                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Tidak ada data yang dapat dibaca.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>


    {{-- FOOTER --}}

    <div class="mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>
