<x-section
    class="contact-panel"
    bg="brand-dark"
    :pattern="true"
    inner-class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center"
    aria-labelledby="contact-heading"
>
    <h2 id="contact-heading">{{ $site['home']['contact_heading'] }}</h2>
    <a
        class="action-button action-button--whatsapp gap-2"
        href="{{ $site['store']['whatsapp_url'] }}"
        target="_blank"
        rel="noopener noreferrer"
    >
        <x-whatsapp-icon size="h-[18px] w-[18px]" />
        <span>Chat WhatsApp</span>
    </a>
</x-section>
