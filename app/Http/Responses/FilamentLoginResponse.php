<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class FilamentLoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $user = auth()->user();

        if ($user instanceof User && $user->isTeknisi()) {
            $intended = (string) session()->pull('url.intended', '');
            $invoicesPath = '/'.trim((string) parse_url(InvoiceResource::getUrl('index'), PHP_URL_PATH), '/');
            $intendedPath = '/'.trim((string) parse_url($intended, PHP_URL_PATH), '/');

            if (str_starts_with($intendedPath, $invoicesPath)) {
                return redirect()->to($intended);
            }

            return redirect()->to(InvoiceResource::getUrl('index'));
        }

        return redirect()->intended(Filament::getUrl());
    }
}
