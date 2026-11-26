@extends('layouts.app')

@section('title', 'Layanan & Produk Aki Banjarmasin — INDOBATTERY')
@section('meta_description', 'Layanan antar pasang aki 24 jam, perawatan, strum, jamper, serta pilihan aki mobil, motor, dan industri INDOBATTERY di Banjarmasin.')

@section('content')
    <x-section class="page-heading-band" bg="surface" padding="compact" aria-labelledby="products-heading">
        <div class="page-heading">
            <h1 id="products-heading">Layanan &amp; Produk</h1>
            <p>Pilihan aki mobil, motor, dan industri serta layanan antar pasang 24 jam, perawatan, strum, dan jamper aki di Banjarmasin.</p>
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
@endsection
