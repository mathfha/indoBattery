@extends('layouts.app')

@section('title', 'Ulasan | INDOBATTERY Banjarmasin')
@section('meta_description', 'Informasi ulasan pelanggan INDOBATTERY di Banjarmasin.')

@section('content')
    <div class="content-page">
        <section class="page-heading" aria-labelledby="reviews-heading">
            <h1 id="reviews-heading">Ulasan pelanggan</h1>
            <p>Ulasan asli akan ditampilkan setelah tersedia dan pemiliknya memberi izin untuk dipublikasikan.</p>
        </section>

        <section class="review-empty" aria-label="Belum ada ulasan">
            <h2>Belum ada ulasan untuk ditampilkan</h2>
            <p>Halaman ini tidak memakai ulasan contoh agar tidak menyerupai pengalaman pelanggan yang sebenarnya.</p>
            <a class="action-button action-button--blue" href="{{ route('home') }}">Kembali ke Beranda</a>
        </section>
    </div>
@endsection
