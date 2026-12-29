<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sebuah Cerita Tentang Dirimu</title>

    {{-- Bootstrap 5 Lokal --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    {{-- CSS Custom --}}
    <link rel="stylesheet" href="{{ asset('assets/css/birthday.css') }}">
</head>
<body>

    @yield('content')

    {{-- Bootstrap 5 Bundle Lokal --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    {{-- JavaScript Custom --}}
    <script src="{{ asset('assets/js/birthday.js') }}"></script>
</body>
</html>