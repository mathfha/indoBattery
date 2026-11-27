<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk Garansi {{ $warranty->code }} — {{ $store['name'] }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.45;
            color: #0F172A;
            background: #FFFFFF;
        }

        .header {
            background: #0F172A;
            color: #FFFFFF;
            padding: 16px 18px;
            border-bottom: 4px solid #F5BE2E;
            border-radius: 8px 8px 0 0;
        }

        .brand {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.03em;
            margin: 0;
        }

        .brand-accent {
            color: #F5BE2E;
        }

        .store-meta {
            margin: 5px 0 0;
            font-size: 10px;
            color: #E2E8F0;
        }

        .card {
            border: 1px solid #E2E8F0;
            border-top: 0;
            border-radius: 0 0 8px 8px;
            padding: 16px 18px;
        }

        .title-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .title-row td {
            vertical-align: middle;
        }

        .doc-title {
            font-size: 14px;
            font-weight: 700;
            color: #1D4ED8;
            margin: 0;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-active {
            background: #DCFCE7;
            color: #15803D;
        }

        .status-expired {
            background: #FEE2E2;
            color: #DC2626;
        }

        .code-box {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 14px;
        }

        .code-label {
            font-size: 10px;
            color: #475569;
            margin: 0 0 2px;
        }

        .code-value {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #1D4ED8;
            margin: 0;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .details th,
        .details td {
            padding: 7px 0;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            vertical-align: top;
        }

        .details th {
            width: 38%;
            font-size: 11px;
            color: #475569;
            font-weight: 700;
        }

        .details td {
            font-size: 11px;
            color: #0F172A;
            font-weight: 600;
        }

        .footer-note {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 10px;
            color: #475569;
        }

        .footer-note strong {
            color: #0F172A;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">INDO<span class="brand-accent">BATTERY</span></p>
        <p class="store-meta">
            {{ $store['address'] }}<br>
            Telp / WhatsApp: {{ $store['phone'] }} &middot; {{ $store['hours'] }}
        </p>
    </div>

    <div class="card">
        <table class="title-row">
            <tr>
                <td>
                    <p class="doc-title">BUKTI GARANSI RESMI AKI</p>
                </td>
                <td style="text-align: right;">
                    <span class="status-badge {{ $warranty->isActive() ? 'status-active' : 'status-expired' }}">
                        Status: {{ $warranty->statusLabel() }}
                    </span>
                </td>
            </tr>
        </table>

        <div class="code-box">
            <p class="code-label">Kode Garansi</p>
            <p class="code-value">{{ $warranty->code }}</p>
        </div>

        <table class="details">
            <tr>
                <th>Nama Pelanggan</th>
                <td>{{ $warranty->customer_name }}</td>
            </tr>
            @if (filled($warranty->phone))
                <tr>
                    <th>No. HP / WhatsApp</th>
                    <td>{{ $warranty->phone }}</td>
                </tr>
            @endif
            @if (filled($warranty->vehicle))
                <tr>
                    <th>Kendaraan</th>
                    <td>{{ $warranty->vehicle }}</td>
                </tr>
            @endif
            <tr>
                <th>Produk / Tipe Aki</th>
                <td>{{ $warranty->product_name }}</td>
            </tr>
            <tr>
                <th>Merek</th>
                <td>{{ $warranty->brand }}</td>
            </tr>
            <tr>
                <th>Tanggal Pembelian</th>
                <td>{{ $warranty->purchase_date->translatedFormat('d M Y') }}</td>
            </tr>
            <tr>
                <th>Berlaku Sampai</th>
                <td>{{ $warranty->expiry_date->translatedFormat('d M Y') }}</td>
            </tr>
            @if (filled($warranty->notes))
                <tr>
                    <th>Catatan Teknisi</th>
                    <td>{{ $warranty->notes }}</td>
                </tr>
            @endif
        </table>

        <div class="footer-note">
            <strong>Cek garansi online:</strong> {{ route('warranty') }}<br>
            Simpan dokumen PDF ini sebagai bukti garansi resmi INDOBATTERY Banjarmasin.
        </div>
    </div>
</body>
</html>
