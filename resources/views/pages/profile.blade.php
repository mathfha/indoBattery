@extends('layouts.app')

@section('title', 'Profil & Lokasi Toko Aki INDOBATTERY Banjarmasin')
@section('meta_description', 'INDOBATTERY berdiri sejak 10 Maret 2026 di Banjarmasin Selatan. Buka setiap hari 09.00-18.00, layanan antar pasang gratis 24 jam, garansi resmi hingga 12 bulan, dan tukar tambah aki lama.')

@section('content')
    <x-section bg="surface" padding="compact" aria-labelledby="profile-heading">
        <div class="page-heading">
            <h1 id="profile-heading">Tentang INDOBATTERY</h1>
            <p>{{ $site['store']['profile'] }}</p>
        </div>
    </x-section>

    <x-section
        class="profile-detail"
        bg="surface-alt"
        inner-class="grid gap-7 sm:grid-cols-2 sm:items-center lg:gap-16"
        aria-label="Informasi toko"
    >
        <figure class="page-image">
            <img
                src="{{ asset('images/service/battery-installation.webp') }}"
                alt="Mobil dengan kap mesin terbuka, kotak aki dan perlengkapan kerja di lantai"
                width="640"
                height="800"
                loading="lazy"
            >
        </figure>

        <div class="profile-detail__copy">
            <h2>Alamat dan jam buka</h2>
            <dl class="store-facts">
                <div>
                    <dt>Alamat</dt>
                    <dd>{{ $site['store']['address'] }}</dd>
                </div>
                <div>
                    <dt>Jam buka</dt>
                    <dd>{{ $site['store']['hours'] }}</dd>
                </div>
                <div>
                    <dt>Layanan &amp; ketentuan</dt>
                    @foreach ($site['store']['highlights'] as $highlight)
                        <dd>{{ $highlight }}</dd>
                    @endforeach
                </div>
                <div>
                    <dt>Telepon dan WhatsApp</dt>
                    <dd>{{ $site['store']['phone'] }}</dd>
                    <dd>{{ $site['store']['contact_note'] }}</dd>
                </div>
            </dl>
            <iframe
                class="store-map"
                src="{{ $site['store']['maps_embed_url'] }}"
                title="Peta lokasi INDOBATTERY di Banjar Indah Permai, Banjarmasin"
                width="600"
                height="450"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen
            ></iframe>
            <a
                class="action-button action-button--outline-blue"
                href="{{ $site['store']['maps_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                Buka petunjuk arah di Google Maps
            </a>
            <a class="action-button action-button--blue" href="{{ route('products') }}">Lihat layanan &amp; produk</a>
        </div>
    </x-section>
@endsection
