<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectTeknisiToInvoices
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && ($user->isAdmin() || $user->isTeknisi())) {
            if ($request->is('admin') || ($user->isTeknisi() && ($request->is('admin/warranties') || $request->is('admin/warranties/*')))) {
                return redirect()->to(InvoiceResource::getUrl('index'));
            }
        }

        return $next($request);
    }
}
