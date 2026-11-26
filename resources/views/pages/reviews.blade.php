@extends('layouts.app')

@section('title', 'Ulasan Pelanggan Toko Aki INDOBATTERY Banjarmasin')
@section('meta_description', 'Ulasan pelanggan mengenai pembelian aki dan layanan antar pasang 24 jam INDOBATTERY di Banjarmasin.')

@section('content')
    <x-section bg="surface" padding="compact" aria-labelledby="reviews-heading">
        <div class="page-heading">
            <h1 id="reviews-heading">Ulasan pelanggan</h1>
            <p>Ulasan asli akan ditampilkan setelah tersedia dan pemiliknya memberi izin untuk dipublikasikan.</p>
        </div>
    </x-section>

    <x-section bg="surface-alt" aria-label="Belum ada ulasan">
        <div class="review-empty rounded-[12px] border border-line bg-surface p-6 sm:p-8">
            <h2>Belum ada ulasan untuk ditampilkan</h2>
            <p>Halaman ini tidak memakai ulasan contoh agar tidak menyerupai pengalaman pelanggan yang sebenarnya.</p>
            <a class="action-button action-button--blue" href="{{ route('home') }}">Kembali ke Beranda</a>
        </div>
    </x-section>
@endsection
