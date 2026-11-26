@extends('layouts.app')

@section('title', 'Ulasan Pelanggan Toko Aki INDOBATTERY Banjarmasin')
@section('meta_description', 'Ulasan pelanggan mengenai pembelian aki dan layanan antar pasang 24 jam INDOBATTERY di Banjarmasin.')

@php
    $reviews = $site['reviews'] ?? [];
    $featuredReview = $reviews[0] ?? null;
    $remainingReviews = array_slice($reviews, 1);
@endphp

@section('content')
    <x-section bg="surface" padding="compact" aria-labelledby="reviews-heading">
        <div class="page-heading">
            <h1 id="reviews-heading">Ulasan pelanggan</h1>
            <p>Ulasan berikut adalah 10 data dummy untuk pratinjau tampilan dan akan diganti ulasan asli pelanggan setelah mendapat izin publikasi.</p>
        </div>
    </x-section>

    <x-section bg="surface-alt" aria-label="Daftar ulasan pratinjau">
        @if ($reviews === [])
            <div class="review-empty rounded-[12px] border border-line bg-surface p-6 sm:p-8">
                <h2>Belum ada ulasan untuk ditampilkan</h2>
                <p>Halaman ini tidak memakai ulasan contoh agar tidak menyerupai pengalaman pelanggan yang sebenarnya.</p>
                <a class="action-button action-button--blue" href="{{ route('home') }}">Kembali ke Beranda</a>
            </div>
        @else
            <p class="mb-6 rounded-[8px] border border-line bg-surface px-4 py-3 text-sm font-semibold text-ink-muted" role="note">
                ULASAN DUMMY (PRATINJAU): Data di bawah hanya contoh tata letak, bukan testimoni pelanggan asli.
            </p>

            @if ($featuredReview)
                <article class="rounded-[12px] border border-line bg-surface p-6 sm:p-8">
                    <p class="text-sm font-bold text-brand">{{ $featuredReview['service'] }}</p>
                    <blockquote class="mt-3 max-w-[66ch] text-lg leading-relaxed font-medium text-ink sm:text-xl">
                        &ldquo;{{ $featuredReview['comment'] }}&rdquo;
                    </blockquote>
                    <p class="mt-4 text-sm font-bold text-ink">
                        {{ $featuredReview['author'] }}
                        <span class="font-normal text-ink-muted">&middot; {{ $featuredReview['area'] }}</span>
                    </p>
                </article>
            @endif

            @if ($remainingReviews !== [])
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($remainingReviews as $review)
                        <article class="flex flex-col justify-between gap-4 rounded-[12px] border border-line bg-surface p-5">
                            <div>
                                <p class="text-xs font-bold text-brand">{{ $review['service'] }}</p>
                                <blockquote class="mt-2.5 text-sm leading-relaxed text-ink">
                                    &ldquo;{{ $review['comment'] }}&rdquo;
                                </blockquote>
                            </div>
                            <p class="text-xs font-bold text-ink">
                                {{ $review['author'] }}
                                <span class="font-normal text-ink-muted">&middot; {{ $review['area'] }}</span>
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        @endif
    </x-section>
@endsection
