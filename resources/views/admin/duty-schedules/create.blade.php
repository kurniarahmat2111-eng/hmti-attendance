
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Piket | HMTI FT UNAND</title>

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

        .topbar {
            background: #142b4a;
            color: white;
            padding: 22px 5%;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .topbar h2 {
            font-size: 19px;
        }

        .topbar p {
            font-size: 12px;
            color: #cbd5e1;
            margin-top: 4px;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            color: #142b4a;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .heading p {
            color: #64748b;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #334155;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 13px;
            color: #334155;
            background: white;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2453a6;
            box-shadow: 0 0 0 3px rgba(36,83,166,0.1);
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 13px 15px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            padding: 12px 19px;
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

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .topbar {
                padding: 17px 20px;
            }

            .card {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <img src="{{ asset('images/logo-hmti.webp') }}" alt="Logo HMTI">

    <div>
        <h2>HMTI FT UNAND</h2>
        <p>Sistem Informasi Himpunan Mahasiswa Teknik Industri</p>
    </div>
</header>

<main class="container">

    <a href="{{ route('admin.duty-schedules.index') }}" class="back-link">
        ← Kembali ke Daftar Jadwal Piket
    </a>

    <div class="heading">
        <h1>Tambah Jadwal Piket</h1>
        <p>Atur jadwal piket berdasarkan departemen HMTI FT UNAND.</p>
    </div>

    <section class="card">

        @if($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="info-box">
            <strong>Informasi:</strong>
            Seluruh anggota aktif departemen yang dipilih wajib melaksanakan
            piket, termasuk Kepala Departemen dan Sekretaris Departemen.
            Kehadiran setiap anggota akan dicatat secara individual.
        </div>

        <form action="{{ route('admin.duty-schedules.store') }}" method="POST">
            @csrf

            <!-- PERIODE KEPENGURUSAN -->
            <div class="form-group">
                <label for="management_period_id">
                    Periode Kepengurusan
                </label>

                <select
                    name="management_period_id"
                    id="management_period_id"
                    required
                >
                    <option value="">-- Pilih Periode --</option>

                    @foreach($periods as $period)
                        <option
                            value="{{ $period->id }}"
                            {{ old('management_period_id', $period->is_active ? $period->id : '') == $period->id ? 'selected' : '' }}
                        >
                            {{ $period->name }}
                            {{ $period->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>

                @error('management_period_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- DEPARTEMEN -->
            <div class="form-group">
                <label for="department_id">
                    Departemen yang Bertugas
                </label>

                <select
                    name="department_id"
                    id="department_id"
                    required
                >
                    <option value="">-- Pilih Departemen --</option>

                    @foreach($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            {{ old('department_id') == $department->id ? 'selected' : '' }}
                        >
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>

                @error('department_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- TANGGAL DAN STATUS -->
            <div class="form-row">

                <div class="form-group">
                    <label for="duty_date">Tanggal Piket</label>

                    <input
                        type="date"
                        name="duty_date"
                        id="duty_date"
                        value="{{ old('duty_date') }}"
                        required
                    >

                    @error('duty_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Jadwal</label>

                    <select name="status" id="status" required>
                        <option
                            value="scheduled"
                            {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}
                        >
                            Dijadwalkan
                        </option>

                        <option
                            value="completed"
                            {{ old('status') == 'completed' ? 'selected' : '' }}
                        >
                            Selesai
                        </option>

                        <option
                            value="cancelled"
                            {{ old('status') == 'cancelled' ? 'selected' : '' }}
                        >
                            Dibatalkan
                        </option>
                    </select>

                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- JAM PIKET -->
            <div class="form-row">

                <div class="form-group">
                    <label for="start_time">Jam Mulai</label>

                    <input
                        type="time"
                        name="start_time"
                        id="start_time"
                        value="{{ old('start_time') }}"
                        required
                    >

                    @error('start_time')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_time">Jam Selesai</label>

                    <input
                        type="time"
                        name="end_time"
                        id="end_time"
                        value="{{ old('end_time') }}"
                        required
                    >

                    @error('end_time')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- LOKASI -->
            <div class="form-group">
                <label for="location">Lokasi Piket</label>

                <input
                    type="text"
                    name="location"
                    id="location"
                    placeholder="Contoh: Sekretariat HMTI"
                    value="{{ old('location') }}"
                >

                @error('location')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- CATATAN -->
            <div class="form-group">
                <label for="notes">Catatan</label>

                <textarea
                    name="notes"
                    id="notes"
                    placeholder="Tambahkan catatan jika diperlukan..."
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- TOMBOL -->
            <div class="actions">

                <button type="submit" class="btn btn-primary">
                    Simpan Jadwal
                </button>

                <a
                    href="{{ route('admin.duty-schedules.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </section>

</main>

</body>
</html>
