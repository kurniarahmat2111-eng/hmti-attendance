<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member | HMTI Attendance</title>
</head>
<body>
    <h1>Dashboard Member HMTI</h1>

    <h2>Selamat datang, {{ auth()->user()->name }}!</h2>

    <p>Selamat datang di portal anggota HMTI FT UNAND.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>