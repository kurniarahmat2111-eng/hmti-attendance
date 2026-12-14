
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota Pengurus | HMTI FT UNAND</title>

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

        .topbar h2 { font-size: 19px; }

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

        .back-link:hover { color: #142b4a; }

        .heading { margin-bottom: 25px; }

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

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 13px;
            color: #334155;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2453a6;
            box-shadow: 0 0 0 3px rgba(36,83,166,0.1);
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .helper {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
        }

        .required { color: #dc2626; }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .checkbox-group input { width: auto; }

        .checkbox-group label {
            margin: 0;
            font-weight: normal;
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

        .btn-primary:hover { background: #1e416d; }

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
            .topbar { padding: 17px 20px; }
            .card { padding: 20px; }
            .actions { flex-direction: column; }
            .btn { text-align: center; }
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

    <a href="{{ route('admin.management-members.index') }}" class="back-link">
        ← Kembali ke Daftar Anggota Pengurus
    </a>

    <div class="heading">
        <h1>Tambah Anggota Pengurus</h1>
        <p>Masukkan data penempatan anggota dalam struktur kepengurusan.</p>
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

        <form action="{{ route('admin.management-members.store') }}" method="POST">
            @csrf

            <!-- Periode -->
            <div class="form-group">
                <label for="management_period_id">
                    Periode Kepengurusan <span class="required">*</span>
                </label>

                <select name="management_period_id" id="management_period_id" required>
                    <option value="">-- Pilih Periode --</option>

                    @foreach($periods as $period)
                        <option value="{{ $period->id }}"
                            {{ old('management_period_id', $period->is_active ? $period->id : '') == $period->id ? 'selected' : '' }}>
                            {{ $period->name }}
                            {{ $period->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>

                @error('management_period_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Anggota -->
            <div class="form-group">
                <label for="member_id">
                    Nama Anggota <span class="required">*</span>
                </label>

                <select name="member_id" id="member_id" required>
                    <option value="">-- Pilih Anggota --</option>

                    @foreach($members as $member)
                        <option value="{{ $member->id }}"
                            {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} - {{ $member->nim ?: 'NIM belum tersedia' }}
                        </option>
                    @endforeach
                </select>

                @error('member_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Unit Organisasi -->
            <div class="form-group">
                <label for="unit_category">
                    Unit Organisasi <span class="required">*</span>
                </label>

                <select name="unit_category" id="unit_category" required>
                    <option value="">-- Pilih Unit Organisasi --</option>
                    <option value="core" {{ old('unit_category') == 'core' ? 'selected' : '' }}>
                        Inti
                    </option>
                    <option value="department" {{ old('unit_category') == 'department' ? 'selected' : '' }}>
                        Departemen
                    </option>
                    <option value="bureau" {{ old('unit_category') == 'bureau' ? 'selected' : '' }}>
                        Biro
                    </option>
                </select>

                @error('unit_category')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Departemen / Biro -->
            <div class="form-group" id="department_group" style="display:none;">
                <label for="department_id">
                    Departemen / Biro <span class="required">*</span>
                </label>

                <select name="department_id" id="department_id">
                    <option value="">-- Pilih Departemen / Biro --</option>

                    @foreach($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            data-name="{{ $department->name }}"
                            {{ old('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>

                @error('department_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Jabatan -->
            <div class="form-group">
                <label for="position_id">
                    Jabatan <span class="required">*</span>
                </label>

                <select name="position_id" id="position_id" required>
                    <option value="">-- Pilih Jabatan --</option>

                    @foreach($positions as $position)
                        <option
                            value="{{ $position->id }}"
                            data-category="{{ $position->category }}"
                            {{ old('position_id') == $position->id ? 'selected' : '' }}>
                            {{ $position->name }}
                        </option>
                    @endforeach
                </select>

                @error('position_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="form-group">
                <label for="appointment_date">Tanggal Pengangkatan</label>

                <input
                    type="date"
                    name="appointment_date"
                    id="appointment_date"
                    value="{{ old('appointment_date') }}"
                >

                @error('appointment_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Status -->
            <div class="form-group">
                <div class="checkbox-group">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        {{ old('is_active', '1') ? 'checked' : '' }}
                    >

                    <label for="is_active">Anggota pengurus aktif</label>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    Simpan Anggota
                </button>

                <a href="{{ route('admin.management-members.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const unitSelect = document.getElementById('unit_category');
    const departmentGroup = document.getElementById('department_group');
    const departmentSelect = document.getElementById('department_id');
    const positionSelect = document.getElementById('position_id');

    function updateForm(resetSelection = false) {
        const category = unitSelect.value;

        if (resetSelection) {
            departmentSelect.value = '';
            positionSelect.value = '';
        }

        departmentSelect.querySelectorAll('option').forEach(option => {
            if (!option.value) return;

            const isBureau = option.dataset.name === 'Biro Rumah Tangga';

            option.hidden =
                category === 'department' ? isBureau :
                category === 'bureau' ? !isBureau :
                true;
        });

        positionSelect.querySelectorAll('option').forEach(option => {
            if (!option.value) return;

            option.hidden = option.dataset.category !== category;
        });

        if (category === 'core') {
            departmentGroup.style.display = 'none';
            departmentSelect.required = false;
            departmentSelect.value = '';
        } else if (category === 'department' || category === 'bureau') {
            departmentGroup.style.display = 'block';
            departmentSelect.required = true;

            const selected = departmentSelect.options[departmentSelect.selectedIndex];

            if (selected && selected.hidden) {
                departmentSelect.value = '';
            }
        } else {
            departmentGroup.style.display = 'none';
            departmentSelect.required = false;
            departmentSelect.value = '';
        }

        const selectedPosition = positionSelect.options[positionSelect.selectedIndex];

        if (selectedPosition && selectedPosition.hidden) {
            positionSelect.value = '';
        }
    }

    unitSelect.addEventListener('change', function () {
        updateForm(true);
    });

    updateForm(false);
});
</script>

</body>
</html>
