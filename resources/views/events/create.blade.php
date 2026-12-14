
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kegiatan - HMTI Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Tambah Kegiatan</h2>
        <p class="text-muted">Masukkan informasi kegiatan HMTI FT UNAND.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('events.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kegiatan</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Seminar Nasional HMTI"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Kegiatan</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan deskripsi kegiatan">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Lokasi Kegiatan</label>
                    <input type="text"
                           name="location"
                           class="form-control"
                           value="{{ old('location') }}"
                           placeholder="Contoh: Gedung Serbaguna UNAND">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Waktu Mulai</label>
                        <input type="datetime-local"
                               name="start_at"
                               class="form-control"
                               value="{{ old('start_at') }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Waktu Selesai</label>
                        <input type="datetime-local"
                               name="end_at"
                               class="form-control"
                               value="{{ old('end_at') }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Kegiatan</label>
                    <select name="status" class="form-select" required>
                        <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>
                            Terbuka
                        </option>
                        <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>
                            Ditutup
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">
                        Simpan Kegiatan
                    </button>

                    <a href="{{ route('events.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
