<?php

declare(strict_types=1);

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Js;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (! (auth()->user()?->isAdmin() ?? false)) {
            unset($data['cost_price']);
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! (auth()->user()?->isAdmin() ?? false)) {
            unset($data['cost_price']);
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_invoice')
                ->label('Lihat Invoice')
                ->icon('heroicon-o-eye')
                ->url(fn (): string => InvoiceResource::getUrl('view', ['record' => $this->getRecord()])),
            Action::make('share_whatsapp_pdf')
                ->label('Share PDF ke WA')
                ->icon('heroicon-o-share')
                ->color('success')
                ->extraAttributes(function (): array {
                    $record = $this->getRecord();
                    if (! $record instanceof Warranty) {
                        return [];
                    }

                    return [
                        'onclick' => sprintf(
                            'window.indobatteryShareWarrantyPdf(%s, %s, %s, %s)',
                            Js::from($record->pdfUrl()),
                            Js::from($record->code),
                            Js::from($record->whatsappMessageTemplate(false)),
                            Js::from($record->whatsappReceiptUrl()),
                        ),
                    ];
                }),
            Action::make('download_pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->url(fn (): string => $this->getRecord() instanceof Warranty ? $this->getRecord()->pdfUrl() : '#', shouldOpenInNewTab: true),
            DeleteAction::make()->label('Hapus'),
        ];
    }
}
