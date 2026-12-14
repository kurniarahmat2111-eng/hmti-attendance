
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scanner Absensi HMTI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        body {
            background: #f1f4f9;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #142b4a;
            color: white;
            padding: 24px;
            border-radius: 0 0 18px 18px;
        }

        .scanner-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        #reader {
            width: 100%;
            max-width: 500px;
            margin: auto;
        }

        .btn-hmti {
            background: #142b4a;
            color: white;
        }

        .btn-hmti:hover {
            background: #203f67;
            color: white;
        }
    </style>
</head>

<body>

<div class="header">
    <div class="container">
        <h4 class="fw-bold mb-1">HMTI Attendance</h4>
        <p class="mb-0">Scanner Absensi Kegiatan</p>
    </div>
</div>

<div class="container py-4">

    <div class="scanner-card mb-4">
        <h5 class="fw-bold">Informasi Kegiatan</h5>

        <h4 class="text-primary">{{ $event->name }}</h4>

        <p class="text-muted mb-1">
            Lokasi: {{ $event->location ?? '-' }}
        </p>

        <p class="text-muted mb-3">
            Status:
            <strong>{{ strtoupper($event->status) }}</strong>
        </p>

        <a href="{{ route('events.attendance.index', $event->id) }}"
           class="btn btn-outline-secondary btn-sm">
            Kembali ke Rekap Absensi
        </a>
    </div>

    <div class="scanner-card text-center">
        <h5 class="fw-bold mb-3">Scan QR KTA Anggota</h5>

        <p class="text-muted">
            Arahkan kamera ke QR Code pada KTA anggota HMTI.
        </p>

        <div id="reader"></div>

        <div class="mt-3">
            <button type="button" id="startButton" class="btn btn-hmti">
                Mulai Scanner
            </button>

            <button type="button" id="stopButton" class="btn btn-danger" disabled>
                Hentikan Scanner
            </button>
        </div>

        <div id="result" class="alert alert-secondary mt-4">
            Scanner belum dimulai.
        </div>
    </div>

</div>

<script>
    const eventId = @json($event->id);
    const scanUrl = `/events/${eventId}/attendance/scan`;

    const csrfElement = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfElement ? csrfElement.content : '';

    const resultBox = document.getElementById('result');
    const startButton = document.getElementById('startButton');
    const stopButton = document.getElementById('stopButton');

    let scanner = null;
    let processing = false;
    let isRunning = false;

    function showResult(type, message) {
        resultBox.className = 'alert alert-' + type + ' mt-4';
        resultBox.innerHTML = message;
    }

    async function processQRCode(decodedText) {
        if (processing) return;
        processing = true;

        try {
            const qrUrl = new URL(decodedText);
            const segments = qrUrl.pathname.split('/').filter(Boolean);

            if (segments.length !== 2 || segments[0] !== 'verify') {
                showResult('danger', 'QR bukan QR KTA HMTI.');
                return;
            }

            const response = await fetch(scanUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    qr_token: segments[1]
                })
            });

            const data = await response.json();

            if (data.success) {
                showResult(
                    'success',
                    '<strong>ABSENSI BERHASIL!</strong><br>' +
                    'Nama: ' + data.member.name + '<br>' +
                    'NIM: ' + data.member.nim + '<br>' +
                    'Waktu: ' + data.attended_at
                );
            } else {
                showResult('danger', data.message || 'Absensi gagal.');
            }

        } catch (error) {
            console.error('Error scanner:', error);
            showResult('danger', 'Gagal menghubungi server: ' + error.message);

        } finally {
            setTimeout(() => {
                processing = false;
            }, 2000);
        }
    }

    async function startScanner() {
        try {
            if (!window.Html5Qrcode) {
                throw new Error('Library QR Scanner belum dimuat.');
            }

            if (!scanner) {
                scanner = new Html5Qrcode('reader');
            }

            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            };

            try {
                await scanner.start(
                    { facingMode: 'environment' },
                    config,
                    processQRCode
                );
            } catch (firstError) {
                const cameras = await Html5Qrcode.getCameras();

                if (!cameras || cameras.length === 0) {
                    throw new Error('Kamera tidak ditemukan.');
                }

                const backCamera = cameras.find(cam =>
                    /back|rear|environment|belakang/i.test(cam.label)
                );

                await scanner.start(
                    backCamera ? backCamera.id : cameras[0].id,
                    config,
                    processQRCode
                );
            }

            isRunning = true;
            startButton.disabled = true;
            stopButton.disabled = false;

            showResult('info', 'Kamera aktif. Silakan scan QR KTA.');

        } catch (error) {
            console.error('Scanner error:', error);
            showResult('danger', 'Gagal membuka kamera: ' + error.message);
        }
    }

    async function stopScanner() {
        try {
            if (scanner && isRunning) {
                await scanner.stop();

                isRunning = false;
                startButton.disabled = false;
                stopButton.disabled = true;

                showResult('secondary', 'Scanner dihentikan.');
            }
        } catch (error) {
            console.error('Stop scanner error:', error);
        }
    }

    startButton.addEventListener('click', startScanner);
    stopButton.addEventListener('click', stopScanner);
</script>

</body>
</html>
