@extends('layouts.app')

@section('title', 'Cek Status Garansi Aki Online | INDOBATTERY Banjarmasin')
@section('meta_description', 'Cek status dan masa berlaku garansi resmi pembelian aki INDOBATTERY di Banjarmasin secara online dengan kode garansi.')

@section('content')
    <x-section bg="brand" padding="compact" aria-labelledby="warranty-heading">
        <div class="page-heading">
            <h1 id="warranty-heading">Cek Garansi</h1>
            <p>Masukkan kode garansi dari struk atau kartu garansi INDOBATTERY Anda untuk melihat status perlindungan aki.</p>
        </div>
    </x-section>

    <x-section bg="surface-alt" aria-label="Form cek garansi aki">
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
                <p id="code-hint" class="form-hint">Format kode garansi: <code class="warranty-code">{{ $exampleCode }}</code> (lihat struk/kartu garansi).</p>

                @error('code')
                    <p id="code-error" class="form-error" role="alert">{{ $message }}</p>
                @enderror

                <label for="warranty-phone" class="mt-3">4 digit terakhir No. HP (untuk unduh struk PDF)</label>
                <input
                    id="warranty-phone"
                    name="phone"
                    type="text"
                    inputmode="numeric"
                    maxlength="20"
                    value="{{ old('phone', $submittedPhone ?? '') }}"
                    placeholder="Contoh: 7890"
                    autocomplete="off"
                    aria-describedby="phone-hint @if ($errors->has('phone')) phone-error @endif"
                >
                <p id="phone-hint" class="form-hint">Opsional untuk cek status. Wajib diisi dan cocok untuk mengunduh struk PDF.</p>

                @error('phone')
                    <p id="phone-error" class="form-error" role="alert">{{ $message }}</p>
                @enderror

                <button class="action-button action-button--blue" type="submit" data-warranty-submit>
                    Cek Garansi
                </button>
            </form>

            @if ($notFound)
                <div class="lookup-message" role="status">
                    <h2>Kode tidak ditemukan</h2>
                    <p>Periksa kembali kode garansi atau 4 digit terakhir No. HP pada struk Anda, atau tanyakan langsung ke tim INDOBATTERY lewat WhatsApp.</p>
                    <a
                        class="action-button action-button--whatsapp gap-2"
                        href="{{ $site['store']['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <x-whatsapp-icon size="h-5 w-5" />
                        <span>Tanya via WhatsApp</span>
                    </a>
                </div>
            @endif

            @if ($warrantyResult)
                <div class="warranty-result" aria-labelledby="warranty-result-heading" aria-live="polite">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 id="warranty-result-heading">Status garansi aki</h2>
                        <span @class([
                            'inline-flex items-center rounded-full px-3 py-1 text-xs font-bold',
                            'bg-ok-tint text-ok' => $warrantyResult['is_active'] ?? true,
                            'bg-alert-tint text-alert' => ! ($warrantyResult['is_active'] ?? true),
                        ])>
                            {{ ($warrantyResult['is_active'] ?? true) ? $warrantyResult['status'] : 'Habis · Tidak Berlaku' }}
                        </span>
                    </div>
                    @if (! ($warrantyResult['is_active'] ?? true))
                        <div class="rounded-[8px] border border-alert/30 bg-alert-tint px-4 py-3 text-sm font-semibold text-alert" role="status">
                            Garansi ini sudah tidak berlaku karena masa berlakunya berakhir pada {{ $warrantyResult['expiry_date'] }}.
                        </div>
                    @endif
                    <dl class="store-facts">
                        <div>
                            <dt>Kode garansi</dt>
                            <dd class="warranty-code">{{ $warrantyResult['code'] ?? strtoupper((string) ($submittedCode ?? $exampleCode)) }}</dd>
                            <button type="button" class="action-button action-button--outline-blue mt-2" onclick="navigator.clipboard.writeText('{{ $warrantyResult['code'] ?? strtoupper((string) ($submittedCode ?? $exampleCode)) }}');this.textContent='Tersalin'">
                                Salin kode
                            </button>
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
                    </dl>
                    @if (! empty($warrantyResult['pdf_url']))
                        <a
                            class="action-button action-button--outline-blue"
                            href="{{ $warrantyResult['pdf_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Download Struk PDF
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </x-section>
@endsection
