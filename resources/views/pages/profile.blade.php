@extends('layouts.app')

@section('title', 'Profil, Keunggulan & Lokasi Toko Aki INDOBATTERY Banjarmasin')
@section('meta_description', 'INDOBATTERY berpengalaman puluhan tahun di Banjarmasin Selatan menyediakan aki 100% original. Cek aki digital dengan hasil cetak, buka setiap hari 09.00-18.00, antar pasang gratis 24 jam, garansi resmi hingga 12 bulan, dan tukar tambah aki lama.')

@section('content')
    @include('pages.profile.sections.intro')
    @include('pages.profile.sections.advantages')
    @include('pages.profile.sections.workflow')
    @include('pages.profile.sections.facilities')
    @include('pages.profile.sections.location')
@endsection
