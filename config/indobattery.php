<?php

declare(strict_types=1);

return [
    'demo_mode' => true,
    'notice' => 'Pratinjau data contoh. Ganti semua informasi ini dengan data yang sudah disetujui sebelum situs dipublikasikan.',
    'store' => [
        'name' => 'INDOBATTERY',
        'city' => 'Banjarmasin',
        'address' => 'Jl. Contoh No. 00, Banjarmasin',
        'hours' => 'Senin-Sabtu, 08.00-17.00',
        'phone' => '08xx-xxxx-xxxx',
        'contact_note' => 'Nomor contoh, belum dapat dihubungi.',
        'intro' => 'Contoh profil: INDOBATTERY menjual aki mobil, aki motor, dan aki industri di Banjarmasin.',
        'profile' => 'INDOBATTERY adalah toko aki di Banjarmasin. Toko ini menjual aki mobil, aki motor, dan aki industri. Teks profil ini hanya contoh dan perlu disesuaikan dengan cerita toko yang sebenarnya.',
    ],
    'home' => [
        'hero_description' => 'Aki mobil, aki motor, dan aki industri. Informasi kontak pada halaman ini masih berupa data contoh.',
        'product_description' => 'Contoh kategori aki yang akan ditampilkan di halaman Produk.',
        'warranty_description' => 'Punya kode garansi? Cek statusnya di halaman khusus.',
        'profile_description' => 'Teks profil dan alamat berikut hanya contoh untuk pratinjau.',
        'review_description' => 'Bagian ulasan akan diisi setelah tersedia ulasan asli dan izin untuk menampilkannya.',
        'contact_heading' => 'Tanyakan kebutuhan aki Anda setelah nomor WhatsApp toko dikonfirmasi.',
    ],
    'categories' => [
        [
            'name' => 'Aki mobil',
            'products' => [
                [
                    'name' => 'Aki mobil 12V 45Ah',
                    'description' => 'Contoh nama dan spesifikasi produk. Kecocokan dengan kendaraan perlu dikonfirmasi.',
                ],
                [
                    'name' => 'Aki mobil 12V 60Ah',
                    'description' => 'Contoh nama dan spesifikasi produk. Kecocokan dengan kendaraan perlu dikonfirmasi.',
                ],
            ],
        ],
        [
            'name' => 'Aki motor',
            'products' => [
                [
                    'name' => 'Aki motor 12V 5Ah',
                    'description' => 'Contoh nama dan spesifikasi produk. Kecocokan dengan motor perlu dikonfirmasi.',
                ],
                [
                    'name' => 'Aki motor 12V 7Ah',
                    'description' => 'Contoh nama dan spesifikasi produk. Kecocokan dengan motor perlu dikonfirmasi.',
                ],
            ],
        ],
        [
            'name' => 'Aki industri',
            'products' => [
                [
                    'name' => 'Aki UPS 12V 7Ah',
                    'description' => 'Contoh nama dan spesifikasi produk untuk kategori aki industri.',
                ],
                [
                    'name' => 'Aki genset 12V 45Ah',
                    'description' => 'Contoh nama dan spesifikasi produk untuk kategori aki industri.',
                ],
            ],
        ],
    ],
    'warranty' => [
        'code' => 'IB-7K4M-X9PQ',
        'customer_name' => 'Pelanggan Contoh',
        'product_name' => 'Aki mobil 12V 45Ah',
        'brand' => 'Merek Contoh',
        'purchase_date' => '15 Oktober 2026',
        'expiry_date' => '15 Oktober 2027',
        'status' => 'Aktif',
    ],
];
