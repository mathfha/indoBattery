<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>INVOICE {{ $warranty->code }} — {{ $store['name'] }}</title>
    <style>
        @page {
            size: A5 landscape;
            margin: 14px 18px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.35;
            color: #0F172A;
            background: #FFFFFF;
        }

        .invoice-frame {
            border: 1.5px solid #0F172A;
            padding: 12px 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: top;
        }

        .brand-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.05;
        }

        .brand-indo {
            color: #DC2626;
        }

        .brand-battery {
            color: #1D4ED8;
        }

        .brand-badge {
            display: inline-block;
            padding: 1px 5px;
            margin: 0 3px;
            border: 1.5px solid #0F172A;
            border-radius: 3px;
            background: #F5BE2E;
            color: #0F172A;
            font-size: 11px;
            vertical-align: middle;
        }

        .service-heading {
            margin: 6px 0 3px;
            font-size: 9.5px;
            font-weight: 700;
            color: #0F172A;
        }

        .service-grid td {
            font-size: 9px;
            font-weight: 600;
            padding: 1px 10px 1px 0;
        }

        .banner-red {
            background: #B91C1C;
            color: #FFFFFF;
            text-align: center;
            padding: 5px 10px;
            border-radius: 3px;
            margin-bottom: 6px;
        }

        .banner-red-title {
            margin: 0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .banner-red-phone {
            margin: 2px 0 0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
        }

        .header-meta {
            font-size: 9px;
            line-height: 1.4;
        }

        .divider-double {
            border-top: 2px solid #0F172A;
            border-bottom: 1px solid #0F172A;
            height: 4px;
            margin: 8px 0;
        }

        .buyer-table {
            margin-bottom: 8px;
        }

        .buyer-table td {
            vertical-align: top;
            font-size: 9.5px;
            padding: 2px 0;
        }

        .buyer-title {
            font-size: 9.5px;
            font-weight: 700;
            margin: 0 0 3px;
        }

        .field-label {
            display: inline-block;
            width: 64px;
            font-weight: 700;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #0F172A;
            padding: 6px 7px;
            font-size: 9.5px;
        }

        .items-table thead th {
            background: #F8FAFC;
            font-weight: 700;
            text-align: center;
        }

        .items-row td {
            height: 76px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .warranty-check-cell {
            font-size: 9px;
            color: #B91C1C;
            font-weight: 700;
            line-height: 1.55;
        }

        .checkbox {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1.2px solid #B91C1C;
            text-align: center;
            line-height: 9px;
            font-size: 8px;
            margin-right: 4px;
            vertical-align: middle;
        }

        .checkbox.is-checked {
            background: #B91C1C;
            color: #FFFFFF;
        }

        .total-label {
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            letter-spacing: 0.12em;
        }

        .total-value {
            font-size: 11.5px;
            font-weight: 700;
            text-align: right;
        }

        .bottom-bar {
            margin-top: 7px;
            font-size: 8.5px;
            color: #475569;
        }

        .bottom-bar td {
            vertical-align: middle;
        }

        .code-pill {
            display: inline-block;
            padding: 2px 7px;
            border: 1px solid #1D4ED8;
            background: #EFF6FF;
            color: #1D4ED8;
            font-weight: 700;
            letter-spacing: 0.06em;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="invoice-frame">
        <table class="header-table">
            <tr>
                <td style="width: 54%; padding-right: 12px;">
                    <p class="brand-title">
                        <span class="brand-indo">INDO</span><span class="brand-badge">+ -</span><span class="brand-battery">BATTERY</span>
                    </p>
                    <p class="service-heading">TOKO AKI TERLENGKAP :</p>
                    <table class="service-grid">
                        <tr>
                            <td>- Aki Mobil</td>
                            <td>- Tukar Tambah Aki</td>
                        </tr>
                        <tr>
                            <td>- Aki Motor</td>
                            <td>- Cek Aki Gratis</td>
                        </tr>
                        <tr>
                            <td>- Aki Industri</td>
                            <td>- Setrum Aki</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 46%;">
                    <div class="banner-red">
                        <p class="banner-red-title">ANTAR PASANG AKI 24 JAM</p>
                        <p class="banner-red-phone">{{ $store['phone'] }}</p>
                    </div>
                    <div class="header-meta">
                        <div><strong>Tanggal :</strong> {{ $warranty->purchase_date->translatedFormat('d M Y') }}</div>
                        <div>{{ $store['address'] }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider-double"></div>

        <table class="buyer-table">
            <tr>
                <td style="width: 56%; padding-right: 12px;">
                    <p class="buyer-title">PEMBELI</p>
                    <div><span class="field-label">Nama</span>: {{ $warranty->customer_name }}</div>
                    <div><span class="field-label">Alamat</span>: {{ $warranty->customer_address ?: '-' }}</div>
                </td>
                <td style="width: 44%;">
                    <p class="buyer-title">&nbsp;</p>
                    <div><span class="field-label">No. Polisi</span>: {{ $warranty->license_plate ?: '-' }}</div>
                    <div><span class="field-label">KM</span>: {{ $warranty->mileage ?: '-' }}</div>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 6%;">NO.</th>
                    <th style="width: 39%;">NAMA BARANG</th>
                    <th style="width: 8%;">QTY</th>
                    <th style="width: 16%;">HARGA SATUAN</th>
                    <th style="width: 15%;">POTONGAN</th>
                    <th style="width: 16%;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <tr class="items-row">
                    <td class="text-center">1</td>
                    <td>
                        <strong>{{ $warranty->product_name }}</strong><br>
                        <span style="font-size: 8.5px; color: #475569;">Merek: {{ $warranty->brand }}@if (filled($warranty->vehicle)) &middot; {{ $warranty->vehicle }}@endif</span>
                        @if (filled($warranty->notes))
                            <br><span style="font-size: 8px; color: #475569;">Catatan: {{ $warranty->notes }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $warranty->qty }}</td>
                    <td class="text-right">Rp {{ number_format($warranty->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($warranty->discount, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($warranty->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td colspan="2" class="warranty-check-cell">
                        <div>
                            <span class="checkbox {{ $warranty->warranty_months === 12 ? 'is-checked' : '' }}">{{ $warranty->warranty_months === 12 ? 'v' : '' }}</span>
                            Garansi 12 bulan
                        </div>
                        <div>
                            <span class="checkbox {{ $warranty->warranty_months === 6 ? 'is-checked' : '' }}">{{ $warranty->warranty_months === 6 ? 'v' : '' }}</span>
                            Garansi 6 bulan
                        </div>
                        <div>
                            <span class="checkbox {{ $warranty->warranty_months === 3 ? 'is-checked' : '' }}">{{ $warranty->warranty_months === 3 ? 'v' : '' }}</span>
                            Garansi 3 bulan
                        </div>
                    </td>
                    <td colspan="3" class="total-label">T O T A L</td>
                    <td class="total-value">Rp. {{ number_format($warranty->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <table class="bottom-bar">
            <tr>
                <td>
                    <strong>INVOICE &amp; GARANSI RESMI</strong> &middot; Berlaku s/d <strong>{{ $warranty->expiry_date->translatedFormat('d M Y') }}</strong>
                    ({{ $warranty->statusLabel() }})
                </td>
                <td class="text-right">
                    Kode Cek Garansi: <span class="code-pill">{{ $warranty->code }}</span>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
