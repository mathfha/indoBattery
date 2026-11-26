@extends('layouts.app')

@section('title', 'INDOBATTERY — Jual Aki Mobil, Motor & Antar Pasang 24 Jam Banjarmasin')
@section('meta_description', 'Toko aki mobil, motor, dan industri di Banjarmasin. Sedia cek kesehatan aki digital, strum, jamper, dan layanan antar pasang 24 jam ke lokasi Anda.')

@section('content')
    @include('pages.home.sections.hero')

    <div class="w-full">
        @include('pages.home.sections.intro')
        @include('pages.home.sections.products')
        @include('pages.home.sections.warranty')
        @include('pages.home.sections.profile')
        @include('pages.home.sections.reviews')
        @include('pages.home.sections.whatsapp')
    </div>
@endsection
