<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Pages;

use App\Filament\Resources\Warranties\WarrantyResource;
use Filament\Resources\Pages\ListRecords;

class ListWarranties extends ListRecords
{
    protected static string $resource = WarrantyResource::class;

    protected ?string $subheading = 'Otomatis dibuat dari Invoice Penjualan. Gunakan halaman ini untuk cek sisa masa berlaku atau catatan klaim garansi.';
}
