@php
    $isHome = request()->routeIs('home');
@endphp

<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('meta_description', 'Informasi produk aki mobil, motor, dan industri INDOBATTERY di Banjarmasin.')">
        <title>@yield('title', 'INDOBATTERY | Toko aki di Banjarmasin')</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/indobattery-mark.svg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-surface-alt font-sans text-base leading-relaxed text-ink antialiased">
        <a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-surface focus:px-4 focus:py-3 focus:text-brand" href="#konten">
            Lewati ke konten
        </a>

        @include('components.site-header', ['overlay' => $isHome])

        @if (! $isHome && $site['demo_mode'])
            <p class="demo-notice" role="note">{{ $site['notice'] }}</p>
        @endif

        <main id="konten" class="flex-1 bg-surface-alt">
            @yield('content')
        </main>

        @include('components.site-footer')
        @include('components.floating-whatsapp')
    </body>
</html>
