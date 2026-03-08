<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Intervle') }}</title>

        <meta name="csrf-token" content="{{ csrf_token() }}">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/game.css'])
        @endif
    </head>
    <body>
        <header>
            <!--<a href="/"><img alt="{{ config('app.name', 'Intervle') }} Logo" src="{{ asset('storage/logo.png') }}"></a>-->
            <h1>{{ config('app.name', 'Intervle') }}</h1>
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
