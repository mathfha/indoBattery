<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Pages;

use App\Filament\Resources\Warranties\WarrantyResource;
use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Js;

class EditWarranty extends EditRecord
{
    protected static string $resource = WarrantyResource::class;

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

                    $call = sprintf(
                        'window.indobatteryShareWarrantyPdf(%s, %s, %s, %s)',
                        Js::from($record->pdfUrl()),
                        Js::from($record->code),
                        Js::from($record->whatsappMessageTemplate(false)),
                        Js::from($record->whatsappReceiptUrl()),
                    );

                    return ['onclick' => $call];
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
