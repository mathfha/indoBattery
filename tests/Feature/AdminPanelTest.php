<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')
            ->assertRedirect('/admin/login');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('INDOBATTERY');
    }

    public function test_authorized_admin_can_access_dashboard_and_unauthorized_user_is_forbidden(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin INDOBATTERY',
            'email' => 'idb@rifki.com',
        ]);

        $guestUser = User::factory()->create([
            'email' => 'pembeli@example.com',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/test-cetak-struk')
            ->assertOk()
            ->assertSee('Test Cetak Struk 58mm')
            ->assertSee('VSC MP-58C')
            ->assertSee('IB-TEST-58MM')
            ->assertSee('Cetak via RawBT');

        $this->actingAs($guestUser)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($guestUser)
            ->get('/admin/test-cetak-struk')
            ->assertForbidden();
    }
}
