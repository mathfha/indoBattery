<?php

declare(strict_types=1);

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Js;

class ViewInvoice extends ViewRecord
{
    protected static string $resource = InvoiceResource::class;

    protected string $view = 'filament.resources.invoices.view-invoice';

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (! (auth()->user()?->isAdmin() ?? false)) {
            unset($data['cost_price']);
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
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
            EditAction::make()->label('Edit Invoice'),
        ];
    }
}
