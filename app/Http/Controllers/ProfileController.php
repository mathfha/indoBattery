<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $store = config('indobattery.store');

        return view('pages.profile', [
            'store' => $store,
        ]);
    }
}
