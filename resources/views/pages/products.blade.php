@extends('layouts.app')

@section('title', 'Layanan & Produk Aki Banjarmasin — INDOBATTERY')
@section('meta_description', 'Jual aki GS Astra, Yuasa, Delkor, Amaron, Varta, Furukawa, Solite, G-Force, Massiv XP, dan Faster bergaransi resmi hingga 12 bulan. Antar pasang gratis 24 jam Banjarmasin Kota dan terima tukar tambah aki lama.')

@section('content')
    <x-section class="page-heading-band" bg="surface" padding="compact" aria-labelledby="products-heading">
        <div class="page-heading">
            <h1 id="products-heading">Layanan &amp; Produk</h1>
            <p>Pilihan aki mobil, motor, dan industri bergaransi resmi hingga 12 bulan. Buka setiap hari 09.00-18.00 dengan antar pasang gratis 24 jam area Banjarmasin Kota serta tukar tambah aki lama.</p>
        </div>
    </x-section>

    <x-section class="service-section" bg="surface-alt" aria-labelledby="services-heading">
        <h2 id="services-heading">Layanan</h2>
        <ul class="service-list">
            @foreach ($site['services'] as $service)
                <li class="service-item">
                    <img
                        class="service-item__image"
                        src="{{ asset($service['image']) }}"
                        alt="{{ $service['image_alt'] }}"
                        width="900"
                        height="600"
                        loading="lazy"
                    >
                    <div class="service-item__copy">
                        <h3>{{ $service['name'] }}</h3>
                        <p>{{ $service['description'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </x-section>

    <x-section class="product-section" bg="surface" aria-labelledby="category-heading">
        <h2 id="category-heading">Kategori aki</h2>
        <div class="product-grid">
            @foreach ($site['categories'] as $category)
                <article class="product-card">
                    <img
                        @class(['product-card__image--dummy' => $category['is_dummy']])
                        src="{{ asset($category['image']) }}"
                        alt="{{ $category['image_alt'] }}"
                        width="900"
                        height="600"
                        loading="lazy"
                    >
                    <div class="product-card__copy">
                        <h3>{{ $category['name'] }}</h3>
                        <p>{{ $category['description'] }}</p>
                        @if ($category['is_dummy'])
                            <p>FOTO DUMMY</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </x-section>

    <x-section id="merek" class="product-section" bg="surface-alt" aria-labelledby="brands-heading">
        <h2 id="brands-heading">Merek aki yang tersedia</h2>
        <p class="mt-2 max-w-[66ch] text-ink-muted">
            Pilihan aki basah, kering (MF), EFB, dan AGM untuk mobil Jepang, Eropa, motor, serta kebutuhan komersial di Banjarmasin.
        </p>
        <ul class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5 lg:gap-4">
            @foreach ($site['brands'] as $brand)
                <li class="flex flex-col gap-3 rounded-[12px] border border-line bg-surface p-4">
                    <img
                        class="h-10 w-auto self-start object-contain"
                        src="{{ asset($brand['logo']) }}"
                        alt="{{ $brand['alt'] }}"
                        width="180"
                        height="56"
                        loading="lazy"
                    >
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $brand['name'] }}</p>
                        <p class="mt-0.5 text-xs leading-snug text-ink-muted">{{ $brand['category'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </x-section>

    @include('pages.home.sections.whatsapp')
@endsection
