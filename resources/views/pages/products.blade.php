@extends('layouts.app')

@section('title', 'Produk | INDOBATTERY Banjarmasin')
@section('meta_description', 'Contoh katalog aki mobil, aki motor, dan aki industri INDOBATTERY.')

@section('content')
    <div class="content-page">
        <section class="page-heading" aria-labelledby="products-heading">
            <h1 id="products-heading">Produk</h1>
            <p>Contoh katalog aki mobil, aki motor, dan aki industri. Nama serta spesifikasi di bawah ini hanya data pratinjau.</p>
        </section>

        @foreach ($site['categories'] as $category)
            <section class="product-category" aria-labelledby="category-{{ $loop->index }}">
                <h2 id="category-{{ $loop->index }}">{{ $category['name'] }}</h2>
                <div class="product-grid">
                    @foreach ($category['products'] as $product)
                        <article class="product-card">
                            <img
                                src="{{ asset('images/dummy/battery-products.svg') }}"
                                alt="FOTO DUMMY untuk {{ $product['name'] }}"
                                width="1000"
                                height="800"
                                loading="lazy"
                            >
                            <div class="product-card__copy">
                                <h3>{{ $product['name'] }}</h3>
                                <p>{{ $product['description'] }}</p>
                                <a class="action-button action-button--outline-blue" href="#kontak">
                                    Tanya via WhatsApp
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
