<?php

declare(strict_types=1);

namespace App\Filament\Resources\Warranties\Pages;

use App\Filament\Resources\Warranties\WarrantyResource;
use App\Models\Warranty;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWarranty extends EditRecord
{
    protected static string $resource = WarrantyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('send_whatsapp')
                ->label('Kirim Struk ke WA')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->color('success')
                ->url(fn (): string => $this->getRecord() instanceof Warranty ? $this->getRecord()->whatsappReceiptUrl() : '#', shouldOpenInNewTab: true),
            Action::make('download_pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->url(fn (): string => $this->getRecord() instanceof Warranty ? $this->getRecord()->pdfUrl() : '#', shouldOpenInNewTab: true),
            DeleteAction::make()->label('Hapus'),
        ];
    }
}
