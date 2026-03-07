<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Intervle') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body>
        <header>
            <a href="/"><img alt="{{ config('app.name', 'Intervle') }} Logo" src="{{ asset('storage/logo.png') }}"></a>
        </header>

        <main>
            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
            <footer>
                <p>&copy; 2026 {{ config('app.name', 'Intervle') }}</p>
            </footer>
        </main>

    </body>
</html>
