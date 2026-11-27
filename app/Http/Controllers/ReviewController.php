<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __invoke(Request $request): View
    {
        $reviews = Review::publishedForDisplay();
        $categories = config('indobattery.review_categories', []);
        $requestedCategory = (string) $request->query('kategori', '');
        $activeCategory = array_key_exists($requestedCategory, $categories) ? $requestedCategory : null;

        return view('pages.reviews', [
            'reviews' => $reviews,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'isPreview' => (bool) config('indobattery.reviews_is_preview', true),
        ]);
    }
}
