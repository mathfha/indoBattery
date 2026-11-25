@extends('layouts.app')

@section('title', 'Profile | INDOBATTERY Banjarmasin')
@section('meta_description', 'Contoh informasi profile dan kontak INDOBATTERY di Banjarmasin.')

@section('content')
    <div class="content-page">
        <section class="page-heading" aria-labelledby="profile-heading">
            <h1 id="profile-heading">Tentang INDOBATTERY</h1>
            <p>{{ $site['store']['profile'] }}</p>
        </section>

        <section class="profile-detail" aria-label="Informasi toko">
            <div class="page-image">
                <img
                    src="{{ asset('images/dummy/storefront.svg') }}"
                    alt="FOTO DUMMY, ilustrasi fasad toko"
                    width="1000"
                    height="800"
                    loading="lazy"
                >
                <span>FOTO DUMMY</span>
            </div>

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
                        <dt>Telepon dan WhatsApp</dt>
                        <dd>{{ $site['store']['phone'] }}</dd>
                        <dd>{{ $site['store']['contact_note'] }}</dd>
                    </div>
                </dl>
                <div class="map-placeholder" role="img" aria-label="Peta dummy, lokasi toko belum diisi">
                    PETA DUMMY
                </div>
                <a class="action-button action-button--blue" href="{{ route('products') }}">Lihat contoh produk</a>
            </div>
        </section>
    </div>
@endsection
