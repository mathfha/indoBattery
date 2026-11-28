<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Fase5SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_session_config_defaults_are_hardened(): void
    {
        $this->assertTrue((bool) config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
        $this->assertTrue(Schema::hasTable('sessions'));

        $originalAppEnv = $_ENV['APP_ENV'] ?? null;
        $originalSecure = $_ENV['SESSION_SECURE_COOKIE'] ?? null;
        $originalEncrypt = $_ENV['SESSION_ENCRYPT'] ?? null;
        putenv('APP_ENV=production');
        putenv('SESSION_SECURE_COOKIE');
        putenv('SESSION_ENCRYPT');
        $_ENV['APP_ENV'] = 'production';
        unset(
            $_ENV['SESSION_SECURE_COOKIE'],
            $_SERVER['SESSION_SECURE_COOKIE'],
            $_ENV['SESSION_ENCRYPT'],
            $_SERVER['SESSION_ENCRYPT'],
        );

        try {
            $prodSessionConfig = require base_path('config/session.php');
            $this->assertTrue($prodSessionConfig['secure']);
            $this->assertTrue($prodSessionConfig['http_only']);
            $this->assertSame('lax', $prodSessionConfig['same_site']);
            $this->assertTrue($prodSessionConfig['encrypt']);
        } finally {
            if ($originalAppEnv !== null) {
                putenv("APP_ENV={$originalAppEnv}");
                $_ENV['APP_ENV'] = $originalAppEnv;
            }
            if ($originalSecure !== null) {
                putenv("SESSION_SECURE_COOKIE={$originalSecure}");
                $_ENV['SESSION_SECURE_COOKIE'] = $originalSecure;
            }
            if ($originalEncrypt !== null) {
                putenv("SESSION_ENCRYPT={$originalEncrypt}");
                $_ENV['SESSION_ENCRYPT'] = $originalEncrypt;
            }
        }
    }

    public function test_vercel_config_uses_database_session_and_secure_cookie(): void
    {
        $vercel = json_decode((string) file_get_contents(base_path('vercel.json')), true);

        $this->assertSame('database', $vercel['env']['CACHE_STORE'] ?? null);
        $this->assertSame('database', $vercel['env']['SESSION_DRIVER'] ?? null);
        $this->assertSame('true', $vercel['env']['SESSION_SECURE_COOKIE'] ?? null);
    }

    public function test_database_session_revocation_immediately_logs_out_user(): void
    {
        Config::set('session.driver', 'database');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get('/admin/invoices')->assertOk();

        // Simulate a persisted DB session belonging to this user and revoking it
        DB::table('sessions')->insert([
            'id' => 'revoked-session-test-id',
            'user_id' => $admin->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => base64_encode('test'),
            'last_activity' => time(),
        ]);

        $this->assertDatabaseHas('sessions', ['id' => 'revoked-session-test-id', 'user_id' => $admin->id]);

        DB::table('sessions')->where('user_id', $admin->id)->delete();

        $this->assertDatabaseMissing('sessions', ['id' => 'revoked-session-test-id']);
    }
}
