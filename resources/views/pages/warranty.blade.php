@extends('layouts.app')

@section('title', 'Cek Status Garansi Aki Online — INDOBATTERY Banjarmasin')
@section('meta_description', 'Cek status dan masa berlaku garansi resmi pembelian aki INDOBATTERY di Banjarmasin secara online dengan kode garansi.')

@section('content')
    <x-section bg="brand" padding="compact" aria-labelledby="warranty-heading">
        <div class="page-heading">
            <h1 id="warranty-heading">Cek Garansi</h1>
            <p>Masukkan kode contoh di bawah untuk melihat tampilan hasil. Data ini hanya pratinjau, bukan catatan garansi toko.</p>
        </div>
    </x-section>

    <x-section bg="surface-alt" aria-label="Form cek garansi contoh">
        <div class="warranty-lookup rounded-[12px] border border-line bg-surface p-5 sm:p-8 lg:max-w-[900px]">
            <form class="warranty-form" method="POST" action="{{ route('warranty.check') }}" data-warranty-form>
                @csrf
                <label for="warranty-code">Kode garansi</label>
                <input
                    id="warranty-code"
                    name="code"
                    type="text"
                    value="{{ old('code', $submittedCode ?? '') }}"
                    placeholder="{{ $exampleCode }}"
                    autocomplete="off"
                    aria-describedby="code-hint @if ($errors->has('code')) code-error @endif"
                    required
                >
                <p id="code-hint" class="form-hint">Kode contoh: <code class="warranty-code">{{ $exampleCode }}</code></p>

                @error('code')
                    <p id="code-error" class="form-error" role="alert">{{ $message }}</p>
                @enderror

                <button class="action-button action-button--blue" type="submit" data-warranty-submit>
                    Cek kode contoh
                </button>
            </form>

            @if ($notFound)
                <div class="lookup-message" role="status">
                    <h2>Kode contoh tidak ditemukan</h2>
                    <p>Coba masukkan kode contoh yang ditampilkan di atas.</p>
                </div>
            @endif

            @if ($warrantyResult)
                <div class="warranty-result" aria-labelledby="warranty-result-heading" aria-live="polite">
                    <h2 id="warranty-result-heading">Hasil data contoh</h2>
                    <dl class="store-facts">
                        <div>
                            <dt>Kode garansi</dt>
                            <dd class="warranty-code">{{ strtoupper((string) ($submittedCode ?? $exampleCode)) }}</dd>
                        </div>
                        <div>
                            <dt>Nama pelanggan</dt>
                            <dd>{{ $warrantyResult['customer_name'] }}</dd>
                        </div>
                        <div>
                            <dt>Produk</dt>
                            <dd>{{ $warrantyResult['product_name'] }}</dd>
                        </div>
                        <div>
                            <dt>Merek</dt>
                            <dd>{{ $warrantyResult['brand'] }}</dd>
                        </div>
                        <div>
                            <dt>Tanggal pembelian</dt>
                            <dd>{{ $warrantyResult['purchase_date'] }}</dd>
                        </div>
                        <div>
                            <dt>Masa berlaku sampai</dt>
                            <dd>{{ $warrantyResult['expiry_date'] }}</dd>
                        </div>
                        <div>
                            <dt>Status</dt>
                            <dd>{{ $warrantyResult['status'] }} (data contoh)</dd>
                        </div>
                    </dl>
                </div>
            @endif
        </div>
    </x-section>

    @include('pages.home.sections.whatsapp')
@endsection
