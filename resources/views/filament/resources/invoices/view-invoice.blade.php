<x-filament-panels::page>
    @php
        /** @var \App\Models\Warranty $warranty */
        $warranty = $this->getRecord();
        $store = config('indobattery.store');
    @endphp

    <style>
        .ib-inv-card {
            max-width: 900px;
            margin: 0 auto;
            border: 1.5px solid #0F172A;
            border-radius: 10px;
            background: #FFFFFF;
            padding: 16px;
            color: #0F172A;
            font-size: 13px;
            line-height: 1.45;
        }
        .ib-inv-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .ib-inv-table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .ib-inv-table {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        @media (min-width: 640px) {
            .ib-inv-card {
                padding: 22px 24px;
            }
            .ib-inv-grid {
                grid-template-columns: 1.15fr 0.85fr;
                gap: 16px;
            }
        }
    </style>

    <div class="ib-inv-card">
        <div class="ib-inv-grid">
            <div>
                <p style="margin: 0; font-size: 24px; font-weight: 800; letter-spacing: 0.02em;">
                    <span style="color: #DC2626;">INDO</span><span style="display: inline-block; padding: 1px 6px; margin: 0 4px; border: 1.5px solid #0F172A; border-radius: 4px; background: #F5BE2E; color: #0F172A; font-size: 13px; vertical-align: middle;">+ -</span><span style="color: #1D4ED8;">BATTERY</span>
                </p>
                <p style="margin: 8px 0 4px; font-size: 12px; font-weight: 700;">TOKO AKI TERLENGKAP :</p>
                <table style="border-collapse: collapse; font-size: 12px; font-weight: 600;">
                    <tr>
                        <td style="padding: 1px 18px 1px 0;">- Aki Mobil</td>
                        <td style="padding: 1px 0;">- Tukar Tambah Aki</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 18px 1px 0;">- Aki Motor</td>
                        <td style="padding: 1px 0;">- Cek Aki Gratis</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 18px 1px 0;">- Aki Industri</td>
                        <td style="padding: 1px 0;">- Setrum Aki</td>
                    </tr>
                </table>
            </div>
            <div>
                <div style="background: #B91C1C; color: #FFFFFF; text-align: center; padding: 7px 12px; border-radius: 4px; margin-bottom: 8px;">
                    <p style="margin: 0; font-size: 13px; font-weight: 700; letter-spacing: 0.04em;">ANTAR PASANG AKI 24 JAM</p>
                    <p style="margin: 2px 0 0; font-size: 13px; font-weight: 700; letter-spacing: 0.08em;">{{ $store['phone'] }}</p>
                </div>
                <div style="font-size: 12px;">
                    <div><strong>Tanggal :</strong> {{ $warranty->purchase_date->translatedFormat('d M Y') }}</div>
                    <div>{{ $store['address'] }}</div>
                </div>
            </div>
        </div>

        <div style="border-top: 2px solid #0F172A; border-bottom: 1px solid #0F172A; height: 5px; margin: 12px 0;"></div>

        <div class="ib-inv-grid" style="margin-bottom: 12px; font-size: 13px;">
            <div>
                <p style="margin: 0 0 4px; font-weight: 700;">PEMBELI</p>
                <div><strong>Nama :</strong> {{ $warranty->customer_name }}</div>
                <div><strong>Alamat :</strong> {{ $warranty->customer_address ?: '-' }}</div>
            </div>
            <div>
                <div><strong>No. Polisi :</strong> {{ $warranty->license_plate ?: '-' }}</div>
                <div><strong>Merk Kendaraan :</strong> {{ $warranty->vehicle ?: '-' }}</div>
            </div>
        </div>

        <div class="ib-inv-table-wrap">
            <table class="ib-inv-table">
                <thead>
                    <tr style="background: #F8FAFC;">
                        <th style="border: 1px solid #0F172A; padding: 8px; width: 6%; text-align: center;">NO.</th>
                        <th style="border: 1px solid #0F172A; padding: 8px; width: 39%; text-align: left;">NAMA BARANG</th>
                        <th style="border: 1px solid #0F172A; padding: 8px; width: 8%; text-align: center;">QTY</th>
                        <th style="border: 1px solid #0F172A; padding: 8px; width: 16%; text-align: right;">HARGA SATUAN</th>
                        <th style="border: 1px solid #0F172A; padding: 8px; width: 15%; text-align: right;">POTONGAN</th>
                        <th style="border: 1px solid #0F172A; padding: 8px; width: 16%; text-align: right;">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border: 1px solid #0F172A; padding: 12px 8px; text-align: center; vertical-align: top; height: 90px;">1</td>
                        <td style="border: 1px solid #0F172A; padding: 12px 8px; vertical-align: top;">
                            <strong>{{ $warranty->product_name }}</strong><br>
                            <span style="font-size: 11px; color: #475569;">Merek: {{ $warranty->brand }}@if (filled($warranty->vehicle)) &middot; {{ $warranty->vehicle }}@endif</span>
                            @if (filled($warranty->notes))
                                <br><span style="font-size: 11px; color: #475569;">Catatan: {{ $warranty->notes }}</span>
                            @endif
                        </td>
                        <td style="border: 1px solid #0F172A; padding: 12px 8px; text-align: center; vertical-align: top;">{{ $warranty->qty }}</td>
                        <td style="border: 1px solid #0F172A; padding: 12px 8px; text-align: right; vertical-align: top;">Rp {{ number_format($warranty->unit_price, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #0F172A; padding: 12px 8px; text-align: right; vertical-align: top;">Rp {{ number_format($warranty->discount, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #0F172A; padding: 12px 8px; text-align: right; vertical-align: top;"><strong>Rp {{ number_format($warranty->total_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="border: 1px solid #0F172A; padding: 8px; font-size: 12px; color: #B91C1C; font-weight: 700;">
                            <div>[{{ $warranty->warranty_months === 12 ? 'v' : ' ' }}] Aki Kering (Garansi 1 Tahun)</div>
                            <div>[{{ $warranty->warranty_months === 6 ? 'v' : ' ' }}] Aki Basah (Garansi 6 Bulan)</div>
                        </td>
                        <td colspan="3" style="border: 1px solid #0F172A; padding: 8px; text-align: center; font-size: 14px; font-weight: 800; letter-spacing: 0.14em;">T O T A L</td>
                        <td style="border: 1px solid #0F172A; padding: 8px; text-align: right; font-size: 14px; font-weight: 800;">Rp. {{ number_format($warranty->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; margin-top: 10px; font-size: 11px; color: #475569;">
            <span>Berlaku s/d <strong>{{ $warranty->expiry_date->translatedFormat('d M Y') }}</strong> ({{ $warranty->statusLabel() }})</span>
            <span style="padding: 3px 8px; border: 1px solid #1D4ED8; background: #EFF6FF; color: #1D4ED8; font-family: ui-monospace, monospace; font-weight: 700; border-radius: 4px;">
                Kode Garansi: {{ $warranty->code }}
            </span>
        </div>
    </div>
</x-filament-panels::page>
