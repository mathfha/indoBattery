<x-filament-panels::page>
    @php
        /** @var \App\Models\Warranty $warranty */
        $warranty = $this->getRecord();
        $warranty->loadMissing('items');
        $additionalItems = $warranty->items;
        $store = config('indobattery.store');
    @endphp

    <style>
        .ib-inv-card {
            max-width: 900px;
            margin: 0 auto;
            border: 1.5px solid #0D3B86;
            border-radius: 12px;
            background: #FFFFFF;
            overflow: hidden;
            color: #0F172A;
            font-size: 13px;
            line-height: 1.45;
            box-shadow: 0 10px 28px -12px rgba(13, 59, 134, 0.2);
        }
        .ib-top-stripes {
            display: flex;
            flex-direction: column;
        }
        .ib-top-stripes span:first-child {
            height: 5px;
            background: #B91C1C;
        }
        .ib-top-stripes span:last-child {
            height: 4px;
            background: #0D3B86;
        }
        .ib-inv-body {
            padding: 18px 20px 14px;
        }
        .ib-inv-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .ib-logo-img {
            height: 42px;
            width: auto;
            display: block;
        }
        .ib-tagline {
            margin-top: 4px;
            font-size: 12px;
            font-weight: 700;
            font-style: italic;
            color: #0D3B86;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ib-tagline-bar {
            display: inline-block;
            width: 24px;
            height: 3px;
            border-radius: 2px;
            background: #DC2626;
        }
        .ib-slogan-banner {
            background: linear-gradient(135deg, #0E4FA8 0%, #092C68 100%);
            color: #FFFFFF;
            padding: 10px 18px;
            border-radius: 8px;
            text-align: right;
        }
        .ib-slogan-banner p {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            font-style: italic;
            line-height: 1.2;
        }
        .ib-slogan-underline {
            height: 2.5px;
            width: 82%;
            margin: 5px 0 0 auto;
            background: #F5BE2E;
            border-radius: 2px;
        }
        .ib-title-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 14px 0 12px;
        }
        .ib-title-divider::before,
        .ib-title-divider::after {
            content: '';
            flex: 1;
            height: 2px;
            background: #0D3B86;
        }
        .ib-title-pill {
            background: #0D3B86;
            color: #FFFFFF;
            padding: 6px 26px;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 800;
            font-style: italic;
            letter-spacing: 0.08em;
            white-space: nowrap;
        }
        .ib-inv-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0D3B86;
            margin-bottom: 14px;
        }
        .ib-info-row {
            display: flex;
            gap: 8px;
            align-items: baseline;
            margin-bottom: 3px;
        }
        .ib-info-label {
            min-width: 88px;
            font-weight: 700;
            color: #0D3B86;
        }
        .ib-table-shell {
            position: relative;
            border: 1.5px solid #0D3B86;
            border-radius: 10px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .ib-watermark-wrap {
            position: absolute;
            inset: 38px 0 0 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            z-index: 1;
        }
        .ib-watermark-wrap img {
            width: min(360px, 75%);
            height: auto;
        }
        .ib-watermark-wrap span {
            margin-top: -10px;
            font-size: 11px;
            font-weight: 700;
            font-style: italic;
            color: rgba(15, 23, 42, 0.16);
            transform: rotate(-10deg);
        }
        .ib-inv-table-wrap {
            position: relative;
            z-index: 2;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .ib-inv-table {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        .ib-inv-table thead th {
            background: linear-gradient(180deg, #0E4FA8 0%, #0D3B86 100%);
            color: #FFFFFF;
            padding: 9px 10px;
            font-weight: 700;
            border-right: 1px solid rgba(255, 255, 255, 0.25);
        }
        .ib-inv-table thead th:last-child {
            border-right: none;
        }
        .ib-inv-table tbody td {
            padding: 14px 10px;
            border-top: 1px solid #CBD5E1;
            border-right: 1px solid #CBD5E1;
            vertical-align: top;
            min-height: 92px;
            background: transparent;
        }
        .ib-inv-table tbody td:last-child {
            border-right: none;
        }
        .ib-total-bar {
            margin-top: 12px;
            background: linear-gradient(135deg, #0D3B86 0%, #092C68 100%);
            color: #FFFFFF;
            border-radius: 10px;
            padding: 10px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 800;
            font-style: italic;
        }
        .ib-meta-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-top: 14px;
        }
        .ib-thankyou {
            font-size: 18px;
            font-weight: 800;
            font-style: italic;
            margin: 0;
        }
        .ib-thankyou-line {
            width: 145px;
            height: 2.5px;
            background: #DC2626;
            margin: 3px 0 6px;
        }
        .ib-footer-band {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            background: #0D3B86;
            color: #FFFFFF;
        }
        .ib-footer-info {
            padding: 10px 18px;
            font-size: 11.5px;
            line-height: 1.5;
            flex: 1;
        }
        .ib-footer-24h {
            background: #B91C1C;
            padding: 10px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-style: italic;
            font-weight: 800;
        }
        @media (min-width: 640px) {
            .ib-inv-body {
                padding: 20px 26px 16px;
            }
            .ib-inv-grid {
                grid-template-columns: 1.1fr 0.9fr;
                gap: 16px;
            }
        }
    </style>

    <div class="ib-inv-card">
        <div class="ib-top-stripes">
            <span></span>
            <span></span>
        </div>

        <div class="ib-inv-body">
            <div class="ib-inv-header">
                <div>
                    <img
                        src="{{ asset('images/logo/indobattery-invoice-logo.png') }}"
                        alt="{{ $store['name'] }}"
                        class="ib-logo-img"
                    >
                    <div class="ib-tagline">
                        <span class="ib-tagline-bar"></span>
                        <span>Powering Your Journey</span>
                        <span class="ib-tagline-bar"></span>
                    </div>
                </div>
                <div class="ib-slogan-banner">
                    <p>More Power<br>More Distance</p>
                    <div class="ib-slogan-underline"></div>
                </div>
            </div>

            <div class="ib-title-divider">
                <div class="ib-title-pill">INVOICE &amp; GARANSI</div>
            </div>

            <div class="ib-inv-grid">
                <div>
                    <div class="ib-info-row"><span class="ib-info-label">Pembeli</span>: <strong>{{ $warranty->customer_name }}</strong></div>
                    <div class="ib-info-row"><span class="ib-info-label">No. HP</span>: <span>{{ $warranty->phone ?: '-' }}</span></div>
                    <div class="ib-info-row"><span class="ib-info-label">Alamat</span>: <span>{{ $warranty->customer_address ?: '-' }}</span></div>
                </div>
                <div>
                    <div class="ib-info-row"><span class="ib-info-label">No. Polisi</span>: <span>{{ $warranty->license_plate ?: '-' }}</span></div>
                    <div class="ib-info-row"><span class="ib-info-label">Kendaraan</span>: <span>{{ $warranty->vehicle ?: '-' }}</span></div>
                    <div class="ib-info-row"><span class="ib-info-label">Tanggal</span>: <span>{{ $warranty->purchase_date->translatedFormat('d M Y') }}</span></div>
                </div>
            </div>

            <div class="ib-table-shell">
                <div class="ib-watermark-wrap" aria-hidden="true">
                    <img src="{{ asset('images/logo/indobattery-invoice-watermark.png') }}" alt="">
                    <span>Powering Your Journey</span>
                </div>

                <div class="ib-inv-table-wrap">
                    <table class="ib-inv-table">
                        <thead>
                            <tr>
                                <th style="width: 6%; text-align: center;">NO.</th>
                                <th style="width: 40%; text-align: left;">NAMA BARANG</th>
                                <th style="width: 8%; text-align: center;">QTY</th>
                                <th style="width: 16%; text-align: right;">HARGA SATUAN</th>
                                <th style="width: 14%; text-align: right;">POTONGAN</th>
                                <th style="width: 16%; text-align: right;">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align: center; {{ $additionalItems->isEmpty() ? 'height: 96px;' : '' }}">1</td>
                                <td>
                                    <strong>{{ $warranty->product_name }}</strong><br>
                                    <span style="font-size: 11px; color: #475569;">Merek: {{ $warranty->brand }}@if (filled($warranty->vehicle)) &middot; {{ $warranty->vehicle }}@endif</span>
                                    @if (filled($warranty->notes))
                                        <br><span style="font-size: 11px; color: #475569;">Catatan: {{ $warranty->notes }}</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">{{ $warranty->qty }}</td>
                                <td style="text-align: right;">Rp {{ number_format($warranty->unit_price, 0, ',', '.') }}</td>
                                <td style="text-align: right;">Rp {{ number_format($warranty->discount, 0, ',', '.') }}</td>
                                <td style="text-align: right;"><strong>Rp {{ number_format($warranty->mainItemTotalAmount(), 0, ',', '.') }}</strong></td>
                            </tr>
                            @foreach ($additionalItems as $item)
                                <tr>
                                    <td style="text-align: center;">{{ $loop->iteration + 1 }}</td>
                                    <td>
                                        <strong>{{ $item->product_name }}</strong>
                                        @if (filled($item->brand))
                                            <br><span style="font-size: 11px; color: #475569;">Merek: {{ $item->brand }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">{{ $item->qty }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($item->discount, 0, ',', '.') }}</td>
                                    <td style="text-align: right;"><strong>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="ib-total-bar">
                <span style="font-size: 15px; letter-spacing: 0.14em;">T O T A L</span>
                <span style="font-size: 18px;">Rp {{ number_format($warranty->total_amount, 0, ',', '.') }}</span>
            </div>

            <div class="ib-meta-bottom">
                <div>
                    <p class="ib-thankyou">Terima Kasih</p>
                    <div class="ib-thankyou-line"></div>
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; font-size: 12px; color: #0D3B86; font-weight: 700;">
                        <span style="display: inline-flex; align-items: center; gap: 5px;">
                            <span style="display: inline-flex; width: 15px; height: 15px; align-items: center; justify-content: center; border: 1.5px solid #0D3B86; border-radius: 3px; background: {{ $warranty->warranty_months === 12 ? '#0D3B86' : '#FFFFFF' }}; color: #FFFFFF;">
                                @if ($warranty->warranty_months === 12)
                                    <svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </span>
                            <span>Aki Kering (Garansi 1 Tahun)</span>
                        </span>
                        <span style="display: inline-flex; align-items: center; gap: 5px;">
                            <span style="display: inline-flex; width: 15px; height: 15px; align-items: center; justify-content: center; border: 1.5px solid #0D3B86; border-radius: 3px; background: {{ $warranty->warranty_months === 6 ? '#0D3B86' : '#FFFFFF' }}; color: #FFFFFF;">
                                @if ($warranty->warranty_months === 6)
                                    <svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </span>
                            <span>Aki Basah (Garansi 6 Bulan)</span>
                        </span>
                        <span style="display: inline-flex; align-items: center; gap: 5px;">
                            <span style="display: inline-flex; width: 15px; height: 15px; align-items: center; justify-content: center; border: 1.5px solid #0D3B86; border-radius: 3px; background: {{ $warranty->warranty_months === 3 ? '#0D3B86' : '#FFFFFF' }}; color: #FFFFFF;">
                                @if ($warranty->warranty_months === 3)
                                    <svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </span>
                            <span>Aki Motor (Garansi 3 Bulan)</span>
                        </span>
                        @if (! in_array($warranty->warranty_months, [3, 6, 12], true) && $warranty->warranty_months > 0)
                            <span style="display: inline-flex; align-items: center; gap: 5px;">
                                <span style="display: inline-flex; width: 15px; height: 15px; align-items: center; justify-content: center; border: 1.5px solid #0D3B86; border-radius: 3px; background: #0D3B86; color: #FFFFFF;">
                                    <svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                <span>Garansi {{ $warranty->warranty_months }} Bulan</span>
                            </span>
                        @endif
                    </div>
                </div>
                <div style="text-align: right; font-size: 12px;">
                    <div>Banjarmasin, <strong>{{ $warranty->purchase_date->translatedFormat('d M Y') }}</strong></div>
                    @if ($warranty->isActive())
                        <div>Berlaku s/d <strong>{{ $warranty->expiry_date->translatedFormat('d M Y') }}</strong> (Aktif)</div>
                    @else
                        <div style="color: #B91C1C; font-weight: 700;">
                            Garansi sudah tidak berlaku (habis {{ $warranty->expiry_date->translatedFormat('d M Y') }})
                        </div>
                    @endif
                    <div style="margin-top: 4px;">
                        <span style="display: inline-block; padding: 3px 9px; border: 1.5px solid #0D3B86; background: #EFF6FF; color: #0D3B86; font-family: ui-monospace, monospace; font-weight: 700; border-radius: 5px;">
                            Kode Garansi: {{ $warranty->code }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="ib-footer-band">
            <div class="ib-footer-info">
                <div>
                    <strong>IG / TikTok:</strong> @indobattery &nbsp;&middot;&nbsp;
                    <strong>FB:</strong> Indobattery &nbsp;&middot;&nbsp;
                    <strong>WA:</strong> {{ $store['phone'] }}
                </div>
                <div>{{ $store['address'] }}</div>
            </div>
            <div class="ib-footer-24h">
                <span style="font-size: 10px; letter-spacing: 0.06em;">LAYANAN</span>
                <span style="font-size: 17px; color: #F5BE2E; line-height: 1.05;">24 JAM</span>
            </div>
        </div>
    </div>
</x-filament-panels::page>
