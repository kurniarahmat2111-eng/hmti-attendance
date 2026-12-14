
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggota Pengurus | HMTI FT UNAND</title>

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
            max-width: 1400px;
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

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #142b4a;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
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

        .btn-edit {
            background: #e8efff;
            color: #2453a6;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        .card h3 {
            color: #142b4a;
            margin-bottom: 20px;
            font-size: 17px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #475569;
            white-space: nowrap;
        }

        td { color: #334155; }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-active {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-inactive {
            background: #e2e8f0;
            color: #475569;
        }

        .badge-core {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-department {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-bureau {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .action {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .pagination { margin-top: 20px; }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination nav div:last-child {
            display: flex;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            padding: 7px 11px;
            border-radius: 5px;
            background: #f1f5f9;
            color: #334155;
            text-decoration: none;
            font-size: 12px;
        }

        .pagination span[aria-current="page"] {
            background: #142b4a;
            color: white;
        }

        .pagination svg {
            width: 15px;
            height: 15px;
        }

        @media(max-width: 600px) {
            .topbar { padding: 17px 20px; }
            .container { margin-top: 25px; }
            .card { padding: 15px; }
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

    <a href="{{ route('dashboard') }}" class="back-link">
        ← Kembali ke Dashboard
    </a>

    <div class="page-heading">
        <div>
            <h1>Manajemen Anggota Pengurus</h1>
            <p>Kelola penempatan anggota berdasarkan periode dan struktur organisasi.</p>
        </div>

        <a href="{{ route('admin.management-members.create') }}"
           class="btn btn-primary">
            + Tambah Anggota Pengurus
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <section class="card">

        <h3>Daftar Anggota Pengurus</h3>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Anggota</th>
                    <th>NIM</th>
                    <th>Periode</th>
                    <th>Unit Organisasi</th>
                    <th>Nama Unit</th>
                    <th>Jabatan</th>
                    <th>Tanggal Pengangkatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($managementMembers as $managementMember)

                    @php
                        $category = $managementMember->position->category ?? null;

                        $unitName = match($category) {
                            'core' => 'Inti',
                            'department' => 'Departemen',
                            'bureau' => 'Biro',
                            default => 'Belum dikategorikan',
                        };

                        $unitBadge = match($category) {
                            'core' => 'badge-core',
                            'department' => 'badge-department',
                            'bureau' => 'badge-bureau',
                            default => 'badge-inactive',
                        };
                    @endphp

                    <tr>
                        <td>
                            {{ $managementMembers->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $managementMember->member->name }}</strong>
                        </td>

                        <td>
                            {{ $managementMember->member->nim ?: '-' }}
                        </td>

                        <td>
                            {{ $managementMember->managementPeriod->name }}
                        </td>

                        <td>
                            <span class="badge {{ $unitBadge }}">
                                {{ $unitName }}
                            </span>
                        </td>

                        <td>
                            {{ $managementMember->department?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $managementMember->position->name }}
                        </td>

                        <td>
                            {{ $managementMember->appointment_date
                                ? $managementMember->appointment_date->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            @if($managementMember->is_active)
                                <span class="badge badge-active">Aktif</span>
                            @else
                                <span class="badge badge-inactive">Tidak Aktif</span>
                            @endif
                        </td>

                        <td>
                            <div class="action">

                                <a href="{{ route('admin.management-members.edit', $managementMember) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('admin.management-members.destroy', $managementMember) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus penempatan anggota ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="10" class="empty">
                            Belum ada anggota pengurus yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $managementMembers->links() }}
        </div>

    </section>

</main>

</body>
</html>
