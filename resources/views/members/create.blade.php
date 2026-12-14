
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota - HMTI Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold">Tambah Anggota HMTI</h2>
        <p class="text-muted">Masukkan informasi anggota baru.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('members.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control"
                           value="{{ old('nim') }}" required>
                    @error('nim')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
    <label class="form-label">Nomor Registrasi</label>
    <input type="text"
           name="registration_number"
           class="form-control"
           value="{{ old('registration_number') }}"
           placeholder="Masukkan nomor registrasi"
           required>

    @error('registration_number')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone') }}">
                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Angkatan</label>
                    <input type="number" name="cohort_year" class="form-control"
                           value="{{ old('cohort_year') }}" min="2000" max="2100" required>
                    @error('cohort_year')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('members.index') }}"
                       class="btn btn-secondary">Kembali</a>

                    <button type="submit" class="btn btn-danger">
                        Simpan Anggota
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
