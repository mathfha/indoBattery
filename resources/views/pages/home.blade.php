@extends('layouts.app')

@section('title', 'INDOBATTERY | Jual Aki Mobil, Motor & Antar Pasang 24 Jam Banjarmasin')
@section('meta_description', 'Toko aki INDOBATTERY Banjarmasin buka setiap hari 09.00-18.00. Garansi resmi hingga 12 bulan, antar pasang gratis 24 jam area Banjarmasin Kota, dan terima tukar tambah aki lama.')

@section('content')
    @include('pages.home.sections.hero')

    <div class="w-full">
        @include('pages.home.sections.intro')
        @include('pages.home.sections.products')
        @include('pages.home.sections.benefits')
        @include('pages.home.sections.why-choose')
        @include('pages.home.sections.warranty')
        @include('pages.home.sections.profile')
        @include('pages.home.sections.reviews')
        @include('pages.home.sections.whatsapp')
    </div>
@endsection
