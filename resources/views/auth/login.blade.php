
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HMTI FT UNAND</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background:
                radial-gradient(circle at 15% 20%, rgba(230,59,59,0.25), transparent 30%),
                radial-gradient(circle at 85% 80%, rgba(230,59,59,0.20), transparent 30%),
                linear-gradient(135deg, #081b35, #102b50, #244d78);
            overflow-x: hidden;
            position: relative;
        }

        /* BACKGROUND DECORATION */
        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border: 2px solid rgba(255,255,255,0.08);
            border-radius: 50%;
            top: -150px;
            right: -100px;
        }

        body::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 2px solid rgba(255,255,255,0.07);
            border-radius: 50%;
            bottom: -150px;
            left: -100px;
        }

        /* LOGIN CONTAINER */
        .login-wrapper {
            width: 100%;
            max-width: 430px;
            position: relative;
            z-index: 2;
        }

        .login-card {
            background: #ffffff;
            padding: 40px 38px;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }

        /* LOGO */
        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

.logo-container img {
    width: 180px;
    height: 180px;
    object-fit: contain;
}
        .brand-title {
            text-align: center;
            color: #102b50;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 28px;
        }

        .divider {
            width: 55px;
            height: 4px;
            background: #e63b3b;
            border-radius: 5px;
            margin: 0 auto 25px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce2ea;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            background: #f8fafc;
        }

        .form-group input:focus {
            border-color: #244d78;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(36,77,120,0.10);
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        /* REMEMBER ME */
        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: #102b50;
        }

        .remember label {
            font-size: 13px;
            color: #64748b;
        }

        /* LOGIN BUTTON */
        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #e63b3b;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #bd2525;
            transform: translateY(-1px);
        }

        /* SESSION STATUS */
        .status-message {
            background: #e9f7ee;
            color: #16834a;
            padding: 11px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* FOOTER */
        .login-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 23px;
            line-height: 1.6;
        }

        .login-footer span {
            color: #e63b3b;
            font-weight: bold;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-card {
                padding: 30px 23px;
            }

            .logo-container img {
                width: 130px;
                height: 130px;
            }

            .brand-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="login-card">

            <!-- LOGO HMTI -->
            <div class="logo-container">
                <img src="{{ asset('images/logo-hmti.webp') }}"
                     alt="Logo HMTI FT UNAND">
            </div>

            <!-- BRANDING -->
            <h1 class="brand-title">
                HMTI FT UNAND
            </h1>

            <p class="brand-subtitle">
                Himpunan Mahasiswa Teknik Industri<br>
                Fakultas Teknik Universitas Andalas
            </p>

            <div class="divider"></div>

            <!-- SESSION STATUS -->
            @if (session('status'))
                <div class="status-message">
                    {{ session('status') }}
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- REMEMBER ME -->
                <div class="remember">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                    >

                    <label for="remember_me">
                        Ingat saya
                    </label>
                </div>

                <!-- LOGIN BUTTON -->
                <button type="submit" class="login-button">
                    MASUK
                </button>

            </form>

            <!-- FOOTER -->
            <div class="login-footer">
                <span>HMTI FT UNAND</span><br>
                Better System Through Innovations
            </div>

        </div>

    </div>

</body>
</html>
