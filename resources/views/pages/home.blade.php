@extends('layouts.app')

@section('title', 'INDOBATTERY | Toko aki di Banjarmasin')
@section('meta_description', 'INDOBATTERY menjual aki mobil, aki motor, dan aki industri di Banjarmasin.')

@section('content')
    <div class="home-panels">
        @include('pages.home.sections.hero')
        @include('pages.home.sections.intro')
        @include('pages.home.sections.products')
        @include('pages.home.sections.warranty')
        @include('pages.home.sections.profile')
        @include('pages.home.sections.reviews')
        @include('pages.home.sections.whatsapp')
    </div>
@endsection
