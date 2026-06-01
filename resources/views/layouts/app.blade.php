<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renzian's Handcraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body, * { font-family: 'Nunito', sans-serif; }
        h1, h2, h3 { font-family: 'Libre Baskerville', serif; }
    </style>
</head>
<body>
    <nav>
        <!-- Navbar goes here -->
    </nav>
    <main class="py-4">
        @yield('content')
    </main>
</body>
</html>