
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Periode | HMTI FT UNAND</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f9;
            color: #1e293b;
        }

        header {
            background: #142b4a;
            color: white;
            padding: 20px 5%;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        header img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        header h2 {
            font-size: 19px;
        }

        header p {
            font-size: 12px;
            color: #cbd5e1;
            margin-top: 4px;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            color: #475569;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        h1 {
            color: #142b4a;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #334155;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #142b4a;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 22px 0;
        }

        .checkbox-group label {
            margin: 0;
            font-weight: normal;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-primary {
            background: #142b4a;
            color: white;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        @media(max-width: 600px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <img src="{{ asset('images/logo-hmti.webp') }}" alt="Logo HMTI">
    <div>
        <h2>HMTI FT UNAND</h2>
        <p>Sistem Informasi Himpunan Mahasiswa Teknik Industri</p>
    </div>
</header>

<main class="container">

    <a href="{{ route('admin.management-periods.index') }}" class="back">
        ← Kembali ke Daftar Periode
    </a>

    <section class="card">

        <h1>Edit Periode Kepengurusan</h1>

        <p class="subtitle">
            Perbarui informasi periode kepengurusan HMTI FT UNAND.
        </p>

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul style="padding-left: 20px; margin-top: 8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.management-periods.update', $managementPeriod) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Periode Kepengurusan</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $managementPeriod->name) }}"
                    required
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="start_date">Tanggal Mulai</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ old('start_date', $managementPeriod->start_date->format('Y-m-d')) }}"
                    required
                >
                @error('start_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="end_date">Tanggal Selesai</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ old('end_date', $managementPeriod->end_date->format('Y-m-d')) }}"
                    required
                >
                @error('end_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="checkbox-group">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $managementPeriod->is_active) ? 'checked' : '' }}
                >

                <label for="is_active">
                    Aktifkan periode ini
                </label>
            </div>

            <div class="actions">
                <a href="{{ route('admin.management-periods.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </section>

</main>

</body>
</html>
