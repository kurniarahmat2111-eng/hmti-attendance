
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - HMTI Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f4f9;
        }
        .password-card {
            width: 100%;
            max-width: 450px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }
        .brand {
            color: #142b4a;
            font-weight: 800;
        }
        .btn-hmti {
            background: #142b4a;
            color: white;
        }
        .btn-hmti:hover {
            background: #203f68;
            color: white;
        }
    </style>
</head>
<body>

<div class="card password-card p-4">
    <div class="card-body">
        <div class="text-center mb-4">
            <h3 class="brand">HMTI ATTENDANCE</h3>
            <h5 class="mt-3">Ganti Password</h5>
            <p class="text-muted small">
                Demi keamanan akun, silakan ganti password sementara sebelum melanjutkan.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.change.update') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Password Sementara</label>
                <input type="password"
                       name="current_password"
                       class="form-control"
                       required
                       autocomplete="current-password">
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       required
                       minlength="8"
                       autocomplete="new-password">
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       required
                       minlength="8"
                       autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-hmti w-100 py-2">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>

</body>
</html>
