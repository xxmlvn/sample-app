<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Kumpulan Universitas</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-left">
                <a href="/">Home</a>
                <a href="/about">About</a>
                <a href="#">2301010026 Melvin Kurniawan</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>© 2025 Company, Inc</p>
        <nav>
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="#">2301010026 Melvin Kurniawan</a>
        </nav>
    </footer>
</body>
</html>
