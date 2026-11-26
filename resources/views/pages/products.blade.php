@extends('layouts.app')

@section('title', 'Layanan & Produk | INDOBATTERY Banjarmasin')
@section('meta_description', 'Informasi layanan dan kategori aki mobil, motor, dan industri INDOBATTERY di Banjarmasin.')

@section('content')
    <div class="content-page">
        <section class="page-heading" aria-labelledby="products-heading">
            <h1 id="products-heading">Layanan &amp; Produk</h1>
            <p>Layanan dan kategori aki yang tersedia di INDOBATTERY. Foto aki motor masih berupa ilustrasi dummy.</p>
        </section>

        <section class="service-section" aria-labelledby="services-heading">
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
        </section>

        <section class="product-section" aria-labelledby="category-heading">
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
                            @if ($category['is_dummy'])
                                <p>FOTO DUMMY</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

    </div>
@endsection
