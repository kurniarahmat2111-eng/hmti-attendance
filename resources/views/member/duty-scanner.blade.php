
<x-app-layout>
@php
    $canScan = false;
@endphp

<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Scanner Absensi Piket
            </h1>
            <p class="text-gray-500 mt-1">
                Pindai QR harian departemen untuk mencatat kehadiran.
            </p>
        </div>

        <div class="rounded-xl bg-blue-50 p-4 mb-6">
            <p class="font-semibold text-blue-800">
                Ketentuan Absensi
            </p>

            <ul class="text-sm text-blue-700 mt-2 space-y-1">
                <li>• Jam absensi: 07.30–17.40 WIB</li>
                <li>• Radius maksimal: 200 meter</li>
                <li>• Akurasi GPS maksimal: 50 meter</li>
                <li>• Satu kali absensi per jadwal</li>
            </ul>
        </div>

        @if($schedules->isEmpty())

            <div class="rounded-xl bg-yellow-50 text-yellow-800 p-4">
                Tidak ada jadwal piket departemenmu hari ini.
            </div>

        @else

            <div class="space-y-3 mb-6">

                @foreach($schedules as $schedule)

                    @php
                        $myManagementMember = $managementMembers->first(
                            fn($item) =>
                                (int) $item->department_id ===
                                    (int) $schedule->department_id
                                &&
                                (int) $item->management_period_id ===
                                    (int) $schedule->management_period_id
                        );

                        $alreadyAttended = $myManagementMember
                            ? $schedule->dutyAttendances->contains(
                                'management_member_id',
                                $myManagementMember->id
                            )
                            : false;

                        $session = $schedule->attendanceSession;

                        $sessionActive = $session
                            && $session->is_active
                            && $session->expires_at
                            && $session->expires_at->isFuture()
                            && $session->token_hash
                            && $session->token_encrypted;

                        $scheduleCanScan = $myManagementMember
                            && !$alreadyAttended
                            && $sessionActive;

                        if ($scheduleCanScan) {
                            $canScan = true;
                        }
                    @endphp

                    <div class="border rounded-xl p-4">
                        <div class="flex justify-between items-start gap-3">

                            <div>
                                <div class="font-semibold text-gray-800">
                                    {{ $schedule->department->name }}
                                </div>

                                <div class="text-sm text-gray-500 mt-1">
                                    {{ $schedule->duty_date->format('d M Y') }}
                                    · {{ $schedule->start_time }}
                                    – {{ $schedule->end_time }}
                                </div>
                            </div>

                            @if($alreadyAttended)
                                <span class="shrink-0 text-xs font-semibold bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    Sudah Absen
                                </span>
                            @elseif($sessionActive)
                                <span class="shrink-0 text-xs font-semibold bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                                    QR Aktif
                                </span>
                            @else
                                <span class="shrink-0 text-xs font-semibold bg-gray-100 text-gray-600 px-3 py-1 rounded-full">
                                    Belum Aktif
                                </span>
                            @endif

                        </div>

                        @if($alreadyAttended)
                            <p class="text-sm text-green-700 mt-3">
                                Kehadiranmu sudah tercatat untuk jadwal ini.
                            </p>
                        @elseif(!$sessionActive)
                            <p class="text-sm text-gray-500 mt-3">
                                Menunggu sesi QR harian dibuka.
                            </p>
                        @endif
                    </div>

                @endforeach

            </div>

            @if($canScan)

                <div class="border rounded-2xl p-5">
                    <h2 class="font-bold text-gray-800 text-lg">
                        Pemindaian QR
                    </h2>

                    <p class="text-sm text-gray-500 mt-1 mb-4">
                        Arahkan kamera ke QR Absensi Piket departemenmu.
                    </p>

                    <div id="reader"
                         class="w-full overflow-hidden rounded-xl">
                    </div>

                    <button
                        type="button"
                        id="startScanner"
                        class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3 transition">
                        Mulai Scan QR
                    </button>

                    <button
                        type="button"
                        id="stopScanner"
                        class="w-full mt-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl py-3 hidden">
                        Hentikan Kamera
                    </button>

                    <div id="gpsStatus"
                         class="mt-4 text-sm text-gray-600">
                    </div>

                    <div id="scanResult" class="mt-3"></div>
                </div>

            @else

                <div class="rounded-xl bg-gray-50 border p-5 text-center">
                    <div class="text-gray-500 font-semibold">
                        Scanner belum tersedia
                    </div>

                    <p class="text-sm text-gray-500 mt-2">
                        Scanner akan tersedia ketika QR harian departemen aktif
                        dan kamu belum melakukan absensi.
                    </p>
                </div>

            @endif

        @endif

        <a href="{{ route('member.dashboard') }}"
           class="block text-center text-blue-600 hover:text-blue-800 mt-6">
            Kembali ke Dashboard
        </a>

    </div>
