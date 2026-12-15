@php
    $additionalItems = $warranty->relationLoaded('items') ? $warranty->items : $warranty->items()->get();
    $logoPath = public_path('images/logo/indobattery-invoice-logo.png');
    $watermarkPath = public_path('images/logo/indobattery-invoice-watermark.png');
    $logoDataUri = is_file($logoPath) ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($logoPath)) : null;
    $watermarkDataUri = is_file($watermarkPath) ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($watermarkPath)) : null;
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>INVOICE {{ $warranty->code }} | {{ $store['name'] }}</title>
    <style>
        @page {
            size: A5 landscape;
            margin: 10px 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            line-height: 1.35;
            color: #0F172A;
            background: #FFFFFF;
        }

        .invoice-shell {
            position: relative;
            border: 1.5px solid #0D3B86;
            border-radius: 6px;
            background: #FFFFFF;
            overflow: hidden;
        }

        .top-stripe-red {
            height: 4px;
            background: #B91C1C;
        }

        .top-stripe-navy {
            height: 3px;
            background: #0D3B86;
        }

        .content-pad {
            padding: 8px 14px 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
        }

        .logo-img {
            height: 30px;
            width: auto;
            display: block;
        }

        .tagline-wrap {
            margin-top: 2px;
            font-size: 8.5px;
            font-weight: 700;
            font-style: italic;
            color: #0D3B86;
            letter-spacing: 0.03em;
        }

        .tagline-dash {
            color: #DC2626;
            font-style: normal;
            font-weight: 700;
        }

        .slogan-box {
            background: #0D3B86;
            color: #FFFFFF;
            padding: 7px 14px;
            border-radius: 6px;
            text-align: right;
        }

        .slogan-text {
            margin: 0;
            font-size: 11px;
            font-weight: 700;
            font-style: italic;
            line-height: 1.15;
        }

        .slogan-accent {
            height: 2px;
            background: #F5BE2E;
            margin-top: 4px;
            width: 85%;
            margin-left: auto;
        }

        .title-divider {
            margin: 7px 0 6px;
        }

        .title-line {
            height: 2px;
            background: #0D3B86;
        }

        .title-pill {
            background: #0D3B86;
            color: #FFFFFF;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            font-style: italic;
            letter-spacing: 0.08em;
            padding: 4px 18px;
            border-radius: 12px;
            white-space: nowrap;
        }

        .buyer-table {
            margin-bottom: 6px;
        }

        .buyer-table td {
            vertical-align: top;
            font-size: 9px;
            padding: 1.5px 0;
        }

        .info-label {
            display: inline-block;
            width: 72px;
            font-weight: 700;
            color: #0D3B86;
        }

        .section-rule {
            border-top: 1.5px solid #0D3B86;
            margin: 4px 0 7px;
        }

        .items-box {
            position: relative;
            border: 1.2px solid #0D3B86;
            border-radius: 6px;
            overflow: hidden;
            background: #FFFFFF;
        }

        .watermark-layer {
            position: absolute;
            top: 24px;
            left: 50%;
            width: 240px;
            margin-left: -120px;
            text-align: center;
            z-index: 1;
        }

        .watermark-img {
            width: 210px;
            height: auto;
        }

        .watermark-tagline {
            margin-top: -6px;
            font-size: 8px;
            font-weight: 700;
            font-style: italic;
            color: #CBD5E1;
        }

        .items-table {
            position: relative;
            z-index: 2;
        }

        .items-table th {
            background: #0E4FA8;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 8.5px;
            padding: 5px 6px;
            text-align: center;
            border-right: 1px solid #3B82F6;
        }

        .items-table th:last-child {
            border-right: none;
        }

        .items-table td {
            padding: 7px 7px;
            font-size: 9px;
            border-top: 1px solid #CBD5E1;
            border-right: 1px solid #CBD5E1;
            vertical-align: top;
            background: transparent;
        }

        .items-table td:last-child {
            border-right: none;
        }

        .items-row td {
            height: 62px;
        }

        .items-row-compact td {
            height: auto;
            padding: 5px 7px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-banner {
            margin-top: 7px;
            background: #0D3B86;
            color: #FFFFFF;
            border-radius: 8px;
            padding: 6px 14px;
        }

        .total-banner td {
            color: #FFFFFF;
            font-weight: 700;
            font-style: italic;
            vertical-align: middle;
        }

        .total-label-cell {
            font-size: 12px;
            letter-spacing: 0.14em;
        }

        .total-amount-cell {
            font-size: 13px;
            text-align: right;
        }

        .bottom-meta {
            margin-top: 6px;
        }

        .bottom-meta td {
            vertical-align: top;
            font-size: 8.5px;
        }

        .thankyou-title {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            font-style: italic;
            color: #0F172A;
        }

        .thankyou-rule {
            height: 2px;
            width: 115px;
            background: #DC2626;
            margin: 2px 0 4px;
        }

        .warranty-check-table {
            width: auto;
            border-collapse: collapse;
        }

        .warranty-check-table td {
            padding: 0 0 3px 0;
            vertical-align: middle;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 7.2px;
            color: #0D3B86;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        .warranty-check-table td.chk-box-cell {
            width: 11px;
            padding-right: 3px;
        }

        .warranty-check-table td.chk-text-cell {
            padding-right: 7px;
        }

        .checkbox {
            display: block;
            width: 8.5px;
            height: 8.5px;
            border: 1.2px solid #0D3B86;
            border-radius: 2px;
            text-align: center;
            line-height: 8px;
            font-size: 7px;
            font-weight: 700;
        }

        .checkbox.is-checked {
            background: #0D3B86;
            color: #FFFFFF;
        }

        .code-row {
            margin-top: 6px;
            text-align: right;
        }

        .code-pill {
            display: inline-block;
            padding: 4px 8px;
            border: 1.2px solid #0D3B86;
            background: #EFF6FF;
            color: #0D3B86;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 8px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: 0.02em;
            border-radius: 4px;
            white-space: nowrap;
        }

        .code-label {
            font-family: 'DejaVu Sans', sans-serif;
            font-weight: 700;
            font-size: 7.8px;
            letter-spacing: 0;
        }

        .code-value {
            font-family: 'DejaVu Sans Mono', monospace;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .footer-band {
            margin-top: 6px;
            background: #0D3B86;
            color: #FFFFFF;
        }

        .footer-left {
            padding: 6px 12px;
            color: #FFFFFF;
            font-size: 7.5px;
            line-height: 1.4;
        }

        .footer-badge-24h {
            width: 120px;
            background: #B91C1C;
            color: #FFFFFF;
            text-align: center;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .badge-24h-top {
            margin: 0;
            font-size: 8.5px;
            font-weight: 700;
            font-style: italic;
            letter-spacing: 0.04em;
        }

        .badge-24h-main {
            margin: 1px 0 0;
            font-size: 13px;
            font-weight: 700;
            font-style: italic;
            color: #F5BE2E;
            line-height: 1;
        }
    </style>
</head>
<body>
    <div class="invoice-shell">
        <div class="top-stripe-red"></div>
        <div class="top-stripe-navy"></div>

        <div class="content-pad">
            <table class="header-table">
                <tr>
                    <td style="width: 64%;">
                        @if ($logoDataUri !== null)
                            <img src="{{ $logoDataUri }}" alt="{{ $store['name'] }}" class="logo-img">
                        @else
                            <strong style="font-size: 18px; color: #0D3B86;">INDOBATTERY</strong>
                        @endif
                        <div class="tagline-wrap">
                            <span class="tagline-dash">&#9473;&#9473;</span>
                            Powering Your Journey
                            <span class="tagline-dash">&#9473;&#9473;</span>
                        </div>
                    </td>
                    <td style="width: 36%;">
                        <div class="slogan-box">
                            <p class="slogan-text">More Power<br>More Distance</p>
                            <div class="slogan-accent"></div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="title-divider">
                <tr>
                    <td style="width: 28%; vertical-align: middle;"><div class="title-line"></div></td>
                    <td style="width: 44%; text-align: center; vertical-align: middle;">
                        <div class="title-pill">INVOICE &amp; GARANSI</div>
                    </td>
                    <td style="width: 28%; vertical-align: middle;"><div class="title-line"></div></td>
                </tr>
            </table>

            <table class="buyer-table">
                <tr>
                    <td style="width: 55%; padding-right: 10px;">
                        <div><span class="info-label">Pembeli</span>: <strong>{{ $warranty->customer_name }}</strong></div>
                        <div><span class="info-label">No. HP</span>: {{ $warranty->phone ?: '-' }}</div>
                        <div><span class="info-label">Alamat</span>: {{ $warranty->customer_address ?: '-' }}</div>
                    </td>
                    <td style="width: 45%;">
                        <div><span class="info-label">No. Polisi</span>: {{ $warranty->license_plate ?: '-' }}</div>
                        <div><span class="info-label">Kendaraan</span>: {{ $warranty->vehicle ?: '-' }}</div>
                        <div><span class="info-label">Tanggal</span>: {{ $warranty->purchase_date->translatedFormat('d M Y') }}</div>
                    </td>
                </tr>
            </table>

            <div class="section-rule"></div>

            <div class="items-box">
                @if ($watermarkDataUri !== null)
                    <div class="watermark-layer">
                        <img src="{{ $watermarkDataUri }}" alt="" class="watermark-img">
                        <div class="watermark-tagline">Powering Your Journey</div>
                    </div>
                @endif

                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 6%;">NO.</th>
                            <th style="width: 40%;">NAMA BARANG</th>
                            <th style="width: 8%;">QTY</th>
                            <th style="width: 16%;">HARGA SATUAN</th>
                            <th style="width: 14%;">POTONGAN</th>
                            <th style="width: 16%;">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="{{ $additionalItems->isEmpty() ? 'items-row' : 'items-row-compact' }}">
                            <td class="text-center">1</td>
                            <td>
                                <strong>{{ $warranty->product_name }}</strong><br>
                                <span style="font-size: 8px; color: #475569;">Merek: {{ $warranty->brand }}@if (filled($warranty->vehicle)) &middot; {{ $warranty->vehicle }}@endif</span>
                                @if (filled($warranty->notes))
                                    <br><span style="font-size: 7.5px; color: #475569;">Catatan: {{ $warranty->notes }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $warranty->qty }}</td>
                            <td class="text-right">Rp {{ number_format($warranty->unit_price, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($warranty->discount, 0, ',', '.') }}</td>
                            <td class="text-right"><strong>Rp {{ number_format($warranty->mainItemTotalAmount(), 0, ',', '.') }}</strong></td>
                        </tr>
                        @foreach ($additionalItems as $item)
                            <tr class="items-row-compact">
                                <td class="text-center">{{ $loop->iteration + 1 }}</td>
                                <td>
                                    <strong>{{ $item->product_name }}</strong>
                                    @if (filled($item->brand))
                                        <br><span style="font-size: 8px; color: #475569;">Merek: {{ $item->brand }}</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($item->discount, 0, ',', '.') }}</td>
                                <td class="text-right"><strong>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="total-banner">
                <table>
                    <tr>
                        <td class="total-label-cell">T O T A L</td>
                        <td class="total-amount-cell">Rp {{ number_format($warranty->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <table class="bottom-meta">
                <tr>
                    <td style="width: 61%; padding-right: 6px;">
                        <p class="thankyou-title">Terima Kasih</p>
                        <div class="thankyou-rule"></div>
                        <table class="warranty-check-table">
                            <tr>
                                <td class="chk-box-cell">
                                    <span class="checkbox {{ $warranty->warranty_months === 12 ? 'is-checked' : '' }}">{!! $warranty->warranty_months === 12 ? '&#10003;' : '&nbsp;' !!}</span>
                                </td>
                                <td class="chk-text-cell">Aki Kering (Garansi 1 Tahun)</td>
                                <td class="chk-box-cell">
                                    <span class="checkbox {{ $warranty->warranty_months === 6 ? 'is-checked' : '' }}">{!! $warranty->warranty_months === 6 ? '&#10003;' : '&nbsp;' !!}</span>
                                </td>
                                <td class="chk-text-cell">Aki Basah (Garansi 6 Bulan)</td>
                                <td class="chk-box-cell">
                                    <span class="checkbox {{ $warranty->warranty_months === 3 ? 'is-checked' : '' }}">{!! $warranty->warranty_months === 3 ? '&#10003;' : '&nbsp;' !!}</span>
                                </td>
                                <td class="chk-text-cell" style="padding-right: 0;">Aki Motor (Garansi 3 Bulan)</td>
                            </tr>
                            @if (! in_array($warranty->warranty_months, [3, 6, 12], true) && $warranty->warranty_months > 0)
                                <tr>
                                    <td class="chk-box-cell">
                                        <span class="checkbox is-checked">&#10003;</span>
                                    </td>
                                    <td class="chk-text-cell" colspan="5">Garansi {{ $warranty->warranty_months }} Bulan</td>
                                </tr>
                            @endif
                        </table>
                    </td>
                    <td style="width: 39%; text-align: right;">
                        <div>Banjarmasin, <strong>{{ $warranty->purchase_date->translatedFormat('d M Y') }}</strong></div>
                        @if ($warranty->isActive())
                            <div>Berlaku s/d <strong>{{ $warranty->expiry_date->translatedFormat('d M Y') }}</strong> (Aktif)</div>
                        @else
                            <div style="color: #B91C1C; font-weight: 700;">
                                Garansi sudah tidak berlaku (habis {{ $warranty->expiry_date->translatedFormat('d M Y') }})
                            </div>
                        @endif
                        <div class="code-row">
                            <span class="code-pill"><span class="code-label">Kode Garansi:</span> <span class="code-value">{{ $warranty->code }}</span></span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <table class="footer-band">
            <tr>
                <td class="footer-left">
                    <div>
                        <strong>IG / TikTok:</strong> @indobattery &nbsp;&middot;&nbsp;
                        <strong>FB:</strong> Indobattery &nbsp;&middot;&nbsp;
                        <strong>WA:</strong> {{ $store['phone'] }}
                    </div>
                    <div>{{ $store['address'] }}</div>
                </td>
                <td class="footer-badge-24h">
                    <p class="badge-24h-top">LAYANAN</p>
                    <p class="badge-24h-main">24 JAM</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
