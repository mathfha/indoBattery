<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\WarrantyPreviewRequest;
use App\Models\Warranty;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class WarrantyPreviewController extends Controller
{
    public function show(\Illuminate\Http\Request $request): View
    {
        $submittedCode = trim((string) $request->query('code', ''));

        return view('pages.warranty', [
            'exampleCode' => config('indobattery.warranty.code'),
            'warrantyResult' => null,
            'notFound' => false,
            'submittedCode' => $submittedCode,
            'submittedPhone' => '',
        ]);
    }

    public function check(WarrantyPreviewRequest $request): View
    {
        $rawCode = (string) $request->validated('code');
        $phoneInput = trim((string) ($request->validated('phone') ?? ''));
        $exampleCode = config('indobattery.warranty.code');
        $warrantyResult = null;

        if (Schema::hasTable('warranties')) {
            $record = Warranty::findByCode($rawCode);
            if ($record !== null) {
                $storedDigits = preg_replace('/\D+/', '', (string) $record->phone) ?? '';
                $inputDigits = preg_replace('/\D+/', '', $phoneInput) ?? '';
                $lastFourStored = strlen($storedDigits) >= 4 ? substr($storedDigits, -4) : '';
                $lastFourInput = strlen($inputDigits) >= 4 ? substr($inputDigits, -4) : '';

                $hasPhoneInput = $phoneInput !== '';
                $phoneMatches = $lastFourStored !== ''
                    && $lastFourInput !== ''
                    && hash_equals($lastFourStored, $lastFourInput);

                if (! $hasPhoneInput || $phoneMatches) {
                    $isActive = $record->isActive();
                    $warrantyResult = [
                        'code' => $record->code,
                        'customer_name' => $record->maskedCustomerName(),
                        'product_name' => $record->product_name,
                        'brand' => $record->brand,
                        'purchase_date' => $record->purchase_date->translatedFormat('d M Y'),
                        'expiry_date' => $record->expiry_date->translatedFormat('d M Y'),
                        'status' => $record->statusLabel(),
                        'is_active' => $isActive,
                        'pdf_url' => $phoneMatches ? $record->pdfUrl() : null,
                    ];
                }
            }
        } else {
            $normalizedInput = Warranty::normalizeCode($rawCode);
            $normalizedExample = Warranty::normalizeCode((string) $exampleCode);
            if ($normalizedExample !== '' && hash_equals($normalizedExample, $normalizedInput)) {
                $sample = config('indobattery.warranty');
                $warrantyResult = [
                    'code' => $sample['code'],
                    'customer_name' => $sample['customer_name'],
                    'product_name' => $sample['product_name'],
                    'brand' => $sample['brand'],
                    'purchase_date' => $sample['purchase_date'],
                    'expiry_date' => $sample['expiry_date'],
                    'status' => $sample['status'],
                    'is_active' => ($sample['status'] ?? '') === 'Aktif',
                ];
            }
        }

        return view('pages.warranty', [
            'exampleCode' => $exampleCode,
            'warrantyResult' => $warrantyResult,
            'notFound' => $warrantyResult === null,
            'submittedCode' => $rawCode,
            'submittedPhone' => $phoneInput,
        ]);
    }
}
