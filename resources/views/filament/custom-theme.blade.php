<style>
    :root {
        --ib-brand: #1D4ED8;
        --ib-brand-dark: #1E40AF;
        --ib-accent: #F5BE2E;
        --ib-ink: #0F172A;
        --ib-muted: #475569;
        --ib-surface: #FFFFFF;
        --ib-surface-alt: #F8FAFC;
        --ib-line: #E2E8F0;
    }

    /* Topbar navy gelap dengan garis aksen kuning khas INDOBATTERY */
    .fi-topbar {
        border-bottom: 3px solid var(--ib-accent) !important;
        background: var(--ib-ink) !important;
    }

    .fi-topbar .fi-topbar-open-sidebar-btn,
    .fi-topbar .fi-topbar-close-sidebar-btn,
    .fi-topbar .fi-brand-name,
    .fi-topbar .fi-user-menu-trigger {
        color: #ffffff !important;
    }

    /* Sidebar navy gelap senada dengan hero & header pelanggan */
    .fi-sidebar {
        background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%) !important;
        border-right: 1px solid rgb(255 255 255 / 10%) !important;
    }

    .fi-sidebar-header {
        background: #0F172A !important;
        border-bottom: 1px solid rgb(255 255 255 / 12%) !important;
    }

    .fi-sidebar-item-label,
    .fi-sidebar-group-label,
    .fi-sidebar-item-icon {
        color: rgb(248 250 252 / 88%) !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
    .fi-sidebar-item-active > .fi-sidebar-item-btn {
        background: var(--ib-brand) !important;
        box-shadow: inset 4px 0 0 var(--ib-accent) !important;
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    .fi-sidebar-item-btn:hover {
        background: rgb(29 78 216 / 35%) !important;
    }

    .fi-btn.fi-color-primary {
        background-color: var(--ib-brand) !important;
        color: #ffffff !important;
    }

    .fi-btn.fi-color-primary:hover {
        background-color: var(--ib-brand-dark) !important;
    }

    /* Area konten terang dengan arsiran diagonal halus & teks gelap kontras tinggi */
    .fi-body {
        background-color: var(--ib-surface-alt) !important;
        background-image: repeating-linear-gradient(
            -45deg,
            rgb(15 23 42 / 2.6%) 0,
            rgb(15 23 42 / 2.6%) 1px,
            transparent 1px,
            transparent 18px
        ) !important;
        color: var(--ib-ink) !important;
    }

    .fi-header-heading {
        color: var(--ib-ink) !important;
        font-weight: 700 !important;
    }

    .fi-header-subheading {
        color: var(--ib-muted) !important;
    }

    /* Breadcrumb best practice: link induk biru jelas bisa diklik, halaman aktif tegas */
    .fi-breadcrumbs-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.25rem 0.375rem;
    }

    .fi-breadcrumbs-item {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .fi-breadcrumbs-item-separator {
        color: #94A3B8 !important;
        width: 0.875rem;
        height: 0.875rem;
        flex-shrink: 0;
    }

    a.fi-breadcrumbs-item-label {
        color: var(--ib-brand) !important;
        font-weight: 500 !important;
        padding: 0.1875rem 0.5rem;
        border-radius: 6px;
        transition: background-color 150ms ease;
    }

    a.fi-breadcrumbs-item-label:hover {
        background-color: rgb(29 78 216 / 8%);
        text-decoration: underline;
    }

    .fi-breadcrumbs-item-label[aria-current="page"],
    span.fi-breadcrumbs-item-label {
        color: var(--ib-ink) !important;
        font-weight: 600 !important;
        padding: 0.1875rem 0.25rem;
    }

    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-simple-main {
        border-radius: 12px !important;
        border-color: var(--ib-line) !important;
        background-color: var(--ib-surface) !important;
    }

    /* Halaman login admin dengan latar biru-navy & aksen kuning */
    .fi-simple-layout {
        background: linear-gradient(160deg, #0F172A 0%, #1E40AF 58%, #1D4ED8 100%) !important;
    }

    .fi-simple-main {
        border-top: 4px solid var(--ib-accent) !important;
    }

    /* Mobile-first ergonomics untuk input dari HP */
    @media (max-width: 767px) {
        .fi-input,
        .fi-select-input,
        .fi-textarea,
        .choices__input {
            font-size: 16px !important;
        }

        .fi-btn,
        .fi-input-wrp,
        .fi-select-input,
        .fi-sidebar-item-btn,
        .fi-topbar-open-sidebar-btn {
            min-height: 44px;
        }

        .fi-header-actions,
        .fi-form-actions {
            width: 100%;
        }

        .fi-form-actions .fi-ac {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
        }

        .fi-form-actions .fi-ac > * {
            width: 100%;
        }

        .fi-ta-content {
            -webkit-overflow-scrolling: touch;
        }

        .fi-section-content {
            padding: 1rem !important;
        }

        a.fi-breadcrumbs-item-label {
            min-height: 36px;
            display: inline-flex;
            align-items: center;
        }
    }
</style>
<script>
    window.indobatteryShareWarrantyPdf = async function (pdfUrl, code, messageText, fallbackWaUrl) {
        try {
            const response = await fetch(pdfUrl, { credentials: 'same-origin' });
            if (!response.ok) {
                throw new Error('Gagal membuat file PDF struk.');
            }

            const blob = await response.blob();
            const fileName = `struk-garansi-${code}.pdf`;
            const file = new File([blob], fileName, { type: 'application/pdf' });

            const isAndroid = /Android/i.test(navigator.userAgent || '');
            if (!isAndroid && navigator.canShare && navigator.canShare({ files: [file] })) {
                await navigator.share({
                    title: `Struk Garansi ${code}`,
                    text: messageText,
                    files: [file],
                });
                return;
            }

            // Android: kirim teks + tautan PDF lewat WhatsApp (tanpa unduh terpisah)
            if (isAndroid && fallbackWaUrl) {
                window.open(fallbackWaUrl, '_blank', 'noopener,noreferrer');
                return;
            }

            // Fallback desktop / HTTP non-localhost: unduh PDF + buka WhatsApp teks
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = fileName;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(link.href);

            if (fallbackWaUrl) {
                window.open(fallbackWaUrl, '_blank', 'noopener,noreferrer');
            }
        } catch (err) {
            if (err && err.name === 'AbortError') {
                return;
            }
            alert('Tidak dapat membuka Share PDF: ' + (err?.message || 'Pastikan dibuka lewat HTTPS atau 127.0.0.1 di HP.'));
        }
    };
</script>
