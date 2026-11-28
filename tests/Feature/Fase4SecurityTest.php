<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Responses\FilamentLoginResponse;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Cache\RateLimiter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Middleware\TrustHosts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class Fase4SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_cache_store_enforces_rate_limit_and_persists_in_cache_table(): void
    {
        Config::set('cache.default', 'database');
        Cache::setDefaultDriver('database');
        $this->app->forgetInstance(RateLimiter::class);

        for ($i = 0; $i < 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.10'])
                ->post('/cek-garansi', ['code' => 'IB-0000-0000'])
                ->assertOk();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.10'])
            ->post('/cek-garansi', ['code' => 'IB-0000-0000'])
            ->assertStatus(429);

        $this->assertGreaterThan(0, DB::table('cache')->count());
    }

    public function test_security_and_nostore_headers_are_applied(): void
    {
        $homeResponse = $this->get('/')->assertOk();
        $homeResponse->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $homeResponse->assertHeader('X-Content-Type-Options', 'nosniff');
        $homeResponse->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertNotNull($homeResponse->headers->get('Content-Security-Policy-Report-Only'));

        $adminLoginResponse = $this->get('/admin/login')->assertOk();
        $adminLoginResponse->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $adminLoginResponse->assertHeader('X-Content-Type-Options', 'nosniff');

        $warrantyPageResponse = $this->get('/cek-garansi')->assertOk();
        $this->assertStringContainsString('no-store', (string) $warrantyPageResponse->headers->get('Cache-Control'));

        $warranty = Warranty::query()->create([
            'code' => 'IB-HDR-0001',
            'customer_name' => 'Header Test',
            'phone' => '081234567890',
            'product_name' => 'GS Astra NS60',
            'brand' => 'GS Astra',
            'purchase_date' => today(),
            'expiry_date' => today()->addMonths(12),
        ]);

        $signedUrl = URL::temporarySignedRoute('warranty.pdf', now()->addMinutes(10), ['code' => $warranty->code]);
        $pdfResponse = $this->get($signedUrl)->assertOk();
        $this->assertStringContainsString('no-store', (string) $pdfResponse->headers->get('Cache-Control'));
        $pdfResponse->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_filament_login_response_blocks_open_redirects(): void
    {
        $teknisi = User::factory()->create(['role' => User::ROLE_TEKNISI]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $responder = new FilamentLoginResponse;

        // Protocol-relative redirect blocked for teknisi
        $this->actingAs($teknisi);
        session()->put('url.intended', '//evil.com/admin/invoices');
        $req1 = Request::create('/admin/login', 'POST', server: ['HTTP_HOST' => 'localhost']);
        $res1 = $responder->toResponse($req1);
        $this->assertSame(url('/admin/invoices'), $res1->getTargetUrl());

        // External host redirect blocked for teknisi
        session()->put('url.intended', 'https://evil.com/admin/invoices/create');
        $res2 = $responder->toResponse($req1);
        $this->assertSame(url('/admin/invoices'), $res2->getTargetUrl());

        // Valid same-host invoice subpath allowed for teknisi
        session()->put('url.intended', 'http://localhost/admin/invoices/create');
        $res3 = $responder->toResponse($req1);
        $this->assertSame('http://localhost/admin/invoices/create', $res3->getTargetUrl());

        // External host redirect blocked for admin too
        $this->actingAs($admin);
        session()->put('url.intended', '//evil.com/phish');
        $res4 = $responder->toResponse($req1);
        $this->assertSame(url('/admin/invoices'), $res4->getTargetUrl());
    }

    public function test_seo_schema_escapes_html_tag_characters(): void
    {
        $site = config('indobattery');
        $site['home']['hero_description'] = '</script><script>alert(1)</script>';

        $html = (string) $this->blade('<x-seo-schema :site="$site" />', ['site' => $site]);

        $this->assertStringNotContainsString('</script><script>alert(1)</script>', $html);
        $this->assertStringContainsString('\u003C/script\u003E', $html);
    }

    public function test_trust_hosts_configures_app_host_and_signed_urls_remain_valid(): void
    {
        Config::set('app.url', 'https://indobattery.vercel.app');
        URL::forceRootUrl('https://indobattery.vercel.app');
        URL::forceScheme('https');

        try {
            $trustHosts = $this->app->make(TrustHosts::class);
            $hosts = array_filter($trustHosts->hosts());
            $this->assertNotEmpty($hosts);

            $matchesProd = false;
            foreach ($hosts as $pattern) {
                if (preg_match('/'.$pattern.'/', 'indobattery.vercel.app') === 1) {
                    $matchesProd = true;
                }
            }
            $this->assertTrue($matchesProd);

            $warranty = Warranty::query()->create([
                'code' => 'IB-HOST-0001',
                'customer_name' => 'Host Test',
                'product_name' => 'Yuasa GTZ7S',
                'brand' => 'Yuasa',
                'purchase_date' => today(),
                'expiry_date' => today()->addMonths(6),
            ]);

            $signedUrl = $warranty->pdfUrl();
            $this->assertStringStartsWith('https://indobattery.vercel.app/garansi/IB-HOST-0001/struk.pdf', $signedUrl);
        } finally {
            URL::forceScheme(null);
            URL::forceRootUrl(null);
        }
    }
}
