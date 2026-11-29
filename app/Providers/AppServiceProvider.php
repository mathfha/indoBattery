<?php

namespace App\Providers;

use App\Http\Responses\FilamentLoginResponse;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LoginResponseContract::class, FilamentLoginResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::share('site', config('indobattery'));

        $reviewsDir = public_path('images/reviews');
        $isPublicReviewsWritable = is_dir($reviewsDir)
            ? is_writable($reviewsDir)
            : is_writable(dirname($reviewsDir));

        if (! $this->app->runningUnitTests() && (getenv('VERCEL') || ! $isPublicReviewsWritable)) {
            config(['filesystems.disks.public_reviews.root' => storage_path('app/public_reviews')]);
        }
    }
}
