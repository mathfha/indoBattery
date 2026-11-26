@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'AutoPartsStore',
        'name' => $site['store']['name'],
        'description' => $site['home']['hero_description'],
        'url' => url('/'),
        'image' => asset('images/storefront/storefront-exterior.webp'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jalan Raya Banjar Indah Permai, Komp. 7F RW No. KM. 5 RW No. 7, Pemurus Dalam',
            'addressLocality' => 'Banjarmasin Selatan',
            'addressRegion' => 'Kalimantan Selatan',
            'postalCode' => '70248',
            'addressCountry' => 'ID',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -3.3462001,
            'longitude' => 114.6224417,
        ],
        'areaServed' => [
            '@type' => 'City',
            'name' => 'Banjarmasin',
        ],
        'openingHours' => 'Mo-Sa 08:00-17:00',
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Layanan & Kategori Aki INDOBATTERY Banjarmasin',
            'itemListElement' => array_map(
                static fn (array $service): array => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $service['name'],
                        'description' => $service['description'],
                    ],
                ],
                $site['services'],
            ),
        ],
    ];
@endphp

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
