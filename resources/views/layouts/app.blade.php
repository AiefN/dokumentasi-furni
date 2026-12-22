<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Dokumentasi Furni — system overview and documentation.">
        <title>{{ $title ?? 'Dokumentasi Furni — System Overview' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @include('components.navbar')

        <main id="main-content">
            @yield('content')
        </main>

        @include('components.footer')
    </body>
</html>
