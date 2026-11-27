<x-filament-panels::page>
    <style>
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

    <div class="space-y-6">
        <div
            id="printer-status-banner"
            class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-amber-950 dark:border-amber-700 dark:bg-amber-950/40 dark:text-amber-100"
            role="status"
            aria-live="polite"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p id="printer-status-title" class="text-sm font-bold">
                        Status Printer: Belum terhubung ke printer struk
                    </p>
                    <p id="printer-status-detail" class="mt-1 text-xs opacity-90">
                        Pastikan HP sudah pairing Bluetooth ke VSC MP-58C / RPP02 terlebih dahulu.
                    </p>
                </div>
                <span
                    id="printer-status-badge"
                    class="inline-flex items-center rounded-full bg-amber-200 px-3 py-1 text-xs font-bold text-amber-950"
                >
                    Belum Konek
                </span>
            </div>
        </div>

        <div
            id="http-context-warning"
            class="hidden rounded-xl border border-blue-300 bg-blue-50 p-4 text-xs leading-relaxed text-blue-950 dark:border-blue-800 dark:bg-blue-950/40 dark:text-blue-100"
        >
            <strong>Info Wi-Fi Lokal (HTTP):</strong> Chrome Android hanya membuka Web Bluetooth langsung di <code>https://</code> atau <code>localhost</code>. Jika mengakses lewat <code>http://192.168...</code>, gunakan tombol <strong>Cetak via RawBT (Android)</strong> atau <strong>Print Browser 58mm</strong> di bawah.
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-gray-800 dark:bg-gray-900">
                <div>
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        Data Struk Test (58mm VSC MP-58C / RPP02)
                    </h2>
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                        Ubah contoh data jika perlu, lalu klik salah satu tombol cetak di bawah.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block space-y-1 text-xs font-semibold text-gray-700 dark:text-gray-300">
                        <span>Nama Pelanggan</span>
                        <input
                            id="rcpt-customer"
                            type="text"
                            value="{{ $defaultReceipt['customer_name'] }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                    </label>
                    <label class="block space-y-1 text-xs font-semibold text-gray-700 dark:text-gray-300">
                        <span>Tipe Aki</span>
                        <input
                            id="rcpt-battery"
                            type="text"
                            value="{{ $defaultReceipt['battery_type'] }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                    </label>
                    <label class="block space-y-1 text-xs font-semibold text-gray-700 dark:text-gray-300">
                        <span>Masa Garansi</span>
                        <input
                            id="rcpt-warranty"
                            type="text"
                            value="{{ $defaultReceipt['warranty_months'] }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                    </label>
                    <label class="block space-y-1 text-xs font-semibold text-gray-700 dark:text-gray-300">
                        <span>Kode Garansi Test</span>
                        <input
                            id="rcpt-code"
                            type="text"
                            value="{{ $defaultReceipt['warranty_code'] }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 font-mono text-sm uppercase text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                    </label>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button
                        id="btn-connect-ble"
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800"
                    >
                        1. Hubungkan Bluetooth (BLE)
                    </button>

                    <button
                        id="btn-print-ble"
                        type="button"
                        disabled
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-45"
                    >
                        2. Cetak Test (Bluetooth)
                    </button>

                    <button
                        id="btn-print-rawbt"
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg bg-amber-400 px-4 py-2.5 text-sm font-bold text-gray-950 transition hover:bg-amber-500"
                    >
                        Cetak via RawBT (Android Wi-Fi)
                    </button>

                    <button
                        id="btn-print-browser"
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-bold text-gray-900 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700"
                    >
                        Print Browser 58mm
                    </button>
                </div>

                <div
                    id="print-action-log"
                    class="rounded-lg border border-gray-200 bg-gray-50 p-3 font-mono text-xs text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300"
                >
                    Siap untuk test koneksi dan cetak struk 58mm.
                </div>
            </div>

            <div class="flex flex-col items-center rounded-xl border border-gray-200 bg-gray-50 p-5 dark:border-gray-800 dark:bg-gray-950">
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-gray-500">
                    Pratinjau Kertas 58mm
                </p>

                <div
                    id="receipt-58mm-preview"
                    class="w-[240px] rounded-lg border border-gray-300 bg-white p-4 font-mono text-[11px] leading-snug text-gray-950 shadow-sm"
                >
                    <div class="text-center font-bold">
                        <p class="text-sm">{{ $store['name'] }}</p>
                        <p>Toko Aki Banjarmasin</p>
                        <p>Banjar Indah Permai KM.5</p>
                        <p>{{ $store['phone'] }}</p>
                    </div>
                    <p class="my-2">--------------------------------</p>
                    <div class="space-y-0.5">
                        <p>Tgl   : <span id="prev-date">{{ $defaultReceipt['printed_at'] }}</span></p>
                        <p>Nama  : <span id="prev-customer">{{ $defaultReceipt['customer_name'] }}</span></p>
                        <p>Aki   : <span id="prev-battery">{{ $defaultReceipt['battery_type'] }}</span></p>
                        <p>Grnsi : <span id="prev-warranty">{{ $defaultReceipt['warranty_months'] }}</span></p>
                        <p class="pt-1 font-bold">KODE  : <span id="prev-code">{{ $defaultReceipt['warranty_code'] }}</span></p>
                    </div>
                    <p class="my-2">--------------------------------</p>
                    <div class="text-center">
                        <p>Cek garansi online:</p>
                        <p class="break-all">{{ $warrantyUrl }}</p>
                        <p class="mt-2 font-bold">TERIMA KASIH</p>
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
                    banner.className = 'rounded-xl border border-emerald-400 bg-emerald-50 p-4 text-emerald-950 dark:border-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-100';
                    statusTitle.textContent = `HP Anda sudah terhubung dengan printer struk: ${printerName}`;
                    statusDetail.textContent = detailText || 'Siap menerima perintah cetak struk 58mm.';
                    statusBadge.className = 'inline-flex items-center rounded-full bg-emerald-600 px-3 py-1 text-xs font-bold text-white';
                    statusBadge.textContent = 'Terhubung';
                } else {
                    banner.className = 'rounded-xl border border-amber-300 bg-amber-50 p-4 text-amber-950 dark:border-amber-700 dark:bg-amber-950/40 dark:text-amber-100';
                    statusTitle.textContent = 'Status Printer: Belum terhubung ke printer struk';
                    statusDetail.textContent = detailText || 'Pastikan HP sudah pairing Bluetooth ke VSC MP-58C / RPP02 terlebih dahulu.';
                    statusBadge.className = 'inline-flex items-center rounded-full bg-amber-200 px-3 py-1 text-xs font-bold text-amber-950';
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
                    '\x1B\x40', // ESC @ init
                    '\x1B\x61\x01', // center
                    '\x1B\x45\x01', // bold on
                    'INDOBATTERY\n',
                    '\x1B\x45\x00', // bold off
                    'Toko Aki Banjarmasin\n',
                    'Banjar Indah Permai KM.5\n',
                    '{{ $store['phone'] }}\n',
                    '--------------------------------\n',
                    '\x1B\x61\x00', // left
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
                httpWarning.classList.remove('hidden');
            }

            // Cek apakah service RawBT aktif di localhost HP Android
            if ('WebSocket' in window) {
                try {
                    const ws = new WebSocket('ws://localhost:40213');
                    const timer = setTimeout(() => ws.close(), 1500);
                    ws.onopen = () => {
                        clearTimeout(timer);
                        setConnectedState(true, 'RawBT Service (Android)', 'Layanan RawBT aktif di HP Anda dan siap cetak ke printer Bluetooth VSC MP-58C.');
                        setLog('RawBT terdeteksi aktif di HP Anda.');
                        ws.close();
                    };
                    ws.onerror = () => clearTimeout(timer);
                } catch {}
            }

            btnConnectBle.addEventListener('click', async () => {
                if (!window.isSecureContext || !navigator.bluetooth) {
                    setLog('Web Bluetooth diblokir karena halaman dibuka via HTTP non-localhost. Gunakan tombol "Cetak via RawBT (Android Wi-Fi)" atau "Print Browser 58mm".');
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
                        setConnectedState(false, '', `Tersambung ke ${bleDevice.name || 'perangkat'}, tetapi tidak ditemukan jalur tulis BLE (kemungkinan unit memakai Bluetooth Classic — gunakan RawBT).`);
                        setLog('Perangkat tidak punya GATT write characteristic. Gunakan tombol RawBT.');
                        return;
                    }

                    btnPrintBle.disabled = false;
                    const name = bleDevice.name || 'Printer Thermal 58mm';
                    setConnectedState(true, name, 'Koneksi Bluetooth BLE aktif. Klik "2. Cetak Test (Bluetooth)" untuk mencetak.');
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
                setConnectedState(true, 'RawBT / VSC MP-58C', 'Perintah cetak struk 58mm dikirim ke aplikasi RawBT di HP Anda.');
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
