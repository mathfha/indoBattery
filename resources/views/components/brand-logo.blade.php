@props(['variant' => 'light'])

<span @class(['brand-logo font-heading', 'brand-logo--dark' => $variant === 'dark'])>
    <span class="brand-logo__indo">INDO</span>
    <svg class="brand-logo__mark" aria-hidden="true" viewBox="0 0 48 44" fill="none">
        <rect class="brand-logo__lid" x="11.5" y="2" width="5" height="4" rx="1.5"/>
        <rect class="brand-logo__lid" x="9" y="6" width="10" height="5" rx="1.2"/>
        <rect class="brand-logo__lid" x="31.5" y="2" width="5" height="4" rx="1.5"/>
        <rect class="brand-logo__lid" x="29" y="6" width="10" height="5" rx="1.2"/>
        <rect class="brand-logo__lid" x="4" y="11" width="40" height="6.5" rx="1.8"/>
        <path class="brand-logo__body" d="M6 17.5h36v20.5a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V17.5Z"/>
        <path class="brand-logo__signs" d="M12.5 29h7M16 25.5v7M28.5 29h7"/>
    </svg>
    <span class="brand-logo__battery">BATTERY</span>
</span>
