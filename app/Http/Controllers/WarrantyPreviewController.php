<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\WarrantyPreviewRequest;
use Illuminate\Contracts\View\View;

class WarrantyPreviewController extends Controller
{
    public function show(): View
    {
        return view('pages.warranty', [
            'exampleCode' => config('indobattery.warranty.code'),
            'warrantyResult' => null,
            'notFound' => false,
        ]);
    }

    public function check(WarrantyPreviewRequest $request): View
    {
        $submittedCode = strtoupper(preg_replace(
            '/[\s-]+/',
            '',
            (string) $request->validated('code'),
        ) ?? '');

        $exampleCode = config('indobattery.warranty.code');
        $normalizedExampleCode = strtoupper(str_replace('-', '', $exampleCode));
        $isMatch = hash_equals($normalizedExampleCode, $submittedCode);

        return view('pages.warranty', [
            'exampleCode' => $exampleCode,
            'warrantyResult' => $isMatch ? config('indobattery.warranty') : null,
            'notFound' => ! $isMatch,
            'submittedCode' => $request->validated('code'),
        ]);
    }
}
