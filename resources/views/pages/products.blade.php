@extends('layouts.app')

@section('title', 'Layanan & Produk | INDOBATTERY Banjarmasin')
@section('meta_description', 'Informasi layanan dan kategori aki mobil, motor, dan industri INDOBATTERY di Banjarmasin.')

@section('content')
    <div class="content-page">
        <section class="page-heading" aria-labelledby="products-heading">
            <h1 id="products-heading">Layanan &amp; Produk</h1>
            <p>Layanan dan kategori aki yang tersedia di INDOBATTERY. Foto kategori masih berupa ilustrasi dummy.</p>
        </section>

        <section class="service-section" aria-labelledby="services-heading">
            <h2 id="services-heading">Layanan</h2>
            <ul class="service-list">
                @foreach ($site['services'] as $service)
                    <li>{{ $service }}</li>
                @endforeach
            </ul>
        </section>

        <section class="product-section" aria-labelledby="category-heading">
            <h2 id="category-heading">Kategori aki</h2>
            <div class="product-grid">
                @foreach ($site['categories'] as $category)
                    <article class="product-card">
                        <img
                            src="{{ asset($category['image']) }}"
                            alt="{{ $category['image_alt'] }}"
                            width="1000"
                            height="800"
                            loading="lazy"
                        >
                        <div class="product-card__copy">
                            <h3>{{ $category['name'] }}</h3>
                            <p>FOTO DUMMY</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

    </div>
@endsection
