<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Warranty;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class WarrantyReceiptPdfController extends Controller
{
    public function __invoke(string $code): Response
    {
        $warranty = Warranty::findByCode($code);

        abort_if($warranty === null, 404);

        $warranty->loadMissing('items');

        $pdf = Pdf::loadView('pdf.warranty-receipt', [
            'warranty' => $warranty,
            'store' => config('indobattery.store'),
        ])->setPaper('a5', 'landscape');

        /** @var Response $response */
        $response = $pdf->stream("INV-{$warranty->code}-{$warranty->purchase_date->format('Ymd')}.pdf");
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
