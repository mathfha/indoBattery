@extends('layouts.app')

@section('title', $pageTitle . ' | INDOBATTERY')
@section('meta_description', 'Informasi ' . strtolower($pageTitle) . ' INDOBATTERY di Banjarmasin.')

@section('content')
    <section class="home-panel pending-panel">
        <h1>{{ $pageTitle }}</h1>
        <p>Konten halaman ini akan ditambahkan setelah materi dari pemilik tersedia.</p>
        <a class="action-button action-button--blue" href="{{ route('home') }}">Kembali ke Beranda</a>
    </section>
@endsection
