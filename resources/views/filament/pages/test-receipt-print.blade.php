<x-filament-panels::page>
    <style>
        .rcpt-wrap {
            display: grid;
            gap: 20px;
        }

        .rcpt-banner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-radius: 12px;
            border: 1px solid #f59e0b;
            background: #fffbeb;
            padding: 16px;
            color: #451a03;
        }

        .rcpt-banner.is-connected {
            border-color: #10b981;
            background: #ecfdf5;
            color: #064e3b;
        }

        .rcpt-banner-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }

        .rcpt-banner-detail {
            margin: 4px 0 0;
            font-size: 13px;
            line-height: 1.45;
        }

        .rcpt-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 9999px;
            background: #fde68a;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
            color: #451a03;
            white-space: nowrap;
        }

        .rcpt-banner.is-connected .rcpt-badge {
            background: #059669;
            color: #ffffff;
        }

        .rcpt-info {
            border-radius: 12px;
            border: 1px solid #93c5fd;
            background: #eff6ff;
            padding: 14px 16px;
            font-size: 13px;
            line-height: 1.5;
            color: #1e3a8a;
        }

        .rcpt-grid {
            display: grid;
            gap: 20px;
        }

        @media (min-width: 1024px) {
            .rcpt-grid {
                grid-template-columns: 1.25fr 0.75fr;
                align-items: start;
            }
        }

        .rcpt-card {
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 20px;
            color: #0f172a;
        }

        .rcpt-card h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }

        .rcpt-sub {
            margin: 4px 0 16px;
            font-size: 13px;
            color: #475569;
        }

        .rcpt-fields {
            display: grid;
            gap: 14px;
        }

        @media (min-width: 640px) {
            .rcpt-fields {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .rcpt-field {
            display: grid;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .rcpt-field input {
            width: 100%;
            min-height: 42px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 8px 12px;
            font-size: 14px;
            color: #0f172a;
        }

        .rcpt-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .rcpt-btn {
            display: inline-flex;
            min-height: 46px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
        }

        .rcpt-btn:disabled {
            cursor: not-allowed;
            opacity: 0.45;
        }

        .rcpt-btn--yellow {
            background: #f5be2e;
            color: #0f172a;
        }

        .rcpt-btn--blue {
            background: #1d4ed8;
            color: #ffffff;
        }

        .rcpt-btn--green {
            background: #059669;
            color: #ffffff;
        }

        .rcpt-btn--outline {
            border-color: #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
        }

        .rcpt-log {
            margin-top: 16px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 12px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            color: #334155;
        }

        .rcpt-preview-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            padding: 20px;
        }

        .rcpt-preview-label {
            margin: 0 0 12px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
        }

        #receipt-58mm-preview {
            width: 240px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 16px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            line-height: 1.4;
            color: #0f172a;
        }

        .rcpt-center {
            text-align: center;
        }

        .rcpt-bold {
            font-weight: 700;
        }

        .rcpt-divider {
            margin: 8px 0;
        }

        @media print {
            @page {
                size: 58mm auto;
                margin: 2mm;
            }

            body * {
                visibility: hidden !important;
            }

            #receipt-58mm-preview,
            #receipt-58mm-preview * {
                visibility: visible !important;
            }

            #receipt-58mm-preview {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 54mm !important;
                margin: 0 !important;
                padding: 2mm !important;
                border: 0 !important;
                box-shadow: none !important;
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 11px !important;
                line-height: 1.35 !important;
            }
        }
    </style>

    <div class="rcpt-wrap">
        <div id="printer-status-banner" class="rcpt-banner" role="status" aria-live="polite">
            <div>
                <p id="printer-status-title" class="rcpt-banner-title">
                    Status Printer: Belum terhubung ke printer struk
                </p>
                <p id="printer-status-detail" class="rcpt-banner-detail">
                    Di aplikasi RawBT HP: klik <strong>ADD PRINTER</strong> pada <strong>RPP02N</strong>, lalu kembali ke sini dan tekan <strong>Cetak via RawBT (Android Wi-Fi)</strong>.
                </p>
            </div>
            <span id="printer-status-badge" class="rcpt-badge">
                Belum Konek
            </span>
        </div>

        <div id="http-context-warning" class="rcpt-info" style="display: none;">
            <strong>Info Wi-Fi Lokal (HTTP):</strong> Chrome Android memblokir Web Bluetooth langsung di alamat <code>http://192.168...</code>. Gunakan tombol kuning <strong>Cetak via RawBT (Android Wi-Fi)</strong> atau <strong>Print Browser 58mm</strong> di bawah (tidak perlu tombol BLE).
        </div>

        <div class="rcpt-grid">
            <div class="rcpt-card">
                <h2>Data Struk Test (58mm VSC MP-58C / RPP02N)</h2>
                <p class="rcpt-sub">
                    Ubah contoh data jika perlu, lalu klik <strong>Cetak via RawBT (Android Wi-Fi)</strong> untuk test cetak ke HP.
                </p>

                <div class="rcpt-fields">
                    <label class="rcpt-field">
                        <span>Nama Pelanggan</span>
                        <input id="rcpt-customer" type="text" value="{{ $defaultReceipt['customer_name'] }}">
                    </label>
                    <label class="rcpt-field">
                        <span>Tipe Aki</span>
                        <input id="rcpt-battery" type="text" value="{{ $defaultReceipt['battery_type'] }}">
                    </label>
                    <label class="rcpt-field">
                        <span>Masa Garansi</span>
                        <input id="rcpt-warranty" type="text" value="{{ $defaultReceipt['warranty_months'] }}">
                    </label>
                    <label class="rcpt-field">
                        <span>Kode Garansi Test</span>
                        <input id="rcpt-code" type="text" value="{{ $defaultReceipt['warranty_code'] }}" style="font-family: ui-monospace, monospace; text-transform: uppercase;">
                    </label>
                </div>

                <div class="rcpt-actions">
                    <button id="btn-print-rawbt" type="button" class="rcpt-btn rcpt-btn--yellow">
                        Cetak via RawBT (Android Wi-Fi)
                    </button>

                    <button id="btn-print-browser" type="button" class="rcpt-btn rcpt-btn--outline">
                        Print Browser 58mm
                    </button>

                    <button id="btn-connect-ble" type="button" class="rcpt-btn rcpt-btn--blue">
                        1. Hubungkan Bluetooth (BLE)
                    </button>

                    <button id="btn-print-ble" type="button" disabled class="rcpt-btn rcpt-btn--green">
                        2. Cetak Test (Bluetooth)
                    </button>
                </div>

                <div id="print-action-log" class="rcpt-log">
                    Siap untuk test cetak struk 58mm ke RPP02N / VSC MP-58C.
                </div>
            </div>

            <div class="rcpt-preview-box">
                <p class="rcpt-preview-label">Pratinjau Kertas 58mm</p>

                <div id="receipt-58mm-preview">
                    <div class="rcpt-center rcpt-bold">
                        <p style="margin:0; font-size:13px;">{{ $store['name'] }}</p>
                        <p style="margin:0;">Toko Aki Banjarmasin</p>
                        <p style="margin:0;">Banjar Indah Permai KM.5</p>
                        <p style="margin:0;">{{ $store['phone'] }}</p>
                    </div>
                    <p class="rcpt-divider">--------------------------------</p>
                    <div>
                        <p style="margin:2px 0;">Tgl   : <span id="prev-date">{{ $defaultReceipt['printed_at'] }}</span></p>
                        <p style="margin:2px 0;">Nama  : <span id="prev-customer">{{ $defaultReceipt['customer_name'] }}</span></p>
                        <p style="margin:2px 0;">Aki   : <span id="prev-battery">{{ $defaultReceipt['battery_type'] }}</span></p>
                        <p style="margin:2px 0;">Grnsi : <span id="prev-warranty">{{ $defaultReceipt['warranty_months'] }}</span></p>
                        <p style="margin:6px 0 2px;" class="rcpt-bold">KODE  : <span id="prev-code">{{ $defaultReceipt['warranty_code'] }}</span></p>
                    </div>
                    <p class="rcpt-divider">--------------------------------</p>
                    <div class="rcpt-center">
                        <p style="margin:2px 0;">Cek garansi online:</p>
                        <p style="margin:2px 0; word-break:break-all;">{{ $warrantyUrl }}</p>
                        <p style="margin:8px 0 0;" class="rcpt-bold">TERIMA KASIH</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const banner = document.getElementById('printer-status-banner');
            const statusTitle = document.getElementById('printer-status-title');
            const statusDetail = document.getElementById('printer-status-detail');
            const statusBadge = document.getElementById('printer-status-badge');
            const httpWarning = document.getElementById('http-context-warning');
            const actionLog = document.getElementById('print-action-log');

            const btnConnectBle = document.getElementById('btn-connect-ble');
            const btnPrintBle = document.getElementById('btn-print-ble');
            const btnPrintRawbt = document.getElementById('btn-print-rawbt');
            const btnPrintBrowser = document.getElementById('btn-print-browser');

            const inputCustomer = document.getElementById('rcpt-customer');
            const inputBattery = document.getElementById('rcpt-battery');
            const inputWarranty = document.getElementById('rcpt-warranty');
            const inputCode = document.getElementById('rcpt-code');

            const prevCustomer = document.getElementById('prev-customer');
            const prevBattery = document.getElementById('prev-battery');
            const prevWarranty = document.getElementById('prev-warranty');
            const prevCode = document.getElementById('prev-code');
            const prevDate = document.getElementById('prev-date');

            const COMMON_SERVICES = [
                '000018f0-0000-1000-8000-00805f9b34fb',
                '0000ffe0-0000-1000-8000-00805f9b34fb',
                '0000ae30-0000-1000-8000-00805f9b34fb',
                '49535343-fe7d-4ae5-8fa9-9fafd205e455',
                'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
                '0000ff00-0000-1000-8000-00805f9b34fb',
            ];

            let bleDevice = null;
            let bleCharacteristic = null;

            function setLog(msg) {
                actionLog.textContent = `[${new Date().toLocaleTimeString('id-ID')}] ${msg}`;
            }

            function setConnectedState(connected, printerName, detailText) {
                if (connected) {
                    banner.classList.add('is-connected');
                    statusTitle.textContent = `HP Anda sudah terhubung dengan printer struk: ${printerName}`;
                    statusDetail.textContent = detailText || 'Siap menerima perintah cetak struk 58mm.';
                    statusBadge.textContent = 'Terhubung';
                } else {
                    banner.classList.remove('is-connected');
                    statusTitle.textContent = 'Status Printer: Belum terhubung ke printer struk';
                    statusDetail.textContent = detailText || 'Di aplikasi RawBT HP: klik ADD PRINTER pada RPP02N, lalu kembali ke sini dan tekan Cetak via RawBT.';
                    statusBadge.textContent = 'Belum Konek';
                }
            }

            function syncPreview() {
                prevCustomer.textContent = inputCustomer.value.trim() || '-';
                prevBattery.textContent = inputBattery.value.trim() || '-';
                prevWarranty.textContent = inputWarranty.value.trim() || '-';
                prevCode.textContent = (inputCode.value.trim() || 'IB-TEST-58MM').toUpperCase();
            }

            [inputCustomer, inputBattery, inputWarranty, inputCode].forEach((el) => {
                el.addEventListener('input', syncPreview);
            });

            function buildEscPosBytes() {
                const now = new Date();
                const dateStr = now.toLocaleDateString('id-ID') + ' ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                prevDate.textContent = dateStr;

                const lines = [
                    '\x1B\x40',
                    '\x1B\x61\x01',
                    '\x1B\x45\x01',
                    'INDOBATTERY\n',
                    '\x1B\x45\x00',
                    'Toko Aki Banjarmasin\n',
                    'Banjar Indah Permai KM.5\n',
                    '{{ $store['phone'] }}\n',
                    '--------------------------------\n',
                    '\x1B\x61\x00',
                    `Tgl   : ${dateStr}\n`,
                    `Nama  : ${inputCustomer.value.trim() || '-'}\n`,
                    `Aki   : ${inputBattery.value.trim() || '-'}\n`,
                    `Grnsi : ${inputWarranty.value.trim() || '-'}\n`,
                    '\x1B\x45\x01',
                    `KODE  : ${(inputCode.value.trim() || 'IB-TEST-58MM').toUpperCase()}\n`,
                    '\x1B\x45\x00',
                    '--------------------------------\n',
                    '\x1B\x61\x01',
                    'Cek garansi online:\n',
                    '{{ $warrantyUrl }}\n\n',
                    '\x1B\x45\x01',
                    'TERIMA KASIH\n',
                    '\x1B\x45\x00',
                    '\n\n\n',
                ];

                return new TextEncoder().encode(lines.join(''));
            }

            function bytesToBase64(bytes) {
                let binary = '';
                for (let i = 0; i < bytes.length; i++) {
                    binary += String.fromCharCode(bytes[i]);
                }
                return btoa(binary);
            }

            if (!window.isSecureContext || !navigator.bluetooth) {
                httpWarning.style.display = 'block';
            }

            if ('WebSocket' in window) {
                try {
                    const ws = new WebSocket('ws://localhost:40213');
                    const timer = setTimeout(() => ws.close(), 1500);
                    ws.onopen = () => {
                        clearTimeout(timer);
                        setConnectedState(true, 'RawBT Service (Android)', 'Layanan RawBT aktif di HP Anda dan siap cetak ke printer Bluetooth RPP02N.');
                        setLog('RawBT terdeteksi aktif di HP Anda.');
                        ws.close();
                    };
                    ws.onerror = () => clearTimeout(timer);
                } catch {}
            }

            btnConnectBle.addEventListener('click', async () => {
                if (!window.isSecureContext || !navigator.bluetooth) {
                    setLog('Web Bluetooth diblokir di HTTP non-localhost. Gunakan tombol kuning "Cetak via RawBT (Android Wi-Fi)".');
                    return;
                }

                try {
                    setLog('Memilih perangkat Bluetooth...');
                    bleDevice = await navigator.bluetooth.requestDevice({
                        acceptAllDevices: true,
                        optionalServices: COMMON_SERVICES,
                    });

                    bleDevice.addEventListener('gattserverdisconnected', () => {
                        bleCharacteristic = null;
                        btnPrintBle.disabled = true;
                        setConnectedState(false, '', 'Koneksi Bluetooth ke printer terputus.');
                        setLog('Koneksi Bluetooth terputus.');
                    });

                    const server = await bleDevice.gatt.connect();
                    const services = await server.getPrimaryServices();

                    bleCharacteristic = null;
                    for (const service of services) {
                        const chars = await service.getCharacteristics();
                        for (const c of chars) {
                            if (c.properties.write || c.properties.writeWithoutResponse) {
                                bleCharacteristic = c;
                                break;
                            }
                        }
                        if (bleCharacteristic) break;
                    }

                    if (!bleCharacteristic) {
                        setConnectedState(false, '', `Tersambung ke ${bleDevice.name || 'perangkat'}, tetapi tidak ditemukan jalur tulis BLE (gunakan RawBT).`);
                        setLog('Perangkat memakai Bluetooth Classic. Gunakan tombol RawBT.');
                        return;
                    }

                    btnPrintBle.disabled = false;
                    const name = bleDevice.name || 'Printer Thermal 58mm';
                    setConnectedState(true, name, 'Koneksi Bluetooth BLE aktif. Klik "2. Cetak Test (Bluetooth)".');
                    setLog(`Terhubung ke ${name}.`);
                } catch (err) {
                    setLog(`Gagal menghubungkan Bluetooth: ${err.message || err}`);
                }
            });

            btnPrintBle.addEventListener('click', async () => {
                if (!bleCharacteristic) {
                    setLog('Hubungkan printer Bluetooth terlebih dahulu.');
                    return;
                }

                try {
                    const data = buildEscPosBytes();
                    const chunkSize = 20;
                    for (let offset = 0; offset < data.length; offset += chunkSize) {
                        const chunk = data.slice(offset, offset + chunkSize);
                        if (bleCharacteristic.properties.writeWithoutResponse) {
                            await bleCharacteristic.writeValueWithoutResponse(chunk);
                        } else {
                            await bleCharacteristic.writeValue(chunk);
                        }
                    }
                    setLog('Struk test 58mm berhasil dikirim ke printer Bluetooth!');
                } catch (err) {
                    setLog(`Gagal cetak Bluetooth: ${err.message || err}`);
                }
            });

            btnPrintRawbt.addEventListener('click', () => {
                const base64 = bytesToBase64(buildEscPosBytes());
                setConnectedState(true, 'RawBT / RPP02N', 'Perintah cetak struk 58mm dikirim ke aplikasi RawBT di HP Anda.');
                setLog('Mengirim perintah cetak ESC/POS ke RawBT...');
                window.location.href = `rawbt:base64,${base64}`;
            });

            btnPrintBrowser.addEventListener('click', () => {
                syncPreview();
                setLog('Membuka dialog Print Browser 58mm...');
                window.print();
            });
        })();
    </script>
</x-filament-panels::page>