</div>

@if($canScan)
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    let scanner = null;
    let processing = false;

    const startButton = document.getElementById('startScanner');
    const stopButton = document.getElementById('stopScanner');
    const gpsStatus = document.getElementById('gpsStatus');
    const scanResult = document.getElementById('scanResult');

    startButton.addEventListener('click', async () => {
        if (!window.isSecureContext) {
            showError('Kamera dan GPS memerlukan HTTPS atau localhost.');
            return;
        }

        if (!navigator.geolocation) {
            showError('Perangkat tidak mendukung GPS.');
            return;
        }

        try {
            startButton.disabled = true;
            startButton.textContent = 'Menyiapkan kamera...';

            scanner = new Html5Qrcode('reader');

            const cameras = await Html5Qrcode.getCameras();

            if (!cameras.length) {
                throw new Error('Kamera tidak ditemukan.');
            }

            const backCamera = cameras.find(camera =>
                /back|rear|environment/i.test(camera.label)
            );

            await scanner.start(
                backCamera ? backCamera.id : cameras[cameras.length - 1].id,
                {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                },
                onScanSuccess
            );

            startButton.classList.add('hidden');
            stopButton.classList.remove('hidden');

            gpsStatus.textContent = 'Kamera aktif. Silakan pindai QR.';

        } catch (error) {
            showError(error.message || 'Gagal membuka kamera.');

            startButton.disabled = false;
            startButton.textContent = 'Mulai Scan QR';
        }
    });

    stopButton.addEventListener('click', stopScanner);

    async function stopScanner() {
        if (scanner) {
            try {
                if (scanner.isScanning) {
                    await scanner.stop();
                }

                await scanner.clear();
            } catch (error) {
                console.error('Gagal menghentikan kamera:', error);
            }
        }

        scanner = null;

        startButton.classList.remove('hidden');
        startButton.disabled = false;
        startButton.textContent = 'Mulai Scan QR';

        stopButton.classList.add('hidden');
    }

    async function onScanSuccess(decodedText) {
        if (processing) return;

        processing = true;

        await stopScanner();

        gpsStatus.textContent = 'Mengambil lokasi GPS...';

        navigator.geolocation.getCurrentPosition(
            position => submitAttendance(decodedText, position),

            error => {
                const messages = {
                    1: 'Izin lokasi ditolak. Aktifkan izin GPS.',
                    2: 'Lokasi tidak dapat ditemukan.',
                    3: 'Waktu pengambilan lokasi habis.'
                };

                showError(
                    messages[error.code] || 'Gagal mengambil lokasi GPS.'
                );

                processing = false;
            },

            {
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            }
        );
    }

    async function submitAttendance(token, position) {
        const latitude = position.coords.latitude;
        const longitude = position.coords.longitude;
        const accuracy = position.coords.accuracy;

        gpsStatus.textContent =
            `Akurasi GPS: ${accuracy.toFixed(1)} meter.`;

        if (accuracy > 50) {
            showError(
                'Akurasi GPS terlalu rendah. Coba kembali di area terbuka.'
            );

            processing = false;
            return;
        }

        gpsStatus.textContent = 'Mengirim data absensi...';

        try {
            const response = await fetch(
                @json(route('member.duty-scanner.scan')),
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    body: JSON.stringify({
                        token: token,
                        latitude: latitude,
                        longitude: longitude,
                        accuracy: accuracy
                    })
                }
            );

            const result = await response.json();

            if (!response.ok) {
                const message = result.message
                    || Object.values(result.errors || {}).flat()[0]
                    || 'Absensi gagal diproses.';

                throw new Error(message);
            }

            scanResult.innerHTML = `
                <div class="bg-green-50 text-green-800 rounded-xl p-4">
                    <strong>Absensi berhasil!</strong>
                    <p class="mt-1">${escapeHtml(result.message)}</p>
                    <p class="mt-1">
                        Jarak dari sekretariat:
                        ${Number(result.distance).toFixed(2)} meter.
                    </p>
                </div>
            `;

            gpsStatus.textContent = 'Lokasi berhasil diverifikasi.';

            startButton.disabled = true;
            startButton.textContent = 'Absensi Berhasil';

        } catch (error) {
            showError(error.message);

            startButton.classList.remove('hidden');
            startButton.disabled = false;
            startButton.textContent = 'Coba Scan Kembali';

        } finally {
            processing = false;
        }
    }

    function showError(message) {
        scanResult.innerHTML = `
            <div class="bg-red-50 text-red-700 rounded-xl p-4">
                ${escapeHtml(message)}
            </div>
        `;
    }

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value;
        return div.innerHTML;
    }
</script>
@endif

</x-app-layout>
