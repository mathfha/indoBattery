@extends('layouts.app')

@section('title', 'Ulasan Pelanggan Toko Aki INDOBATTERY Banjarmasin')
@section('meta_description', 'Kesan singkat dan komentar positif pelanggan setelah ganti, cek, dan antar pasang aki 24 jam di INDOBATTERY Banjarmasin.')

@php
    $featuredReview = $reviews[0] ?? null;
    $remainingReviews = array_slice($reviews, 1);
@endphp

@section('content')
    <x-section bg="brand" padding="compact" aria-labelledby="reviews-heading">
        <div class="page-heading">
            <h1 id="reviews-heading">Ulasan pelanggan</h1>
            <p>Kesan singkat pelanggan setelah menggunakan layanan cek, ganti, dan antar pasang aki di INDOBATTERY Banjarmasin.</p>
        </div>
    </x-section>

    <x-section bg="surface-alt" aria-label="Daftar ulasan pelanggan" data-review-list>
        @if ($reviews === [])
            <div class="review-empty rounded-[12px] border border-line bg-surface p-6 sm:p-8">
                <h2>Belum ada ulasan untuk ditampilkan</h2>
                <p>Halaman ini tidak memakai ulasan contoh agar tidak menyerupai pengalaman pelanggan yang sebenarnya.</p>
                <a class="action-button action-button--blue" href="{{ route('home') }}">Kembali ke Beranda</a>
            </div>
        @else
            @if ($isPreview)
                <p class="mb-6 rounded-[8px] border border-line bg-surface px-4 py-3 text-sm font-medium text-ink-muted" role="note">
                    <strong class="font-bold text-ink">ULASAN DUMMY (PRATINJAU):</strong> Data di bawah adalah contoh format ulasan untuk meninjau tata letak dan akan diganti testimoni asli pelanggan setelah terkonfirmasi.
                </p>
            @endif

            @if ($categories !== [])
                <nav class="mb-6 flex flex-wrap gap-2" aria-label="Filter kategori layanan ulasan">
                    <a
                        href="{{ route('reviews') }}"
                        @class(['review-filter-tab', 'is-active' => $activeCategory === null])
                        data-review-filter="semua"
                        @if ($activeCategory === null) aria-current="true" @endif
                    >
                        Semua layanan
                    </a>
                    @foreach ($categories as $slug => $label)
                        <a
                            href="{{ route('reviews', ['kategori' => $slug]) }}"
                            @class(['review-filter-tab', 'is-active' => $activeCategory === $slug])
                            data-review-filter="{{ $slug }}"
                            @if ($activeCategory === $slug) aria-current="true" @endif
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if ($featuredReview)
                <x-review-card
                    :review="$featuredReview"
                    :featured="true"
                    :hidden="$activeCategory !== null && $featuredReview['category'] !== $activeCategory"
                />
            @endif

            @if ($remainingReviews !== [])
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($remainingReviews as $review)
                        <x-review-card
                            :review="$review"
                            :hidden="$activeCategory !== null && $review['category'] !== $activeCategory"
                        />
                    @endforeach
                </div>
            @endif

            <div class="review-empty mt-6 hidden rounded-[12px] border border-line bg-surface p-6" data-review-filter-empty>
                <h2>Belum ada ulasan di kategori ini</h2>
                <p>Pilih kategori lain atau tampilkan semua layanan.</p>
                <a class="action-button action-button--blue" href="{{ route('reviews') }}">Tampilkan semua ulasan</a>
            </div>
        @endif
    </x-section>

    <x-section bg="brand-dark" inner-class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center" aria-labelledby="reviews-cta-heading">
        <div class="max-w-[60ch]">
            <h2 id="reviews-cta-heading">Sudah pernah ganti atau cek aki di INDOBATTERY?</h2>
            <p class="mt-3 text-white/90">
                Bagikan pengalaman Anda langsung lewat WhatsApp atau cek masa berlaku garansi aki Anda secara mandiri.
            </p>
        </div>
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
            <a
                class="action-button action-button--whatsapp gap-2"
                href="{{ $site['store']['whatsapp_review_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                <x-whatsapp-icon size="h-[18px] w-[18px]" />
                <span>Kirim ulasan via WhatsApp</span>
            </a>
            <a class="action-button action-button--outline-light" href="{{ route('warranty') }}">Cek Garansi</a>
        </div>
    </x-section>
@endsection
