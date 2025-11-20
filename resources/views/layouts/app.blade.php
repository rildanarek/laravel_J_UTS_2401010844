<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran</title>

    <style>
        body { font-family: Arial; margin: 0; padding: 0; }
        nav { background: #D35400; padding: 15px; display: flex; gap: 15px; }
        nav a { color: white; text-decoration: none; font-weight: bold; }
        .container { padding: 20px; }
        .btn { background: #D35400; color: white; padding: 8px 15px; text-decoration: none; }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('menu') }}">Menu</a>
    <a href="{{ route('about') }}">Tentang</a>
    <a href="{{ route('contact') }}">Kontak</a>
    <a href="{{ route('reservation.form') }}">Reservasi</a>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
