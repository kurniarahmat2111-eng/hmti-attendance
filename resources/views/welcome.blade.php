
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMTI Attendance | FT UNAND</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #102b50;
            color: white;
            padding: 28px 18px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #345071;
            padding: 5px 5px 25px;
            margin-bottom: 25px;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 17px;
            color: white;
            line-height: 1.4;
        }

        .brand p {
            font-size: 11px;
            color: #bdcce0;
            margin-top: 5px;
        }

        .menu-title {
            color: #9fb2c9;
            font-size: 11px;
            margin: 22px 10px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            padding: 13px 12px;
            margin-bottom: 6px;
            color: #dce7f4;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a.active,
        .menu a:hover {
            background: #e63b3b;
            color: white;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
        }

        /* ADMIN PROFILE */
        .admin {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 13px;
            border: 1px solid #e5e7eb;
        }

        .admin-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .admin-info strong {
            color: #102b50;
        }

        .admin-info span {
            color: #64748b;
            font-size: 11px;
        }

        .logout-btn {
            background: #e63b3b;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #bd2525;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(110deg, #102b50, #244d78);
            padding: 30px;
            color: white;
            border-radius: 13px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "HMTI";
            position: absolute;
            right: 25px;
            bottom: -35px;
            font-size: 110px;
            font-weight: 900;
            letter-spacing: 5px;
            color: rgba(255, 255, 255, 0.07);
            pointer-events: none;
            z-index: 0;
        }

        .welcome h2,
        .welcome p {
            position: relative;
            z-index: 1;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d3e0ef;
            font-size: 14px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 11px;
            border: 1px solid #e8edf3;
        }

        .card p {
            color: #64748b;
            font-size: 13px;
        }

        .card h2 {
            font-size: 28px;
            margin: 13px 0 7px;
        }

        .card small {
            color: #94a3b8;
        }

        /* CONTENT */
        .content {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
        }

        .section {
            background: white;
            padding: 23px;
            border-radius: 11px;
            border: 1px solid #e8edf3;
        }

        .section h3 {
            margin-bottom: 20px;
            font-size: 17px;
        }

        .activity {
            padding: 15px 0;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .activity:last-child {
            border: none;
        }

        .activity span {
            display: block;
            color: #64748b;
            margin-top: 6px;
        }

        .badge {
            display: inline-block;
            background: #e9f7ee;
            color: #16834a;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            margin-top: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 1000px) {
            .content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin {
                width: 100%;
                justify-content: space-between;
            }

            .welcome {
                padding: 22px;
            }

            .card {
                padding: 16px;
            }

            .card h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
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

        <div class="menu">

            <div class="menu-title">Menu Utama</div>

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('members.index') }}"
               class="{{ request()->routeIs('members.*') ? 'active' : '' }}">
                Data Anggota
            </a>

            <!-- MENU STRUKTUR ORGANISASI -->
            <a href="{{ route('admin.organization-structure.index') }}"
               class="{{ request()->routeIs('admin.organization-structure.*') ? 'active' : '' }}">
                Struktur Organisasi
            </a>

            <div class="menu-title">Absensi</div>

            <a href="{{ route('events.index') }}"
               class="{{ request()->routeIs('events.*') ? 'active' : '' }}">
                Manajemen Kegiatan
            </a>

            <a href="{{ route('admin.duty-schedules.index') }}"
   class="{{ request()->routeIs('admin.duty-schedules.*') ? 'active' : '' }}">
    Absensi Piket
</a>

            <a href="#">
                QR Scanner
            </a>

            <div class="menu-title">Laporan</div>

            <a href="#">
                Riwayat Absensi
            </a>

            <a href="#">
                Rekapitulasi
            </a>

            <div class="menu-title">Pengaturan</div>

            <a href="#">
                Pengaturan Sistem
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">

            <div>
                <h1>Dashboard</h1>
                <p>Sistem Informasi Himpunan Mahasiswa Teknik Industri</p>
            </div>

            <div class="admin">

                <div class="admin-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator</span>
                </div>

                <form method="POST"
                      action="{{ route('logout') }}"
                      onsubmit="return confirm('Apakah kamu yakin ingin logout?')">

                    @csrf

                    <button type="submit" class="logout-btn">
                        Logout
                    </button>

                </form>

            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome">

            <h2>Selamat Datang di HMTI FT UNAND!</h2>

            <p>
                Kelola data keanggotaan dan sistem kehadiran
                Himpunan Mahasiswa Teknik Industri.
            </p>

        </section>

        <!-- STATISTICS -->
        <section class="stats">

            <div class="card">
                <p>Total Anggota Aktif</p>
                <h2>{{ $totalAnggotaAktif }}</h2>
                <small>Database keanggotaan</small>
            </div>

            <div class="card">
                <p>Total Kegiatan</p>
                <h2>{{ $totalKegiatan }}</h2>
                <small>Kegiatan terdaftar</small>
            </div>

            <div class="card">
                <p>Absensi Hari Ini</p>
                <h2>{{ $absensiHariIni }}</h2>
                <small>Catatan kehadiran</small>
            </div>

        </section>

        <!-- CONTENT -->
        <section class="content">

            <div class="section">

                <h3>Aktivitas Sistem</h3>

                <div class="activity">
                    Sistem Informasi HMTI
                    <span>
                        Platform pengelolaan kehadiran anggota.
                    </span>
                    <div class="badge">Sistem Aktif</div>
                </div>

                <div class="activity">
                    Modul Absensi Kegiatan
                    <span>
                        Pencatatan kehadiran seluruh anggota aktif.
                    </span>
                </div>

                <div class="activity">
                    Modul Absensi Piket
                    <span>
                        Pencatatan kehadiran pengurus HMTI.
                    </span>
                </div>

            </div>

            <div class="section">

                <h3>Informasi Sistem</h3>

                <div class="activity">
                    Organisasi
                    <span>
                        HMTI FT Universitas Andalas
                    </span>
                </div>

                <div class="activity">
                    Platform
                    <span>
                        Sistem Informasi HMTI FT UNAND
                    </span>
                </div>

                <div class="activity">
                    Teknologi
                    <span>
                        Laravel 12 & MySQL
                    </span>
                </div>

            </div>

        </section>

    </main>

</body>
</html>
