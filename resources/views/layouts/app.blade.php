@php
    $isHome = request()->routeIs('home');
@endphp

<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('meta_description', 'Toko aki mobil, motor, dan industri di Banjarmasin dengan layanan antar pasang 24 jam dan cek garansi.')">
        <title>@yield('title', 'INDOBATTERY — Jual Aki Mobil, Motor & Antar Pasang 24 Jam Banjarmasin')</title>
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="id_ID">
        <meta property="og:title" content="@yield('title', 'INDOBATTERY — Jual Aki Mobil, Motor & Antar Pasang 24 Jam Banjarmasin')">
        <meta property="og:description" content="@yield('meta_description', 'Toko aki mobil, motor, dan industri di Banjarmasin dengan layanan antar pasang 24 jam dan cek garansi.')">
        <meta property="og:url" content="{{ url()->current() }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/indobattery-mark.svg') }}">
        <link rel="preload" href="{{ Vite::asset('node_modules/@fontsource/barlow-condensed/files/barlow-condensed-latin-800-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="{{ Vite::asset('node_modules/@fontsource/barlow/files/barlow-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <x-seo-schema />
    </head>
    <body class="flex min-h-screen flex-col bg-surface-alt font-sans text-[1.0625rem] leading-[1.6] text-ink antialiased">
        <a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-surface focus:px-4 focus:py-3 focus:text-brand" href="#konten">
            Lewati ke konten
        </a>

        @include('components.site-header', ['overlay' => $isHome])

        <main id="konten" class="flex-1 bg-surface-alt">
            @yield('content')
        </main>

        @include('components.site-footer')
        @include('components.floating-whatsapp')
    </body>
</html>
