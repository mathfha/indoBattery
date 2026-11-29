@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'AutoPartsStore',
        'name' => $site['store']['name'],
        'description' => $site['home']['hero_description'],
        'url' => url('/'),
        'telephone' => '+6282148816198',
        'sameAs' => [
            $site['store']['facebook_url'],
            $site['store']['instagram_url'],
            $site['store']['tiktok_url'],
        ],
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
            [
                '@type' => 'City',
                'name' => 'Banjarmasin',
            ],
            [
                '@type' => 'Place',
                'name' => 'Banjarmasin Kota dan sekitarnya',
            ],
        ],
        'openingHours' => 'Mo-Su 09:00-18:00',
        'brand' => array_map(
            static fn (array $brand): array => [
                '@type' => 'Brand',
                'name' => $brand['name'],
            ],
            $site['brands'],
        ),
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

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
