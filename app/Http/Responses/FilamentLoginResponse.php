<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Livewire\Features\SupportRedirects\Redirector;

class FilamentLoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $user = auth()->user();
        $intended = (string) session()->pull('url.intended', '');
        $isSafeIntended = $request instanceof Request && $this->isSafeIntendedUrl($intended, $request);

        if ($user instanceof User && $user->isTeknisi()) {
            if ($isSafeIntended) {
                $invoicesPath = '/'.trim((string) parse_url(InvoiceResource::getUrl('index'), PHP_URL_PATH), '/');
                $intendedPath = '/'.trim((string) parse_url($intended, PHP_URL_PATH), '/');

                if ($intendedPath === $invoicesPath || str_starts_with($intendedPath, $invoicesPath.'/')) {
                    return redirect()->to($intended);
                }
            }

            return redirect()->to(InvoiceResource::getUrl('index'));
        }

        if ($isSafeIntended) {
            return redirect()->to($intended);
        }

        return redirect()->to(Filament::getHomeUrl() ?? Filament::getUrl());
    }

    private function isSafeIntendedUrl(string $intended, Request $request): bool
    {
        if ($intended === '' || preg_match('/[\x00-\x1F\x7F]/', $intended) === 1) {
            return false;
        }

        if (str_starts_with($intended, '//') || str_starts_with($intended, '/\\')) {
            return false;
        }

        $parsed = parse_url($intended);
        if ($parsed === false) {
            return false;
        }

        if (isset($parsed['scheme']) && ! in_array(strtolower($parsed['scheme']), ['http', 'https'], true)) {
            return false;
        }

        if (isset($parsed['host']) && strcasecmp($parsed['host'], $request->getHost()) !== 0) {
            return false;
        }

        return true;
    }
}
