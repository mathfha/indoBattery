<?php

declare(strict_types=1);

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author')
                    ->label('Nama Pelanggan')
                    ->required()
                    ->maxLength(255),
                Select::make('rating')
                    ->label('Rating Bintang')
                    ->options([
                        5 => '5 Bintang',
                        4 => '4 Bintang',
                        3 => '3 Bintang',
                        2 => '2 Bintang',
                        1 => '1 Bintang',
                    ])
                    ->default(5)
                    ->required(),
                TextInput::make('area')
                    ->label('Sumber / Lokasi')
                    ->required()
                    ->default('Google Maps')
                    ->maxLength(255),
                Select::make('category')
                    ->label('Kategori')
                    ->options(config('indobattery.review_categories', [
                        'antar-pasang' => 'Antar pasang 24 jam',
                        'konsultasi' => 'Cek & konsultasi aki',
                    ]))
                    ->default('antar-pasang')
                    ->required(),
                TextInput::make('service')
                    ->label('Label Layanan')
                    ->required()
                    ->default('Ulasan Google Maps · Antar pasang ke rumah')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('comment')
                    ->label('Isi Ulasan')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Foto Bukti Ulasan')
                    ->disk('public_reviews')
                    ->directory('reviews')
                    ->image()
                    ->imageEditor()
                    ->deletable()
                    ->downloadable()
                    ->maxSize(2048)
                    ->helperText('Opsional. Klik ikon tempat sampah untuk menghapus foto.'),
                TextInput::make('image_alt')
                    ->label('Deskripsi Foto (Alt Text)')
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->required()
                    ->numeric()
                    ->inputMode('numeric')
                    ->default(0)
                    ->helperText('Angka kecil tampil lebih dulu di Beranda (3 teratas) & Ulasan.'),
                Toggle::make('is_published')
                    ->label('Tampilkan di Website')
                    ->default(true),
            ]);
    }
}
