
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadwal Piket | HMTI FT UNAND</title>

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
            max-width: 1500px;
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
            padding: 10px 14px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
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

        .btn-qr {
            background: #e0f2fe;
            color: #075985;
        }

        .btn-success {
            background: #dcfce7;
            color: #166534;
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn:disabled {
            opacity: .6;
            cursor: not-allowed;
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
            min-width: 1250px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        td {
            color: #334155;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            display: inline-block;
        }

        .badge-scheduled {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-completed {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-present {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-absent {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-neutral {
            background: #e2e8f0;
            color: #475569;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
        }

        .badge-inactive {
            background: #e2e8f0;
            color: #475569;
        }

        .attendance-summary {
            line-height: 2;
        }

        .attendance-summary strong {
            color: #142b4a;
        }

        .action {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .action form {
            display: inline-block;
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

        .pagination {
            margin-top: 20px;
        }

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

        /* MODAL QR */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .65);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 440px;
            border-radius: 14px;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        .modal-content h2 {
            color: #142b4a;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .modal-subtitle {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .qr-container {
            min-height: 230px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 15px 0;
        }

        #qrCode {
            padding: 12px;
            background: white;
        }

        #qrCode img,
        #qrCode canvas {
            display: block;
            margin: auto;
        }

        .countdown {
            font-size: 30px;
            font-weight: bold;
            color: #142b4a;
            margin: 12px 0;
        }

        .modal-status {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .modal-message {
            font-size: 13px;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: none;
        }

        .modal-message.error {
            display: block;
            background: #fee2e2;
            color: #991b1b;
        }

        .modal-message.success {
            display: block;
            background: #dcfce7;
            color: #166534;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .modal-close {
            position: absolute;
            right: 15px;
            top: 12px;
            border: none;
            background: transparent;
            font-size: 25px;
            color: #64748b;
            cursor: pointer;
        }

        @media(max-width: 600px) {
            .topbar {
                padding: 17px 20px;
            }

            .container {
                margin-top: 25px;
            }

            .card {
                padding: 15px;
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

    <a href="{{ route('dashboard') }}" class="back-link">
        &larr; Kembali ke Dashboard
    </a>

    <div class="page-heading">
        <div>
            <h1>Manajemen Jadwal Piket</h1>
            <p>Kelola jadwal dan kehadiran piket anggota HMTI FT UNAND.</p>
        </div>

        <a href="{{ route('admin.duty-schedules.create') }}"
           class="btn btn-primary">
            + Tambah Jadwal Piket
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

        <h3>Daftar Jadwal Piket</h3>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Departemen / Penugasan</th>
                    <th>Periode</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Anggota Wajib</th>
                    <th>Kehadiran</th>
                    <th>Status Jadwal</th>
                    <th>Status QR</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dutySchedules as $schedule)

                    @php
                        $eligibleMembers = collect();
                        $presentCount = 0;
                        $totalMembers = 0;
                        $absentCount = 0;

                        if ($schedule->department) {
                            $eligibleMembers = $schedule->department
                                ->managementMembers
                                ->filter(function ($member) use ($schedule) {
                                    return $member->management_period_id == $schedule->management_period_id
                                        && $member->is_active
                                        && $member->member
                                        && $member->member->membership_status === 'active';
                                });

                            $eligibleIds = $eligibleMembers->pluck('id');

                            $presentCount = $schedule->dutyAttendances
                                ->whereIn('management_member_id', $eligibleIds)
                                ->count();

                            $totalMembers = $eligibleMembers->count();

                            $absentCount = max($totalMembers - $presentCount, 0);
                        }

                        $qrSession = $schedule->attendanceSession;
                    @endphp

                    <tr>
                        <td>
                            {{ $dutySchedules->firstItem() + $loop->index }}
                        </td>

                        <td>
                            @if($schedule->department)
                                <strong>
                                    {{ $schedule->department->name }}
                                </strong>
                                <br>
                                <small>Penugasan Departemen</small>
                            @elseif($schedule->managementMember)
                                <strong>
                                    {{ $schedule->managementMember->member->name ?? 'Anggota tidak tersedia' }}
                                </strong>
                                <br>
                                <small>
                                    {{ $schedule->managementMember->position->name ?? 'Jabatan tidak tersedia' }}
                                </small>
                                <br>
                                <small>Jadwal Individu (Lama)</small>
                            @else
                                <span class="badge badge-neutral">
                                    Data penugasan tidak tersedia
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $schedule->managementPeriod->name ?? '-' }}
                        </td>

                        <td>
                            {{ $schedule->duty_date->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ substr($schedule->start_time, 0, 5) }}
                            -
                            {{ substr($schedule->end_time, 0, 5) }}
                        </td>

                        <td>
                            {{ $schedule->location ?: '-' }}
                        </td>

                        <td>
                            @if($schedule->department)
                                <strong>{{ $totalMembers }} orang</strong>
                            @else
                                <span class="badge badge-neutral">
                                    1 orang
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($schedule->department)
                                <div class="attendance-summary">
                                    <span class="badge badge-present">
                                        Hadir: {{ $presentCount }}
                                    </span>
                                    <br>
                                    <span class="badge badge-absent">
                                        Belum: {{ $absentCount }}
                                    </span>
                                </div>
                            @elseif($schedule->dutyAttendance)
                                <span class="badge badge-present">
                                    Hadir
                                </span>
                            @else
                                <span class="badge badge-absent">
                                    Belum Hadir
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($schedule->status === 'scheduled')
                                <span class="badge badge-scheduled">
                                    Dijadwalkan
                                </span>
                            @elseif($schedule->status === 'completed')
                                <span class="badge badge-completed">
                                    Selesai
                                </span>
                            @else
                                <span class="badge badge-cancelled">
                                    Dibatalkan
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($qrSession && $qrSession->is_active)
                                <span class="badge badge-active">
                                    Sesi Aktif
                                </span>
                            @else
                                <span class="badge badge-inactive">
                                    Belum Aktif
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="action">

                                <button
    type="button"
    class="btn btn-qr"
    data-schedule-id="{{ $schedule->id }}"
    data-schedule-name="{{ $schedule->department->name ?? 'Jadwal Piket' }}"
    data-show-url="{{ route('admin.duty-schedules.session.show', $schedule) }}"
    data-close-url="{{ route('admin.duty-schedules.session.close', $schedule) }}"
    onclick="openQrModal(this)">
    Kelola QR
</button>

                                <a href="{{ route('admin.duty-schedules.edit', $schedule) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('admin.duty-schedules.destroy', $schedule) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal piket ini?')">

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
                        <td colspan="11" class="empty">
                            Belum ada jadwal piket yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $dutySchedules->links() }}
        </div>

    </section>

</main>


<!-- MODAL PENGELOLAAN QR -->
<div class="modal" id="qrModal">
    <div class="modal-content">

        <button type="button" class="modal-close" onclick="closeQrModal()">
            &times;
        </button>

        <h2>QR Absensi Piket</h2>

        <p class="modal-subtitle" id="qrScheduleName">
            Jadwal Piket
        </p>

        <div id="qrMessage" class="modal-message"></div>

        <div id="qrLoading">
            <p class="modal-status">Memeriksa status sesi QR...</p>
        </div>

        <div id="qrInactive" style="display:none;">
            <p class="modal-status" id="inactiveMessage">
                Sesi belum aktif. QR akan tersedia otomatis pukul 07.30 WIB.
            </p>
        </div>

        <div id="qrActive" style="display:none;">

            <div class="qr-container">
                <div id="qrCode"></div>
            </div>

            <p class="modal-status">
                QR Absensi Piket sedang aktif.
            </p>

            <div class="countdown" id="qrCountdown">--:--</div>

            <p class="modal-status" id="qrStatus">
                Memuat QR...
            </p>

            <div class="modal-actions">
                <button type="button"
                        class="btn btn-danger"
                        onclick="closeQrSession()">
                    Tutup Sesi
                </button>
            </div>

        </div>

    </div>
</div>

<!-- Library QR Code -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>

let currentQrData = null;
let pollingTimer = null;
let countdownTimer = null;
let currentToken = null;
let currentExpiry = null;
let qrInstance = null;
let isCheckingQrSession = false;

const csrfToken = document.querySelector(
    'meta[name="csrf-token"]'
).content;

function showQrMessage(message, type = 'error') {
    const element = document.getElementById('qrMessage');
    element.textContent = message;
    element.className = 'modal-message ' + type;
}

function clearQrMessage() {
    const element = document.getElementById('qrMessage');
    element.textContent = '';
    element.className = 'modal-message';
}

// Menghentikan polling dan countdown ketika modal ditutup.
function stopQrTimers() {
    if (pollingTimer) {
        clearInterval(pollingTimer);
        pollingTimer = null;
    }

    stopCountdown();
}

// Menghentikan countdown saja.
// Polling harus tetap berjalan agar QR dapat muncul otomatis pukul 07.30.
function stopCountdown() {
    if (countdownTimer) {
        clearInterval(countdownTimer);
        countdownTimer = null;
    }
}

function openQrModal(button) {
    stopQrTimers();
    clearQrMessage();

    currentToken = null;
    currentExpiry = null;
    isCheckingQrSession = false;

    currentQrData = {
        scheduleId: button.dataset.scheduleId,
        name: button.dataset.scheduleName,
        showUrl: button.dataset.showUrl,
        closeUrl: button.dataset.closeUrl
    };

    document.getElementById('qrScheduleName').textContent =
        currentQrData.name;

    document.getElementById('qrModal').classList.add('show');

    document.getElementById('qrLoading').style.display = 'block';
    document.getElementById('qrInactive').style.display = 'none';
    document.getElementById('qrActive').style.display = 'none';

    // Periksa langsung, lalu lanjutkan polling setiap 5 detik.
    checkQrSession();
    pollingTimer = setInterval(checkQrSession, 5000);
}

function closeQrModal() {
    stopQrTimers();

    document.getElementById('qrModal').classList.remove('show');

    currentQrData = null;
    currentToken = null;
    currentExpiry = null;
    isCheckingQrSession = false;
}

async function checkQrSession() {
    if (!currentQrData || isCheckingQrSession) {
        return;
    }

    isCheckingQrSession = true;

    try {
        const response = await fetch(currentQrData.showUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            },
            cache: 'no-store'
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Gagal memeriksa sesi QR.');
        }

        document.getElementById('qrLoading').style.display = 'none';

        // Jangan hentikan polling pada kondisi tidak aktif.
        // Polling diperlukan agar modal mendeteksi sesi yang aktif otomatis.
        if (!data.is_active || !data.token) {
            stopCountdown();

            currentToken = null;
            currentExpiry = null;

            document.getElementById('qrCode').innerHTML = '';
            document.getElementById('qrActive').style.display = 'none';
            document.getElementById('qrInactive').style.display = 'block';

            document.getElementById('inactiveMessage').textContent =
                'Sesi belum aktif atau sudah ditutup. QR akan muncul otomatis sesuai jadwal.';

            return;
        }

        document.getElementById('qrInactive').style.display = 'none';
        document.getElementById('qrActive').style.display = 'block';

        // Render ulang QR hanya jika token dari server berubah.
        if (currentToken !== data.token) {
            currentToken = data.token;
            renderQr(data.token);
        }

        currentExpiry = data.expires_at
            ? new Date(data.expires_at)
            : null;

        document.getElementById('qrStatus').textContent =
            'QR aktif. Diperbarui: ' +
            (data.token_rotated_at
                ? new Date(data.token_rotated_at).toLocaleTimeString('id-ID')
                : '-');

        updateCountdown();

    } catch (error) {
        document.getElementById('qrLoading').style.display = 'none';
        showQrMessage(error.message);
        console.error('QR Session Error:', error);

    } finally {
        isCheckingQrSession = false;
    }
}

function renderQr(token) {
    const container = document.getElementById('qrCode');
    container.innerHTML = '';

    if (typeof QRCode === 'undefined') {
        showQrMessage(
            'Library QR tidak berhasil dimuat. Periksa koneksi internet.'
        );
        return;
    }

    qrInstance = new QRCode(container, {
        text: token,
        width: 210,
        height: 210,
        correctLevel: QRCode.CorrectLevel.H
    });
}

function updateCountdown() {
    stopCountdown();

    function refresh() {
        if (!currentExpiry) {
            document.getElementById('qrCountdown').textContent = '--:--';
            return;
        }

        const remaining = Math.max(
            0,
            Math.floor((currentExpiry.getTime() - Date.now()) / 1000)
        );

        const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
        const seconds = String(remaining % 60).padStart(2, '0');

        document.getElementById('qrCountdown').textContent =
            minutes + ':' + seconds;
    }

    refresh();
    countdownTimer = setInterval(refresh, 1000);
}

async function closeQrSession() {
    if (!currentQrData) {
        return;
    }

    if (!confirm('Yakin ingin menutup sesi QR Piket ini?')) {
        return;
    }

    stopQrTimers();
    clearQrMessage();

    try {
        const response = await fetch(currentQrData.closeUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({})
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Gagal menutup sesi.');
        }

        currentToken = null;
        currentExpiry = null;

        document.getElementById('qrCode').innerHTML = '';
        document.getElementById('qrActive').style.display = 'none';
        document.getElementById('qrInactive').style.display = 'block';

        document.getElementById('inactiveMessage').textContent =
            'Sesi telah ditutup secara manual.';

        showQrMessage(data.message, 'success');

        setTimeout(() => {
            window.location.reload();
        }, 1500);

    } catch (error) {
        showQrMessage(error.message);
    }
}

document.getElementById('qrModal').addEventListener(
    'click',
    function(event) {
        if (event.target === this) {
            closeQrModal();
        }
    }
);

</script>

</body>
</html>
