<?php

declare(strict_types=1);

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Warranties\Schemas\WarrantyForm;
use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = WarrantyForm::stripPriceFieldsForNonAdmin($data);

        $data['code'] = Warranty::generateUniqueCode(
            $data['purchase_date'] ?? null,
            $data['expiry_date'] ?? null,
            $data['license_plate'] ?? null,
        );

        return $data;
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Buat Invoice');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()->label('Buat & Tambah Lagi');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
