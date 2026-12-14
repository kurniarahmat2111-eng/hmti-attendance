
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota | HMTI FT UNAND</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f3f5f9;
            color: #17243b;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #17243b;
            color: white;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 45px;
        }

        .brand-logo {
    width: 65px;
    height: 65px;
    object-fit: contain;
    flex-shrink: 0;
}

.brand h2 {
    font-size: 16px;
    letter-spacing: 1px;
    color: white;
    line-height: 1.4;
}

.brand p {
    color: #aab5c7;
    font-size: 10px;
    margin-top: 5px;
}
        .menu-title {
            color: #8e9bb0;
            font-size: 11px;
            margin-bottom: 14px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #d5dce8;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #293b59;
            color: white;
        }

        .menu a.active {
            border-left: 4px solid #d52b3f;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid #526078;
            border-radius: 8px;
            color: white;
            background: transparent;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: #d52b3f;
            border-color: #d52b3f;
        }

        .main {
            margin-left: 250px;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .topbar p {
            color: #7c8798;
            font-size: 13px;
            margin-top: 5px;
        }

        .role {
            background: #e9eef8;
            color: #17243b;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .welcome {
            background: linear-gradient(120deg, #17243b, #30476c);
            color: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "HMTI";
            position: absolute;
            right: 25px;
            bottom: -25px;
            font-size: 100px;
            font-weight: 900;
            color: rgba(255,255,255,.05);
        }

        .welcome span {
            color: #ff9ca8;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .welcome h1 {
            font-size: 27px;
            margin: 12px 0 8px;
        }

        .welcome p {
            color: #d2dbea;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(20,35,60,.04);
        }

        .stat-card .label {
            color: #7c8798;
            font-size: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            margin: 12px 0 5px;
        }

        .stat-card small {
            color: #8b96a6;
            font-size: 11px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 3px 15px rgba(20,35,60,.04);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .profile-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .profile-item span:first-child {
            color: #7c8798;
        }

        .profile-item span:last-child {
            font-weight: 600;
            text-align: right;
        }

        .status {
            display: inline-block;
            background: #e5f7ed;
            color: #16864b;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .qr-panel {
            text-align: center;
        }

        .qr-box {
            display: inline-flex;
            padding: 12px;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            margin: 10px 0 15px;
            background: white;
        }

        .qr-box svg {
            width: 180px;
            height: 180px;
        }

        .qr-panel p {
            color: #7c8798;
            font-size: 12px;
            line-height: 1.6;
        }

        .qr-name {
            font-weight: 700;
            font-size: 14px;
            color: #17243b;
            margin-bottom: 5px;
        }

        .event-item {
            padding: 15px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .event-item:last-child {
            border-bottom: none;
        }

        .event-item h4 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .event-item p {
            font-size: 12px;
            color: #7c8798;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            min-width: 500px;
        }

        th {
            background: #f5f7fa;
            color: #657187;
            text-align: left;
            padding: 13px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf0f4;
        }

        .empty {
            text-align: center;
            color: #8993a2;
            padding: 25px;
        }

        .pagination {
            margin-top: 18px;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav > div:last-child {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .pagination a,
        .pagination span {
            font-size: 12px;
        }

        @media(max-width: 1000px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-title,
            .sidebar-bottom {
                display: none;
            }

            .menu {
                display: flex;
                gap: 5px;
                overflow-x: auto;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 10px;
                font-size: 12px;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar h2 {
                font-size: 19px;
            }

            .welcome h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

@php
    $verificationUrl = url('/verify/' . $member->qr_token);

    $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
        ->size(400)
        ->errorCorrection('M')
        ->margin(4)
        ->generate($verificationUrl);
@endphp

<aside class="sidebar">

    <div class="brand">
    <img
        src="{{ asset('images/logo-hmti.webp') }}"
        alt="Logo HMTI"
        class="brand-logo"
    >

    <div>
        <h2>HMTI FT UNAND</h2>
        <p>FAKULTAS TEKNIK</p>
    </div>
</div>

    <div class="menu-title">MENU ANGGOTA</div>

    <nav class="menu">
        <a href="{{ route('member.dashboard') }}" class="active">
            ◈ Dashboard
        </a>

        <a href="#profil">
            ▣ Profil Saya
        </a>

        <a href="#kta">
            ▦ KTA Digital
        </a>

        <a href="#kegiatan">
            ▣ Kegiatan
        </a>

        <a href="#riwayat">
            ▤ Riwayat Absensi
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('logout') }}"
              onsubmit="return confirm('Apakah kamu yakin ingin logout?')">
            @csrf
            <button class="logout-btn" type="submit">
                ↪ Logout
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Dashboard Anggota</h2>
            <p>Portal informasi anggota HMTI FT UNAND</p>
        </div>

        <div class="role">MEMBER HMTI</div>
    </header>

    <section class="welcome">
        <span>HMTI FT UNIVERSITAS ANDALAS</span>

        <h1>Halo, {{ $member->name }}!</h1>

        <p>
            Selamat datang di portal anggota HMTI.
            Tetap aktif dan berkontribusi bersama HMTI!
        </p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <span class="label">Total Kehadiran</span>
            <h2>{{ $totalAttendance }}</h2>
            <small>Total kegiatan yang telah dihadiri</small>
        </div>

        <div class="stat-card">
            <span class="label">Angkatan</span>
            <h2>{{ $member->cohort_year ?? '-' }}</h2>
            <small>Tahun masuk anggota</small>
        </div>

        <div class="stat-card">
            <span class="label">Status Keanggotaan</span>
            <h2>
                <span class="status">
                    {{ ucfirst($member->membership_status) }}
                </span>
            </h2>
            <small>Status anggota HMTI</small>
        </div>

    </section>

    <section class="content-grid">

        <div class="panel" id="profil">

            <div class="panel-title">Informasi Anggota</div>

            <div class="profile-item">
                <span>Nama Lengkap</span>
                <span>{{ $member->name }}</span>
            </div>

            <div class="profile-item">
                <span>NIM</span>
                <span>{{ $member->nim }}</span>
            </div>

            <div class="profile-item">
                <span>Nomor Registrasi</span>
                <span>{{ $member->registration_number }}</span>
            </div>

            <div class="profile-item">
                <span>Email</span>
                <span>{{ $member->email ?? '-' }}</span>
            </div>

            <div class="profile-item">
                <span>Nomor HP</span>
                <span>{{ $member->phone ?? '-' }}</span>
            </div>

            <div class="profile-item">
                <span>Angkatan</span>
                <span>{{ $member->cohort_year ?? '-' }}</span>
            </div>

        </div>

        <div class="panel qr-panel" id="kta">

            <div class="panel-title">Kartu Anggota Digital</div>

            <div class="qr-name">{{ $member->name }}</div>
            <p>NIM: {{ $member->nim }}</p>

            <div class="qr-box">
                {!! $qrCode !!}
            </div>

            <p>
                QR Code ini merupakan identitas digital anggota.
                Gunakan untuk verifikasi KTA dan absensi kegiatan.
            </p>

        </div>

    </section>

    <section class="content-grid">

        <div class="panel" id="kegiatan">

            <div class="panel-title">Kegiatan Mendatang</div>

            @forelse($upcomingEvents as $event)

                <div class="event-item">
                    <h4>{{ $event->name }}</h4>

                    <p>
                        📅
                        {{ $event->start_at->format('d M Y, H:i') }}
                    </p>

                    <p>
                        📍 {{ $event->location ?? 'Lokasi belum ditentukan' }}
                    </p>
                </div>

            @empty

                <div class="empty">
                    Belum ada kegiatan mendatang.
                </div>

            @endforelse

        </div>

        <div class="panel">

            <div class="panel-title">Informasi Akun</div>

            <div class="profile-item">
                <span>Nama Akun</span>
                <span>{{ auth()->user()->name }}</span>
            </div>

            <div class="profile-item">
                <span>Email Login</span>
                <span>{{ auth()->user()->email }}</span>
            </div>

            <div class="profile-item">
                <span>Role</span>
                <span>Member</span>
            </div>

            <div class="profile-item">
                <span>Status</span>
                <span class="status">Aktif</span>
            </div>

        </div>

    </section>

    <section class="panel" id="riwayat">

        <div class="panel-title">Riwayat Absensi Kegiatan</div>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kegiatan</th>
                        <th>Waktu Kehadiran</th>
                        <th>Metode</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($attendances as $index => $attendance)

                        <tr>
                            <td>{{ $attendances->firstItem() + $index }}</td>

                            <td>
                                {{ $attendance->event->name ?? 'Kegiatan dihapus' }}
                            </td>

                            <td>
                                {{ $attendance->attended_at->format('d M Y, H:i') }}
                            </td>

                            <td>
                                {{ strtoupper($attendance->attendance_method) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="empty">
                                Belum terdapat riwayat absensi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="pagination">
            {{ $attendances->links() }}
        </div>

    </section>

</main>

</body>
</html>
